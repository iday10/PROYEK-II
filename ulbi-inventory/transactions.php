<?php
require_once 'includes/auth_check.php';
check_role(['Admin', 'Staf']);
require_once 'includes/header.php';
?>

<div class="container mt-4">
    <h2>Transaksi Barang</h2>
    <p>Gunakan pemindai untuk mencatat barang keluar (check-out) atau masuk (check-in).</p>
    <hr>

    <div class="row">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">Pemindai QR Code</div>
                <div class="card-body text-center">
                    <div style="width: 100%;" id="reader"></div>
                    <button id="scanButton" class="btn btn-primary mt-2">Mulai Pindai</button>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card">
                <div class="card-header">Detail Transaksi</div>
                <div class="card-body">
                    <div id="scanResult" class="alert alert-info">Arahkan kamera ke QR Code...</div>
                    
                    <form id="transactionForm" action="process_transaction.php" method="post" class="d-none">
                        <input type="hidden" name="item_id" id="item_id">
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" id="nama_barang" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok Saat Ini</label>
                            <input type="text" id="stok_saat_ini" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis Transaksi</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tipe_transaksi" id="checkout" value="keluar" checked>
                                    <label class="form-check-label" for="checkout">Keluar (Check-Out)</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tipe_transaksi" id="checkin" value="masuk">
                                    <label class="form-check-label" for="checkin">Masuk (Check-In)</label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" id="jumlah" required min="1">
                        </div>

                        <div class="mb-3">
                            <label for="nama_penerima" class="form-label">Nama Penerima/Pengambil</label>
                            <input type="text" name="nama_penerima" class="form-control" id="nama_penerima" required>
                        </div>
                        <div class="mb-3">
                            <label for="keperluan" class="form-label">Keperluan (Opsional)</label>
                            <textarea name="keperluan" class="form-control" id="keperluan" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Proses Transaksi</button>
                    </form> </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const scanButton = document.getElementById('scanButton');
        const scanResultDiv = document.getElementById('scanResult');
        const transactionForm = document.getElementById('transactionForm');
        let html5QrcodeScanner;

        function onScanSuccess(decodedText, decodedResult) {
            html5QrcodeScanner.clear();
            scanButton.textContent = "Pindai Lagi";

            try {
                const url = new URL(decodedText);
                const itemId = url.searchParams.get('id');

                if (itemId) {
                    scanResultDiv.className = 'alert alert-success';
                    scanResultDiv.textContent = 'Kode terdeteksi! Mengambil detail barang...';
                    
                    fetch(`get_item_details.php?id=${itemId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                document.getElementById('item_id').value = itemId;
                                document.getElementById('nama_barang').value = data.nama_barang;
                                document.getElementById('stok_saat_ini').value = data.jumlah;
                                transactionForm.classList.remove('d-none');
                            } else {
                                scanResultDiv.className = 'alert alert-danger';
                                scanResultDiv.textContent = `Error: ${data.message}`;
                            }
                        });
                } else {
                    throw new Error("URL tidak mengandung parameter ID.");
                }
            } catch (e) {
                scanResultDiv.className = 'alert alert-danger';
                scanResultDiv.textContent = 'Error: QR Code tidak valid atau tidak mengandung URL yang benar.';
            }
        }

        scanButton.addEventListener('click', function() {
            scanResultDiv.className = 'alert alert-info';
            scanResultDiv.textContent = 'Arahkan kamera ke QR Code...';
            transactionForm.classList.add('d-none');

            html5QrcodeScanner = new Html5QrcodeScanner(
                "reader", { fps: 10, qrbox: {width: 250, height: 250} });
            html5QrcodeScanner.render(onScanSuccess, (error) => {});
        });
    });
</script>

<?php require_once 'includes/footer.php'; ?>