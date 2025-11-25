<?php require '../template/header.php';

$id_berita = $_GET['id'];
$berita = getRow("SELECT * FROM berita WHERE id_berita = '$id_berita'");

mysqli_query($koneksi, "DELETE FROM berita WHERE id_berita = '$id_berita'");

if ($berita['foto']) {
    unlink('../../assets/upload/berita/' . $berita['sampul']);
}

if (mysqli_affected_rows($koneksi) > 0) {
    $_SESSION['berhasil'] = 'Data Berhasil Dihapus';
} else {
    $_SESSION['gagal'] = 'Data Gagal Dihapus';
}

redirectUrl('admin/berita');
