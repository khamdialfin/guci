<?php 
  // Memanggil Header dan Sidebar
  include('../layout/header.php'); 
  include('../layout/navbar.php'); 
  include('../layout/sidebar.php'); 

  require '../../config/database.php';

  $id = $_GET['id'];
  $q  = mysqli_query($conn, "SELECT * FROM categories WHERE id='$id'");
  $data = mysqli_fetch_assoc($q);
?>
<form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">
    <input type="text" name="name" value="<?= $data['name'] ?>" required>
    <button type="submit">Update</button>
</form>
<?php include('../layout/footer.php'); ?>