<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wisata Guci - CMS Kearifan Lokal</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success sticky-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-tree-fill me-2"></i>Wisata Guci CMS
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            <i class="bi bi-house-door me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="artikel.php">
                            <i class="bi bi-newspaper me-1"></i>Artikel
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tentang.php">
                            <i class="bi bi-info-circle me-1"></i>Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kontak.php">
                            <i class="bi bi-envelope me-1"></i>Kontak
                        </a>
                    </li>
                </ul>
                <div class="d-flex">
                    <button class="btn btn-outline-light me-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </button>
                    <button class="btn btn-warning">
                        <i class="bi bi-plus-circle me-1"></i>Post Baru
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="bg-dark text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">Kearifan Lokal Wisata Guci</h1>
                    <p class="lead mb-4">Website CMS untuk mengenalkan keindahan dan budaya lokal destinasi wisata Guci.
                        Temukan informasi tentang pemandian air panas, curug, spot foto menarik, dan villa penginapan.
                    </p>
                    <a href="#posts" class="btn btn-success btn-lg me-2">
                        <i class="bi bi-eye me-1"></i>Jelajahi Konten
                    </a>
                    <a href="#" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-pencil-square me-1"></i>Buat Artikel
                    </a>
                </div>
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="card bg-secondary bg-opacity-25 border-light">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-info-circle me-2"></i>Fitur CMS</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Kelola postingan
                                    artikel</li>
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Kategori
                                    terorganisir</li>
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Upload gambar</li>
                                <li><i class="bi bi-check-circle text-success me-2"></i>Statistik pengunjung</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container my-5">
        <!-- Categories Section -->
        <section class="mb-5">
            <h2 class="text-center mb-4 border-bottom pb-3">Kategori Wisata Guci</h2>
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="card h-100 border-success border-2 shadow-sm hover-shadow">
                        <div class="card-body text-center">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex p-4 mb-3">
                                <i class="bi bi-thermometer-sun text-success fs-1"></i>
                            </div>
                            <h5 class="card-title">Pemandian Air Panas</h5>
                            <p class="card-text text-muted">Wisata pemandian air panas alami dengan kandungan belerang.
                            </p>
                            <span class="badge bg-success">12 Posts</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card h-100 border-primary border-2 shadow-sm">
                        <div class="card-body text-center">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex p-4 mb-3">
                                <i class="bi bi-water text-primary fs-1"></i>
                            </div>
                            <h5 class="card-title">Curug</h5>
                            <p class="card-text text-muted">Air terjun dan sungai alami dengan panorama menakjubkan.</p>
                            <span class="badge bg-primary">8 Posts</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card h-100 border-danger border-2 shadow-sm">
                        <div class="card-body text-center">
                            <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex p-4 mb-3">
                                <i class="bi bi-camera text-danger fs-1"></i>
                            </div>
                            <h5 class="card-title">Spot Foto</h5>
                            <p class="card-text text-muted">Lokasi foto instagramable dengan pemandangan terbaik.</p>
                            <span class="badge bg-danger">15 Posts</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card h-100 border-warning border-2 shadow-sm">
                        <div class="card-body text-center">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-4 mb-3">
                                <i class="bi bi-building text-warning fs-1"></i>
                            </div>
                            <h5 class="card-title">Villa</h5>
                            <p class="card-text text-muted">Penginapan dan akomodasi nyaman dengan fasilitas lengkap.
                            </p>
                            <span class="badge bg-warning">10 Posts</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Posts Section -->
        <section id="posts" class="mb-5">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="mb-4 border-bottom pb-2">Artikel Terbaru</h2>

                    <!-- Post 1 -->
                    <div class="card mb-4 shadow-sm">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="https://images.unsplash.com/photo-1598136490929-292f89093a76?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                    class="img-fluid rounded-start h-100" alt="Pemandian Air Panas">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <span class="badge bg-success mb-2">Pemandian Air Panas</span>
                                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>15 Apr
                                            2023</small>
                                    </div>
                                    <h5 class="card-title">Kehangatan Alami Pemandian Air Panas Guci</h5>
                                    <p class="card-text">Pemandian air panas alami dengan kandungan belerang yang baik
                                        untuk kesehatan kulit dan persendian. Suhu air berkisar antara 40-50°C.</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="#" class="btn btn-outline-success btn-sm">Baca Selengkapnya</a>
                                        <small class="text-muted"><i class="bi bi-eye me-1"></i>245 views</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Post 2 -->
                    <div class="card mb-4 shadow-sm">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                    class="img-fluid rounded-start h-100" alt="Curug Guci">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <span class="badge bg-primary mb-2">Curug</span>
                                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>10 Apr
                                            2023</small>
                                    </div>
                                    <h5 class="card-title">Curug Putri: Air Terjun Eksotis di Kawasan Guci</h5>
                                    <p class="card-text">Air terjun setinggi 30 meter dengan panorama alam yang
                                        menakjubkan dan udara sejuk khas pegunungan. Lokasi ideal untuk relaksasi.</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="#" class="btn btn-outline-primary btn-sm">Baca Selengkapnya</a>
                                        <small class="text-muted"><i class="bi bi-eye me-1"></i>189 views</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Post 3 -->
                    <div class="card mb-4 shadow-sm">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="https://images.unsplash.com/photo-1519996529931-28324d5a630e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                    class="img-fluid rounded-start h-100" alt="Spot Foto Guci">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <span class="badge bg-danger mb-2">Spot Foto</span>
                                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>5 Apr 2023</small>
                                    </div>
                                    <h5 class="card-title">Gardu Pandang Guci: Spot Foto Sunset Terbaik</h5>
                                    <p class="card-text">Tempat terbaik untuk menikmati matahari terbenam dengan latar
                                        belakang perbukitan dan pemandian air panas. Instagramable!</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="#" class="btn btn-outline-danger btn-sm">Baca Selengkapnya</a>
                                        <small class="text-muted"><i class="bi bi-eye me-1"></i>312 views</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Post 4 -->
                    <div class="card mb-4 shadow-sm">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                    class="img-fluid rounded-start h-100" alt="Villa Guci">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <span class="badge bg-warning mb-2">Villa</span>
                                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>1 Apr 2023</small>
                                    </div>
                                    <h5 class="card-title">Villa Asri: Penginapan Nyaman dengan View Gunung</h5>
                                    <p class="card-text">Penginapan bernuansa tradisional Jawa dengan fasilitas modern
                                        dan pemandangan langsung ke area wisata. Cocok untuk keluarga.</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="#" class="btn btn-outline-warning btn-sm">Baca Selengkapnya</a>
                                        <small class="text-muted"><i class="bi bi-eye me-1"></i>156 views</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1">Previous</a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#">Next</a>
                            </li>
                        </ul>
                    </nav>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4 mt-5 mt-lg-0">
                    <!-- About Card -->
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Tentang Wisata Guci</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Wisata Guci adalah destinasi alam di lereng Gunung Slamet, Tegal, Jawa
                                Tengah. Dikenal dengan pemandian air panas alami, udara sejuk, dan panorama pegunungan
                                yang memukau.</p>
                            <p class="card-text">Kawasan ini menawarkan beragam atraksi wisata yang dikelola dengan
                                prinsip kearifan lokal.</p>
                            <a href="#" class="btn btn-success w-100">Selengkapnya</a>
                        </div>
                    </div>

                    <!-- Categories Card -->
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-tags me-2"></i>Kategori Post</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <a href="#"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-thermometer-sun text-success me-2"></i>Pemandian Air
                                        Panas</span>
                                    <span class="badge bg-success rounded-pill">12</span>
                                </a>
                                <a href="#"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-water text-primary me-2"></i>Curug</span>
                                    <span class="badge bg-primary rounded-pill">8</span>
                                </a>
                                <a href="#"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-camera text-danger me-2"></i>Spot Foto</span>
                                    <span class="badge bg-danger rounded-pill">15</span>
                                </a>
                                <a href="#"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-building text-warning me-2"></i>Villa</span>
                                    <span class="badge bg-warning rounded-pill">10</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Posts Card -->
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Postingan Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Keunikan Budaya Lokal Masyarakat Guci</h6>
                                        <small>3 days ago</small>
                                    </div>
                                    <small class="text-muted">Tradisi dan kearifan lokal yang masih terjaga</small>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Tips Berfoto di Spot Instagramable Guci</h6>
                                        <small>1 week ago</small>
                                    </div>
                                    <small class="text-muted">Panduan foto terbaik di lokasi wisata</small>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">Kuliner Khas Guci yang Wajib Dicoba</h6>
                                        <small>2 weeks ago</small>
                                    </div>
                                    <small class="text-muted">Makanan dan minuman tradisional khas daerah</small>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- CMS Actions Card -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0"><i class="bi bi-gear me-2"></i>CMS Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button class="btn btn-success">
                                    <i class="bi bi-plus-circle me-2"></i>Buat Post Baru
                                </button>
                                <button class="btn btn-outline-primary">
                                    <i class="bi bi-folder me-2"></i>Kelola Kategori
                                </button>
                                <button class="btn btn-outline-secondary">
                                    <i class="bi bi-people me-2"></i>Kelola User
                                </button>
                                <button class="btn btn-outline-info">
                                    <i class="bi bi-bar-chart me-2"></i>Statistik
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold"><i class="bi bi-tree-fill me-2"></i>Wisata Guci CMS</h5>
                    <p class="text-light">Sistem manajemen konten untuk mengenalkan kearifan lokal dan destinasi wisata
                        Guci kepada masyarakat luas.</p>
                    <div>
                        <a href="#" class="text-white me-3"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-youtube fs-5"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold">Kategori</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none"><i
                                    class="bi bi-chevron-right me-1"></i>Pemandian Air Panas</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none"><i
                                    class="bi bi-chevron-right me-1"></i>Curug dan Air Terjun</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none"><i
                                    class="bi bi-chevron-right me-1"></i>Spot Foto Menarik</a></li>
                        <li><a href="#" class="text-light text-decoration-none"><i
                                    class="bi bi-chevron-right me-1"></i>Villa dan Penginapan</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold">Kontak</h5>
                    <p class="mb-2"><i class="bi bi-geo-alt me-2"></i>Guci, Tegal, Jawa Tengah</p>
                    <p class="mb-2"><i class="bi bi-telephone me-2"></i>(0283) 123456</p>
                    <p><i class="bi bi-envelope me-2"></i>info@wisataguci-cms.com</p>
                </div>
            </div>
            <hr class="bg-light my-4">
            <div class="text-center">
                <p class="mb-0">&copy; 2023 Wisata Guci CMS. Hak Cipta Dilindungi.</p>
                <small class="text-muted">Dibangun dengan Bootstrap 5</small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Simple JavaScript untuk interaksi -->
    <script>
    // Tambahkan kelas hover-shadow saat kursor di atas card kategori
    document.querySelectorAll('.hover-shadow').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.classList.add('shadow');
        });
        card.addEventListener('mouseleave', function() {
            this.classList.remove('shadow');
        });
    });

    // Alert untuk tombol CMS Actions
    document.querySelectorAll('.btn').forEach(button => {
        if (button.textContent.includes('Buat Post Baru') ||
            button.textContent.includes('Kelola Kategori') ||
            button.textContent.includes('Kelola User') ||
            button.textContent.includes('Statistik')) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                alert('Fitur CMS: ' + this.textContent.trim() + '\n(Ini hanya tampilan demo)');
            });
        }
    });
    </script>
</body>

</html>