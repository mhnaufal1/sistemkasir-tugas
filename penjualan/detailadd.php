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
$master_id = (int)($_GET['penjualan_id'] ?? 0);
if (!$master_id) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) die('Invalid CSRF token.');
    $barang_id = trim($_POST['barang_id'] ?? '');
    $qty = trim($_POST['qty'] ?? '');
    // Initialize variables
    $qty = 0;
    $ref_id = 0;
    $harga = 0;
    $count_val = 0;
    
    // Get values from POST
    $qty = (float)($_POST['qty'] ?? 0);
    $ref_id = (int)($_POST['barang_id'] ?? 0);
    
    if ($ref_id <= 0) {
        $error = "Pilih Barang Id terlebih dahulu.";
    } else {
        $harga = (float)getFieldValue('barang', 'harga', 'id', $ref_id);
        $count_val = $qty * $harga;
    }
    
    if (empty($barang_id)) {
        $error = "Barang Id wajib diisi.";
    }
    
    if (!$error) {

        
        if (!$error) {
            // Prepare INSERT statement
            $stmt = mysqli_prepare($connection, "INSERT INTO `penjualan_detail` (`barang_id`, `qty`, `harga`, `subtotal`, `penjualan_id`) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "iiddi", $barang_id, $qty, $harga, $count_val, $master_id);
            
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);

        // Update master total
        $total = mysqli_query($connection, "SELECT SUM(`subtotal`) as total FROM `penjualan_detail` WHERE `penjualan_id` = $master_id");
        $total_count = mysqli_fetch_assoc($total)['total'] ?? 0;
        mysqli_query($connection, "UPDATE `penjualan` SET `total_bayar` = $total_count WHERE id = $master_id");
                redirect(dirname($_SERVER['SCRIPT_NAME']) . "/detail.php?id=$master_id");
                exit();
            } else {
                $error = "Gagal menyimpan item: " . mysqli_error($connection);
            }
        }
    }
}
$csrfToken = generateCSRFToken();
?>
<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>
<h2>Tambah Item ke Penjualan</h2>
<?php if ($error): ?>
<?= showAlert($error, 'danger') ?>
<?php endif; ?>
<form method="POST">
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
<input type="hidden" name="penjualan_id" value="<?= $master_id ?>">
                <div class="mb-3">
<label class="form-label">Barang Id*</label>
<?php
echo dropdownFromTable(
'barang',               // table name
'id',          // value field
'nama_barang',          // label field
'',         // selected
'barang_id',                 // HTML name
'-- Pilih Barang --', // placeholder
'kode_barang'           // order by
); ?>
</div>
                <div class="mb-3">
<label class="form-label">Qty</label>
<input type="number" name="qty" class="form-control">
</div>
<button type="submit" class="btn btn-primary">Tambah Item</button>
<a href="detail.php?id=<?= $master_id ?>" class="btn btn-secondary">Batal</a>
</form>
<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
