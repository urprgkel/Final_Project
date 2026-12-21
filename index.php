<?php
include "auth.php";
include "db.php";

$today = date("Y-m-d");
$soon  = date("Y-m-d", strtotime("+30 days"));

// count users
$res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$users = mysqli_fetch_assoc($res);
$totalUsers = $users['total'];

// does the medicines table have the created_at column? (see update.sql)
$col = mysqli_query($conn, "SHOW COLUMNS FROM medicines LIKE 'created_at'");
$hasDate = mysqli_fetch_assoc($col) ? true : false;

// get all medicines, newest first
$result = mysqli_query($conn, "SELECT * FROM medicines ORDER BY id DESC");

$totalMeds = 0;
$totalQuantity = 0;
$inventoryValue = 0;
$all = array();

// counts for the status chart
$good = 0;
$lowC = 0;
$outC = 0;
$soonC = 0;
$expC = 0;

while($row = mysqli_fetch_assoc($result)){
    $all[] = $row;
    $totalMeds++;
    $totalQuantity += $row['quantity'];
    $inventoryValue += $row['quantity'] * $row['price'];

    // a medicine can have more than one status
    $status = getStatus($row['quantity'], $row['expiry_date']);

    if(count($status) == 0){ $good++; }
    if(isset($status['expired'])){ $expC++; }
    if(isset($status['soon'])){ $soonC++; }

    if($row['quantity'] == 0){
        $outC++;
    } else if(isset($status['low'])){
        $lowC++;
    }
}

// number on the bell
$alertTotal = $expC + $outC + $lowC + $soonC;

// medicines expiring in 30 days, nearest date first
$stmt = mysqli_prepare($conn, "SELECT * FROM medicines WHERE expiry_date >= ? AND expiry_date <= ? ORDER BY expiry_date");
mysqli_stmt_bind_param($stmt, "ss", $today, $soon);
mysqli_stmt_execute($stmt);
$soonResult = mysqli_stmt_get_result($stmt);

// latest 9 for the bars, latest 5 for the list
$bars = array_slice($all, 0, 9);
$recent = array_slice($all, 0, 5);

// longest bar = biggest quantity
$maxQty = 1;
foreach($bars as $b){
    if($b['quantity'] > $maxQty){ $maxQty = $b['quantity']; }
}

// build the donut colors (css conic-gradient)
$parts = array(
    array($good,  "#10b981"),
    array($lowC,  "#f5b041"),
    array($outC,  "#ef5b72"),
    array($soonC, "#f97316"),
    array($expC,  "#8b5cf6")
);

$sum = $good + $lowC + $outC + $soonC + $expC;
$gradient = "";
$start = 0;

foreach($parts as $p){
    if($p[0] > 0){
        $end = $start + ($p[0] / $sum * 100);
        $gradient .= $p[1] . " " . $start . "% " . $end . "%, ";
        $start = $end;
    }
}

if($sum == 0){
    $gradient = "#e5e7eb 0% 100%";
}else{
    $gradient = rtrim($gradient, ", ");
}

include "header.php";
?>

<div class="topbar">
    <div>
        <h1>Welcome back, <?php echo clean($_SESSION['name']); ?>!</h1>
        <p>Here's what's happening with your inventory today.</p>
    </div>

    <div class="top-right">
        <a href="#alerts" class="bell" title="Alerts">
            <?php echo icon("bell"); ?>
            <?php if($alertTotal > 0){ ?><span class="dot"><?php echo $alertTotal; ?></span><?php } ?>
        </a>
        <div class="date-pill"><?php echo date("l, F j, Y"); ?></div>
    </div>
</div>


<div class="cards">
    <div class="card plain">
        <?php echo icon("pill"); ?>
        <span>Total Medicines</span><h2><?php echo $totalMeds; ?></h2>
    </div>
    <div class="card sky">
        <?php echo icon("box"); ?>
        <span>Total Quantity</span><h2><?php echo number_format($totalQuantity); ?></h2>
    </div>
    <div class="card mint">
        <?php echo icon("peso"); ?>
        <span>Inventory Value</span><h2>&#8369;<?php echo number_format($inventoryValue, 2); ?></h2>
    </div>
    <div class="card plain">
        <?php echo icon("users"); ?>
        <span>Total Users</span><h2><?php echo $totalUsers; ?></h2>
    </div>
</div>


