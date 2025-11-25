<?php require '../template/header.php' ?>

<?php
if (isset($_POST['submit'])) {

  //cek deskripsi tidak boleh sama
  $isi = $_POST['isi'];

  $sampul = upload('sampul', ['jpg', 'jpeg', 'png', 'webp'], 5024, '../../assets/upload/berita/');
  if (!$sampul) {
    redirectUrl('admin/berita/tambah.php');
    exit();
  }

  $judul = $_POST['judul'];
  $slug = create_slug($_POST['judul']);
  $tanggal = $_POST['tanggal'];

  $query = "INSERT INTO berita VALUES(null, '$judul', '$slug', '$tanggal', '$isi', '$sampul')";
  mysqli_query($koneksi, $query);

  if (mysqli_affected_rows($koneksi) > 0) {
    $_SESSION['berhasil'] = 'Data Berhasil Ditambahkan';
    redirectUrl('admin/berita');
  } else {
    $_SESSION['gagal'] = 'Data Gagal Ditambahkan';
    redirectUrl('admin/berita/tambah.php');
  }
}

?>

<div class="shadow p-3">
  <h5>Tambah berita</h5>
</div>

<div class="shadow p-3">

  <form action="" method="post" id="form" enctype="multipart/form-data">

    <div class="row g-3">
      <div class="col-md-4 text-center">
        <div class="mb-3">
          <label for="formFile" class="form-label">Upload sampul<span class="text-danger">*</span></label>
          <input class="form-control" type="file" id="upload" name="sampul">
        </div>
        <img src="<?= $base_url; ?>assets/img/noimage-landscape.png" alt="" class="rounded w-100" id="preview">
      </div>

      <div class="col-md-8">
        <div class="mb-3">
          <label for="judul" class="form-label">Judul<span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="judul" name="judul" required>
        </div>

        <div class="mb-3">
          <label for="tanggal" class="form-label">Tanggal<span class="text-danger">*</span></label>
          <input type="date" class="form-control" id="tanggal" name="tanggal" required>
        </div>

        <div class="mb-3">
          <label for="isi" class="form-label">Isi</label>
          <textarea class="form-control tinymce-editor" id="isi" name="isi" rows="2"></textarea>
        </div>

      </div>
    </div>

    <a class="btn btn-warning me-2" href="<?= $base_url; ?>admin/berita" role="button">Back</a>
    <button name="submit" type="submit" class="btn btn-primary">Submit</button>
  </form>

</div>


<?php require '../template/footer.php' ?>