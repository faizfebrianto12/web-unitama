<?php require '../template/header.php';

$mulai = isset($_GET['mulai']) ? $_GET['mulai'] : '';
$selesai = isset($_GET['selesai']) ? $_GET['selesai'] : '';

if ($mulai) {
    $pendaftaran = get("SELECT * FROM pendaftaran 
        JOIN pendidikan ON pendidikan.id_pendidikan = pendaftaran.id_pendidikan
        JOIN prodi ON prodi.id_prodi = pendaftaran.id_prodi
        WHERE DATE(dibuat) BETWEEN '$mulai' AND '$selesai'
        ORDER BY id_pendaftaran DESC");

    $mulai = tanggalIndonesia($mulai);
    $selesai = tanggalIndonesia($selesai);
    $title = "Laporan Pendaftaran Mahasiswa Baru Mulai Tanggal $mulai Sampai Tanggal $selesai";
} else {
    $pendaftaran = get('SELECT * FROM pendaftaran 
        JOIN pendidikan ON pendidikan.id_pendidikan = pendaftaran.id_pendidikan
        JOIN prodi ON prodi.id_prodi = pendaftaran.id_prodi
        ORDER BY id_pendaftaran DESC');
    $title = "Laporan Pendaftaran Mahasiswa Baru";
}
?>

<div class="shadow p-3">
    <h5><?= $title; ?></h5>
</div>

<div class="shadow p-3">

    <form action="">
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <a class="btn btn-secondary" href="<?= $base_url; ?>admin/pendaftaran/tambah.php" role="button">Tambah</a>
            </div>
            <div class="col-md-3">
                <input type="date" name="mulai" class="form-control" required>
            </div>
            <div class="col-md-3">
                <input type="date" name="selesai" class="form-control" required>
            </div>
            <div class="col-md-3">
                <button class="btn btn-success" type="submit">Filter</button>
                <a class="btn btn-warning" href="<?= $base_url; ?>admin/pendaftaran">Reset</a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table id="table-export" class="table table-striped table-bordered w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Tanggal Daftar</th>
                    <th>Telpon</th>
                    <th>Gender</th>
                    <th>Umur</th>
                    <th>Pendidikan</th>
                    <th>Prodi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;
                foreach ($pendaftaran as $row): ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= tanggalIndonesia($row['dibuat']); ?></td>
                        <td><?= $row['telpon']; ?></td>
                        <td><?= $row['gender']; ?></td>
                        <td><?= hitungUmur($row['tanggal_lahir']); ?> Tahun</td>
                        <td><?= $row['pendidikan']; ?></td>
                        <td><?= $row['judul']; ?></td>
                        <td id="status-<?= $row['id_pendaftaran']; ?>">
                            <?= getStatusBadge($row['status']); ?>
                            <!-- Tombol ubah status -->
                            <button onclick="updateStatus(<?= $row['id_pendaftaran']; ?>, 'Diterima')" class="btn btn-success btn-sm" title="Setujui"><i class='bx bx-check'></i></button>
                            <button onclick="updateStatus(<?= $row['id_pendaftaran']; ?>, 'Ditolak')" class="btn btn-secondary btn-sm" title="Tolak"><i class='bx bx-x'></i></button>
                        </td>
                        <td class="text-no-wrap">
                            <button type="button" class="btn btn-primary btn-detail" data-bs-toggle="modal" data-bs-target="#detailModal" data-url="<?= $base_url; ?>admin/pendaftaran/detail.php?id=<?= $row['id_pendaftaran']; ?>">
                                <i class='bx bx-show-alt'></i>
                            </button>
                            <a href="<?= $base_url; ?>admin/pendaftaran/ubah.php?id=<?= $row['id_pendaftaran']; ?>" class="btn btn-warning"><i class='bx bx-edit'></i></a>
                            <a href="<?= $base_url; ?>admin/pendaftaran/hapus.php?id=<?= $row['id_pendaftaran']; ?>" class="btn btn-danger btn-delete"><i class='bx bxs-trash'></i></a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>

</div>

<script>
    function updateStatus(id, statusBaru) {
        const formData = new FormData();
        formData.append("id", id);
        formData.append("status", statusBaru);

        fetch("ubah_status.php", {
                method: "POST",
                body: formData
            })
            .then(res => res.text())
            .then(res => {
                if (res === "sukses") {
                    const badge = {
                        'Diproses': '<span class="badge bg-warning text-dark">Diproses</span>',
                        'Diterima': '<span class="badge bg-success">Diterima</span>',
                        'Ditolak': '<span class="badge bg-danger">Ditolak</span>'
                    };
                    document.getElementById("status-" + id).innerHTML = badge[statusBaru];
                    alert("Status berhasil diperbarui");
                } else {
                    alert("Gagal memperbarui status");
                }
            });
    }


    document.addEventListener("DOMContentLoaded", function() {
        $('#title-page').html("<?= $title; ?>")
    });
</script>




<?php require '../template/footer.php' ?>