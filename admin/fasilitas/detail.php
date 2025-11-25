<?php
require '../../helper.php';
$id_fasilitas = $_GET['id'];

$detail = getRow("SELECT * FROM fasilitas WHERE id_fasilitas = '$id_fasilitas'");
?>

<table class="table">
    <tr>
        <td width="100">Judul</td>
        <td width="3">:</td>
        <td><?= $detail['judul']; ?></td>
    </tr>
    <tr>
        <td>Icon</td>
        <td>:</td>
        <td><i class="<?= $detail['icon']; ?>"></i></td>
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