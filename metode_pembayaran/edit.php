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

$id = (int) $_GET['id'];
$data = mysqli_query(
    $connection,
    "SELECT * FROM metode_pembayaran WHERE id_metode=$id"
);
$metode = mysqli_fetch_assoc($data);

if (!$metode) {
    die("Data metode pembayaran tidak ditemukan");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama_metode']);

    mysqli_query(
        $connection,
        "UPDATE metode_pembayaran 
         SET nama_metode='$nama'
         WHERE id_metode=$id"
    );

    header("Location: index.php");
    exit;
}
?>

<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>

<h2>Edit Metode Pembayaran</h2>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Nama Metode</label>
        <input type="text" name="nama_metode" class="form-control"
               value="<?= htmlspecialchars($metode['nama_metode']) ?>" required>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
</form>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
