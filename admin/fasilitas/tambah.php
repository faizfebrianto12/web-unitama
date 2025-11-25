<?php require '../template/header.php' ?>

<?php
if (isset($_POST['submit'])) {

  //cek deskripsi tidak boleh sama
  $deskripsi = $_POST['deskripsi'];
  $judul = $_POST['judul'];
  $icon = $_POST['icon'];
  $urutan = $_POST['urutan'];

  $query = "INSERT INTO fasilitas VALUES(null, '$judul', '$deskripsi', '$icon', '$urutan')";
  mysqli_query($koneksi, $query);

  if (mysqli_affected_rows($koneksi) > 0) {
    $_SESSION['berhasil'] = 'Data Berhasil Ditambahkan';
    redirectUrl('admin/fasilitas');
  } else {
    $_SESSION['gagal'] = 'Data Gagal Ditambahkan';
    redirectUrl('admin/fasilitas/tambah.php');
  }
}

?>

<div class="shadow p-3">
  <h5>Tambah Fasilitas</h5>
</div>

<div class="shadow p-3">

  <form action="" method="post" id="form" enctype="multipart/form-data">

    <div class="row g-3">
      
      <div class="col-md-12">
        <div class="mb-3">
          <label for="judul" class="form-label">Judul<span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="judul" name="judul" required>
        </div>

        <div class="mb-3">
          <label for="deskripsi" class="form-label">Deskripsi<span class="text-danger">*</span></label>
          <textarea class="form-control" id="deskripsi" name="deskripsi" required rows="2"></textarea>
        </div>

        <div class="mb-3">
          <label for="icon" class="form-label">Icon<span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="icon" name="icon" required>
        </div>

        <div class="mb-3">
          <label for="Urutan" class="form-label">Urutan</label><span class="text-danger">*</span></label>
          <input type="number" class="form-control" id="urutan" name="urutan" required>
        </div>

      </div>
    </div>

    <a class="btn btn-warning me-2" href="<?= $base_url; ?>admin/fasilitas" role="button">Back</a>
    <button name="submit" type="submit" class="btn btn-primary">Submit</button>
  </form>

</div>


<?php require '../template/footer.php' ?>