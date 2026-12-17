<?php
include "auth.php";
include "db.php";

$result = mysqli_query($conn, "SELECT * FROM users ORDER BY name");

include "header.php";
?>

<div class="panel">
  <div class="panel-top">
      <h2>User Accounts</h2>
      <a href="add_user.php" class="btn"><?php echo icon("plus"); ?> Add User</a>
  </div>

  <table>
    <tr>
        <th>#</th>
        <th>Full Name</th>
        <th>Username</th>
        <th>Action</th>
    </tr>

    <?php
    $no = 1;
    while($row = mysqli_fetch_assoc($result)){
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo clean($row['name']); ?></td>
        <td><?php echo clean($row['username']); ?></td>
        <td class="actions">
            <?php if(isAdmin($conn) || strtolower($row['username']) != "admin"){ ?>
                <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn small"><?php echo icon("edit"); ?> Edit</a>
            <?php } ?>

            <?php if($row['id'] == $_SESSION['user_id']){ ?>
                <span class="badge green">You</span>
            <?php } else if(isAdmin($conn)) { ?>
                <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="btn small delete"><?php echo icon("trash"); ?> Delete</a>
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
  </table>
</div>

<?php include "footer.php"; ?>
