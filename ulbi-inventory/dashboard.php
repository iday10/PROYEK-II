<?php
require_once 'includes/auth_check.php';
check_role(['Admin', 'Staf', 'Supervisor']);

require_once 'includes/db_connect.php';

// Ambil data untuk KPI cards
$total_items_query = $mysqli->query("SELECT COUNT(id) as count FROM items");
$total_items = $total_items_query->fetch_assoc()['count'];

$total_stock_query = $mysqli->query("SELECT SUM(jumlah) as sum FROM items");
$total_stock = $total_stock_query->fetch_assoc()['sum'];

$low_stock_query = $mysqli->query("SELECT COUNT(id) as count FROM items WHERE jumlah < 10");
$low_stock_items = $low_stock_query->fetch_assoc()['count'];

$transactions_query = $mysqli->query("SELECT COUNT(id) as count FROM transactions WHERE MONTH(tanggal) = MONTH(CURRENT_DATE()) AND YEAR(tanggal) = YEAR(CURRENT_DATE())");
$transactions_this_month = $transactions_query->fetch_assoc()['count'];

$low_stock_list_query = $mysqli->query("SELECT id, nama_barang, jumlah FROM items WHERE jumlah < 10 ORDER BY jumlah ASC");

require_once 'includes/header.php';
?>

<div class="container mt-4">
    <h1 class="mb-4">Dashboard Analitik</h1>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Jenis Barang</h5>
                    <p class="card-text fs-4 fw-bold"><?php echo $total_items; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Stok Keseluruhan</h5>
                    <p class="card-text fs-4 fw-bold"><?php echo $total_stock ?? 0; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger shadow">
                <div class="card-body">
                    <h5 class="card-title">Barang Segera Habis (<10)</h5>
                    <p class="card-text fs-4 fw-bold"><?php echo $low_stock_items; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-dark bg-warning shadow">
                <div class="card-body">
                    <h5 class="card-title">Transaksi Bulan Ini</h5>
                    <p class="card-text fs-4 fw-bold"><?php echo $transactions_this_month; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Grafik Transaksi Keluar (6 Bulan Terakhir)</h5>
                    <canvas id="transactionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header">
                Notifikasi Barang dengan Stok Rendah
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr><th>Nama Barang</th><th>Sisa Stok</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php if ($low_stock_list_query && $low_stock_list_query->num_rows > 0): ?>
                            <?php while($item = $low_stock_list_query->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['nama_barang']); ?></td>
                                <td><span class="badge bg-danger"><?php echo $item['jumlah']; ?></span></td>
                                <td><a href="edit_item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-warning">Kelola</a></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center">Tidak ada barang dengan stok rendah.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Logika untuk mengambil data dan membuat grafik
    document.addEventListener('DOMContentLoaded', function () {
        fetch('chart_data.php')
            .then(response => response.json())
            .then(data => {
                const ctx = document.getElementById('transactionChart').getContext('2d');
                const transactionChart = new Chart(ctx, {
                    type: 'bar', // Tipe grafik: bar, line, pie
                    data: {
                        labels: data.labels, // Label bulan dari PHP
                        datasets: [{
                            label: 'Jumlah Transaksi Keluar',
                            data: data.values, // Jumlah transaksi dari PHP
                            backgroundColor: 'rgba(0, 123, 255, 0.5)',
                            borderColor: 'rgba(0, 123, 255, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    // Pastikan sumbu Y hanya menampilkan angka bulat
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching chart data:', error));
    });
</script>

<?php
require_once 'includes/footer.php';
?>