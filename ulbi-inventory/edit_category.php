<?php
require_once 'includes/auth_check.php';
// Hanya Admin yang boleh mengubah kategori
check_role(['Admin']);
require_once 'includes/db_connect.php';

// Inisialisasi variabel
$nama_kategori = '';
$error = '';
$category_id = null;

// Proses form jika metode adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_id = $_POST['id'];

    // Validasi (mirip dengan add_category.php)
    if (empty(trim($_POST["nama_kategori"]))) {
        $error = "Nama kategori wajib diisi.";
    } else {
        $nama_kategori = trim($_POST["nama_kategori"]);
    }

    // Jika tidak ada error, update data di database
    if (empty($error)) {
        $sql = "UPDATE categories SET nama_kategori = ? WHERE id = ?";

        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("si", $nama_kategori, $category_id);

            if ($stmt->execute()) {
                header("location: categories.php");
                exit();
            } else {
                $error = "Terjadi kesalahan. Silakan coba lagi.";
            }
            $stmt->close();
        }
    }
} else {
    // Proses saat halaman dibuka pertama kali (METODE GET)
    if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
        $category_id = trim($_GET["id"]);
        $sql = "SELECT nama_kategori FROM categories WHERE id = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("i", $category_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 1) {
                $category = $result->fetch_assoc();
                $nama_kategori = $category['nama_kategori'];
            } else {
                header("location: categories.php"); exit();
            }
            $stmt->close();
        }
    } else {
        header("location: categories.php"); exit();
    }
}

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <h2>Ubah Kategori</h2>
    <hr>

    <?php
    if (!empty($error)) {
        echo '<div class="alert alert-danger">' . htmlspecialchars($error) . '</div>';
    }
    ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <input type="hidden" name="id" value="<?php echo $category_id; ?>"/>
        <div class="mb-3">
            <label for="nama_kategori" class="form-label">Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" id="nama_kategori" value="<?php echo htmlspecialchars($nama_kategori); ?>" required>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="categories.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>