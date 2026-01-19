 <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="<?= $base ?>/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-dark">Guci | CMS</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            <li class="nav-item">
            <a href="../dashboard/index.php" class="nav-link <?= ($page == 'Dashboard') ? 'active' : '' ?>">
              <i class="nav-icon fas fa-th"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>
            <li class="nav-item">
            <a href="../category/index.php" class="nav-link <?= ($page == 'Kategori') ? 'active' : '' ?>">
              <i class="nav-icon fa solid fa-list"></i>
              <p>
                Kategori
              </p>
            </a>
          </li>
            <li class="nav-item">
            <a href="../posts/index.php" class="nav-link <?= ($page == 'Konten Wisata') ? 'active' : '' ?>">
              <i class="nav-icon fas fa-upload"></i>
              <p>
                Konten Wisata
              </p>
            </a>
          </li>
            <li class="nav-item">
            <a href="../gallery/index.php" class="nav-link <?= ($page == 'Gallery') ? 'active' : '' ?>">
              <i class="nav-icon fas fa-camera"></i>
              <p>
                Galery
              </p>
            </a>
          </li>
            <li class="nav-item">
            <a href="../users/index.php" class="nav-link <?= ($page == 'Users') ? 'active' : '' ?>">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Users
              </p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Starter Page</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Starter Page</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">