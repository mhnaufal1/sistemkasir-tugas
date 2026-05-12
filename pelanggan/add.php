<?php
ini_set('session.cookie_httponly',1);
ini_set('session.cookie_secure',0);
ini_set('session.use_strict_mode',1);
session_start();

require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('pelanggan');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = sanitize($_POST['nama_pelanggan']);
    $alamat = sanitize($_POST['alamat']);
    $telp   = sanitize($_POST['telepon']);

    mysqli_query(
        $connection,
        "INSERT INTO pelanggan (nama_pelanggan, alamat, telepon)
         VALUES ('$nama', '$alamat', '$telp')"
    );

    header("Location: index.php");
    exit;
}
?>

<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>

<h2>Tambah Pelanggan</h2>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Telepon</label>
        <input type="text" name="telepon" class="form-control">
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
</form>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
