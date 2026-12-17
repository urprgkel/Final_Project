<?php
include "auth.php";
include "db.php";

$name = "";
$username = "";
$error = "";

if(isset($_POST['save'])){

    $name     = trim($_POST['name']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if($name=="" || $username=="" || $password==""){
        $error = "Please fill in all fields.";
    }
    else if(strlen($password) < 6){
        $error = "Password must be at least 6 characters.";
    }
    else{
        // check if username is taken
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        if(mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))){
            $error = "Username is already taken.";
        }else{
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($conn, "INSERT INTO users (name, username, password) VALUES (?,?,?)");
            mysqli_stmt_bind_param($stmt, "sss", $name, $username, $hashed);
            mysqli_stmt_execute($stmt);

            header("Location: users.php");
            exit();
        }
    }
}

include "header.php";
?>

<div class="panel form-panel">
    <h2>Add User</h2>

    <?php if($error){ echo "<div class='alert'>$error</div>"; } ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="name" value="<?php echo clean($name); ?>" maxlength="255" required>

        <label>Username</label>
        <input type="text" name="username" value="<?php echo clean($username); ?>" maxlength="255" required>

        <label>Password</label>
        <input type="password" name="password" minlength="6" required>

        <button type="submit" name="save" class="btn">Create Account</button>
        <a href="users.php" class="cancel">Cancel</a>
    </form>
</div>

<?php include "footer.php"; ?>
