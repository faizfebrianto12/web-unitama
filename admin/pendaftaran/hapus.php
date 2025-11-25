<?php require '../template/header.php';

$id_pendaftaran = $_GET['id'];
$pendaftaran = getRow("SELECT * FROM pendaftaran WHERE id_pendaftaran = '$id_pendaftaran'");

mysqli_query($koneksi, "DELETE FROM pendaftaran WHERE id_pendaftaran = '$id_pendaftaran'");

if (mysqli_affected_rows($koneksi) > 0) {
    $_SESSION['berhasil'] = 'Data Berhasil Dihapus';
} else {
    $_SESSION['gagal'] = 'Data Gagal Dihapus';
}

redirectUrl('admin/pendaftaran');
