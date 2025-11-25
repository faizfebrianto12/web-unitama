<?php require 'header.php' ?>

<?php

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
if ($keyword) {
    $berita = get("SELECT * FROM berita WHERE judul LIKE '%$keyword%' ORDER BY tanggal DESC");
} else {
    $berita = get('SELECT * FROM berita ORDER BY tanggal DESC');
}


?>

<main class="main">
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="container py-3 text-center">
            <h1>BERITA</h1>
        </div>
    </div><!-- End Page Title -->

    <div class="container">

        <div class="widgets-container">

            <!-- Search Widget -->
            <div class="search-widget widget-item">

                <h3 class="widget-title">Search</h3>
                <form action="" method="get">
                    <input type="text" name="keyword">
                    <button type="submit"><i class="bi bi-search"></i></button>
                </form>

            </div><!--/Search Widget -->

        </div>

        <div class="row">

            <div class="col-lg-12">

                <!-- Blog Posts Section -->
                <section id="blog-posts" class="blog-posts section">

                    <div class="container">

                        <div class="row gy-4 justify-content-center">
                            <?php foreach ($berita as $row) : ?>
                                <div class="col-lg-4">
                                    <article>

                                        <div class="post-img">
                                            <img src="<?= $base_url; ?>assets/upload/berita/<?= $row['sampul']; ?>" alt="" class="rounded w-100" height="300">
                                        </div>

                                        <h2 class="title">
                                            <a href="blog-details.html"><?= $row['judul']; ?></a>
                                        </h2>

                                        <div class="meta-top">
                                            <ul>
                                                <li class="d-flex align-items-center"><i class="bi bi-clock"></i>
                                                    <?= tanggalIndonesia($row['tanggal']); ?>
                                                <li>
                                            </ul>
                                        </div>

                                        <div class="content">
                                            <?= substr($row['isi'], 0, 150); ?>

                                            <div class="read-more">
                                                <a href="<?= $base_url; ?>detail-berita.php?keyword=<?= $row['slug']; ?>">Read More</a>
                                            </div>
                                        </div>

                                    </article>
                                </div><!-- End post list item -->
                            <?php endforeach ?>

                        </div><!-- End blog posts list -->

                    </div>

                </section><!-- /Blog Posts Section -->

                <!-- Blog Pagination Section -->
                <section id="blog-pagination" class="blog-pagination section">

                    <div class="container">
                        <div class="d-flex justify-content-center">
                            <ul>
                                <li><a href="#"><i class="bi bi-chevron-left"></i></a></li>
                                <li><a href="#">1</a></li>
                                <li><a href="#" class="active">2</a></li>
                                <li><a href="#">3</a></li>
                                <li><a href="#">4</a></li>
                                <li>...</li>
                                <li><a href="#">10</a></li>
                                <li><a href="#"><i class="bi bi-chevron-right"></i></a></li>
                            </ul>
                        </div>
                    </div>

                </section><!-- /Blog Pagination Section -->

            </div>

        </div>
    </div>
</main>

<?php require 'footer.php' ?>