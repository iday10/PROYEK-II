<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Inventaris ULBI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">Inventaris ULBI</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="inventory.php">Inventaris</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="transactions.php">Transaksi</a>
                    </li>

                    <?php if ($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Supervisor'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="history.php">Riwayat Transaksi</a>
                    </li>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] == 'Admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="users.php">Manajemen Pengguna</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">Manajemen Kategori</a>
                    </li>
                    <?php endif; ?>
                </ul>
                <span class="navbar-text me-3">
                    Login sebagai: <?php echo htmlspecialchars($_SESSION['role']); ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light">Logout</a>
            </div>
        </div>  
    </nav>