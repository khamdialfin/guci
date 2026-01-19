<?php 
  // Memanggil Header dan Sidebar
  include('../layout/header.php'); 
  include('../layout/navbar.php'); 
  include('../layout/sidebar.php'); 

  require '../../config/database.php';
?>
<form method="POST" action="store.php">
    <input type="text" name="name" placeholder="Nama Kategori" required>
    <button type="submit">Simpan</button>
</form>
<?php include('../layout/footer.php'); ?>

