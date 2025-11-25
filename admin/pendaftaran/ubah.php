<?php require '../template/header.php';

$id_pendaftaran = $_GET['id'];
$pendaftaran = getRow("SELECT * FROM pendaftaran WHERE id_pendaftaran = '$id_pendaftaran'");

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $telpon = $_POST['telpon'];
    $gender = $_POST['gender'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $id_pendidikan = $_POST['id_pendidikan'];
    $id_prodi = $_POST['id_prodi'];
    $status = $_POST['status'];

    $query = "UPDATE pendaftaran SET 
        nama = '$nama',
        telpon = '$telpon',
        gender = '$gender',
        tanggal_lahir = '$tanggal_lahir',
        id_pendidikan = '$id_pendidikan',
        id_prodi = '$id_prodi',
        status = '$status'
        WHERE id_pendaftaran = $id_pendaftaran";

    mysqli_query($koneksi, $query);

    if (mysqli_affected_rows($koneksi) > 0) {
        $_SESSION['berhasil'] = 'Data Berhasil Diubah';
        redirectUrl('admin/pendaftaran');
    } else {
        $_SESSION['gagal'] = 'Data Gagal Diubah';
        redirectUrl('admin/pendaftaran/ubah.php?id=' . $id_pendaftaran);
    }
}
?>

<div class="shadow p-3">
    <h5>Ubah Pendaftaran</h5>
</div>

<div class="shadow p-3">

    <form action="" method="post" id="form" enctype="multipart/form-data">
        <div class="row g-4 mb-3">
            <div class="col-md-6">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" required value="<?= $pendaftaran['nama']; ?>">
            </div>

            <div class="col-md-6">
                <label for="telpon" class="form-label">Telpon</label>
                <input type="text" class="form-control" name="telpon" required value="<?= $pendaftaran['telpon']; ?>">
            </div>

            <div class="col-md-6">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                <input type="date" class="form-control" name="tanggal_lahir" required value="<?= $pendaftaran['tanggal_lahir']; ?>">
            </div>

            <div class="col-md-6">
                <label for="gender" class="form-label">Jenis Kelamin</label>
                <select class="form-select" name="gender" required>
                    <option value="Laki-Laki" <?= $pendaftaran['gender'] == 'Laki-Laki' ? 'selected' : '' ?>>Laki-Laki</option>
                    <option value="Perempuan" <?= $pendaftaran['gender'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>

            <?php $prodi = get('SELECT * FROM prodi ORDER BY id_prodi DESC'); ?>
            <div class="col-md-6">
                <label for="id_prodi" class="form-label">Program Studi</label>
                <select class="form-select" name="id_prodi" required>
                    <?php foreach ($prodi as $row): ?>
                        <option value="<?= $row['id_prodi']; ?>" <?= $pendaftaran['id_prodi'] == $row['id_prodi'] ? 'selected' : '' ?>>
                            <?= $row['judul']; ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <?php $pendidikan = get('SELECT * FROM pendidikan'); ?>
            <div class="col-md-6">
                <label for="id_pendidikan" class="form-label">Pendidikan Terakhir</label>
                <select class="form-select" name="id_pendidikan" required>
                    <?php foreach ($pendidikan as $row): ?>
                        <option value="<?= $row['id_pendidikan']; ?>" <?= $pendaftaran['id_pendidikan'] == $row['id_pendidikan'] ? 'selected' : '' ?>>
                            <?= $row['pendidikan']; ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-6">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" name="status" required>
                    <option value="Proses" <?= $pendaftaran['status'] == 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                    <option value="Diterima" <?= $pendaftaran['status'] == 'Diterima' ? 'selected' : '' ?>>Diterima</option>
                    <option value="Ditolak" <?= $pendaftaran['status'] == 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                </select>
            </div>
        </div>

        <a class="btn btn-warning" href="<?= $base_url; ?>admin/pendaftaran">Kembali</a>
        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>

<?php require '../template/footer.php' ?>