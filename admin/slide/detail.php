<?php
require '../../helper.php';
$id_slide = $_GET['id'];

$detail = getRow("SELECT * FROM slide WHERE id_slide = '$id_slide'");
?>

<div class="text-center mb-3">
    <img src="<?= $base_url; ?>assets/upload/slide/<?= $detail['image']; ?>" alt="" class="rounded w-50">
</div>

<table class="table">
    <tr>
        <td width="100">Judul</td>
        <td width="3">:</td>
        <td><?= $detail['judul']; ?></td>
    </tr>
    <tr>
        <td>Tombol</td>
        <td>:</td>
        <td><?= $detail['tombol']; ?></td>
    </tr>
    <tr>
        <td>Urutan</td>
        <td>:</td>
        <td><?= $detail['urutan']; ?></td>
    </tr>
    <tr>
        <td>Deskripsi</td>
        <td>:</td>
        <td><?= $detail['deskripsi']; ?></td>
    </tr>
</table>