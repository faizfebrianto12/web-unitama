<?php
require '../../helper.php';

if (isset($_POST['id']) && isset($_POST['status'])) {
    $id = intval($_POST['id']);
    $status = $_POST['status'];

    $allowed = ['Proses', 'Diterima', 'Ditolak'];
    if (!in_array($status, $allowed)) {
        echo "status tidak valid";
        exit;
    }

    $query = "UPDATE pendaftaran SET status = '$status' WHERE id_pendaftaran = $id";
    $exec = mysqli_query($conn, $query);

    echo $exec ? "sukses" : "gagal";
} else {
    echo "invalid";
}
