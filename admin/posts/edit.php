<?php 
  // Memanggil Header dan Sidebar
  include('../layout/header.php'); 
  include('../layout/navbar.php'); 
  include('../layout/sidebar.php'); 

  require '../../config/database.php';

  $id = $_GET['id'];
  $post = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM posts WHERE id='$id'")
  );

  $cat = mysqli_query($conn,"SELECT * FROM categories");
?>

<form method="POST" action="update.php" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $post['id'] ?>">
    <div class="form-group">
        <input type="hidden" name="old_image" value="<?= $post['image'] ?>">
    </div>
    <div class="form-group">
        <select name="category_id" class="form-control">
            <?php while($c=mysqli_fetch_assoc($cat)): ?>
                <option value="<?= $c['id'] ?>"
                <?= $c['id']==$post['category_id']?'selected':'' ?>>
                <?= $c['name'] ?>
                </option>
            <?php endwhile ?>
        </select>
    </div>
    <div class="form-group">
        <input type="text" name="title" value="<?= $post['title'] ?>" class="form-control">
    </div>
    <div class="form-group">
        <input type="text" name="location" value="<?= $post['location'] ?>" class="form-control">
    </div>
    <div class="form-group">
        <textarea name="description" class="form-control"><?= $post['description'] ?></textarea>
    </div>
    <div class="form-group">
        <input type="file" name="image" class="form-control">
    </div>
    <div class="form-group">
        <select name="status" class="form-control">
            <option value="publish" <?= $post['status']=='publish'?'selected':'' ?>>Publish</option>
            <option value="draft" <?= $post['status']=='draft'?'selected':'' ?>>Draft</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
<?php include('../layout/footer.php'); ?>