<?php
require_once 'includes/auth_check.php';
// Hanya Admin dan Supervisor yang boleh melihat riwayat
check_role(['Admin', 'Supervisor']);
require_once 'includes/db_connect.php';

// Query untuk mengambil semua data transaksi dengan detail lengkap
// Kita menggunakan JOIN ke tabel items dan users untuk mendapatkan nama, bukan hanya ID
$sql = "SELECT 
            transactions.id,
            transactions.tanggal,
            items.nama_barang,
            users.nama AS nama_staf,
            transactions.tipe_transaksi,
            transactions.jumlah,
            transactions.stok_setelah_transaksi,
            transactions.nama_penerima,
            transactions.keperluan
        FROM transactions
        JOIN items ON transactions.item_id = items.id
        JOIN users ON transactions.user_id = users.id
        ORDER BY transactions.tanggal DESC"; // Urutkan dari yang paling baru

$result = $mysqli->query($sql);

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Riwayat Transaksi Barang</h2>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Tipe Transaksi</th>
                    <th>Jumlah</th>
                    <th>Sisa Stok</th> <th>Staf Pencatat</th>
                    <th>Penerima/Pengambil</th>
                    <th>Keperluan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // Beri warna baris berdasarkan tipe transaksi
                        $row_class = $row['tipe_transaksi'] == 'keluar' ? 'table-danger' : 'table-success';
                        echo "<tr class='" . $row_class . "'>";
                        echo "<td>" . htmlspecialchars($row['tanggal']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_barang']) . "</td>";
                        echo "<td>" . htmlspecialchars(ucfirst($row['tipe_transaksi'])) . "</td>"; // ucfirst untuk membuat huruf pertama kapital
                        echo "<td>" . htmlspecialchars($row['jumlah']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['stok_setelah_transaksi']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_staf']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_penerima']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['keperluan']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' class='text-center'>Belum ada riwayat transaksi.</td></tr>";
                }
                $mysqli->close();
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>