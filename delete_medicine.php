<?php
include "auth.php";
include "db.php";

// only admin can delete
if(!isAdmin($conn)){
    header("Location: medicines.php");
    exit();
}

// id comes from the link first, then from the Yes button
$id = 0;
if(isset($_GET['id'])){ $id = (int)$_GET['id']; }
if(isset($_POST['id'])){ $id = (int)$_POST['id']; }

// delete only when "Yes" was clicked
if(isset($_POST['yes'])){
    $stmt = mysqli_prepare($conn, "DELETE FROM medicines WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: medicines.php");
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT * FROM medicines WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if(!$row){
    header("Location: medicines.php");
    exit();
}

include "header.php";
?>

<div class="panel form-panel confirm">
    <h2>Are you sure?</h2>
    <p>You are about to delete <b><?php echo clean($row['medicine_name']); ?></b>. This cannot be undone.</p>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <button type="submit" name="yes" class="btn delete">Yes, delete</button>
        <a href="medicines.php" class="cancel">Cancel</a>
    </form>
</div>

<?php include "footer.php"; ?>
