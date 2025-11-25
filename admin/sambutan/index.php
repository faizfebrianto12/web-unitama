<?php require '../template/header.php' ?>

<?php

$id_sambutan = 1;
$sambutan = getRow("SELECT * FROM sambutan WHERE id_sambutan = 1");

if (isset($_POST['submit'])) {

    if ($_FILES['foto']['error'] == 4) {
        $foto = $sambutan['foto'];
    } else {
        $foto = upload('foto', ['jpg', 'jpeg', 'png', 'webp'], 2000, '../../assets/upload/sambutan/');
        if (!$foto) {
            redirectUrl('admin/sambutan');
            exit();
        } else {
            if ($sambutan['foto']) {
                unlink('../../assets/upload/sambutan/' . $sambutan['foto']);
            }
        }
    }

    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $sambutan = $_POST['sambutan'];

    $query = "UPDATE sambutan SET 
        foto = '$foto',
        nama = '$nama',
        jabatan = '$jabatan',
        sambutan = '$sambutan'
        WHERE id_sambutan = $id_sambutan
    ";

    mysqli_query($koneksi, $query);

    if (mysqli_affected_rows($koneksi) > 0) {
        $_SESSION['berhasil'] = 'Data Berhasil Ditambahkan';
        redirectUrl('admin/sambutan');
    } else {
        $_SESSION['gagal'] = 'Data Gagal Ditambahkan';
        redirectUrl('admin/sambutan');
    }
}

?>

<div class="shadow p-3">
    <h5>Ubah Sambutan</h5>
</div>

<div class="shadow p-3">

    <form action="" method="post" id="form" enctype="multipart/form-data">

        <div class="row g-3 mb-3">
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <label for="formFile" class="form-label">Upload Foto</label>
                    <input class="form-control" type="file" id="upload" name="foto">
                </div>
                <?php if ($sambutan['foto']): ?>
                    <img src="<?= $base_url; ?>assets/upload/sambutan/<?= $sambutan['foto']; ?>" alt="" class="rounded w-100" id="preview">
                <?php else : ?>
                    <img src="<?= $base_url; ?>assets/img/noimage-potrait.png" alt="" class="rounded w-100" id="preview">
                <?php endif ?>
            </div>
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama" name="nama" required value="<?= $sambutan['nama']; ?>">
                </div>

                <div class="mb-3">
                    <label for="jabatan" class="form-label">Jabatan</label>
                    <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?= $sambutan['jabatan']; ?>">
                </div>

                <div class="mb-3">
                    <label for="sambutan" class="form-label">Sambutan<span class="text-danger">*</span></label>
                    <textarea class="form-control tinymce-editor" id="sambutan" name="sambutan"><?= $sambutan['sambutan']; ?></textarea>
                </div>
            </div>
        </div>

        <button name="submit" type="submit" class="btn btn-primary">Submit</button>
    </form>

</div>


<?php require '../template/footer.php' ?>