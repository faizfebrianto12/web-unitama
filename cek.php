<?php require 'header.php' ?>

<?php

$telpon = isset($_GET['telpon']) ? $_GET['telpon'] : '';
if ($telpon) {
    $pendaftaran = getRow("SELECT * FROM pendaftaran
    JOIN prodi ON prodi.id_prodi = pendaftaran.id_prodi
    WHERE telpon = '$telpon' ORDER BY id_pendaftaran DESC");

    if (!$pendaftaran) {
        $error = 'Nomor Telpon Tidak Ditemukan, silahkan lakukan lagi pencarian';
    }
}


?>

<main class="main">
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="container py-3 text-center">
            <h1>CEK STATUS PENDAFTARAN</h1>
        </div>
    </div><!-- End Page Title -->

    <div class="container">

        <div class="widgets-container">

            <!-- Search Widget -->
            <div class="search-widget widget-item">

                <h3 class="widget-title">Search</h3>
                <form action="" method="get">
                    <input type="text" name="telpon" placeholder="Masukkan Nomor Telpon Anda">
                    <button type="submit"><i class="bi bi-search"></i></button>
                </form>

            </div><!--/Search Widget -->

        </div>

        <?php if (isset($pendaftaran)) : ?>
            <div class="card shadow p-3 mb-4">
                <table class="table">
                    <tr>
                        <td width="100">Nama</td>
                        <td width="3">:</td>
                        <td><?= $pendaftaran['nama']; ?></td>
                    </tr>
                    <tr>
                        <td>telpon</td>
                        <td>:</td>
                        <td><?= $pendaftaran['telpon']; ?></td>
                    </tr>
                    <tr>
                        <td>Prodi</td>
                        <td>:</td>
                        <td><?= $pendaftaran['judul']; ?></td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>:</td>
                        <td><?= getStatusBadge($pendaftaran['status']); ?></td>
                    </tr>
                </table>
            </div>
        <?php endif ?>

        <?php if (isset($error)) : ?>
            <div class="alert alert-danger" role="alert">
                <?= $error; ?>
            </div>
        <?php endif ?>

    </div>
</main>

<?php require 'footer.php' ?>