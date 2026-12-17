<?php
$url = getenv("DATABASE_URL");

if (!$url) {
    die("Database URL not found.");
}

$db = parse_url($url);

$host = $db["host"];
$user = urldecode($db["user"]);
$pass = urldecode($db["pass"]);
$name = ltrim($db["path"], "/");
$port = isset($db["port"]) ? $db["port"] : 3306;

$conn = mysqli_connect($host, $user, $pass, $name, $port);

if (!$conn) {
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");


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
