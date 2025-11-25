<?php
require '../../helper.php';
$id_pendaftaran = $_GET['id'];

$detail = getRow("
    SELECT * FROM pendaftaran 
    JOIN pendidikan ON pendidikan.id_pendidikan = pendaftaran.id_pendidikan
    JOIN prodi ON prodi.id_prodi = pendaftaran.id_prodi
    WHERE id_pendaftaran = '$id_pendaftaran'
");


?>

<table class="table">
    <tr>
        <td width="100">Nama</td>
        <td width="3">:</td>
        <td><?= $detail['nama']; ?></td>
    </tr>
    <tr>
        <td>Telpon</td>
        <td>:</td>
        <td><?= $detail['telpon']; ?></td>
    </tr>
    <tr>
        <td>Gender</td>
        <td>:</td>
        <td><?= $detail['gender']; ?></td>
    </tr>
    <tr>
        <td>Umur</td>
        <td>:</td>
        <td><?= hitungUmur($detail['tanggal_lahir']); ?></td>
    </tr>
    <?php $pendidikan = get('SELECT * FROM pendidikan'); ?>
    <tr>
        <td>Pendidikan</td>
        <td>:</td>
        <td><?= $detail['pendidikan']; ?></td>
    </tr>
    <tr>
        <td>Prodi</td>
        <td>:</td>
        <td><?= $detail['judul']; ?></td>
    </tr>

    <tr>
        <td>Status</td>
        <td>:</td>
        <td><?= getStatusBadge($detail['status']); ?></td>
    </tr>
</table>