<?php

$base_url = 'http://localhost/unitama/';
$koneksi = mysqli_connect('localhost', 'root', '', 'himasisfor');

session_start();

function redirectUrl($url = '')
{
    global $base_url;
    if ($url) {
        echo "<script>window.location.href = '$base_url/$url';</script>";
    } else {
        echo "<script>window.location.href = '$base_url';</script>";
    }
    exit();
}

function get($query)
{
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    $all = [];
    while ($data = mysqli_fetch_assoc($result)) {
        $all[] = $data;
    }

    return $all;
}

function getRow($query)
{
    global $koneksi;
    return mysqli_fetch_assoc(mysqli_query($koneksi, $query));
}

function upload($fileName, $allowType, $maxSize, $move)
{
    $name = $_FILES[$fileName]['name'];
    $size = $_FILES[$fileName]['size'];
    // bit ke kb
    $size  = round($size / 1000, 2);
    $tmp_name = $_FILES[$fileName]['tmp_name'];
    $error = $_FILES[$fileName]['error'];

    if ($error != 0) {
        $_SESSION['gagal'] = 'File Gagal Diupload';
        return false;
    }

    // verifikasi type file
    $typeName = explode('.', $name);
    $typeName = strtolower(end($typeName));

    // lakukan pemeriksaan
    if (!in_array($typeName, $allowType)) {
        $_SESSION['gagal'] = 'Tipe file tidak diizinkan';
        return false;
    }

    // verifikasi ukuran file
    if ($size > $maxSize) {
        $_SESSION['gagal'] = 'Ukuran File terlalu besar';
        return false;
    }

    $newName = time() . '.' . $typeName;

    move_uploaded_file($tmp_name, $move . $newName);

    return $newName;
}

$pengaturan = getRow("SELECT * FROM pengaturan WHERE id_pengaturan = 1");

if (isset($_SESSION['id_user'])) {
    $id = $_SESSION['id_user'];
    $account = getRow("SELECT * FROM user WHERE id_user = '$id'");
}

function cekLogin()
{
    if (!isset($_SESSION['id_user'])) {
        $_SESSION['gagal'] = 'Anda belum Login';
        redirectUrl();
    }
}

function cekSuperadmin()
{
    global $account;
    if ($account['role'] != 1) {
        $_SESSION['gagal'] = 'Anda tidak memiliki hak akses';
        redirectUrl('admin/dashboard');
    }
}

function getRole($role)
{
    if ($role == 1) {
        return 'Superadmin';
    }
    if ($role == 2) {
        return 'Admin';
    }
    return '';
}

function create_slug($teks)
{
    // Ubah teks ke huruf kecil
    $teks = strtolower($teks);

    // Hapus karakter yang bukan huruf, angka, atau spasi
    $teks = preg_replace('/[^a-z0-9\s-]/', '', $teks);

    // Ganti satu atau lebih spasi dengan tanda strip
    $teks = preg_replace('/[\s-]+/', '-', $teks);

    // Hilangkan strip di awal dan akhir string
    $teks = trim($teks, '-');

    return $teks;
}

function tanggalIndonesia($tanggal)
{
    // Format input: YYYY-MM-DD
    $bulanIndo = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $pecah = explode('-', $tanggal); // [0] = tahun, [1] = bulan, [2] = tanggal
    $tahun = $pecah[0];
    $bulan = (int)$pecah[1]; // casting ke integer
    $tanggal = $pecah[2];

    return $tanggal . ' ' . $bulanIndo[$bulan] . ' ' . $tahun;
}

function hitungUmur($tanggal_lahir)
{
    $tanggal_lahir = new DateTime($tanggal_lahir);
    $sekarang = new DateTime('today');
    $umur = $tanggal_lahir->diff($sekarang);
    return $umur->y; // umur dalam tahun
}

function hitungUmurLengkap($tanggal_lahir)
{
    $tanggal_lahir = new DateTime($tanggal_lahir);
    $sekarang = new DateTime('today');
    $umur = $tanggal_lahir->diff($sekarang);
    return "{$umur->y} tahun, {$umur->m} bulan, {$umur->d} hari";
}

function getStatusBadge($status)
{
    $status = trim(strtolower($status)); // hilangkan spasi dan ubah ke huruf kecil

    switch ($status) {
        case 'proses':
            return '<span class="badge bg-warning text-dark">Proses</span>';
        case 'diterima':
            return '<span class="badge bg-success">Diterima</span>';
        case 'ditolak':
            return '<span class="badge bg-danger">Ditolak</span>';
        default:
            return '<span class="badge bg-secondary">Tidak Diketahui</span>';
    }
}

date_default_timezone_set('Asia/Makassar');
