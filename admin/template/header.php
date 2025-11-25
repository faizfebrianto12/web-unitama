<?php require '../../helper.php'; ?>

<?php cekLogin() ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title id="title-page"><?= $pengaturan['appname']; ?></title>
  <meta content="<?= $pengaturan['description']; ?>" name="description">
  <meta content="<?= $pengaturan['keyword']; ?>" name="keywords">
  <meta content="<?= $pengaturan['author']; ?>" name="keywords">

  <!-- Favicons -->
  <link href="<?= $base_url; ?>assets/upload/pengaturan/<?= $pengaturan['logo']; ?>" rel="icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= $base_url; ?>assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= $base_url; ?>assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= $base_url; ?>assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="<?= $base_url; ?>assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="<?= $base_url; ?>assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="<?= $base_url; ?>assets/vendor/remixicon/remixicon.css" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.0/css/dataTables.bootstrap5.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.3/css/buttons.dataTables.css">

  <!-- Template Main CSS File -->
  <link href="<?= $base_url; ?>assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <div id="pesan-berhasil" data-pesan="<?= isset($_SESSION['berhasil']) ? $_SESSION['berhasil'] : ''; ?>"></div>
  <div id="pesan-gagal" data-pesan="<?= isset($_SESSION['gagal']) ? $_SESSION['gagal'] : ''; ?>"></div>

  <?php unset($_SESSION['berhasil']) ?>
  <?php unset($_SESSION['gagal']) ?>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="index.html" class="logo d-flex align-items-center">
        <img src="<?= $base_url; ?>assets/upload/pengaturan/<?= $pengaturan['logo']; ?>" alt="">
        <span class="d-none d-lg-block"><?= $pengaturan['appname']; ?></span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <?php $notif = count(get("SELECT * FROM pendaftaran WHERE status = 'proses'")); ?>

        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-bell"></i>
            <span class="badge bg-primary badge-number"><?= $notif; ?></span>
          </a><!-- End Notification Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
            <li class="dropdown-header">
              Terdapat <?= $notif; ?> pendaftaran belum di proses
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="dropdown-footer">
              <a href="<?= $base_url; ?>admin/pendaftaran">Show all notifications</a>
            </li>

          </ul><!-- End Notification Dropdown Items -->

        </li><!-- End Notification Nav -->


        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">

            <?php if ($account['foto']): ?>
              <img src="<?= $base_url; ?>assets/upload/user/<?= $account['foto']; ?>" alt="" class="rounded-circle">
            <?php else : ?>
              <img src="<?= $base_url; ?>assets/img/noprofil.png" alt="" class="rounded-circle">
            <?php endif ?>

            <span class="d-none d-md-block dropdown-toggle ps-2"><?= $account['nama']; ?></span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6><?= $account['nama']; ?></h6>
              <span><?= getRole($account['role']); ?></span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="<?= $base_url; ?>admin/dashboard/profil.php"">
                <i class=" bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="<?= $base_url; ?>admin/dashboard/ubah.php">
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="<?= $base_url; ?>">
                <i class="bx bx-home"></i>
                <span>Home</span>
              </a>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="#" data-bs-toggle="modal" data-bs-target="#LogoutModal">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link collapsed" href="<?= $base_url; ?>admin/dashboard">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <?php if ($account['role'] == 1) : ?>
        <li class="nav-item">
          <a class="nav-link collapsed" href="<?= $base_url; ?>admin/user">
            <i class='bx bxs-user'></i>
            <span>User</span>
          </a>
        </li>
      <?php endif ?>

      <li class="nav-item">
        <a class="nav-link collapsed" href="<?= $base_url; ?>admin/pengaturan">
          <i class='bx bx-cog'></i>
          <span>Pengaturan</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="<?= $base_url; ?>admin/slide">
          <i class='bx bx-images'></i>
          <span>Slide</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="<?= $base_url; ?>admin/prodi">
          <i class='bx bxs-building'></i>
          <span>Prodi</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="<?= $base_url; ?>admin/sambutan">
          <i class='bx bxs-message-dots'></i>
          <span>Sambutan</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="<?= $base_url; ?>admin/fasilitas">
          <i class='bx bxs-building-house'></i>
          <span>Fasilitas</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="<?= $base_url; ?>admin/profil">
          <i class='bx bxs-user-circle'></i>
          <span>Profil</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="<?= $base_url; ?>admin/berita">
          <i class='bx bxs-news'></i>
          <span>Berita</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="<?= $base_url; ?>admin/pendaftaran">
          <i class='bx bx-list-ul'></i>
          <span>Pendaftaran</span>
        </a>
      </li>

    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">