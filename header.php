<?php
include_once "auth.php";
include_once "icons.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pharmacy Inventory</title>
  <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

<?php
$page = basename($_SERVER['PHP_SELF']);
?>
<div class="navbar">
    <div class="brand"><?php echo logo(); ?> PharmaStock</div>

    <input type="checkbox" id="menu-check" class="hide-check">
    <label for="menu-check" class="menu-btn" title="Menu"><?php echo icon("menu"); ?></label>

    <div class="menu">
        <div class="links">
            <a href="index.php" class="<?php if($page=="index.php") echo "active"; ?>"><?php echo icon("home"); ?> Dashboard</a>
            <a href="medicines.php" class="<?php if(strpos($page,"medicine") !== false) echo "active"; ?>"><?php echo icon("pill"); ?> Medicines</a>
            <a href="users.php" class="<?php if(strpos($page,"user") !== false) echo "active"; ?>"><?php echo icon("users"); ?> User Accounts</a>
        </div>

        <div class="user-info">
            Logged in as: <b><?php echo htmlspecialchars($_SESSION['name']); ?></b>
            <a href="logout.php" class="btn logout"><?php echo icon("logout"); ?> Logout</a>
        </div>
    </div>
</div>

<div class="container">
