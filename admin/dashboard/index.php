<?php 
$page = 'Dashboard'; // Sesuai dengan pengecekan di sidebar.php

// Memanggil Layout
// Pastikan path benar: jika file ini di admin/dashboard.php, maka layout ada di layout/
include('../layout/header.php'); 
include('../layout/navbar.php'); 
include('../layout/sidebar.php'); 

require '../../config/database.php';

// Ambil data count
$totalPost     = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM posts"));
$totalCategory = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM categories"));
$totalGallery  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM galleries"));
?>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $totalPost ?></h3>
                <p>Total Konten</p>
            </div>
            <div class="icon">
                <i class="fas fa-map-marked-alt"></i>
            </div>
            <a href="../posts/index.php" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $totalCategory ?></h3>
                <p>Kategori</p>
            </div>
            <div class="icon">
                <i class="fas fa-list"></i>
            </div>
            <a href="../category/index.php" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= $totalGallery ?></h3>
                <p>Galeri</p>
            </div>
            <div class="icon">
                <i class="fas fa-images"></i>
            </div>
            <a href="../gallery/index.php" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>Admin</h3>
                <p><?= $_SESSION['user']['username']; ?></p>
            </div>
            <div class="icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <a href="#" class="small-box-footer">Profil <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>
<?php 
// Footer akan menutup tag container-fluid, content, dan content-wrapper yang dibuka di sidebar
include('../layout/footer.php'); 
?>