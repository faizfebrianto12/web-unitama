<?php
require '../../helper.php';
$id_berita = $_GET['id'];

$detail = getRow("SELECT * FROM berita WHERE id_berita = '$id_berita'");
?>

<div class="text-center mb-3">
    <img src="<?= $base_url; ?>assets/upload/berita/<?= $detail['sampul']; ?>" alt="" class="rounded w-50">
</div>

<table class="table">
    <tr>
        <td width="100">Judul</td>
        <td width="3">:</td>
        <td><?= $detail['judul']; ?></td>
    </tr>
    <tr>
        <td width="100">Slug</td>
        <td width="3">:</td>
        <td><?= $detail['slug']; ?></td>
    </tr>
    <tr>
        <td>Tanggal</td>
        <td>:</td>
        <td><?= tanggalIndonesia($detail['tanggal']); ?></td>
    </tr>
    <tr>
        <td>Isi</td>
        <td>:</td>
        <td><?= $detail['isi']; ?></td>
    </tr>
</table>