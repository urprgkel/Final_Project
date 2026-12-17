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
?>
