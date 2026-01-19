<?php 
$page = 'Kategori'
?>
<?php 
  // Memanggil Header dan Sidebar
  include('../layout/header.php'); 
  include('../layout/navbar.php'); 
  include('../layout/sidebar.php'); 
?>
<?php
require '../../config/database.php';

$data = mysqli_query($conn, "SELECT * FROM categories");
?>

<div class="card">
    <div class="p-2 d-flex justify-content-between border">
        <h4 class="h5">Data Category</h4>
        <a href="create.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i>Tambah Category</a>
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered" id="example1">
            <thead>
                <tr class="text-center">
                    <th>NO</th>
                    <th>Nama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
            <tbody>
                <tr class="text-center">
                    <td><?= $no++; ?></td>
                    <td><?= $row['name']; ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i>Edit  </a>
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