<?php require 'helper.php' ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title><?= $pengaturan['appname']; ?></title>
    <meta content="<?= $pengaturan['description']; ?>" name="description">
    <meta content="<?= $pengaturan['keyword']; ?>" name="keywords">
    <meta content="<?= $pengaturan['author']; ?>" name="keywords">

    <!-- Favicons -->
    <link href="<?= $base_url; ?>assets/upload/pengaturan/<?= $pengaturan['logo']; ?>" rel="icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="<?= $base_url; ?>eterna/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $base_url; ?>eterna/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $base_url; ?>eterna/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="<?= $base_url; ?>eterna/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link href="<?= $base_url; ?>eterna/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.4/css/boxicons.min.css" integrity="sha512-cn16Qw8mzTBKpu08X0fwhTSv02kK/FojjNLz0bwp2xJ4H+yalwzXKFw/5cLzuBZCxGWIA+95X4skzvo8STNtSg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Main CSS File -->
    <link href="<?= $base_url; ?>eterna/assets/css/main.css" rel="stylesheet">

    <!-- =======================================================
  * Template Name: Eterna
  * Template URL: https://bootstrapmade.com/eterna-free-multipurpose-bootstrap-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

    <header id="header" class="header sticky-top">

        <div class="topbar d-flex align-items-center dark-background">
            <div class="container d-flex justify-content-center justify-content-md-between">
                <div class="contact-info d-flex align-items-center">
                    <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:contact@example.com">contact@example.com</a></i>
                    <i class="bi bi-phone d-flex align-items-center ms-4"><span>+1 5589 55488 55</span></i>
                </div>
                <div class="social-links d-none d-md-flex align-items-center">
                    <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div><!-- End Top Bar -->

        <div class="branding">

            <div class="container position-relative d-flex align-items-center justify-content-between">
                <a href="index.html" class="logo d-flex align-items-center">
                    <!-- Uncomment the line below if you also wish to use an image logo -->
                    <img src="<?= $base_url; ?>assets/upload/pengaturan/<?= $pengaturan['logo']; ?>" alt="">
                    <h1 class=" sitename"><?= $pengaturan['appname']; ?><br></h1>
                </a>

                <nav id="navmenu" class="navmenu">
                    <ul>
                        <?php $halaman_aktif = basename($_SERVER['PHP_SELF']); ?>
                        <li><a href="<?= $base_url; ?>" class="<?= ($halaman_aktif == 'index.php') ? 'active' : '' ?>">Beranda</a></li>
                        <li><a href="<?= $base_url; ?>sejarah.php" class="<?= ($halaman_aktif == 'sejarah.php') ? 'active' : '' ?>">Sejarah</a></li>
                        <li><a href="<?= $base_url; ?>visimisi.php" class="<?= ($halaman_aktif == 'visimisi.php') ? 'active' : '' ?>">Visi Misi</a></li>
                        <li><a href="<?= $base_url; ?>struktur.php" class="<?= ($halaman_aktif == 'struktur.php') ? 'active' : '' ?>">Struktur</a></li>
                        <li><a href="<?= $base_url; ?>berita.php" class="<?= ($halaman_aktif == 'berita.php') ? 'active' : '' ?>">Berita</a></li>
                        <li><a href="<?= $base_url; ?>daftar.php" class="<?= ($halaman_aktif == 'daftar.php') ? 'active' : '' ?>">Daftar</a></li>
                        <li><a href="<?= $base_url; ?>cek.php" class="<?= ($halaman_aktif == 'cek.php') ? 'active' : '' ?>">Cek</a></li>
                        <?php if (isset($_SESSION['id_user'])) : ?>
                            <li><a href="<?= $base_url; ?>admin/dashboard">Dashboard</a></li>
                        <?php endif ?>
                    </ul>
                    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                </nav>

            </div>

        </div>

    </header>