<?php
// 1. Keamanan dan Koneksi
require_once 'includes/auth_check.php';
check_role(['Admin', 'Staf', 'Supervisor']); // Semua peran yang login boleh melihat detail
require_once 'includes/db_connect.php';

// 2. Validasi ID dari URL
// Kita menggunakan filter_input untuk keamanan tambahan
$item_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$item_id) {
    // Jika ID tidak valid atau tidak ada, hentikan eksekusi
    die("Error: ID Barang tidak valid.");
}

// 3. Ambil data barang dari database
$sql = "SELECT items.*, categories.nama_kategori 
        FROM items 
        LEFT JOIN categories ON items.category_id = categories.id 
        WHERE items.id = ?";

$item = null; // Inisialisasi variabel item

if ($stmt = $mysqli->prepare($sql)) {
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $item = $result->fetch_assoc();
    } else {
        // Jika tidak ada barang dengan ID tersebut
        die("Error: Barang tidak ditemukan.");
    }
    $stmt->close();
}
$mysqli->close();

// Panggil file header
require_once 'includes/header.php';
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h2>Detail Barang: <?php echo htmlspecialchars($item['nama_barang']); ?></h2>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    <p><strong>QR Code</strong></p>
                    <img src="<?php echo htmlspecialchars($item['qr_code_path']); ?>" alt="QR Code" class="img-fluid border">
                </div>
                <div class="col-md-8">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>ID Barang:</strong> <?php echo htmlspecialchars($item['id']); ?></li>
                        <li class="list-group-item"><strong>Kategori:</strong> <?php echo htmlspecialchars($item['nama_kategori']); ?></li>
                        <li class="list-group-item"><strong>Jumlah Stok Saat Ini:</strong> <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($item['jumlah']); ?></span></li>
                        <li class="list-group-item"><strong>Deskripsi:</strong><br><?php echo nl2br(htmlspecialchars($item['deskripsi'])); ?></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="inventory.php" class="btn btn-secondary">Kembali ke Daftar Inventaris</a>
        </div>
    </div>
</div>

<?php
// Panggil file footer
require_once 'includes/footer.php';
?>