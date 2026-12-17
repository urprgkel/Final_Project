<?php
include "auth.php";
include "db.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// get the old data
$stmt = mysqli_prepare($conn, "SELECT * FROM medicines WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if(!$row){
    header("Location: medicines.php");
    exit();
}

$name     = $row['medicine_name'];
$form     = $row['form'];
$quantity = $row['quantity'];
$expiry   = $row['expiry_date'];
$price    = $row['price'];
$error = "";


if(isset($_POST['update'])){

    include "check_medicine.php";

    if($error == ""){
        $stmt = mysqli_prepare($conn, "UPDATE medicines SET medicine_name=?, form=?, quantity=?, expiry_date=?, price=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssisdi", $name, $form, $quantity, $expiry, $price, $id);
        mysqli_stmt_execute($stmt);

        header("Location: medicines.php");
        exit();
    }
}

include "header.php";
?>

<div class="panel form-panel">
    <h2>Edit Medicine</h2>

    <?php if($error){ echo "<div class='alert'>$error</div>"; } ?>

    <form method="POST">
        <?php include "medicine_fields.php"; ?>

        <button type="submit" name="update" class="btn">Update Medicine</button>
        <a href="medicines.php" class="cancel">Cancel</a>
    </form>
</div>

<?php include "footer.php"; ?>
