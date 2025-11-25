<?php require '../template/header.php';

cekSuperadmin();
$id_user = $_GET['id'];
$user = getRow("SELECT * FROM user WHERE id_user = '$id_user'");

mysqli_query($koneksi, "DELETE FROM user WHERE id_user = '$id_user'");

if ($user['foto']) {
    unlink('../../assets/upload/user/' . $user['foto']);
}

if (mysqli_affected_rows($koneksi) > 0) {
    $_SESSION['berhasil'] = 'Data Berhasil Dihapus';
} else {
    $_SESSION['gagal'] = 'Data Gagal Dihapus';
}

redirectUrl('admin/user');
