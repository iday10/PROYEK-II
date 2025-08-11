<?php
require_once 'includes/auth_check.php';
// Hanya Admin yang boleh menambah pengguna baru
check_role(['Admin']);
require_once 'includes/db_connect.php';

// Inisialisasi variabel
$nama = $email = $role_id = '';
$errors = [];

// Mengambil daftar peran (roles) untuk dropdown
$sql_roles = "SELECT * FROM roles ORDER BY nama_peran ASC";
$result_roles = $mysqli->query($sql_roles);

// Proses form jika metode adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi Nama
    if (empty(trim($_POST["nama"]))) {
        $errors[] = "Nama wajib diisi.";
    } else {
        $nama = trim($_POST["nama"]);
    }

    // Validasi Email
    if (empty(trim($_POST["email"]))) {
        $errors[] = "Email wajib diisi.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    } else {
        // Cek apakah email sudah terdaftar
        $sql_check_email = "SELECT id FROM users WHERE email = ?";
        if ($stmt_check = $mysqli->prepare($sql_check_email)) {
            $stmt_check->bind_param("s", $_POST["email"]);
            $stmt_check->execute();
            $stmt_check->store_result();
            if ($stmt_check->num_rows > 0) {
                $errors[] = "Email ini sudah terdaftar.";
            }
            $stmt_check->close();
        }
        $email = trim($_POST["email"]);
    }

    // Validasi Password
    if (empty($_POST["password"])) {
        $errors[] = "Password wajib diisi.";
    } elseif (strlen($_POST["password"]) < 6) {
        $errors[] = "Password minimal harus 6 karakter.";
    } else {
        // Hash password untuk keamanan
        $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);
    }

    // Validasi Peran
    if (empty($_POST["role_id"])) {
        $errors[] = "Peran wajib dipilih.";
    } else {
        $role_id = $_POST["role_id"];
    }

    // Jika tidak ada error, masukkan data ke database
    if (empty($errors)) {
        $sql = "INSERT INTO users (nama, email, password, role_id) VALUES (?, ?, ?, ?)";

        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("sssi", $nama, $email, $password_hash, $role_id);

            if ($stmt->execute()) {
                header("location: users.php");
                exit();
            } else {
                echo "Terjadi kesalahan. Silakan coba lagi nanti.";
            }
            $stmt->close();
        }
    }
}

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <h2>Tambah Pengguna Baru</h2>
    <p>Isi formulir untuk mendaftarkan pengguna baru ke dalam sistem.</p>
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
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" id="nama" value="<?php echo htmlspecialchars($nama); ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" name="email" class="form-control" id="email" value="<?php echo htmlspecialchars($email); ?>" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="password" required>
        </div>
        <div class="mb-3">
            <label for="role_id" class="form-label">Peran</label>
            <select name="role_id" class="form-select" id="role_id" required>
                <option value="">-- Pilih Peran --</option>
                <?php
                if ($result_roles->num_rows > 0) {
                    while ($role = $result_roles->fetch_assoc()) {
                        // Opsi ini agar peran "Admin" tidak bisa dibuat lagi secara sembarangan
                        if ($role['nama_peran'] != 'Admin') {
                            echo "<option value='" . $role['id'] . "'>" . htmlspecialchars($role['nama_peran']) . "</option>";
                        }
                    }
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-success">Simpan Pengguna</button>
            <a href="users.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>