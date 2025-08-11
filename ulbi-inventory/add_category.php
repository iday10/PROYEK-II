<?php
require_once 'includes/auth_check.php';
// Hanya Admin yang boleh menambah kategori
check_role(['Admin']);
require_once 'includes/db_connect.php';

// Inisialisasi variabel
$nama_kategori = '';
$error = '';

// Proses form jika metode adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi Nama Kategori
    if (empty(trim($_POST["nama_kategori"]))) {
        $error = "Nama kategori wajib diisi.";
    } else {
        // Cek apakah nama kategori sudah ada
        $sql_check = "SELECT id FROM categories WHERE nama_kategori = ?";
        if ($stmt_check = $mysqli->prepare($sql_check)) {
            $stmt_check->bind_param("s", $_POST["nama_kategori"]);
            $stmt_check->execute();
            $stmt_check->store_result();
            if ($stmt_check->num_rows > 0) {
                $error = "Nama kategori ini sudah ada.";
            } else {
                $nama_kategori = trim($_POST["nama_kategori"]);
            }
            $stmt_check->close();
        }
    }

    // Jika tidak ada error, masukkan data ke database
    if (empty($error)) {
        $sql = "INSERT INTO categories (nama_kategori) VALUES (?)";

        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("s", $nama_kategori);

            if ($stmt->execute()) {
                header("location: categories.php");
                exit();
            } else {
                $error = "Terjadi kesalahan. Silakan coba lagi nanti.";
            }
            $stmt->close();
        }
    }
    $mysqli->close();
}

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <h2>Tambah Kategori Baru</h2>
    <p>Isi formulir untuk menambahkan kategori barang baru.</p>
    <hr>

    <?php
    // Tampilkan pesan error jika ada
    if (!empty($error)) {
        echo '<div class="alert alert-danger">' . htmlspecialchars($error) . '</div>';
    }
    ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="mb-3">
            <label for="nama_kategori" class="form-label">Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" id="nama_kategori" value="<?php echo htmlspecialchars($nama_kategori); ?>" required>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-success">Simpan Kategori</button>
            <a href="categories.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>