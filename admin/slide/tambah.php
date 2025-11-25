<?php require '../template/header.php' ?>

<?php
if (isset($_POST['submit'])) {

  //cek deskripsi tidak boleh sama
  $deskripsi = $_POST['deskripsi'];

  $image = upload('image', ['jpg', 'jpeg', 'png', 'webp'], 5024, '../../assets/upload/slide/');
  if (!$image) {
    redirectUrl('admin/slide/tambah.php');
    exit();
  }

  $judul = $_POST['judul'];
  $link = $_POST['link'];
  $tombol = $_POST['tombol'];
  $urutan = $_POST['urutan'];

  $query = "INSERT INTO slide VALUES(null, '$judul', '$deskripsi', '$tombol', '$link', '$image', '$urutan')";
  mysqli_query($koneksi, $query);

  if (mysqli_affected_rows($koneksi) > 0) {
    $_SESSION['berhasil'] = 'Data Berhasil Ditambahkan';
    redirectUrl('admin/slide');
  } else {
    $_SESSION['gagal'] = 'Data Gagal Ditambahkan';
    redirectUrl('admin/slide/tambah.php');
  }
}

?>

<div class="shadow p-3">
  <h5>Tambah Slide</h5>
</div>

<div class="shadow p-3">

  <form action="" method="post" id="form" enctype="multipart/form-data">

    <div class="row g-3">
      <div class="col-md-4 text-center">
        <div class="mb-3">
          <label for="formFile" class="form-label">Upload Image<span class="text-danger">*</span></label>
          <input class="form-control" type="file" id="upload" name="image">
        </div>
        <img src="<?= $base_url; ?>assets/img/noimage-landscape.png" alt="" class="rounded w-100" id="preview">
      </div>
      <div class="col-md-8">
        <div class="mb-3">
          <label for="judul" class="form-label">Judul<span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="judul" name="judul" required>
        </div>

        <div class="mb-3">
          <label for="deskripsi" class="form-label">Deskripsi<span class="text-danger">*</span></label>
          <textarea class="form-control" id="deskripsi" name="deskripsi" required rows="2"></textarea>
        </div>

        <div class="mb-3">
          <label for="tombol" class="form-label">Tombol<span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="tombol" name="tombol" required>
        </div>

        <div class="mb-3">
          <label for="Link" class="form-label">Link<span class="text-danger">*</span></label>
          <input type="url" class="form-control" id="Link" name="link" required>
        </div>

        <div class="mb-3">
          <label for="Urutan" class="form-label">Urutan</label><span class="text-danger">*</span></label>
          <input type="number" class="form-control" id="urutan" name="urutan" required>
        </div>

      </div>
    </div>

    <a class="btn btn-warning me-2" href="<?= $base_url; ?>admin/slide" role="button">Back</a>
    <button name="submit" type="submit" class="btn btn-primary">Submit</button>
  </form>

</div>


<?php require '../template/footer.php' ?>