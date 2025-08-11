<?php
require_once 'includes/auth_check.php';
// Hanya Admin yang boleh mengelola kategori
check_role(['Admin']);
require_once 'includes/db_connect.php';

// Query untuk mengambil semua data dari tabel categories
$sql = "SELECT * FROM categories ORDER BY id ASC";
$result = $mysqli->query($sql);

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manajemen Kategori</h2>
        <a href="add_category.php" class="btn btn-success">Tambah Kategori Baru</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_kategori']) . "</td>";
                    echo "<td>";
                    echo "<a href='edit_category.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm me-2'>Ubah</a>";
                    echo "<a href='delete_category.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Menghapus kategori akan berpengaruh pada barang terkait. Yakin?\");'>Hapus</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3' class='text-center'>Tidak ada data kategori.</td></tr>";
            }
            $mysqli->close();
            ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>