<div class="dash-cols">

  <!-- left side -->
  <div class="stack">

    <div class="panel">
        <h3>Recent Stock Overview</h3>
        <p class="sub-text">Quantity of the latest <?php echo count($bars); ?> medicines added</p>

        <?php foreach($bars as $b){
            $width = round($b['quantity'] / $maxQty * 100);
            if($b['quantity'] > 0 && $width < 3){ $width = 3; }
        ?>
        <div class="bar-row">
            <span><?php echo clean($b['medicine_name']); ?></span>
            <div class="bar"><i style="width:<?php echo $width; ?>%"></i></div>
            <b><?php echo number_format($b['quantity']); ?></b>
        </div>
        <?php } ?>

        <?php if($totalMeds == 0){ echo "<p class='empty'>No medicines yet.</p>"; } ?>
    </div>


    <div class="panel alerts-panel" id="alerts">
        <h3><?php echo icon("alert"); ?> Alerts</h3>

        <div class="alert-items">
            <div class="alert-item">
                <div class="alert-ico red"><?php echo icon("alert"); ?></div>
                <div>
                    <b>Expired Medicines</b>
                    <small><?php echo $expC; ?> item(s)</small>
                    <a href="medicines.php?status=expired">View List &rarr;</a>
                </div>
            </div>
            <div class="alert-item">
                <div class="alert-ico pink"><?php echo icon("box"); ?></div>
                <div>
                    <b>Out of Stock</b>
                    <small><?php echo $outC; ?> item(s)</small>
                    <a href="medicines.php?status=out">View List &rarr;</a>
                </div>
            </div>
            <div class="alert-item">
                <div class="alert-ico yellow"><?php echo icon("box"); ?></div>
                <div>
                    <b>Low Stock</b>
                    <small><?php echo $lowC; ?> item(s)</small>
                    <a href="medicines.php?status=low">View List &rarr;</a>
                </div>
            </div>
        </div>
    </div>


    <div class="panel">
        <div class="panel-head">
            <h3>Expiring Within 30 Days</h3>
            <a href="medicines.php?status=soon" class="btn small">View All &rarr;</a>
        </div>

        <?php
        $found = 0;
        while($row = mysqli_fetch_assoc($soonResult)){
            $found++;
            $days = round((strtotime($row['expiry_date']) - strtotime($today)) / 86400);
        ?>
        <div class="row-item">
            <div>
                <b><?php echo clean($row['medicine_name']); ?></b>
                <small>Expires on: <?php echo date("M d, Y", strtotime($row['expiry_date'])); ?></small>
            </div>
            <span class="days"><?php echo $days; ?> day<?php if($days != 1){ echo "s"; } ?> left</span>
        </div>
        <?php } ?>

        <?php if($found == 0){ echo "<p class='empty'>Nothing is expiring soon.</p>"; } ?>
    </div>

  </div>


  <!-- right side -->
  <div class="stack">

    <div class="panel">
        <h3>Medicine Status</h3>
        <p class="sub-text">A medicine can have more than one status</p>

        <div class="status-wrap">
            <div class="donut" style="background:conic-gradient(<?php echo $gradient; ?>);">
                <div class="donut-hole">
                    <b><?php echo $totalMeds; ?></b>
                    <span>Medicines</span>
                </div>
            </div>

            <div class="legend">
                <div><i style="background:#10b981"></i> Good Stock <b><?php echo $good; ?></b></div>
                <div><i style="background:#f5b041"></i> Low Stock <b><?php echo $lowC; ?></b></div>
                <div><i style="background:#ef5b72"></i> Out of Stock <b><?php echo $outC; ?></b></div>
                <div><i style="background:#f97316"></i> Expiring Soon <b><?php echo $soonC; ?></b></div>
                <div><i style="background:#8b5cf6"></i> Expired <b><?php echo $expC; ?></b></div>
            </div>
        </div>
    </div>


    <div class="panel">
        <div class="panel-head">
            <h3>Recently Added Medicines</h3>
            <a href="medicines.php" class="btn small">View All &rarr;</a>
        </div>

        <?php foreach($recent as $row){ ?>
        <div class="recent-item">
            <div class="recent-ico"><?php echo icon("pill"); ?></div>
            <div>
                <b><?php echo clean($row['medicine_name']); ?></b>
                <small>Quantity: <?php echo $row['quantity']; ?> &middot; Expires: <?php echo date("M d, Y", strtotime($row['expiry_date'])); ?></small>
                <?php if($hasDate && !empty($row['created_at'])){ ?>
                    <small>Added <?php echo date("F j, Y", strtotime($row['created_at'])) . " &middot; " . date("g:i A", strtotime($row['created_at'])); ?></small>
                <?php } ?>
            </div>
        </div>
        <?php } ?>

        <?php if($totalMeds == 0){ echo "<p class='empty'>No medicines yet.</p>"; } ?>
    </div>

  </div>

</div>

<?php include "footer.php"; ?>
