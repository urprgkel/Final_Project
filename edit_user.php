<?php
include "auth.php";
include "db.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if(!$row){
    header("Location: users.php");
    exit();
}

$name = $row['name'];
$username = $row['username'];
$error = "";

// only admin can edit the admin account, and its username stays "admin"
$adminRow = (strtolower($row['username']) == "admin");

if($adminRow && !isAdmin($conn)){
    header("Location: users.php");
    exit();
}

if(isset($_POST['update'])){

    $name     = trim($_POST['name']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if($adminRow){ $username = $row['username']; }

    // username must not belong to other user
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? AND id != ?");
    mysqli_stmt_bind_param($stmt, "si", $username, $id);
    mysqli_stmt_execute($stmt);
    $taken = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if($name=="" || $username==""){
        $error = "Name and username are required.";
    }else if($taken){
        $error = "Username is already taken.";
    }else if($password != "" && strlen($password) < 6){
        $error = "Password must be at least 6 characters.";
    }else{

        if($password == ""){
            // keep the old password
            $stmt = mysqli_prepare($conn, "UPDATE users SET name=?, username=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssi", $name, $username, $id);
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "UPDATE users SET name=?, username=?, password=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssi", $name, $username, $hashed, $id);
        }
        mysqli_stmt_execute($stmt);

        // update the name on top if you edited yourself
        if($id == $_SESSION['user_id']){
            $_SESSION['name'] = $name;
        }

        header("Location: users.php");
        exit();
    }
}

include "header.php";
?>

<div class="panel form-panel">
    <h2>Edit User</h2>

    <?php if($error){ echo "<div class='alert'>$error</div>"; } ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="name" value="<?php echo clean($name); ?>" maxlength="255" required>

        <label>Username</label>
        <input type="text" name="username" value="<?php echo clean($username); ?>" maxlength="255" required <?php if($adminRow){ echo "readonly"; } ?>>

        <label>New Password</label>
        <input type="password" name="password" minlength="6" placeholder="leave blank to keep old password">

        <button type="submit" name="update" class="btn">Update Account</button>
        <a href="users.php" class="cancel">Cancel</a>
    </form>
</div>

<?php include "footer.php"; ?>
