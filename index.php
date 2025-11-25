<?php require 'header.php' ?>

<main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

        <div id="hero-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

            <?php $slide = get('SELECT * FROM slide ORDER BY urutan ASC'); ?>

            <?php $active = 'active' ?>
            <?php foreach ($slide as $row) : ?>
                <div class="carousel-item <?= $active ?>">
                    <img src="<?= $base_url; ?>/assets/upload/slide/<?= $row['image']; ?>" alt="">
                    <div class="carousel-container">
                        <h2><?= $row['judul']; ?></h2>
                        <p><?= $row['deskripsi']; ?></p>
                        <a href="<?= $row['link']; ?>" class="btn-get-started" target="_blank"><?= $row['tombol']; ?></a>
                    </div>
                </div>
                <?php $active = '' ?>
            <?php endforeach ?>

            <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
            </a>

            <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
                <span span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
            </a>

        </div>

        <div class="featured container">

            <div class="row gy-4 justify-content-center">

                <?php $delay = 100 ?>
                <?php $prodi = get('SELECT * FROM prodi ORDER BY urutan ASC'); ?>
                <?php foreach ($prodi as $row): ?>
                    <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="<?= $delay += 100; ?>">
                        <div class="featured-item position-relative">
                            <div class="icon"><i class="<?= $row['icon']; ?> icon"></i></div>
                            <h4><a href="" class="stretched-link"><?= $row['judul']; ?></a></h4>
                            <p><?= $row['deskripsi']; ?></p>
                        </div>
                    </div>
                <?php endforeach ?>

            </div>

        </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="section about">

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <?php $sambutan = getRow("SELECT * FROM sambutan WHERE id_sambutan = 1"); ?>

            <div class="row gy-4">
                <div class="col-lg-4 order-1 order-lg-2">
                    <img src="<?= $base_url; ?>assets/upload/sambutan/<?= $sambutan['foto']; ?>" class="w-100 rounded" alt="">
                </div>
                <div class="col-lg-8 order-2 order-lg-1 content">
                    <?= $sambutan['sambutan']; ?>
                    <h3><?= $sambutan['nama']; ?></h3>
                    <h4><?= $sambutan['jabatan']; ?></h4>
                </div>
            </div>

        </div>

    </section><!-- /About Section -->

    <!-- Services Section -->
    <section id="services" class="services section">

        <div class="container">

            <div class="row gy-4">
                <?php $delay = 100 ?>
                <?php $fasilitas = get('SELECT * FROM fasilitas ORDER BY urutan ASC'); ?>
                <?php foreach ($fasilitas as $row): ?>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $delay += 100; ?>">
                        <div class="service-item  position-relative">
                            <div class="icon">
                                <i class="<?= $row['icon']; ?>"></i>
                            </div>
                            <a href="#" class="stretched-link">
                                <h3><?= $row['judul']; ?></h3>
                            </a>
                            <p><?= $row['deskripsi']; ?></p>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        </div>

    </section><!-- /Services Section -->

</main>

<?php require 'footer.php' ?>