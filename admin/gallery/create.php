<?php 
  // Memanggil Header dan Sidebar
  include('../layout/header.php'); 
  include('../layout/navbar.php'); 
  include('../layout/sidebar.php'); 

  require '../../config/database.php';
  $posts = mysqli_query($conn,"SELECT id,title FROM posts");
?>
<form method="POST" action="store.php" enctype="multipart/form-data">
    <div class="form-group">
       <select name="post_id" class="form-control" required>
          <option value="">-- Pilih Konten Wisata --</option>
                <?php while($p=mysqli_fetch_assoc($posts)): ?>
                    <option value="<?= $p['id'] ?>"><?= $p['title'] ?></option>
                <?php endwhile ?>
        </select>
    </div>
    <div class="form-group">
        <input type="file" name="image" class="form-control" required><br><br>
    </div>
    <button type="submit">Upload</button>
</form>
<?php include('../layout/footer.php'); ?>

