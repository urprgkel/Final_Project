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
  <link rel="stylesheet" href="style.css?v=7">
</head>
<body>

<?php
$page = basename($_SERVER['PHP_SELF']);

// first letter of the name, for the round picture
$initial = strtoupper(substr($_SESSION['name'], 0, 1));
?>
<div class="navbar">
    <div class="brand">
        <?php echo logo(); ?>
        <div class="brand-text">PharmaStock <small>Inventory System</small></div>
    </div>

    <input type="checkbox" id="menu-check" class="hide-check" aria-label="Toggle sidebar">
    <label for="menu-check" class="menu-btn" title="Toggle sidebar"><?php echo icon("menu"); ?></label>

    <div class="menu">
        <label for="menu-check" class="close-btn" title="Close menu"><?php echo icon("close"); ?></label>

        <div class="links">
            <p class="menu-title">MAIN MENU</p>

            <a href="index.php" title="Dashboard" class="<?php if($page=="index.php") echo "active"; ?>"><span class="ico"><?php echo icon("home"); ?></span> <span class="txt">Dashboard</span></a>
            <a href="medicines.php" title="Medicines" class="<?php if(strpos($page,"medicine") !== false) echo "active"; ?>"><span class="ico"><?php echo icon("pill"); ?></span> <span class="txt">Medicines</span></a>
            <a href="users.php" title="User Accounts" class="<?php if(strpos($page,"user") !== false) echo "active"; ?>"><span class="ico"><?php echo icon("users"); ?></span> <span class="txt">User Accounts</span></a>
        </div>

        <div class="user-info">
            <div class="profile">
                <div class="avatar"><?php echo htmlspecialchars($initial); ?></div>
                <div class="who">
                    <small>Logged in as:</small>
                    <b><?php echo htmlspecialchars($_SESSION['name']); ?></b>
                </div>
            </div>
            <a href="logout.php" class="btn logout" title="Logout"><?php echo icon("logout"); ?> <span class="txt">Logout</span></a>
        </div>
    </div>

    <label for="menu-check" class="backdrop"></label>
</div>

<div class="container">
