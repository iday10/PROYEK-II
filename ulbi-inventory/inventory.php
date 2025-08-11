<?php
require_once 'includes/auth_check.php';
// Pastikan nama peran sesuai dengan yang ada di database (huruf besar di awal)
check_role(['Admin', 'Staf', 'Supervisor']);
require_once 'includes/db_connect.php';

// Siapkan query untuk mengambil semua data barang
$sql = "SELECT items.id, items.nama_barang, items.jumlah, items.qr_code_path, categories.nama_kategori 
        FROM items 
        LEFT JOIN categories ON items.category_id = categories.id 
        ORDER BY items.id DESC";
$result = $mysqli->query($sql);

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manajemen Inventaris</h2>
        <a href="add_item.php" class="btn btn-primary">Tambah Barang Baru</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Jumlah Stok</th>
                <th>QR Code</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                // Loop untuk menampilkan setiap baris data
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    // PERBAIKAN 2: Pastikan jumlah <td> sesuai (6 sel)
                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_barang']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_kategori']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['jumlah']) . "</td>";
                    echo "<td>"; // Sel untuk QR Code
                    if (!empty($row['qr_code_path'])) {
                        echo "<a href='" . htmlspecialchars($row['qr_code_path']) . "' target='_blank' class='btn btn-info btn-sm'>Lihat</a>";
                    } else {
                        echo "N/A";
                    }
                    echo "</td>";
                    echo "<td>"; // Sel untuk Aksi
                    echo "    <a href='edit_item.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm'>Ubah</a> ";
                    echo "    <a href='delete_item.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Apakah Anda yakin?\");'>Hapus</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                // PERBAIKAN 3: Pastikan colspan sesuai (6 kolom)
                echo "<tr><td colspan='6' class='text-center'>Belum ada data barang.</td></tr>";
            }
            $mysqli->close();
            ?>
        </tbody>
    </table>
</div>

</body>
</html>