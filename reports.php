<?php
include "auth.php";
include "db.php";

$result = mysqli_query($conn, "SELECT * FROM medicines ORDER BY medicine_name");

$expired = array();
$out = array();
$low = array();
$soon = array();
$totalValue = 0;

while($row = mysqli_fetch_assoc($result)){
    $status = getStatus($row['quantity'], $row['expiry_date']);
    $totalValue += $row['quantity'] * $row['price'];

    if(isset($status['expired'])){ $expired[] = $row; }
    if(isset($status['soon'])){    $soon[] = $row; }

    if($row['quantity'] == 0){
        $out[] = $row;
    } else if(isset($status['low'])){
        $low[] = $row;
    }
}

// one box in the page, $items is the list of medicines
function showReport($title, $items, $note){
    echo "<div class='panel'>";
    echo "<h3>" . $title . " (" . count($items) . ")</h3>";
    echo "<p class='sub-text'>" . $note . "</p>";

    foreach($items as $m){
        echo "<div class='row-item'>";
        echo "<div><b>" . clean($m['medicine_name']) . "</b>";
        echo "<small>" . clean($m['form']) . " &middot; Expires: " . date("M d, Y", strtotime($m['expiry_date'])) . "</small></div>";
        echo "<span class='days'>Qty: " . $m['quantity'] . "</span>";
        echo "</div>";
    }

    if(count($items) == 0){ echo "<p class='empty'>Nothing here. Good job!</p>"; }
    echo "</div>";
}

include "header.php";
?>

<div class="topbar">
    <div>
        <h1>Reports</h1>
        <p>Medicines that need your attention. Total inventory value: <b>&#8369;<?php echo number_format($totalValue, 2); ?></b></p>
    </div>
    <div class="top-right">
        <div class="date-pill"><?php echo date("l, F j, Y"); ?></div>
    </div>
</div>

<div class="dash-cols">
    <div class="stack">
        <?php showReport("Expired Medicines", $expired, "Already past the expiry date. Remove them from the shelf."); ?>
        <?php showReport("Out of Stock", $out, "Quantity is zero. Time to restock."); ?>
    </div>
    <div class="stack">
        <?php showReport("Expiring Within 30 Days", $soon, "Sell or use these first."); ?>
        <?php showReport("Low Stock", $low, "10 pieces or less."); ?>
    </div>
</div>

<?php include "footer.php"; ?>
