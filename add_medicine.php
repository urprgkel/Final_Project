<?php
include "auth.php";
include "db.php";

$name = $form = $quantity = $expiry = $price = "";
$error = "";

if(isset($_POST['save'])){

    include "check_medicine.php";

    if($error == ""){
        $stmt = mysqli_prepare($conn, "INSERT INTO medicines (medicine_name, form, quantity, expiry_date, price) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssisd", $name, $form, $quantity, $expiry, $price);
        mysqli_stmt_execute($stmt);

        header("Location: medicines.php");
        exit();
    }
}

include "header.php";
?>

<div class="panel form-panel">
    <h2>Add Medicine</h2>

    <?php if($error){ echo "<div class='alert'>$error</div>"; } ?>

    <form method="POST">
        <?php include "medicine_fields.php"; ?>

        <button type="submit" name="save" class="btn">Save Medicine</button>
        <a href="medicines.php" class="cancel">Cancel</a>
    </form>
</div>

<?php include "footer.php"; ?>
