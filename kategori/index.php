<?php
ini_set('session.cookie_httponly',1);
ini_set('session.cookie_secure',0);
ini_set('session.use_strict_mode',1);
session_start();

require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('kategori');
require_once '../config/database.php';

$result = mysqli_query($connection, "SELECT * FROM kategori ORDER BY id_kategori DESC");
?>

<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>

<div class="d-flex justify-content-between mb-3">
    <h2>Data Kategori</h2>
    <a href="add.php" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<table class="table table-striped">
<tr>
    <th>ID</th>
    <th>Nama Kategori</th>
    <th>Aksi</th>
</tr>
<?php while($row=mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $row['id_kategori'] ?></td>
    <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id_kategori'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="delete.php?id=<?= $row['id_kategori'] ?>" class="btn btn-sm btn-danger"
           onclick="return confirm('Hapus kategori?')">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
