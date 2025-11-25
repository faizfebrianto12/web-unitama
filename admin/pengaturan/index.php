<?php require '../template/header.php' ?>

<?php

$id_pengaturan = 1;

if (isset($_POST['submit'])) {

    if ($_FILES['logo']['error'] == 4) {
        $logo = $pengaturan['logo'];
    } else {
        $logo = upload('logo', ['jpg', 'jpeg', 'png', 'webp'], 1024, '../../assets/upload/pengaturan/');
        if (!$logo) {
            redirectUrl('admin/pengaturan');
            exit();
        } else {
            if ($pengaturan['logo']) {
                unlink('../../assets/upload/pengaturan/' . $pengaturan['logo']);
            }
        }
    }

    $appname = $_POST['appname'];
    $copyright = $_POST['copyright'];
    $description = $_POST['description'];
    $keyword = $_POST['keyword'];
    $author = $_POST['author'];

    $query = "UPDATE pengaturan SET 
        logo = '$logo',
        appname = '$appname',
        copyright = '$copyright',
        description = '$description',
        keyword = '$keyword',
        author = '$author'
        WHERE id_pengaturan = $id_pengaturan
    ";

    mysqli_query($koneksi, $query);

    if (mysqli_affected_rows($koneksi) > 0) {
        $_SESSION['berhasil'] = 'Data Berhasil Diubah';
        redirectUrl('admin/pengaturan');
    } else {
        $_SESSION['gagal'] = 'Data Gagal Diubah';
        redirectUrl('admin/pengaturan');
    }
}

?>

<div class="shadow p-3">
    <h5>Ubah Pengaturan</h5>
</div>

<div class="shadow p-3">

    <form action="" method="post" id="form" enctype="multipart/form-data">

        <div class="row g-3 mb-3">
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <label for="formFile" class="form-label">Upload Logo</label>
                    <input class="form-control" type="file" id="upload" name="logo">
                </div>
                <?php if ($pengaturan['logo']): ?>
                    <img src="<?= $base_url; ?>assets/upload/pengaturan/<?= $pengaturan['logo']; ?>" alt="" class="rounded w-100" id="preview">
                <?php else : ?>
                    <img src="<?= $base_url; ?>assets/img/noimage-potrait.png" alt="" class="rounded w-100" id="preview">
                <?php endif ?>
            </div>
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="appname" class="form-label">Nama Aplikasi<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="appname" name="appname" required value="<?= $pengaturan['appname']; ?>">
                </div>

                <div class="mb-3">
                    <label for="copyright" class="form-label">Copyright</label>
                    <input type="text" class="form-control" id="copyright" name="copyright" value="<?= $pengaturan['copyright']; ?>">
                </div>

                <div class="mb-3">
                    <label for="keyword" class="form-label">Keyword</label>
                    <input type="text" class="form-control" id="keyword" name="keyword" value="<?= $pengaturan['keyword']; ?>">
                </div>

                <div class="mb-3">
                    <label for="author" class="form-label">Author</label>
                    <input type="text" class="form-control" id="author" name="author" value="<?= $pengaturan['author']; ?>">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description"><?= $pengaturan['description']; ?></textarea>
                </div>
            </div>
        </div>

        <button name="submit" type="submit" class="btn btn-primary">Submit</button>
    </form>

</div>


<?php require '../template/footer.php' ?>