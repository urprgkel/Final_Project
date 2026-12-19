<?php
include "auth.php";
include "db.php";

// Dito kinukuha sa database ang kabuuang bilang ng users.
$res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$users = mysqli_fetch_assoc($res);
$totalUsers = $users['total'];

// Dito kinukuha ang kabuuang dami ng stock at halaga ng lahat ng gamot.
$inventoryResult = mysqli_query($conn, "SELECT COALESCE(SUM(quantity), 0) AS totalQuantity, COALESCE(SUM(quantity * price), 0) AS inventoryValue FROM medicines");
$inventorySummary = mysqli_fetch_assoc($inventoryResult);
$totalQuantity = $inventorySummary['totalQuantity'];
$inventoryValue = $inventorySummary['inventoryValue'];

// Dito kinukuha ang lahat ng gamot para malaman kung ilan ang expired, paubos na, at malapit nang mag-expire.
$result = mysqli_query($conn, "SELECT * FROM medicines ORDER BY expiry_date");

$totalMeds = 0;
$lowList = array();
$soonList = array();
$expiredList = array();

while($row = mysqli_fetch_assoc($result)){
    $totalMeds++;
    $status = getStatus($row['quantity'], $row['expiry_date']);

    if(isset($status['low'])){ $lowList[] = $row; }
    if(isset($status['soon'])){ $soonList[] = $row; }
    if(isset($status['expired'])){ $expiredList[] = $row; }
}

// Dito kinukuha ang limang pinakabagong gamot na naidagdag sa inventory.
$recent = mysqli_query($conn, "SELECT * FROM medicines ORDER BY id DESC LIMIT 5");

include "header.php";
?>

<div class="welcome">
    <p><?php echo date("l, F j, Y"); ?></p>
</div>

<!-- Dito makikita ang kabuuang bilang ng gamot, dami ng stock, at halaga ng inventory. -->
<section class="inventory-summary">
    <h2>Inventory Summary</h2>

    <div class="inventory-summary-cards">

        <div class="inventory-summary-card">
            <h3>Total Medicines</h3>
            <p><?php echo $totalMeds; ?></p>
        </div>

        <div class="inventory-summary-card">
            <h3>Total Quantity</h3>
            <p><?php echo number_format($totalQuantity); ?></p>
        </div>

        <div class="inventory-summary-card">
            <h3>Inventory Value</h3>
            <p>₱<?php echo number_format($inventoryValue, 2); ?></p>
        </div>

    </div>
</section>

<div class="cards">

    <div class="card">
        <?php echo icon("pill"); ?>
        <span>Total Medicines</span>
        <h2><?php echo $totalMeds; ?></h2>
    </div>

    <div class="card">
        <?php echo icon("users"); ?>
        <span>Total Users</span>
        <h2><?php echo $totalUsers; ?></h2>
    </div>

    <div class="card warn">
        <?php echo icon("alert"); ?>
        <span>Low Stock</span>
        <h2><?php echo count($lowList); ?></h2>
    </div>

    <div class="card danger">
        <?php echo icon("clock"); ?>
        <span>Expiring Soon</span>
        <h2><?php echo count($soonList); ?></h2>
    </div>

</div>

<?php if(count($expiredList) > 0){ ?>

    <div class="alert">
        <b><?php echo count($expiredList); ?> expired medicine(s):</b>

        <?php
        $names = array();

        foreach($expiredList as $m){
            $names[] = clean($m['medicine_name']);
        }

        echo implode(", ", $names);
        ?>

    </div>

<?php } ?>

<div class="grid">

    <div class="panel">
        <h3><?php echo icon("alert"); ?> Low Stock Alert</h3>

        <?php if(count($lowList) == 0){
            echo "<p class='empty'>All stocks are okay.</p>";
        } ?>

        <?php foreach($lowList as $m){ ?>

            <div class="line">
                <span><?php echo clean($m['medicine_name']); ?></span>

                <span class="badge low">
                    <?php echo $m['quantity']; ?> left
                </span>
            </div>

        <?php } ?>
    </div>

    <div class="panel">
        <h3><?php echo icon("clock"); ?> Expiring Within 30 Days</h3>

        <?php if(count($soonList) == 0){
            echo "<p class='empty'>Nothing is expiring soon.</p>";
        } ?>

        <?php foreach($soonList as $m){ ?>

            <div class="line">
                <span><?php echo clean($m['medicine_name']); ?></span>

                <span class="badge soon">
                    <?php echo date("M d, Y", strtotime($m['expiry_date'])); ?>
                </span>
            </div>

        <?php } ?>
    </div>

</div>

<div class="panel">

    <div class="panel-top">
        <h3>Recently Added Medicines</h3>
        <a href="medicines.php" class="btn small">View all</a>
    </div>

    <table>

        <tr>
            <th>Medicine Name</th>
            <th>Form</th>
            <th>Quantity</th>
            <th>Price</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($recent)){ ?>

            <tr>
                <td><?php echo clean($row['medicine_name']); ?></td>
                <td><?php echo clean($row['form']); ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td>&#8369;<?php echo number_format($row['price'], 2); ?></td>
            </tr>

        <?php } ?>

        <?php if($totalMeds == 0){
            echo "<tr><td colspan='4' class='empty'>No medicines yet.</td></tr>";
        } ?>

    </table>

</div>

<?php include "footer.php"; ?>
