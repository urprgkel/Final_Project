<?php
session_start();
include "db.php";
include "icons.php";

// already logged in? go to main page
if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$error = "";
$username = "";
$remember = false;

// remembered username from last time
if(isset($_COOKIE['remember_user'])){
    $username = $_COOKIE['remember_user'];
    $remember = true;
}

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    if($username == "" && $password == ""){
        $error = "Please enter your username and password.";
    }else if($username == ""){
        $error = "Please enter your username.";
    }else if($password == ""){
        $error = "Please enter your password.";
    }else{

        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        // check if user exists and password is correct
        if($user && password_verify($password, $user['password'])){

            // remember username for 30 days
            if($remember){
                setcookie("remember_user", $username, time() + 60*60*24*30, "/");
            }else{
                setcookie("remember_user", "", time() - 3600, "/");
            }

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];

            header("Location: index.php");
            exit();

        }else{
            $error = "Wrong username or password. Please check and try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Pharmacy Inventory</title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="login-page">

<div class="login-box">

    <!-- left side design -->
    <div class="login-art">

        <div class="brand">
            <?php echo logo(); ?> PharmaStock
        </div>

        <div class="pills">
            <div class="capsule c1"></div>
            <div class="capsule c2"></div>
            <div class="capsule c3"></div>
            <div class="tablet t1"></div>
            <div class="tablet t2"></div>
        </div>

        <h1>Every medicine,<br>accounted for.</h1>

        <p>Track stocks, prices and expiry dates in one place.</p>

    </div>

    <!-- right side form -->
    <div class="login-form">

        <p class="sub">Sign in to continue to your inventory</p>

        <?php if($error != ""){ ?>
            <div class="alert">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                placeholder="Enter your username"
                value="<?php echo clean($username); ?>"
                required
                autofocus
            >

            <label for="password">Password</label>

            <div class="pass-wrap">

                <input
                    type="password"
                    class="secret"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

                <input
                    type="checkbox"
                    id="showpass"
                    class="hide-check"
                >

                <label for="showpass" class="show-btn" title="Show / hide password">

                    <span class="eye-on">
                        <?php echo icon("eye"); ?>
                    </span>

                    <span class="eye-off">
                        <?php echo icon("eyeoff"); ?>
                    </span>

                </label>

            </div>

            <label class="remember">

                <input
                    type="checkbox"
                    name="remember"
                    <?php if($remember){ echo "checked"; } ?>
                >

                Remember my username

            </label>

            <button type="submit" class="btn login-btn">

                <span class="spinner"></span>
                Sign In

            </button>

        </form>

        <p class="note">Authorized pharmacy staff only</p>

    </div>

</div>

<script>

document.getElementById("showpass").addEventListener("change", function(){

    var password = document.getElementById("password");

    if(this.checked){
        password.type = "text";
    }else{
        password.type = "password";
    }

});

</script>

</body>
</html>
