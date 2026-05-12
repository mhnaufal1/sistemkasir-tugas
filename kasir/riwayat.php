<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('kasir');
require_once '../config/database.php';

$q = mysqli_query($connection, "
    SELECT t.*, m.nama_metode, u.username
    FROM transaksi t
    JOIN metode_pembayaran m ON t.id_metode = m.id_metode
    JOIN users u ON t.id_user = u.id
    ORDER BY t.id_transaksi DESC
");
?>

<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>

<h2>Riwayat Transaksi</h2>

<div class="table-responsive">
<table class="table table-striped">
<thead>
<tr>
  <th>ID</th>
  <th>Tanggal</th>
  <th>Kasir</th>
  <th>Metode</th>
  <th>Total</th>
  <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while ($r = mysqli_fetch_assoc($q)): ?>
<tr>
  <td><?= $r['id_transaksi'] ?></td>
  <td><?= $r['tanggal'] ?></td>
  <td><?= htmlspecialchars($r['username']) ?></td>
  <td><?= htmlspecialchars($r['nama_metode']) ?></td>
  <td>Rp<?= number_format($r['total'],0,',','.') ?></td>
  <td>
    <a href="detail.php?id=<?= $r['id_transaksi'] ?>"
       class="btn btn-sm btn-info">Detail</a>
    <a href="struk.php?id=<?= $r['id_transaksi'] ?>"
       target="_blank"
       class="btn btn-sm btn-secondary">Struk</a>
  </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
