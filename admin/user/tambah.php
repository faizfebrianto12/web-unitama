<?php require '../template/header.php' ?>

<?php
cekSuperadmin();
if (isset($_POST['submit'])) {

  //cek username tidak boleh sama
  $username = $_POST['username'];
  $cekUser = getRow("SELECT * FROM user WHERE username = '$username'");

  if ($cekUser) {
    $_SESSION['gagal'] = 'Data Gagal Ditambahkan, Username Sudah Digunakan';
    redirectUrl('admin/user/tambah.php');
    die();
  }

  if ($_FILES['foto']['error'] == 4) {
    $foto = null;
  } else {
    $foto = upload('foto', ['jpg', 'jpeg', 'png', 'webp'], 1024, '../../assets/upload/user/');
    if (!$foto) {
      redirectUrl('admin/user/tambah.php');
      exit();
    }
  }

  $username = $_POST['username'];
  $nama = $_POST['nama'];
  $role = $_POST['role'];
  $password = $_POST['password'];
  $password = password_hash($password, PASSWORD_DEFAULT);

  $query = "INSERT INTO user VALUES(null, '$username', '$password', '$nama', $role, '$foto')";
  mysqli_query($koneksi, $query);

  if (mysqli_affected_rows($koneksi) > 0) {
    $_SESSION['berhasil'] = 'Data Berhasil Ditambahkan';
    redirectUrl('admin/user');
  } else {
    $_SESSION['gagal'] = 'Data Gagal Ditambahkan';
    redirectUrl('admin/user/tambah.php');
  }
}

?>

<div class="shadow p-3">
  <h5>Tambah User</h5>
</div>

<div class="shadow p-3">

  <form action="" method="post" id="form" enctype="multipart/form-data">

    <div class="row g-3">
      <div class="col-md-4 text-center">
        <div class="mb-3">
          <label for="formFile" class="form-label">Upload Foto</label>
          <input class="form-control" type="file" id="upload" name="foto">
        </div>
        <img src="<?= $base_url; ?>assets/img/noprofil.png" alt="" class="rounded w-75" id="preview">
      </div>
      <div class="col-md-8">
        <div class="mb-3">
          <label for="nama" class="form-label">Nama Lengkap<span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="nama" name="nama" required>
        </div>

        <div class="mb-3">
          <label for="username" class="form-label">Username<span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="username" name="username" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password<span class="text-danger">*</span></label>
          <input type="password" class="form-control" id="password" name="password" required minlength="8">
        </div>

        <div class="mb-3">
          <label for="passwordconfirm" class="form-label">Konfirmasi Password<span class="text-danger">*</span></label>
          <input type="password" class="form-control" id="passwordconfirm" name="passwordconfirm" required minlength="8" data-parsley-equalto="#password">
        </div>

        <div class="mb-3">
          <label for="role" class="form-label">Role<span class="text-danger">*</span></label>
          <select class="form-select" name="role" id="role" required>
            <option value="">--- Pilih Role User ---</option>
            <option value="1">Superadmin</option>
            <option value="2">Admin</option>
          </select>
        </div>
      </div>
    </div>

    <a class="btn btn-warning me-2" href="<?= $base_url; ?>admin/user" role="button">Back</a>
    <button name="submit" type="submit" class="btn btn-primary">Submit</button>
  </form>

</div>


<?php require '../template/footer.php' ?>