<?php require 'header.php' ?>
<?php $berita = get('SELECT * FROM berita ORDER BY tanggal DESC'); ?>

<?php
$slug = $_GET['keyword'];
$berita = getRow("SELECT * FROM berita WHERE slug = '$slug'");

?>


<main class="main">
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="container py-3 text-center">
            <h1>DETAIL BERITA</h1>
        </div>
    </div><!-- End Page Title -->

    <div class="container">

        <div class="row">

            <div class="col-lg-12">

                <!-- Blog Posts Section -->
                <section id="blog-posts" class="blog-posts section">

                    <div class="container">

                        <div class="row gy-4 justify-content-center">
                            <div class="col-lg-12">
                                <article>

                                    <div class="post-img">
                                        <img src="<?= $base_url; ?>assets/upload/berita/<?= $berita['sampul']; ?>" alt="" class="rounded w-100">
                                    </div>


                                    <h2 class="title">
                                        <a href="<?= $base_url; ?>detail-berita.php?keyword=<?= $berita['slug']; ?>"><?= $berita['judul']; ?></a>
                                    </h2>

                                    <div class="meta-top">
                                        <ul>

                                            <li class="d-flex align-items-center"><i class="bi bi-clock"></i><?= tanggalIndonesia($berita['tanggal']); ?></li>
                                        </ul>
                                    </div>

                                    <div class="content">

                                        <?= substr($berita['isi'], 0, 150); ?>


                                        <div class="read-more">
                                            <a href="<?= $base_url; ?>berita.php">Kembali</a>
                                        </div>
                                    </div>

                                </article>
                            </div><!-- End post list item -->
                        </div>

                    </div>
                </section><!-- /Blog Posts Section -->


            </div>

        </div>

    </div>
    </div>


</main>

<?php require 'footer.php'; ?>