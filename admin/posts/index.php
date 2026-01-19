<?php 

$page = 'Konten Wisata';

  // Memanggil Header dan Sidebar
  include('../layout/header.php'); 
  include('../layout/navbar.php'); 
  include('../layout/sidebar.php'); 
?>
<?php
require '../../config/database.php';

$q = mysqli_query($conn, "SELECT posts.*, categories.name AS category
    FROM posts
    JOIN categories ON posts.category_id = categories.id
    ORDER BY posts.created_at DESC");
?>

<div class="card">
    <div class="p-2 d-flex justify-content-between border">
        <h4 class="h5">Data Konten Wisata</h4>
        <a href="create.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i>Tambah Konten</a>
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered" id="example1">
            <thead>
                <tr class="text-center">
                    <th>NO</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <?php $no=1; while($row=mysqli_fetch_assoc($q)): ?>
            <tbody>
                <tr class="text-center">
                    <td><?= $no++; ?></td>
                    <td>
                        <img src="../../uploads/<?= $row['image']; ?>" width="70">
                    </td>
                    <td><?= $row['title']; ?></td>
                    <td><?= $row['description']; ?></td>
                    <td><?= $row['category']; ?></td>
                    <td><?= $row['status']; ?></td>
                    <td justify-content-between d-flex>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <a href="delete.php?id=<?= $row['id'] ?>"
                        onclick="return confirm('Hapus?')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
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