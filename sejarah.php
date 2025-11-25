<?php require 'header.php' ?>

<main class="main">
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="container py-3 text-center">
            <h1>Sejarah UNITAMA</h1>
        </div>
    </div><!-- End Page Title -->

    <?php $profil = getRow("SELECT * FROM profil WHERE id_profil = 1"); ?>
    <div class="container py-5">
        <div class="card shadow p-3">
            <?= $profil['sejarah']; ?> 
        </div>
    </div>
</main>

<?php require 'footer.php' ?>