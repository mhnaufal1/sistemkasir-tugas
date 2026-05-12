<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('pelanggan');
require_once '../config/database.php';

$result=mysqli_query($connection,"SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
?>

<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>

<div class="d-flex justify-content-between mb-3">
<h2>Data Pelanggan</h2>
<a href="add.php" class="btn btn-primary">+ Tambah Pelanggan</a>
</div>

<table class="table table-striped">
<tr>
<th>ID</th><th>Nama</th><th>Alamat</th><th>Telepon</th><th>Aksi</th>
</tr>
<?php while($p=mysqli_fetch_assoc($result)): ?>
<tr>
<td><?= $p['id_pelanggan'] ?></td>
<td><?= htmlspecialchars($p['nama_pelanggan']) ?></td>
<td><?= htmlspecialchars($p['alamat']) ?></td>
<td><?= htmlspecialchars($p['telepon']) ?></td>
<td>
<a href="edit.php?id=<?= $p['id_pelanggan'] ?>" class="btn btn-sm btn-warning">Edit</a>
<a href="delete.php?id=<?= $p['id_pelanggan'] ?>" class="btn btn-sm btn-danger"
onclick="return confirm('Hapus pelanggan?')">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
