<?php
require '../../helper.php';
$id_prodi = $_GET['id'];

$detail = getRow("SELECT * FROM prodi WHERE id_prodi = '$id_prodi'");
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