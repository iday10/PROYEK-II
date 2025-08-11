<?php
require_once 'includes/auth_check.php';
// Hanya Admin dan Staf yang boleh mengubah barang
check_role(['Admin', 'Staf']);
require_once 'includes/db_connect.php';

// Inisialisasi variabel
$nama_barang = $deskripsi = $jumlah = $category_id = '';
$errors = [];
$item_id = null;

// 1. PROSES SAAT FORMULIR DI-SUBMIT (METODE POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil ID dari hidden input
    $item_id = $_POST['id'];

    // Validasi input (sama seperti di add_item.php)
    if (empty(trim($_POST["nama_barang"]))) {
        $errors[] = "Nama barang wajib diisi.";
    } else {
        $nama_barang = trim($_POST["nama_barang"]);
    }
    if (empty($_POST["jumlah"])) {
        $errors[] = "Jumlah wajib diisi.";
    } elseif (!filter_var($_POST["jumlah"], FILTER_VALIDATE_INT) || $_POST["jumlah"] < 0) {
        $errors[] = "Jumlah harus berupa angka positif.";
    } else {
        $jumlah = $_POST["jumlah"];
    }
    if (empty($_POST["category_id"])) {
        $errors[] = "Kategori wajib dipilih.";
    } else {
        $category_id = $_POST["category_id"];
    }
    $deskripsi = trim($_POST["deskripsi"]);

    // Jika tidak ada error, update data di database
    if (empty($errors)) {
        $sql = "UPDATE items SET nama_barang = ?, deskripsi = ?, jumlah = ?, category_id = ? WHERE id = ?";

        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("ssiii", $nama_barang, $deskripsi, $jumlah, $category_id, $item_id);

            if ($stmt->execute()) {
                header("location: inventory.php");
                exit();
            } else {
                echo "Terjadi kesalahan. Silakan coba lagi nanti.";
            }
            $stmt->close();
        }
    }
} else {
    // 2. PROSES SAAT HALAMAN DIBUKA (METODE GET)
    // Cek apakah ID ada di URL
    if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
        $item_id = trim($_GET["id"]);

        $sql = "SELECT * FROM items WHERE id = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("i", $item_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $item = $result->fetch_assoc();
                // Isi variabel dengan data dari database untuk ditampilkan di form
                $nama_barang = $item['nama_barang'];
                $deskripsi = $item['deskripsi'];
                $jumlah = $item['jumlah'];
                $category_id = $item['category_id'];
            } else {
                // Jika ID tidak ditemukan, arahkan ke halaman error atau inventory
                header("location: inventory.php");
                exit();
            }
            $stmt->close();
        }
    } else {
        header("location: inventory.php");
        exit();
    }
}

// Mengambil daftar kategori untuk dropdown
$sql_categories = "SELECT * FROM categories ORDER BY nama_kategori ASC";
$result_categories = $mysqli->query($sql_categories);

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <h2>Ubah Data Barang</h2>
    <p>Silakan ubah data pada formulir di bawah ini.</p>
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
        <input type="hidden" name="id" value="<?php echo $item_id; ?>"/>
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
                        while ($category = $result_categories->fetch_assoc()) {
                            // Tambahkan 'selected' jika ID kategori cocok dengan data barang
                            $selected = ($category['id'] == $category_id) ? 'selected' : '';
                            echo "<option value='" . $category['id'] . "' " . $selected . ">" . htmlspecialchars($category['nama_kategori']) . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="inventory.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

</body>
</html>