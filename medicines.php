<?php
include "auth.php";
include "db.php";

// get what the user typed / picked
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$form   = isset($_GET['form']) ? $_GET['form'] : "";
$sort   = isset($_GET['sort']) ? $_GET['sort'] : "az";
$only   = isset($_GET['status']) ? $_GET['status'] : "";   // from the dashboard links

// only ASC or DESC can go in the query
$order = ($sort == "za") ? "DESC" : "ASC";

$like = "%" . $search . "%";

if($form == ""){
    $stmt = mysqli_prepare($conn, "SELECT * FROM medicines WHERE medicine_name LIKE ? ORDER BY medicine_name $order");
    mysqli_stmt_bind_param($stmt, "s", $like);
}else{
    $stmt = mysqli_prepare($conn, "SELECT * FROM medicines WHERE medicine_name LIKE ? AND form = ? ORDER BY medicine_name $order");
    mysqli_stmt_bind_param($stmt, "ss", $like, $form);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

include "header.php";
?>

<div class="panel">

  <div class="panel-top">
      <h2>Medicine Inventory</h2>
      <a href="add_medicine.php" class="btn"><?php echo icon("plus"); ?> Add Medicine</a>
  </div>

  <?php if($only != ""){ ?>
      <p class="sub-text">Showing: <b><?php echo clean($only); ?></b> &nbsp; <a href="medicines.php">Show all</a></p>
  <?php } ?>

  <form method="GET" class="filters">
      <input type="hidden" name="status" value="<?php echo clean($only); ?>">
      <input type="text" name="search" placeholder="Search medicine..." value="<?php echo clean($search); ?>">

      <select name="form">
          <option value="">All forms</option>
          <?php
          $forms = array("Tablet","Capsule","Syrup","Injection","Ointment","Drops");
          foreach($forms as $f){
              $selected = ($form == $f) ? "selected" : "";
              echo "<option $selected>$f</option>";
          }
          ?>
      </select>

      <select name="sort">
          <option value="az">Name: A to Z</option>
          <option value="za" <?php if($sort == "za"){ echo "selected"; } ?>>Name: Z to A</option>
      </select>

      <button type="submit" class="btn">Search</button>
      <a href="medicines.php" class="cancel">Reset</a>
  </form>

  <table>
    <thead>
    <tr>
        <th>Medicine Name</th>
        <th>Form</th>
        <th>Quantity</th>
        <th>Expiry Date</th>
        <th>Price</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    </thead>

    <tbody>
    <?php
    $count = 0;
    while($row = mysqli_fetch_assoc($result)){
        $status = getStatus($row['quantity'], $row['expiry_date']);

        // show only the status picked on the dashboard
        $keep = true;
        if($only == "expired"){ $keep = isset($status['expired']); }
        else if($only == "soon"){ $keep = isset($status['soon']); }
        else if($only == "out"){ $keep = ($row['quantity'] == 0); }
        else if($only == "low"){ $keep = ($row['quantity'] > 0 && isset($status['low'])); }
        else if($only == "good"){ $keep = (count($status) == 0); }

        if(!$keep){ continue; }

        $count++;

        // row color, expired muna bago yung iba
        $rowClass = "";
        if(isset($status['expired'])){
            $rowClass = "row-expired";
        } else if(isset($status['soon'])){
            $rowClass = "row-soon";
        } else if(isset($status['low'])){
            $rowClass = "row-low";
        }
    ?>
    <tr class="item <?php echo $rowClass; ?>">
        <td><b><?php echo clean($row['medicine_name']); ?></b></td>
        <td><?php echo clean($row['form']); ?></td>
        <td><?php echo $row['quantity']; ?></td>
        <td><?php echo date("M d, Y", strtotime($row['expiry_date'])); ?></td>
        <td>&#8369;<?php echo number_format($row['price'], 2); ?></td>
        <td>
            <?php
            if(count($status) == 0){
                echo "<span class='badge green'>Good</span>";
            }
            foreach($status as $type => $text){
                echo "<span class='badge $type'>$text</span> ";
            }
            ?>
        </td>
        <td class="actions">
            <a href="edit_medicine.php?id=<?php echo $row['id']; ?>" class="btn small"><?php echo icon("edit"); ?> Edit</a>

            <?php if(isAdmin($conn)){ ?>
                <a href="delete_medicine.php?id=<?php echo $row['id']; ?>" class="btn small delete"><?php echo icon("trash"); ?> Delete</a>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
    </tbody>
  </table>

  <?php if($count == 0){ echo "<p class='empty'>No medicines found.</p>"; } ?>
</div>


<?php include "footer.php"; ?>
