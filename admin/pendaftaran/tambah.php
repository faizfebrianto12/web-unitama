<?php require '../template/header.php' ?>

<?php
if (isset($_POST['submit'])) {

  $nama = $_POST['nama'];
  $telpon = $_POST['telpon'];
  $gender = $_POST['gender'];
  $tanggal_lahir = $_POST['tanggal_lahir'];
  $id_pendidikan = $_POST['id_pendidikan'];
  $id_prodi = $_POST['id_prodi'];
  $dibuat = date("Y-m-d");

  $query = "INSERT INTO pendaftaran VALUES(null, '$nama', '$telpon', '$gender', '$tanggal_lahir', '$id_pendidikan', '$id_prodi', 'Proses', '$dibuat')";
  mysqli_query($koneksi, $query);

  if (mysqli_affected_rows($koneksi) > 0) {
    $_SESSION['berhasil'] = 'Data Berhasil Ditambahkan';
    redirectUrl('admin/pendaftaran');
  } else {
    $_SESSION['gagal'] = 'Data Gagal Ditambahkan';
    redirectUrl('admin/pendaftaran/tambah.php');
  }
}

?>

<div class="shadow p-3">
  <h5>Tambah Pendaftaran</h5>
</div>

<div class="shadow p-3">

  <form action="" method="post" id="form" enctype="multipart/form-data">

    <div class="row g-4">

      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="nama" name="nama">
        </div>

        <div class="col-md-6">
          <label for="telpon" class="form-label">Telpon <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="telpon" name="telpon" required>
        </div>

        <div class="col-md-6">
          <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
          <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
        </div>

        <div class="col-md-6">
          <label for="gender" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
          <select class="form-select" id="gender" name="gender" required>
            <option selected>Pilih Jenis Kelamin</option>
            <option value="Laki-Laki">Laki Laki</option>
            <option value="Perempuan">Perempuan</option>
          </select>
        </div>

        <?php $prodi = get('SELECT * FROM prodi ORDER BY id_prodi DESC'); ?>
        <div class="col-md-6">
          <label for="id_prodi" class="form-label">Program Studi <span class="text-danger">*</span></label>
          <select class="form-select" id="id_prodi" name="id_prodi" required>
            <option selected>Pilih Program Studi</option>
            <?php foreach ($prodi as $row) : ?>
              <option value="<?= $row['id_prodi']; ?>">
                <?= $row['judul']; ?>
              </option>
            <?php endforeach ?>
          </select>
        </div>

        <?php $pendidikan = get('SELECT * FROM pendidikan'); ?>
        <div class="col-md-6">
          <label for="id_pendidikan" class="form-label">Pendidikan Terakhir <span class="text-danger">*</span></label>
          <select class="form-select" id="id_pendidikan" name="id_pendidikan" required>
            <option selected>Pilih Pendidikan Terakhir</option>
            <?php foreach ($pendidikan as $row) : ?>
              <option value="<?= $row['id_pendidikan']; ?>"><?= $row['pendidikan']; ?></option>
            <?php endforeach ?>
          </select>
        </div>

      </div>

    </div>

    <a class="btn btn-warning me-2" href="<?= $base_url; ?>admin/pendaftaran" role="button">Back</a>
    <button name="submit" type="submit" class="btn btn-primary">Submit</button>
  </form>

</div>


<?php require '../template/footer.php' ?>