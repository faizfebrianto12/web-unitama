<?php require '../template/header.php';

$id_slide = $_GET['id'];
$slide = getRow("SELECT * FROM slide WHERE id_slide = '$id_slide'");

mysqli_query($koneksi, "DELETE FROM slide WHERE id_slide = '$id_slide'");

if ($slide['foto']) {
    unlink('../../assets/upload/slide/' . $slide['foto']);
}

if (mysqli_affected_rows($koneksi) > 0) {
    $_SESSION['berhasil'] = 'Data Berhasil Dihapus';
} else {
    $_SESSION['gagal'] = 'Data Gagal Dihapus';
}

redirectUrl('admin/slide');
