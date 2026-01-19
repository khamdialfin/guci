<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Wisata Guci CMS</title>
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
                        <a class="nav-link" href="index.html">
                            <i class="bi bi-house-door me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="articles.html">
                            <i class="bi bi-newspaper me-1"></i>Artikel
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.html">
                            <i class="bi bi-info-circle me-1"></i>Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contact.html">
                            <i class="bi bi-envelope me-1"></i>Kontak
                        </a>
                    </li>
                </ul>
                <form class="d-flex">
                    <input class="form-control me-2" type="search" placeholder="Cari...">
                    <button class="btn btn-outline-light" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="bg-success bg-gradient text-white py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3">Hubungi Kami</h1>
                    <p class="lead mb-4">Ada pertanyaan atau membutuhkan informasi lebih lanjut? Tim kami siap membantu
                        Anda.</p>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex p-4">
                        <i class="bi bi-envelope display-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container my-5">
        <div class="row">
            <!-- Contact Form -->
            <div class="col-lg-8 mb-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-send me-2"></i>Kirim Pesan</h5>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="name"
                                        placeholder="Masukkan nama lengkap">
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" placeholder="nama@contoh.com">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Nomor Telepon</label>
                                    <input type="tel" class="form-control" id="phone" placeholder="08xx-xxxx-xxxx">
                                </div>
                                <div class="col-md-6">
                                    <label for="subject" class="form-label">Subjek</label>
                                    <select class="form-select" id="subject">
                                        <option selected disabled>Pilih subjek...</option>
                                        <option value="informasi">Informasi Umum</option>
                                        <option value="penginapan">Reservasi Penginapan</option>
                                        <option value="pemandian">Info Pemandian Air Panas</option>
                                        <option value="kelompok">Paket Wisata Kelompok</option>
                                        <option value="kerja-sama">Kerja Sama</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Pesan</label>
                                <textarea class="form-control" id="message" rows="5"
                                    placeholder="Tulis pesan Anda di sini..."></textarea>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="newsletter">
                                    <label class="form-check-label" for="newsletter">
                                        Saya ingin berlangganan newsletter Wisata Guci
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-send me-2"></i>Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-4">
                <!-- Contact Cards -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-telephone me-2"></i>Kontak Langsung</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="bi bi-telephone text-primary fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Telepon</h6>
                                <p class="mb-0 fw-bold">(0283) 123456</p>
                                <small class="text-muted">Senin - Minggu, 08:00 - 17:00</small>
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="bi bi-whatsapp text-success fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">WhatsApp</h6>
                                <p class="mb-0 fw-bold">0812 3456 7890</p>
                                <small class="text-muted">Fast response via WhatsApp</small>
                            </div>
                        </div>

                        <div class="d-flex align-items-center">
                            <div class="bg-danger bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="bi bi-envelope text-danger fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Email</h6>
                                <p class="mb-0 fw-bold">info@wisataguci.com</p>
                                <small class="text-muted">Balasan dalam 24 jam kerja</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Location Card -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Lokasi Kantor</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text"><strong>Kantor Pengelola Wisata Guci</strong></p>
                        <p class="card-text">Jl. Raya Guci No. 123<br>Desa Guci, Kecamatan Bumijawa<br>Kabupaten Tegal,
                            Jawa Tengah 52466</p>

                        <div class="text-center mt-3">
                            <a href="https://maps.google.com" target="_blank" class="btn btn-outline-info w-100">
                                <i class="bi bi-map me-1"></i>Lihat di Google Maps
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="bi bi-share me-2"></i>Media Sosial</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4 mb-3">
                                <a href="#" class="text-decoration-none">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 mb-2">
                                        <i class="bi bi-facebook text-primary fs-4"></i>
                                    </div>
                                    <small>Facebook</small>
                                </a>
                            </div>
                            <div class="col-4 mb-3">
                                <a href="#" class="text-decoration-none">
                                    <div class="bg-danger bg-opacity-10 rounded-circle p-3 mb-2">
                                        <i class="bi bi-instagram text-danger fs-4"></i>
                                    </div>
                                    <small>Instagram</small>
                                </a>
                            </div>
                            <div class="col-4 mb-3">
                                <a href="#" class="text-decoration-none">
                                    <div class="bg-info bg-opacity-10 rounded-circle p-3 mb-2">
                                        <i class="bi bi-twitter text-info fs-4"></i>
                                    </div>
                                    <small>Twitter</small>
                                </a>
                            </div>
                            <div class="col-4">
                                <a href="#" class="text-decoration-none">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-3 mb-2">
                                        <i class="bi bi-whatsapp text-success fs-4"></i>
                                    </div>
                                    <small>WhatsApp</small>
                                </a>
                            </div>
                            <div class="col-4">
                                <a href="#" class="text-decoration-none">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 mb-2">
                                        <i class="bi bi-youtube text-danger fs-4"></i>
                                    </div>
                                    <small>YouTube</small>
                                </a>
                            </div>
                            <div class="col-4">
                                <a href="#" class="text-decoration-none">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 mb-2">
                                        <i class="bi bi-tiktok text-dark fs-4"></i>
                                    </div>
                                    <small>TikTok</small>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <section class="mt-5">
            <h2 class="text-center mb-4">Pertanyaan yang Sering Diajukan</h2>
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq1">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse1">
                            <i class="bi bi-question-circle me-2 text-success"></i>
                            Bagaimana cara menuju Wisata Guci?
                        </button>
                    </h2>
                    <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Dari Kota Tegal, Anda dapat menggunakan kendaraan pribadi atau angkutan umum menuju
                            Kecamatan Bumijawa. Dari pusat kecamatan, perjalanan dilanjutkan ke Desa Guci dengan jarak
                            sekitar 15 km. Tersedia juga travel khusus dari terminal Tegal menuju Guci.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq2">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse2">
                            <i class="bi bi-question-circle me-2 text-success"></i>
                            Berapa harga tiket masuk Wisata Guci?
                        </button>
                    </h2>
                    <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Harga tiket masuk bervariasi tergantung fasilitas yang digunakan. Tiket dasar mulai dari Rp
                            15.000 untuk hari biasa dan Rp 20.000 untuk akhir pekan. Untuk pemandian air panas dan
                            fasilitas khusus, harga dapat berbeda.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq3">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse3">
                            <i class="bi bi-question-circle me-2 text-success"></i>
                            Apakah ada penginapan di sekitar Wisata Guci?
                        </button>
                    </h2>
                    <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Ya, tersedia berbagai pilihan penginapan mulai dari villa, guest house, hingga homestay
                            dengan harga yang bervariasi. Beberapa penginapan menyediakan paket lengkap termasuk tiket
                            masuk dan makan.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq4">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse4">
                            <i class="bi bi-question-circle me-2 text-success"></i>
                            Bagaimana cara reservasi penginapan?
                        </button>
                    </h2>
                    <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Reservasi dapat dilakukan melalui telepon ke nomor (0283) 123456, WhatsApp ke 0812 3456
                            7890, atau melalui form reservasi online di website kami. Disarankan melakukan reservasi
                            minimal 3 hari sebelumnya, terutama untuk akhir pekan.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq5">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse5">
                            <i class="bi bi-question-circle me-2 text-success"></i>
                            Apakah Wisata Guci ramah untuk anak-anak?
                        </button>
                    </h2>
                    <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Sangat ramah untuk anak-anak. Tersedia kolam khusus anak dengan kedalaman aman, area
                            bermain, dan fasilitas pendukung seperti kereta dorong dan ruang ganti keluarga. Namun,
                            untuk area tertentu seperti air terjun, pengawasan orang tua sangat diperlukan.
                        </div>