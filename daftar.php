<?php require 'header.php' ?>

<?php

if (isset($_POST['submit'])) {

    //cek deskripsi tidak boleh sama
    $nama = htmlspecialchars($_POST['nama']);
    $telpon = htmlspecialchars($_POST['telpon']);
    $gender = htmlspecialchars($_POST['gender']);
    $tanggal_lahir = htmlspecialchars($_POST['tanggal_lahir']);
    $id_pendidikan = htmlspecialchars($_POST['id_pendidikan']);
    $id_prodi = htmlspecialchars($_POST['id_prodi']);
    $dibuat = date("Y-m-d");

    if (!$nama || !$telpon || !$gender || !$tanggal_lahir || !$id_pendidikan || !$id_prodi) {
        $_SESSION['gagal'] = 'Pendaftaran gagal karena ada data yang kosong';
        redirectUrl('daftar.php');
    }

    $query = "INSERT INTO pendaftaran VALUES(null, '$nama', '$telpon', '$gender', '$tanggal_lahir', '$id_pendidikan', '$id_prodi', 'Proses', '$dibuat')";
    mysqli_query($koneksi, $query);

    if (mysqli_affected_rows($koneksi) > 0) {
        $_SESSION['berhasil'] = 'Pendaftaran Berhasil, staff pmb akan segera menghubungi anda';
    } else {
        $_SESSION['gagal'] = 'Pendaftaran Gagal, silahkan coba lagi';
    }
    redirectUrl('daftar.php');
}

?>

<main class="main">
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="container py-3 text-center">
            <h1>PENDAFTARAN MAHASISWA BARU</h1>
        </div>
    </div><!-- End Page Title -->

    <div class="container py-5">
        <div class="card shadow p-3">

            <?php if (isset($_SESSION['berhasil'])) : ?>
                <div class="alert alert-success" role="alert">
                    <?= $_SESSION['berhasil']; ?>
                </div>
            <?php endif ?>

            <?php if (isset($_SESSION['gagal'])) : ?>
                <div class="alert alert-danger" role="alert">
                    <?= $_SESSION['gagal']; ?>
                </div>
            <?php endif ?>

            <?php unset($_SESSION['berhasil']) ?>
            <?php unset($_SESSION['gagal']) ?>

            <form action="" method="post" class="row g-3">

                <div class="col-md-6">
                    <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama" name="nama">
                </div>

                <div class="col-md-3">
                    <label for="telpon" class="form-label">Telpon <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="telpon" name="telpon" required>
                </div>

                <div class="col-md-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                </div>

                <div class="col-md-4">
                    <label for="gender" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select class="form-select" id="gender" name="gender" required>
                        <option selected>Pilih Jenis Kelamin</option>
                        <option value="Laki-Laki">Laki Laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <?php $prodi = get('SELECT * FROM prodi ORDER BY id_prodi DESC'); ?>
                <div class="col-md-4">
                    <label for="id_prodi" class="form-label">Program Studi <span class="text-danger">*</span></label>
                    <select class="form-select" id="id_prodi" name="id_prodi" required>
                        <option selected>Pilih Program Studi</option>
                        <?php foreach ($prodi as $row) : ?>
                            <option value="<?= $row['id_prodi']; ?>"><?= $row['judul']; ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <?php $pendidikan = get('SELECT * FROM pendidikan'); ?>
                <div class="col-md-4">
                    <label for="id_pendidikan" class="form-label">Pendidikan Terakhir <span class="text-danger">*</span></label>
                    <select class="form-select" id="id_pendidikan" name="id_pendidikan" required>
                        <option selected>Pilih Pendidikan Terakhir</option>
                        <?php foreach ($pendidikan as $row) : ?>
                            <option value="<?= $row['id_pendidikan']; ?>"><?= $row['pendidikan']; ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="text-end">
                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>

        </div>
    </div>
</main>

<?php require 'footer.php' ?>