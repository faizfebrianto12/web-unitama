<?php require '../template/header.php' ?>

<?php
cekSuperadmin();
$id_user = $_GET['id'];
$user = getRow("SELECT * FROM user WHERE id_user = '$id_user'");

if (isset($_POST['submit'])) {

    //cek username tidak boleh sama
    $username = $_POST['username'];

    //cek apakah user merubah username
    if ($username != $user['username']) {
        $cekUser = getRow("SELECT * FROM user WHERE username = '$username'");

        if ($cekUser) {
            $_SESSION['gagal'] = 'Data Gagal Ditambahkan, Username Sudah Digunakan';
            redirectUrl('admin/user/ubah.php?id=' . $id_user);
            die();
        }
    }

    if ($_FILES['foto']['error'] == 4) {
        $foto = $user['foto'];
    } else {
        $foto = upload('foto', ['jpg', 'jpeg', 'png', 'webp'], 1024, '../../assets/upload/user/');
        if (!$foto) {
            redirectUrl('admin/user/ubah.php?id=' . $id_user);
            exit();
        } else {
            if ($user['foto']) {
                unlink('../../assets/upload/user/' . $user['foto']);
            }
        }
    }

    $username = $_POST['username'];
    $nama = $_POST['nama'];
    $role = $_POST['role'];
    $password = $_POST['password'];
    if ('$password') {
        $password = password_hash($password, PASSWORD_DEFAULT);
    } else {
        $password = $user['password'];
    }

    $query = "UPDATE user SET 
        username = '$username',
        foto = '$foto',
        nama = '$nama',
        role = '$role',
        password = '$password'
        WHERE id_user = $id_user
    ";
    mysqli_query($koneksi, $query);

    if (mysqli_affected_rows($koneksi) > 0) {
        $_SESSION['berhasil'] = 'Data Berhasil Diubah';
        redirectUrl('admin/user');
    } else {
        $_SESSION['gagal'] = 'Data Gagal Diubah';
        redirectUrl('admin/user/ubah.php?id=' . $id_user);
    }
}

?>

<div class="shadow p-3">
    <h5>Ubah User</h5>
</div>

<div class="shadow p-3">

    <form action="" method="post" id="form" enctype="multipart/form-data">

        <div class="row g-3 mb-3">
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <label for="formFile" class="form-label">Upload Foto</label>
                    <input class="form-control" type="file" id="upload" name="foto">
                </div>
                <?php if ($user['foto']): ?>
                    <img src="<?= $base_url; ?>assets/upload/user/<?= $user['foto']; ?>" alt="" class="rounded w-100" id="preview">
                <?php else : ?>
                    <img src="<?= $base_url; ?>assets/img/noprofil.png" alt="" class="rounded w-100" id="preview">
                <?php endif ?>
            </div>
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama" name="nama" required value="<?= $user['nama']; ?>">
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Username<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="username" name="username" required value="<?= $user['username']; ?>">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" minlength="8">
                </div>

                <div class="mb-3">
                    <label for="passwordconfirm" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="passwordconfirm" name="passwordconfirm" minlength="8" data-parsley-equalto="#password">
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Role<span class="text-danger">*</span></label>
                    <select class="form-select" name="role" id="role" required>
                        <option value="">--- Pilih Role User ---</option>
                        <option value="1" <?= $user['role'] == 1 ? 'selected' : ''; ?>>Superadmin</option>
                        <option value="2" <?= $user['role'] == 2 ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
            </div>
        </div>

        <a class="btn btn-warning me-2" href="<?= $base_url; ?>admin/user" role="button">Back</a>
        <button name="submit" type="submit" class="btn btn-primary">Submit</button>
    </form>

</div>


<?php require '../template/footer.php' ?>