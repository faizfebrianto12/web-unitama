<?php require '../template/header.php' ?>

<?php
$id_prodi = $_GET['id'];
$prodi = getRow("SELECT * FROM prodi WHERE id_prodi = '$id_prodi'");

if (isset($_POST['submit'])) {

    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $icon = $_POST['icon'];
    $urutan = $_POST['urutan'];

    $query = "UPDATE prodi SET 
        judul = '$judul',
        deskripsi = '$deskripsi',
        icon = '$icon',
        urutan = '$urutan'
        WHERE id_prodi = $id_prodi
    ";
    mysqli_query($koneksi, $query);

    if (mysqli_affected_rows($koneksi) > 0) {
        $_SESSION['berhasil'] = 'Data Berhasil Diubah';
        redirectUrl('admin/prodi');
    } else {
        $_SESSION['gagal'] = 'Data Gagal Diubah';
        redirectUrl('admin/prodi/ubah.php?id=' . $id_prodi);
    }
}

?>

<div class="shadow p-3">
    <h5>Ubah Prodi</h5>
</div>

<div class="shadow p-3">

    <form action="" method="post" id="form" enctype="multipart/form-data">

        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <div class="mb-3">
                    <label for="judul" class="form-label">Nama Prodi<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="judul" name="judul" required value="<?= $prodi['judul']; ?>">
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi<span class="text-danger">*</span></label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" required><?= $prodi['deskripsi']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="icon" class="form-label">Icon<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="icon" name="icon" required value="<?= $prodi['icon']; ?>">
                </div>

                <div class="mb-3">
                    <label for="Urutan" class="form-label">Urutan</label><span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="urutan" name="urutan" required value="<?= $prodi['urutan']; ?>">
                </div>
            </div>
        </div>

        <a class="btn btn-warning me-2" href="<?= $base_url; ?>admin/prodi" role="button">Back</a>
        <button name="submit" type="submit" class="btn btn-primary">Submit</button>
    </form>

</div>


<?php require '../template/footer.php' ?>