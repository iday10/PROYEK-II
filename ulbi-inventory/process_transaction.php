<?php
// Tampilkan semua error untuk debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'includes/auth_check.php';
check_role(['Admin', 'Staf']);
require_once 'includes/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_id = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
    $tipe_transaksi = $_POST['tipe_transaksi'] ?? '';
    $jumlah_transaksi = filter_input(INPUT_POST, 'jumlah', FILTER_VALIDATE_INT);
    $nama_penerima = trim($_POST['nama_penerima'] ?? '');
    $keperluan = trim($_POST['keperluan'] ?? '');
    $user_id = $_SESSION['user_id'];

    if (!$item_id || !$jumlah_transaksi || $jumlah_transaksi <= 0 || !in_array($tipe_transaksi, ['masuk', 'keluar']) || empty($nama_penerima)) {
        die("Error: Data input tidak lengkap atau tidak valid. Silakan kembali dan coba lagi.");
    }

    $mysqli->begin_transaction();
    try {
        $sql_get_stock = "SELECT jumlah FROM items WHERE id = ? FOR UPDATE";
        $stmt_get = $mysqli->prepare($sql_get_stock);
        $stmt_get->bind_param("i", $item_id);
        if (!$stmt_get->execute()) { throw new Exception("Gagal mengambil data stok: " . $stmt_get->error); }
        $result = $stmt_get->get_result();
        if ($result->num_rows === 0) { throw new Exception("Barang tidak ditemukan."); }
        $stok_saat_ini = $result->fetch_assoc()['jumlah'];
        $stmt_get->close();

        if ($tipe_transaksi == 'keluar' && $stok_saat_ini < $jumlah_transaksi) {
            throw new Exception("Stok tidak mencukupi. Stok tersedia: " . $stok_saat_ini);
        }

        $stok_baru = ($tipe_transaksi == 'keluar') ? ($stok_saat_ini - $jumlah_transaksi) : ($stok_saat_ini + $jumlah_transaksi);

        $sql_update_stock = "UPDATE items SET jumlah = ? WHERE id = ?";
        $stmt_update = $mysqli->prepare($sql_update_stock);
        $stmt_update->bind_param("ii", $stok_baru, $item_id);
        if (!$stmt_update->execute()) { throw new Exception("Gagal memperbarui stok: " . $stmt_update->error); }
        $stmt_update->close();

        $sql_insert_transaction = "INSERT INTO transactions (item_id, user_id, tipe_transaksi, jumlah, stok_setelah_transaksi, nama_penerima, keperluan) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt_insert = $mysqli->prepare($sql_insert_transaction);
        $stmt_insert->bind_param("iisisss", $item_id, $user_id, $tipe_transaksi, $jumlah_transaksi, $stok_baru, $nama_penerima, $keperluan);
        if (!$stmt_insert->execute()) { throw new Exception("Gagal mencatat transaksi: " . $stmt_insert->error); }
        $stmt_insert->close();

        $mysqli->commit();
        header("location: inventory.php");
        exit();

    } catch (Exception $e) {
        $mysqli->rollback();
        die("Error Transaksi: " . $e->getMessage());
    }
}
?>