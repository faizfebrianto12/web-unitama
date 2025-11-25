<?php require '../template/header.php' ?>

<?php $prodi = get('SELECT * FROM prodi ORDER BY id_prodi DESC'); ?>

<div class="shadow p-3">
    <h5>Prodi</h5>
</div>

<div class="shadow p-3">
    <div class="mb-3">
        <a class="btn btn-secondary" href="<?= $base_url; ?>admin/prodi/tambah.php" role="button">Tambah</a>
    </div>

    <div class="table-responsive">
        <table id="data-table" class="table table-striped table-bordered w-100">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Judul</th>
                    <th scope="col">Urutan</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1 ?>
                <?php foreach ($prodi as $row) : ?>
                    <tr>
                        <th><?= $i++; ?></th>
                        <td><?= $row['judul']; ?></td>
                        <td><?= $row['urutan']; ?></td>
                        <td>
                            <button type="button" class="btn btn-primary btn-detail" data-bs-toggle="modal" data-bs-target="#detailModal" data-url="<?= $base_url; ?>admin/prodi/detail.php?id=<?= $row['id_prodi']; ?>">
                                <i class='bx bx-show-alt'></i>
                            </button>
                            <a href="<?= $base_url; ?>admin/prodi/ubah.php?id=<?= $row['id_prodi']; ?>" class="btn btn-warning"><i class='bx bx-edit'></i></a>
                            <a href="<?= $base_url; ?>admin/prodi/hapus.php?id=<?= $row['id_prodi']; ?>" class="btn btn-danger btn-delete"><i class='bx bxs-trash'></i></i></a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>

</div>


<?php require '../template/footer.php' ?>