<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
     <!-- HEADER -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-mountain fa-2x" style="color:#3498db;"></i>
                </div>
                <div class="logo-text">
                    <h1>Wisata Guci</h1>
                    <p>Digitalizing Local Wisdom</p>
                </div>
            </div>
            
            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
            
            <nav id="main-nav">
                <ul>
                    <li><a href="index.php" class="active">Beranda</a></li>
                    <li><a href="pages/destinasi.php">Destinasi</a></li>
                    <li><a href="pages/budaya.php">Budaya</a></li>
                    <li><a href="pages/galeri.php">Galeri</a></li>
                    <li><a href="pages/kontak.php">Kontak</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="admin/index.php" style="color:#2ecc71;"><i class="fas fa-user-cog"></i> Admin</a></li>
                    <?php else: ?>
                        <li><a href="admin/login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
  
  <section class="hero">
    <video autoplay muted loop playsinline class="hero-video">
      <source src="assets/hero-video.mp4" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>
    <div class="hero-content">
     
    </div>
  </section>
</body>
</html>