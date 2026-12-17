<?php
include "auth.php";
include "db.php";

// only admin can delete
if(!isAdmin($conn)){
    header("Location: users.php");
    exit();
}

// id comes from the link first, then from the Yes button
$id = 0;
if(isset($_GET['id'])){ $id = (int)$_GET['id']; }
if(isset($_POST['id'])){ $id = (int)$_POST['id']; }

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// no such user, or it's the admin (admin can't be removed)
if(!$row || strtolower($row['username']) == "admin"){
    header("Location: users.php");
    exit();
}

// delete only when "Yes" was clicked
if(isset($_POST['yes'])){
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    // deleted your own account? log out na
    if($id == $_SESSION['user_id']){
        header("Location: logout.php");
        exit();
    }

    header("Location: users.php");
    exit();
}

include "header.php";
?>

<div class="panel form-panel confirm">
    <h2>Are you sure?</h2>
    <p>You are about to delete <b><?php echo clean($row['name']); ?></b>. This cannot be undone.</p>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <button type="submit" name="yes" class="btn delete">Yes, delete</button>
        <a href="users.php" class="cancel">Cancel</a>
    </form>
</div>

<?php include "footer.php"; ?>
