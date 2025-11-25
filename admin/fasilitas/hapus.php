<?php require '../template/header.php';

$id_fasilitas = $_GET['id'];
$fasilitas = getRow("SELECT * FROM fasilitas WHERE id_fasilitas = '$id_fasilitas'");

mysqli_query($koneksi, "DELETE FROM fasilitas WHERE id_fasilitas = '$id_fasilitas'");

if (mysqli_affected_rows($koneksi) > 0) {
    $_SESSION['berhasil'] = 'Data Berhasil Dihapus';
} else {
    $_SESSION['gagal'] = 'Data Gagal Dihapus';
}

redirectUrl('admin/fasilitas');
