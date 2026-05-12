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

$id = (int) $_GET['id'];
$data = mysqli_query($connection, "SELECT * FROM pelanggan WHERE id_pelanggan=$id");
$pelanggan = mysqli_fetch_assoc($data);

if (!$pelanggan) {
    die("Data pelanggan tidak ditemukan");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = sanitize($_POST['nama_pelanggan']);
    $alamat = sanitize($_POST['alamat']);
    $telp   = sanitize($_POST['telepon']);

    mysqli_query(
        $connection,
        "UPDATE pelanggan
         SET nama_pelanggan='$nama', alamat='$alamat', telepon='$telp'
         WHERE id_pelanggan=$id"
    );

    header("Location: index.php");
    exit;
}
?>

<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>

<h2>Edit Pelanggan</h2>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" class="form-control"
               value="<?= htmlspecialchars($pelanggan['nama_pelanggan']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control"><?= htmlspecialchars($pelanggan['alamat']) ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Telepon</label>
        <input type="text" name="telepon" class="form-control"
               value="<?= htmlspecialchars($pelanggan['telepon']) ?>">
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
</form>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
