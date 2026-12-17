<?php
// connection to database
$conn = mysqli_connect("localhost","root","","pharmacy_db");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

date_default_timezone_set("Asia/Manila");


// para safe yung text pag dinisplay
function clean($text){
  return htmlspecialchars($text);
}

// status of a medicine, returns a list kasi puwedeng sabay (ex. low stock + expiring)
function getStatus($qty, $expiry){
    $today = date("Y-m-d");
    $soon  = date("Y-m-d", strtotime("+30 days"));
    $list = array();

    if($expiry < $today){
        $list["expired"] = "Expired";
    } else if($expiry <= $soon){
        $list["soon"] = "Expiring Soon";
    }

    if($qty == 0){
        $list["low"] = "Out of Stock";
    } else if($qty <= 10){
        $list["low"] = "Low Stock";
    }

    return $list;
}
?>
