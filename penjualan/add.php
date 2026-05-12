<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';
requireAuth();
requireModuleAccess('penjualan');
require_once '../config/database.php';
$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token.');
    }
    $nomor_bukti_post = trim($_POST['nomor_bukti'] ?? '');
    $tanggal_post = trim($_POST['tanggal'] ?? '');
    $total_val = 0;
    $status_val = 'TAGIHAN';
    if (empty($nomor_bukti_post) || empty($tanggal_post)) {
        $error = "Semua field wajib diisi.";
    }
    if (!$error) {
        $stmt = mysqli_prepare($connection, "INSERT INTO `penjualan` (`nomor_bukti`, `tanggal`, `total_bayar`, `status_bayar`) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssis", $nomor_bukti_post, $tanggal_post, $total_val, $status_val);
        if (mysqli_stmt_execute($stmt)) {
            $new_id = mysqli_insert_id($connection);
            header("Location: detail.php?id=$new_id");
            exit();
        } else {
            $error = "Gagal menyimpan penjualan.";
        }
        mysqli_stmt_close($stmt);
    }
}
$csrfToken = generateCSRFToken();
$nomor_bukti = uniqid();
?>
<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>
<h2>Tambah Penjualan</h2>
<?php if ($error): ?>
<?= showAlert($error, 'danger') ?>
<?php endif; ?>
<form method="POST">
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                <div class="mb-3">
<label class="form-label">Nomor Bukti*</label>
<input type="text" name="nomor_bukti" value="<?= $nomor_bukti; ?>" class="form-control" required>
</div>
                <div class="mb-3">
<label class="form-label">Tanggal*</label>
<input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>"  required>
</div>
<button type="submit" class="btn btn-primary">Simpan Penjualan</button>
<a href="index.php" class="btn btn-secondary">Batal</a>
</form>
<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
