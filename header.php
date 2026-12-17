<?php
include_once "auth.php";
include_once "icons.php";

// remember if the sidebar is hidden
if(isset($_GET['side'])){
    $_SESSION['hide_side'] = ($_GET['side'] == "hide");
}
$hidden = !empty($_SESSION['hide_side']);

// same page link, keeps the search or id in the address
$next = $_GET;
$next['side'] = $hidden ? "show" : "hide";
$toggle = "?" . http_build_query($next);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pharmacy Inventory</title>
  <link rel="stylesheet" href="style.css?v=4">
</head>
<body class="<?php if($hidden){ echo "side-hidden"; } ?>">

<?php
$page = basename($_SERVER['PHP_SELF']);

// first letter of the name, for the round picture
$initial = strtoupper(substr($_SESSION['name'], 0, 1));
?>
<a href="<?php echo htmlspecialchars($toggle); ?>" class="side-btn" title="Show / hide sidebar"><?php echo icon("menu"); ?></a>

<div class="navbar">
    <div class="brand">
        <?php echo logo(); ?>
        <div>PharmaStock <small>Inventory System</small></div>
    </div>

    <input type="checkbox" id="menu-check" class="hide-check">
    <label for="menu-check" class="menu-btn" title="Menu"><?php echo icon("menu"); ?></label>

    <div class="menu">
        <div class="links">
            <p class="menu-title">MAIN MENU</p>

            <a href="index.php" class="<?php if($page=="index.php") echo "active"; ?>"><span class="ico"><?php echo icon("home"); ?></span> Dashboard</a>
            <a href="medicines.php" class="<?php if(strpos($page,"medicine") !== false) echo "active"; ?>"><span class="ico"><?php echo icon("pill"); ?></span> Medicines</a>
            <a href="users.php" class="<?php if(strpos($page,"user") !== false) echo "active"; ?>"><span class="ico"><?php echo icon("users"); ?></span> User Accounts</a>
        </div>

        <div class="user-info">
            <div class="profile">
                <div class="avatar"><?php echo htmlspecialchars($initial); ?></div>
                <div>
                    <small>Logged in as:</small>
                    <b><?php echo htmlspecialchars($_SESSION['name']); ?></b>
                </div>
            </div>
            <a href="logout.php" class="btn logout"><?php echo icon("logout"); ?> Logout</a>
        </div>
    </div>
</div>

<div class="container">
