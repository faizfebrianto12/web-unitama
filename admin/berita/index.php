<?php require '../template/header.php' ?>

<?php $berita = get('SELECT * FROM berita ORDER BY id_berita DESC'); ?>

<div class="shadow p-3">
    <h5>Berita</h5>
</div>

<div class="shadow p-3">
    <div class="mb-3">
        <a class="btn btn-secondary" href="<?= $base_url; ?>admin/berita/tambah.php" role="button">Tambah</a>
    </div>

    <div class="table-responsive">
        <table id="data-table" class="table table-striped table-bordered w-100">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Judul</th>
                    <th scope="col">Tanggal</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>

                <?php foreach ($berita as $row) : ?>
                    <th></th> <?php $i = 1 ?>th><?= $i++; ?></th>
                    <tr>
                        <td><?= $row['judul']; ?></td>
                        <td><?= tanggalIndonesia($row['tanggal']); ?></td>
                        <td>
                            <button type="button" class="btn btn-primary btn-detail" data-bs-toggle="modal" data-bs-target="#detailModal" data-url="<?= $base_url; ?>admin/berita/detail.php?id=<?= $row['id_berita']; ?>">
                                <i class='bx bx-show-alt'></i>
                            </button>
                            <a href="<?= $base_url; ?>admin/berita/ubah.php?id=<?= $row['id_berita']; ?>" class="btn btn-warning"><i class='bx bx-edit'></i></a>
                            <a href="<?= $base_url; ?>admin/berita/hapus.php?id=<?= $row['id_berita']; ?>" class="btn btn-danger btn-delete"><i class='bx bxs-trash'></i></i></a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>

</div>


<?php require '../template/footer.php' ?>