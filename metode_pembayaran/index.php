<?php
ini_set('session.cookie_httponly',1);
ini_set('session.cookie_secure',0);
ini_set('session.use_strict_mode',1);
session_start();

require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('metode_pembayaran');
require_once '../config/database.php';

$result = mysqli_query(
    $connection,
    "SELECT * FROM metode_pembayaran ORDER BY id_metode DESC"
);
?>

<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>

<div class="d-flex justify-content-between mb-3">
    <h2>Metode Pembayaran</h2>
    <a href="add.php" class="btn btn-primary">+ Tambah Metode</a>
</div>

<?php if (mysqli_num_rows($result) > 0): ?>
<div class="table-responsive">
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Metode</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['id_metode'] ?></td>
            <td><?= htmlspecialchars($row['nama_metode']) ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id_metode'] ?>" 
                   class="btn btn-sm btn-warning">Edit</a>
                <a href="delete.php?id=<?= $row['id_metode'] ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Hapus metode pembayaran ini?')">
                   Hapus
                </a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</div>
<?php else: ?>
<div class="alert alert-info">Belum ada metode pembayaran.</div>
<?php endif; ?>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
