<?php require '../template/header.php' ?>

<?php
$id_slide = $_GET['id'];
$slide = getRow("SELECT * FROM slide WHERE id_slide = '$id_slide'");

if (isset($_POST['submit'])) {


    if ($_FILES['image']['error'] == 4) {
        $image = $slide['image'];
    } else {
        $image = upload('image', ['jpg', 'jpeg', 'png', 'webp'], 1024, '../../assets/upload/slide/');
        if (!$image) {
            redirectUrl('admin/slide/ubah.php?id=' . $id_slide);
            exit();
        } else {
            if ($slide['image']) {
                unlink('../../assets/upload/slide/' . $slide['image']);
            }
        }
    }

    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $tombol = $_POST['tombol'];
    $link = $_POST['link'];
    $urutan = $_POST['urutan'];

    $query = "UPDATE slide SET 
        judul = '$judul',
        deskripsi = '$deskripsi',
        tombol = '$tombol',
        link = '$link',
        image = '$image',
        urutan = '$urutan'
        WHERE id_slide = $id_slide
    ";
    mysqli_query($koneksi, $query);

    if (mysqli_affected_rows($koneksi) > 0) {
        $_SESSION['berhasil'] = 'Data Berhasil Diubah';
        redirectUrl('admin/slide');
    } else {
        $_SESSION['gagal'] = 'Data Gagal Diubah';
        redirectUrl('admin/slide/ubah.php?id=' . $id_slide);
    }
}

?>

<div class="shadow p-3">
    <h5>Ubah Slide</h5>
</div>

<div class="shadow p-3">

    <form action="" method="post" id="form" enctype="multipart/form-data">

        <div class="row g-3 mb-3">
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <label for="formFile" class="form-label">Upload Foto</label>
                    <input class="form-control" type="file" id="upload" name="image">
                </div>
                <?php if ($slide['image']): ?>
                    <img src="<?= $base_url; ?>assets/upload/slide/<?= $slide['image']; ?>" alt="" class="rounded w-100" id="preview">
                <?php else : ?>
                    <img src="<?= $base_url; ?>assets/img/noprofil.png" alt="" class="rounded w-100" id="preview">
                <?php endif ?>
            </div>
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="judul" name="judul" required value="<?= $slide['judul']; ?>">
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi<span class="text-danger">*</span></label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" required><?= $slide['deskripsi']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="tombol" class="form-label">Tombol<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="tombol" name="tombol" required value="<?= $slide['tombol']; ?>">
                </div>

                <div class="mb-3">
                    <label for="Link" class="form-label">Link<span class="text-danger">*</span></label>
                    <input type="url" class="form-control" id="Link" name="link" required value="<?= $slide['link']; ?>">
                </div>

                <div class="mb-3">
                    <label for="Urutan" class="form-label">Urutan</label><span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="urutan" name="urutan" required value="<?= $slide['urutan']; ?>">
                </div>
            </div>
        </div>

        <a class="btn btn-warning me-2" href="<?= $base_url; ?>admin/slide" role="button">Back</a>
        <button name="submit" type="submit" class="btn btn-primary">Submit</button>
    </form>

</div>


<?php require '../template/footer.php' ?>