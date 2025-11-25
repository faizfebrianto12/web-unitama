<?php require '../template/header.php' ?>

<?php
cekSuperadmin();
$user = get('SELECT * FROM user ORDER BY id_user DESC');
?>

<div class="shadow p-3">
  <h5>User</h5>
</div>

<div class="shadow p-3">
  <div class="mb-3">
    <a class="btn btn-secondary" href="<?= $base_url; ?>admin/user/tambah.php" role="button">Tambah</a>
  </div>

  <div class="table-responsive">
    <table id="data-table" class="table table-striped table-bordered w-100">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col">Foto</th>
          <th scope="col">Username</th>
          <th scope="col">Nama</th>
          <th scope="col">Role</th>
          <th scope="col">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $i = 1 ?>
        <?php foreach ($user as $row) : ?>
          <tr>
            <th><?= $i++; ?></th>
            <td>
              <?php if ($row['foto']): ?>
                <img src="<?= $base_url; ?>assets/upload/user/<?= $row['foto']; ?>" alt="" class="rounded" width="35" id="preview">
              <?php else : ?>
                <img src="<?= $base_url; ?>assets/img/noprofil.png" alt="" class="rounded" width="35" id="preview">
              <?php endif ?>
            </td>
            <td><?= $row['username']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= getRole($row['role']); ?></td>
            <td>
              <a href="<?= $base_url; ?>admin/user/ubah.php?id=<?= $row['id_user']; ?>" class="btn btn-warning"><i class='bx bx-edit'></i></a>
              <a href="<?= $base_url; ?>admin/user/hapus.php?id=<?= $row['id_user']; ?>" class="btn btn-danger btn-delete"><i class='bx bxs-trash'></i></i></a>
            </td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>

</div>


<?php require '../template/footer.php' ?>