<?php
session_start();
require_once '../lib/functions.php';
require_once '../lib/auth.php';

requireAuth();
requireModuleAccess('penjualan_detail');

require_once '../config/database.php';

$id = (int) ($_GET['id'] ?? 0);
if (!$id) redirect('index.php');

$stmt = mysqli_prepare($connection, "SELECT id, penjualan_id, barang_id, qty, harga, subtotal FROM `penjualan_detail` WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$penjualan detail = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$penjualan detail) {
    redirect('index.php');
}

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $penjualan_id_post = trim($_POST['penjualan_id'] ?? '');
    $barang_id_post = trim($_POST['barang_id'] ?? '');
    $qty_post = trim($_POST['qty'] ?? '');
    $harga_post = trim($_POST['harga'] ?? '');
    $subtotal_post = trim($_POST['subtotal'] ?? '');
    if (empty($penjualan_id_post) || empty($barang_id_post) || empty($harga_post) || empty($subtotal_post)) {
        $error = "Penjualan Id dan Barang Id dan Harga dan Subtotal wajib diisi.";
    }
    if (!$error) {
        $stmt = mysqli_prepare($connection, "UPDATE `penjualan_detail` SET `penjualan_id` = ?, `barang_id` = ?, `qty` = ?, `harga` = ?, `subtotal` = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "iiiddi", $penjualan_id_post, $barang_id_post, $qty_post, $harga_post, $subtotal_post, $id);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Penjualan Detail berhasil diperbarui.";
            mysqli_stmt_close($stmt);
            $stmt = mysqli_prepare($connection, "SELECT id, penjualan_id, barang_id, qty, harga, subtotal FROM `penjualan_detail` WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $penjualan detail = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'index.php';
                }, 2000);
            </script>";
        } else {
            $error = "Gagal memperbarui: " . mysqli_error($connection);
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<?php include '../views/'.$THEME.'/header.php'; ?>
<?php include '../views/'.$THEME.'/sidebar.php'; ?>
<?php include '../views/'.$THEME.'/topnav.php'; ?>
<?php include '../views/'.$THEME.'/upper_block.php'; ?>

            <h2>Edit Penjualan Detail</h2>
            <?php if ($error): ?>
                <?= showAlert($error, 'danger') ?>
            <?php endif; ?>
            <?php if ($success): ?>
                <?= showAlert($success, 'success') ?>
            <?php endif; ?>
            <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Penjualan Id*</label>
                        <input type="number" name="penjualan_id" class="form-control" value="<?= $penjualan detail['penjualan_id'] ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Barang Id*</label>
                        <input type="number" name="barang_id" class="form-control" value="<?= $penjualan detail['barang_id'] ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Qty</label>
                        <input type="number" name="qty" class="form-control" value="<?= $penjualan detail['qty'] ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga*</label>
                        <input type="text" name="harga" class="form-control" value="<?= htmlspecialchars($penjualan detail['harga']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtotal*</label>
                        <input type="text" name="subtotal" class="form-control" value="<?= htmlspecialchars($penjualan detail['subtotal']) ?>">
                    </div>
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>


<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
