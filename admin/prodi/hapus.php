<?php require '../template/header.php';

$id_prodi = $_GET['id'];
$prodi = getRow("SELECT * FROM prodi WHERE id_prodi = '$id_prodi'");

mysqli_query($koneksi, "DELETE FROM prodi WHERE id_prodi = '$id_prodi'");

if (mysqli_affected_rows($koneksi) > 0) {
    $_SESSION['berhasil'] = 'Data Berhasil Dihapus';
} else {
    $_SESSION['gagal'] = 'Data Gagal Dihapus';
}

redirectUrl('admin/prodi');
