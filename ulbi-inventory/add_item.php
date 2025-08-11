<?php
require_once 'includes/auth_check.php';
// Hanya Admin dan Staf yang boleh menambah barang
check_role(['Admin', 'Staf']);
require_once 'includes/db_connect.php';

// Pindahkan 'use' ke bagian paling atas
require_once 'vendor/autoload.php';
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

// Inisialisasi variabel
$nama_barang = $deskripsi = $jumlah = $category_id = '';
$errors = [];

// Mengambil daftar kategori untuk dropdown
$sql_categories = "SELECT * FROM categories ORDER BY nama_kategori ASC";
$result_categories = $mysqli->query($sql_categories);

// Proses form jika metode adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi input
    if (empty(trim($_POST["nama_barang"]))) { $errors[] = "Nama barang wajib diisi."; } else { $nama_barang = trim($_POST["nama_barang"]); }
    if (empty($_POST["jumlah"])) { $errors[] = "Jumlah wajib diisi."; } elseif (!filter_var($_POST["jumlah"], FILTER_VALIDATE_INT) || $_POST["jumlah"] < 0) { $errors[] = "Jumlah harus berupa angka positif."; } else { $jumlah = $_POST["jumlah"]; }
    if (empty($_POST["category_id"])) { $errors[] = "Kategori wajib dipilih."; } else { $category_id = $_POST["category_id"]; }
    $deskripsi = trim($_POST["deskripsi"]);

    // Jika tidak ada error, masukkan data ke database
    if (empty($errors)) {
        $sql = "INSERT INTO items (nama_barang, deskripsi, jumlah, category_id) VALUES (?, ?, ?, ?)";
        
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("ssii", $nama_barang, $deskripsi, $jumlah, $category_id);
            
            if ($stmt->execute()) {
                // ========== MULAI LOGIKA QR CODE (VERSI SVG) ==========
                $item_id = $mysqli->insert_id;
                $options = new QROptions(['outputType' => QRCode::OUTPUT_MARKUP_SVG, 'eccLevel' => QRCode::ECC_L]);
                $data = 'http://localhost/ulbi-inventory/item_detail.php?id=' . $item_id;
                $qr_code_path = 'qrcodes/item_' . $item_id . '.svg';
                $qrcode = new QRCode($options);
                $qrcode->render($data, $qr_code_path);

                // Update path QR code ke database
                $sql_update_qr = "UPDATE items SET qr_code_path = ? WHERE id = ?";
                if ($stmt_qr = $mysqli->prepare($sql_update_qr)) {
                    $stmt_qr->bind_param("si", $qr_code_path, $item_id);
                    $stmt_qr->execute();
                    $stmt_qr->close();
                }
                // ========== SELESAI LOGIKA QR CODE ==========
                
                header("location: inventory.php");
                exit();
            } else {
                echo "Terjadi kesalahan saat menyimpan data.";
            }
            $stmt->close();
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <h2>Tambah Barang Baru</h2>
    <p>Silakan isi formulir di bawah ini untuk menambahkan barang baru ke dalam inventaris.</p>
    <hr>

    <?php
    if (!empty($errors)) {
        echo '<div class="alert alert-danger">';
        foreach ($errors as $error) {
            echo '<p class="mb-0">' . htmlspecialchars($error) . '</p>';
        }
        echo '</div>';
    }
    ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="mb-3">
            <label for="nama_barang" class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" id="nama_barang" value="<?php echo htmlspecialchars($nama_barang); ?>" required>
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi (Opsional)</label>
            <textarea name="deskripsi" class="form-control" id="deskripsi" rows="3"><?php echo htmlspecialchars($deskripsi); ?></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="jumlah" class="form-label">Jumlah Stok</label>
                <input type="number" name="jumlah" class="form-control" id="jumlah" value="<?php echo htmlspecialchars($jumlah); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select name="category_id" class="form-select" id="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    if ($result_categories->num_rows > 0) {
                        mysqli_data_seek($result_categories, 0);
                        while ($category = $result_categories->fetch_assoc()) {
                            echo "<option value='" . $category['id'] . "'>" . htmlspecialchars($category['nama_kategori']) . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Simpan Barang</button>
            <a href="inventory.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

</body>
</html>