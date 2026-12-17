<?php include_once "auth.php"; ?>
<!-- form fields used by add and edit page -->

<label>Medicine Name</label>
<input type="text" name="medicine_name" value="<?php echo clean($name); ?>" maxlength="255" required>

<label>Form</label>
<select name="form" required>
    <option value="">-- select --</option>
    <?php
    $forms = array("Tablet","Capsule","Syrup","Injection","Ointment","Drops");
    foreach($forms as $f){
        $selected = ($form == $f) ? "selected" : "";
        echo "<option $selected>$f</option>";
    }
    ?>
</select>

<label>Quantity</label>
<input type="number" name="quantity" min="0" step="1" value="<?php echo clean($quantity); ?>" required>

<label>Expiry Date</label>
<input type="date" name="expiry_date" value="<?php echo clean($expiry); ?>" required>

<label>Price</label>
<input type="number" name="price" min="0" step="0.01" value="<?php echo clean($price); ?>" required>
