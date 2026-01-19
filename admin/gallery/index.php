<?php 
$page = 'Gallery'
?>
<?php 
  // Memanggil Header dan Sidebar
  include('../layout/header.php'); 
  include('../layout/navbar.php'); 
  include('../layout/sidebar.php'); 
?>
<?php
require '../../config/database.php';

$q = mysqli_query($conn,"
    SELECT galleries.*, posts.title
    FROM galleries
    JOIN posts ON galleries.post_id = posts.id
    ORDER BY galleries.created_at DESC
");
?>

<div class="card">
    <div class="p-2 d-flex justify-content-between border">
        <h4 class="h5">Galeri Wisata</h4>
        <a href="create.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i>Tambah Gambar</a>
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered" id="example1">
            <thead>
                <tr class="text-center">
                    <th>NO</th>
                    <th>Konten</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <?php $no=1; while($row=mysqli_fetch_assoc($q)): ?>
            <tbody>
                <tr class="text-center">
                    <td><?= $no++; ?></td>
                    <td><?= $row['title']; ?></td>
                    <td>
                        <img src="../../uploads/<?= $row['image'] ?>" width="80">
                    </td>
                    <td>
                        <a href="delete.php?id=<?= $row['id'] ?>"
                        onclick="return confirm('Hapus?')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i>Hapus</a>
                    </td>
                </tr>
            </tbody>
            <?php endwhile ?>
        </table>
    </div>
</div>
 
<?php
include('../layout/footer.php');
?>