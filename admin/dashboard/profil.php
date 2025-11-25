<?php require '../template/header.php' ?>

<div class="shadow p-3">
    <h5>My Profil</h5>
</div>

<div class="shadow p-3">


    <div class="row g-3">
        <div class="col-md-3 text-center">
            <?php if ($account['foto']): ?>
                <img src="<?= $base_url; ?>assets/upload/user/<?= $account['foto']; ?>" alt="" class="rounded w-75">
            <?php else : ?>
                <img src="<?= $base_url; ?>assets/img/noprofil.png" alt="" class="rounded w-75">
            <?php endif ?>
        </div>

        <div class="col-md-9">
            <table class="table">
                <tr>
                    <td width="100">Nama</td>
                    <td width="3">:</td>
                    <td><?= $account['nama']; ?></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td>:</td>
                    <td><?= $account['username']; ?></td>
                </tr>
                <tr>
                    <td>Role</td>
                    <td>:</td>
                    <td><?= getRole($account['role']); ?></td>
                </tr>
            </table>

            <a href="<?= $base_url; ?>admin/dashboard/ubah.php" class="btn btn-warning">Ubah</a>
        </div>
    </div>

</div>


<?php require '../template/footer.php' ?>