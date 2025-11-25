<?php require '../template/header.php' ?>

<?php

$id_profil = 1;
$profil = getRow("SELECT * FROM profil WHERE id_profil = 1");

if (isset($_POST['submit'])) {

    if ($_FILES['struktur']['error'] == 4) {
        $struktur = $profil['struktur'];
    } else {
        $struktur = upload('struktur', ['jpg', 'jpeg', 'png', 'webp'], 1024, '../../assets/upload/profil/');
        if (!$struktur) {
            redirectUrl('admin/profil');
            exit();
        } else {
            if ($profil['struktur']) {
                unlink('../../assets/upload/profil/' . $profil['struktur']);
            }
        }
    }

    $sejarah = $_POST['sejarah'];
    $visimisi = $_POST['visimisi'];

    $query = "UPDATE profil SET 
        struktur = '$struktur',
        sejarah = '$sejarah',
        visimisi = '$visimisi'
        WHERE id_profil = $id_profil
    ";

    mysqli_query($koneksi, $query);

    if (mysqli_affected_rows($koneksi) > 0) {
        $_SESSION['berhasil'] = 'Data Berhasil Ditambahkan';
        redirectUrl('admin/profil');
    } else {
        $_SESSION['gagal'] = 'Data Gagal Ditambahkan';
        redirectUrl('admin/profil');
    }
}

?>

<div class="shadow p-3">
    <h5>Ubah Profil</h5>
</div>

<div class="shadow p-3">

    <form action="" method="post" id="form" enctype="multipart/form-data">

        <div class="row g-3 mb-3">
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <label for="formFile" class="form-label">Upload Struktur</label>
                    <input class="form-control" type="file" id="upload" name="struktur">
                </div>
                <?php if ($profil['struktur']): ?>
                    <img src="<?= $base_url; ?>assets/upload/profil/<?= $profil['struktur']; ?>" alt="" class="rounded w-100" id="preview">
                <?php else : ?>
                    <img src="<?= $base_url; ?>assets/img/noimage-potrait.png" alt="" class="rounded w-100" id="preview">
                <?php endif ?>
            </div>
            <div class="col-md-8">

                <div class="mb-3">
                    <label for="sejarah" class="form-label">Sejarah<span class="text-danger">*</span></label>
                    <textarea class="form-control tinymce-editor" id="sejarah" name="sejarah"><?= $profil['sejarah']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="visimisi" class="form-label">Visi Misi<span class="text-danger">*</span></label>
                    <textarea class="form-control tinymce-editor" id="visimisi" name="visimisi"><?= $profil['visimisi']; ?></textarea>
                </div>

            </div>
        </div>

        <button name="submit" type="submit" class="btn btn-primary">Submit</button>
    </form>

</div>


<?php require '../template/footer.php' ?>