<?php
require_once 'includes/auth_check.php';
// Halaman ini SUPER RESTRICTED, hanya untuk Admin
check_role(['Admin']);
require_once 'includes/db_connect.php';

// Query untuk mengambil semua pengguna beserta nama perannya
$sql = "SELECT users.id, users.nama, users.email, roles.nama_peran 
        FROM users 
        JOIN roles ON users.role_id = roles.id 
        ORDER BY users.id ASC";
$result = $mysqli->query($sql);

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manajemen Pengguna</h2>
        <a href="add_user.php" class="btn btn-success">Tambah Pengguna Baru</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Peran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                    echo "<td><span class='badge bg-info'>" . htmlspecialchars($row['nama_peran']) . "</span></td>";
                    echo "<td>";
                    // Jangan biarkan admin menghapus/mengedit dirinya sendiri (user ID 1)
                    if ($row['id'] != 1) {
                        echo "<a href='edit_user.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm me-2'>Ubah</a>";
                        echo "<a href='delete_user.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Apakah Anda yakin ingin menghapus pengguna ini?\");'>Hapus</a>";
                    } else {
                        echo "Tidak ada aksi";
                    }
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='text-center'>Tidak ada data pengguna.</td></tr>";
            }
            $mysqli->close();
            ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>