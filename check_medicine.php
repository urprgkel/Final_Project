<?php
include_once "auth.php";

// get the form values then validate
$name     = trim($_POST['medicine_name']);
$form     = $_POST['form'];
$quantity = $_POST['quantity'];
$expiry   = $_POST['expiry_date'];
$price    = $_POST['price'];

$error = "";

if($name == "" || $form == "" || $quantity === "" || $expiry == "" || $price === ""){
    $error = "Please fill in all fields.";
}
else if(!ctype_digit($quantity)){
    $error = "Quantity must be a whole number (0 or higher).";
}
else if(!is_numeric($price) || $price < 0){
    $error = "Price must be 0 or higher.";
}
?>
