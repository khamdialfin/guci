<?php 
  // Memanggil Header dan Sidebar
  include('../layout/header.php'); 
  include('../layout/navbar.php'); 
  include('../layout/sidebar.php'); 

  require '../../config/database.php';
  $cat = mysqli_query($conn,"SELECT * FROM categories");
?>
<form method="POST" action="store.php" enctype="multipart/form-data">
    <div class="form-group">
        <select name="category_id" class="form-control" required>
             <option value="">-- Pilih Kategori --</option>
             <?php while($c=mysqli_fetch_assoc($cat)): ?>
                 <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
             <?php endwhile ?>
         </select>
    </div>
    <div class="form-group">
        <input type="text" name="title" placeholder="Judul" class="form-control" required><br><br>
    </div>
    <div class="form-group">
        <input type="text" name="location" placeholder="Lokasi" class="form-control">
    </div>
    <div class="form-group">
        <textarea name="description" placeholder="Deskripsi" class="form-control"></textarea>
    </div>
    <div class="form-group">
        <input type="file" name="image" class="form-control" required>
    </div>
    <div class="form-group">
        <select name="status" class="form-control">
            <option value="publish">Publish</option>
            <option value="draft">Draft</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
<?php include('../layout/footer.php'); ?>
