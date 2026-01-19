<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel Wisata Guci - CMS Kearifan Lokal</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-tree-fill me-2"></i>Wisata Guci
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-house-door me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">
                            <i class="bi bi-newspaper me-1"></i>Artikel
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-info-circle me-1"></i>Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-envelope me-1"></i>Kontak
                        </a>
                    </li>
                </ul>
                <form class="d-flex">
                    <input class="form-control me-2" type="search" placeholder="Cari artikel...">
                    <button class="btn btn-outline-light" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="bg-success bg-gradient text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3">Artikel Wisata Guci</h1>
                    <p class="lead mb-4">Temukan informasi lengkap tentang keindahan alam, budaya lokal, dan berbagai
                        atraksi wisata di kawasan Guci.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#recent" class="btn btn-light btn-lg">
                            <i class="bi bi-clock-history me-1"></i>Artikel Terbaru
                        </a>
                        <a href="#popular" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-fire me-1"></i>Populer
                        </a>
                        <a href="#categories" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-grid me-1"></i>Kategori
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="card bg-dark bg-opacity-50 text-white">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-info-circle me-2"></i>Statistik Artikel</h5>
                            <div class="row text-center">
                                <div class="col-6">
                                    <h3 class="fw-bold">45</h3>
                                    <small>Total Artikel</small>
                                </div>
                                <div class="col-6">
                                    <h3 class="fw-bold">4</h3>
                                    <small>Kategori</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container my-5">
        <!-- Categories Section -->
        <section id="categories" class="mb-5">
            <h2 class="text-center mb-4">Kategori Artikel</h2>
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="card border-success h-100 text-center">
                        <div class="card-body">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex p-4 mb-3">
                                <i class="bi bi-thermometer-sun text-success fs-1"></i>
                            </div>
                            <h5 class="card-title">Pemandian Air Panas</h5>
                            <p class="card-text text-muted">12 Artikel</p>
                            <a href="#" class="btn btn-outline-success">
                                Lihat Artikel <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-primary h-100 text-center">
                        <div class="card-body">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex p-4 mb-3">
                                <i class="bi bi-water text-primary fs-1"></i>
                            </div>
                            <h5 class="card-title">Curug</h5>
                            <p class="card-text text-muted">8 Artikel</p>
                            <a href="#" class="btn btn-outline-primary">
                                Lihat Artikel <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-danger h-100 text-center">
                        <div class="card-body">
                            <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex p-4 mb-3">
                                <i class="bi bi-camera text-danger fs-1"></i>
                            </div>
                            <h5 class="card-title">Spot Foto</h5>
                            <p class="card-text text-muted">15 Artikel</p>
                            <a href="#" class="btn btn-outline-danger">
                                Lihat Artikel <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card border-warning h-100 text-center">
                        <div class="card-body">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-4 mb-3">
                                <i class="bi bi-building text-warning fs-1"></i>
                            </div>
                            <h5 class="card-title">Villa</h5>
                            <p class="card-text text-muted">10 Artikel</p>
                            <a href="#" class="btn btn-outline-warning">
                                Lihat Artikel <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Recent Articles -->
        <section id="recent" class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Artikel Terbaru</h2>
                <a href="#" class="btn btn-outline-success">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <!-- Article 1 -->
                <div class="col">
                    <div class="card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1598136490929-292f89093a76?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                class="card-img-top" alt="Pemandian Air Panas Guci"
                                style="height: 200px; object-fit: cover;">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-success">Pemandian Air Panas</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Kehangatan Alami Pemandian Air Panas Guci</h5>
                            <p class="card-text flex-grow-1">Pemandian air panas alami dengan kandungan belerang yang
                                baik untuk kesehatan kulit dan persendian.</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div class="d-flex align-items-center">
                                    <img src="https://i.pravatar.cc/40?img=1" alt="Author" class="rounded-circle me-2"
                                        style="width: 40px; height: 40px;">
                                    <div>
                                        <small class="fw-bold d-block">Admin Guci</small>
                                        <small class="text-muted">15 April 2023</small>
                                    </div>
                                </div>
                                <span class="badge bg-light text-dark">
                                    <i class="bi bi-eye me-1"></i>245
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="#" class="btn btn-success w-100">
                                <i class="bi bi-book me-1"></i> Baca Artikel
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Article 2 -->
                <div class="col">
                    <div class="card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                class="card-img-top" alt="Curug Guci" style="height: 200px; object-fit: cover;">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-primary">Curug</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Curug Putri: Air Terjun Eksotis di Kawasan Guci</h5>
                            <p class="card-text flex-grow-1">Air terjun setinggi 30 meter dengan panorama alam yang
                                menakjubkan dan udara sejuk khas pegunungan.</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div class="d-flex align-items-center">
                                    <img src="https://i.pravatar.cc/40?img=2" alt="Author" class="rounded-circle me-2"
                                        style="width: 40px; height: 40px;">
                                    <div>
                                        <small class="fw-bold d-block">Budi Santoso</small>
                                        <small class="text-muted">10 April 2023</small>
                                    </div>
                                </div>
                                <span class="badge bg-light text-dark">
                                    <i class="bi bi-eye me-1"></i>189
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="#" class="btn btn-primary w-100">
                                <i class="bi bi-book me-1"></i> Baca Artikel
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Article 3 -->
                <div class="col">
                    <div class="card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1519996529931-28324d5a630e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                class="card-img-top" alt="Spot Foto Guci" style="height: 200px; object-fit: cover;">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-danger">Spot Foto</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Gardu Pandang Guci: Spot Foto Sunset Terbaik</h5>
                            <p class="card-text flex-grow-1">Tempat terbaik untuk menikmati matahari terbenam dengan
                                latar belakang perbukitan dan pemandian air panas.</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div class="d-flex align-items-center">
                                    <img src="https://i.pravatar.cc/40?img=3" alt="Author" class="rounded-circle me-2"
                                        style="width: 40px; height: 40px;">
                                    <div>
                                        <small class="fw-bold d-block">Sari Dewi</small>
                                        <small class="text-muted">5 April 2023</small>
                                    </div>
                                </div>
                                <span class="badge bg-light text-dark">
                                    <i class="bi bi-eye me-1"></i>312
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="#" class="btn btn-danger w-100">
                                <i class="bi bi-book me-1"></i> Baca Artikel
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Article 4 -->
                <div class="col">
                    <div class="card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                class="card-img-top" alt="Villa Guci" style="height: 200px; object-fit: cover;">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-warning">Villa</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Villa Asri: Penginapan Nyaman dengan View Gunung</h5>
                            <p class="card-text flex-grow-1">Penginapan bernuansa tradisional Jawa dengan fasilitas
                                modern dan pemandangan langsung ke area wisata.</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div class="d-flex align-items-center">
                                    <img src="https://i.pravatar.cc/40?img=4" alt="Author" class="rounded-circle me-2"
                                        style="width: 40px; height: 40px;">
                                    <div>
                                        <small class="fw-bold d-block">Ahmad Fauzi</small>
                                        <small class="text-muted">1 April 2023</small>
                                    </div>
                                </div>
                                <span class="badge bg-light text-dark">
                                    <i class="bi bi-eye me-1"></i>156
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="#" class="btn btn-warning w-100">
                                <i class="bi bi-book me-1"></i> Baca Artikel
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Article 5 -->
                <div class="col">
                    <div class="card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1590077428593-a55bb07c4665?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                class="card-img-top" alt="Budaya Lokal" style="height: 200px; object-fit: cover;">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-info">Budaya Lokal</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Kearifan Lokal Masyarakat Guci dalam Melestarikan Alam</h5>
                            <p class="card-text flex-grow-1">Tradisi dan nilai-nilai lokal yang dijaga turun-temurun
                                untuk menjaga kelestarian alam Guci.</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div class="d-flex align-items-center">
                                    <img src="https://i.pravatar.cc/40?img=5" alt="Author" class="rounded-circle me-2"
                                        style="width: 40px; height: 40px;">
                                    <div>
                                        <small class="fw-bold d-block">Rina Wati</small>
                                        <small class="text-muted">28 Maret 2023</small>
                                    </div>
                                </div>
                                <span class="badge bg-light text-dark">
                                    <i class="bi bi-eye me-1"></i>278
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="#" class="btn btn-info w-100">
                                <i class="bi bi-book me-1"></i> Baca Artikel
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Article 6 -->
                <div class="col">
                    <div class="card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ca4b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                class="card-img-top" alt="Kuliner Guci" style="height: 200px; object-fit: cover;">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-secondary">Kuliner</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">Kuliner Khas Guci yang Wajib Dicoba</h5>
                            <p class="card-text flex-grow-1">Berbagai makanan dan minuman tradisional khas Guci yang
                                menggugah selera.</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div class="d-flex align-items-center">
                                    <img src="https://i.pravatar.cc/40?img=6" alt="Author" class="rounded-circle me-2"
                                        style="width: 40px; height: 40px;">
                                    <div>
                                        <small class="fw-bold d-block">Maya Sari</small>
                                        <small class="text-muted">25 Maret 2023</small>
                                    </div>
                                </div>
                                <span class="badge bg-light text-dark">
                                    <i class="bi bi-eye me-1"></i>194
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="#" class="btn btn-secondary w-100">
                                <i class="bi bi-book me-1"></i> Baca Artikel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Popular Articles -->
        <section id="popular" class="mb-5">
            <h2 class="mb-4">Artikel Terpopuler</h2>
            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-3">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                    class="img-fluid rounded-start h-100" alt="Curug Populer"
                                    style="object-fit: cover;">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <span class="badge bg-primary mb-2">Curug</span>
                                    <h5 class="card-title">Curug Putri: Keindahan yang Memukau</h5>
                                    <p class="card-text">Air terjun dengan panorama alam yang menakjubkan dan udara
                                        sejuk khas pegunungan. Lokasi favorit wisatawan.</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>10 April
                                            2023</small>
                                        <span class="badge bg-warning">
                                            <i class="bi bi-fire me-1"></i> Trending
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="https://images.unsplash.com/photo-1598136490929-292f89093a76?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                                    class="img-fluid rounded-start h-100" alt="Pemandian Populer"
                                    style="object-fit: cover;">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <span class="badge bg-success mb-2">Pemandian Air Panas</span>
                                    <h5 class="card-title">Manfaat Kesehatan Pemandian Air Panas Guci</h5>
                                    <p class="card-text">Kandungan belerang alami yang baik untuk kesehatan kulit dan
                                        persendian. Terapi alami untuk relaksasi.</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>15 April
                                            2023</small>
                                        <span class="badge bg-danger">
                                            <i class="bi bi-heart me-1"></i> Favorit
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="card mb-3">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="bi bi-tags me-2"></i>Filter Kategori</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <a href="#"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    Semua Artikel
                                    <span class="badge bg-success rounded-pill">45</span>
                                </a>
                                <a href="#"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    Pemandian Air Panas
                                    <span class="badge bg-success rounded-pill">12</span>
                                </a>
                                <a href="#"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    Curug
                                    <span class="badge bg-primary rounded-pill">8</span>
                                </a>
                                <a href="#"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    Spot Foto
                                    <span class="badge bg-danger rounded-pill">15</span>
                                </a>
                                <a href="#"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    Villa
                                    <span class="badge bg-warning rounded-pill">10</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Artikel Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <a href="#" class="list-group-item list-group-item-action">
                                    <small class="text-muted">Hari ini</small>
                                    <h6 class="mb-1">Festival Budaya Guci 2023</h6>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <small class="text-muted">Kemarin</small>
                                    <h6 class="mb-1">Tips Mendaki Gunung Slamet dari Guci</h6>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <small class="text-muted">2 hari lalu</small>
                                    <h6 class="mb-1">Penginapan Murah di Kawasan Guci</h6>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <small class="text-muted">3 hari lalu</small>
                                    <h6 class="mb-1">Transportasi Menuju Guci</h6>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pagination -->
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">4</a></li>
                <li class="page-item"><a class="page-link" href="#">5</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold"><i class="bi bi-tree-fill me-2"></i>Wisata Guci</h5>
                    <p>Website informasi tentang keindahan alam dan kearifan lokal wisata Guci, Tegal, Jawa Tengah.</p>
                    <div>
                        <a href="#" class="text-white me-3"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-youtube fs-5"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold">Kategori Artikel</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none"><i
                                    class="bi bi-chevron-right me-1"></i>Pemandian Air Panas</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none"><i
                                    class="bi bi-chevron-right me-1"></i>Curug</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none"><i
                                    class="bi bi-chevron-right me-1"></i>Spot Foto</a></li>
                        <li><a href="#" class="text-white text-decoration-none"><i
                                    class="bi bi-chevron-right me-1"></i>Villa</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold">Kontak</h5>
                    <p class="mb-2"><i class="bi bi-geo-alt me-2"></i>Guci, Tegal, Jawa Tengah</p>
                    <p class="mb-2"><i class="bi bi-telephone me-2"></i>(0283) 123456</p>
                    <p><i class="bi bi-envelope me-2"></i>info@wisataguci.com</p>
                </div>
            </div>
            <hr class="bg-light my-4">
            <div class="text-center">
                <p class="mb-0">&copy; 2023 Wisata Guci. Hak Cipta Dilindungi.</p>
                <small>Website CMS Kearifan Lokal Wisata Guci</small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>