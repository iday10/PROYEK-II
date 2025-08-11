<?php
require_once 'includes/auth_check.php';
// Hanya Admin yang boleh mengubah data pengguna
check_role(['Admin']);
require_once 'includes/db_connect.php';

// Inisialisasi variabel
$nama = $email = $role_id = '';
$errors = [];
$user_id = null;

// Mengambil daftar peran (roles) untuk dropdown
$sql_roles = "SELECT * FROM roles WHERE nama_peran != 'Admin' ORDER BY nama_peran ASC";
$result_roles = $mysqli->query($sql_roles);

// Proses form jika metode adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['id'];
    // Validasi (mirip dengan add_user.php, tapi email tidak perlu dicek duplikat jika tidak berubah)
    if (empty(trim($_POST["nama"]))) { $errors[] = "Nama wajib diisi."; } else { $nama = trim($_POST["nama"]); }
    if (empty($_POST["role_id"])) { $errors[] = "Peran wajib dipilih."; } else { $role_id = $_POST["role_id"]; }
    $email = trim($_POST["email"]); // Email tidak bisa diubah untuk kesederhanaan

    // Logika untuk password: jika dikosongkan, password tidak diubah.
    if (!empty($_POST["password"])) {
        if (strlen($_POST["password"]) < 6) {
            $errors[] = "Password baru minimal harus 6 karakter.";
        } else {
            $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);
        }
    }

    if (empty($errors)) {
        // Jika password diisi, update password. Jika tidak, update data lainnya.
        if (!empty($password_hash)) {
            $sql = "UPDATE users SET nama = ?, role_id = ?, password = ? WHERE id = ?";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("sisi", $nama, $role_id, $password_hash, $user_id);
        } else {
            $sql = "UPDATE users SET nama = ?, role_id = ? WHERE id = ?";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param("sii", $nama, $role_id, $user_id);
        }

        if ($stmt->execute()) {
            header("location: users.php");
            exit();
        } else {
            echo "Terjadi kesalahan. Silakan coba lagi.";
        }
        $stmt->close();
    }

} else {
    // Proses saat halaman dibuka pertama kali (METODE GET)
    if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
        $user_id = trim($_GET["id"]);
        $sql = "SELECT nama, email, role_id FROM users WHERE id = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();
                $nama = $user['nama'];
                $email = $user['email'];
                $role_id = $user['role_id'];
            } else {
                header("location: users.php"); exit();
            }
            $stmt->close();
        }
    } else {
        header("location: users.php"); exit();
    }
}

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <h2>Ubah Data Pengguna</h2>
    <hr>

    <?php if (!empty($errors)) { /* Tampilkan error jika ada */ } ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <input type="hidden" name="id" value="<?php echo $user_id; ?>"/>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" id="nama" value="<?php echo htmlspecialchars($nama); ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email (Tidak dapat diubah)</label>
            <input type="email" name="email" class="form-control" id="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password Baru</label>
            <input type="password" name="password" class="form-control" id="password">
            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small>
        </div>
        <div class="mb-3">
            <label for="role_id" class="form-label">Peran</label>
            <select name="role_id" class="form-select" id="role_id" required>
                <option value="">-- Pilih Peran --</option>
                <?php
                if ($result_roles->num_rows > 0) {
                    while ($role = $result_roles->fetch_assoc()) {
                        $selected = ($role['id'] == $role_id) ? 'selected' : '';
                        echo "<option value='" . $role['id'] . "' " . $selected . ">" . htmlspecialchars($role['nama_peran']) . "</option>";
                    }
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="users.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>