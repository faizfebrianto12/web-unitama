<?php require '../template/header.php' ?>

<?php
$id_berita = $_GET['id'];
$berita = getRow("SELECT * FROM berita WHERE id_berita = '$id_berita'");

if (isset($_POST['submit'])) {


    if ($_FILES['sampul']['error'] == 4) {
        $sampul = $berita['sampul'];
    } else {
        $sampul = upload('sampul', ['jpg', 'jpeg', 'png', 'webp'], 1024, '../../assets/upload/berita/');
        if (!$sampul) {
            redirectUrl('admin/berita/ubah.php?id=' . $id_berita);
            exit();
        } else {
            if ($berita['sampul']) {
                unlink('../../assets/upload/berita/' . $berita['sampul']);
            }
        }
    }

    $judul = $_POST['judul'];
    $slug = create_slug($_POST['judul']);
    $tanggal = $_POST['tanggal'];
    $isi = $_POST['isi'];

    $query = "UPDATE berita SET 
        judul = '$judul',
        slug = '$slug',
        tanggal = '$tanggal',
        sampul = '$sampul', 
        isi = '$isi'
        WHERE id_berita = $id_berita
    ";
    mysqli_query($koneksi, $query);

    if (mysqli_affected_rows($koneksi) > 0) {
        $_SESSION['berhasil'] = 'Data Berhasil Diubah';
        redirectUrl('admin/berita');
    } else {
        $_SESSION['gagal'] = 'Data Gagal Diubah';
        redirectUrl('admin/berita/ubah.php?id=' . $id_berita);
    }
}

?>

<div class="shadow p-3">
    <h5>Ubah Berita</h5>
</div>

<div class="shadow p-3">

    <form action="" method="post" id="form" enctype="multipart/form-data">

        <div class="row g-3 mb-3">
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <label for="formFile" class="form-label">Upload Foto</label>
                    <input class="form-control" type="file" id="upload" name="sampul">
                </div>
                <?php if ($berita['sampul']) : ?>
                    <img src="<?= $base_url; ?>assets/upload/berita/<?= $berita['sampul']; ?>" alt="" class="rounded w-100" id="preview">
                <?php else : ?>
                    <img src="<?= $base_url; ?>assets/img/noimage-landscape.png" alt="" class="rounded w-100" id="preview">
                <?php endif ?>
            </div>
            <div class="col-md-8">

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="judul" name="judul" required value="<?= $berita['judul']; ?>">
                </div>

                <div class="mb-3">
                    <label for="tanggal" class="form-label">tanggal<span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="tanggal" name="tanggal" required value="<?= $berita['tanggal']; ?>">
                </div>

                <div class="mb-3">
                    <label for="isi" class="form-label">Isi</label>
                    <textarea class="form-control tinymce-editor" id="isi" name="isi" required><?= $berita['isi']; ?></textarea>
                </div>

            </div>
        </div>

        <a class="btn btn-warning me-2" href="<?= $base_url; ?>admin/berita" role="button">Back</a>
        <button name="submit" type="submit" class="btn btn-primary">Submit</button>
    </form>

</div>


<?php require '../template/footer.php' ?>