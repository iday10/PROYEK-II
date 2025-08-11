<?php
require_once 'includes/auth_check.php';
// Hanya Admin yang boleh menghapus
check_role(['Admin']);
require_once 'includes/db_connect.php';

// Cek apakah ID ada di URL
if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    // PENTING: Cek dulu apakah kategori ini masih digunakan oleh item
    $sql_check = "SELECT id FROM items WHERE category_id = ?";
    if($stmt_check = $mysqli->prepare($sql_check)){
        $stmt_check->bind_param("i", $_GET["id"]);
        $stmt_check->execute();
        $stmt_check->store_result();

        if($stmt_check->num_rows > 0){
            // Jika masih digunakan, jangan hapus. Beri pesan error.
            // Anda bisa membuat halaman error yang lebih bagus nanti.
            die("Error: Kategori ini tidak dapat dihapus karena masih digunakan oleh beberapa barang.");
        }
        $stmt_check->close();
    }

    // Jika tidak digunakan, lanjutkan proses hapus
    $sql = "DELETE FROM categories WHERE id = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("i", $param_id);
        $param_id = trim($_GET["id"]);

        if ($stmt->execute()) {
            header("location: categories.php");
            exit();
        } else {
            echo "Oops! Terjadi kesalahan.";
        }
        $stmt->close();
    }
} else {
    header("location: categories.php");
    exit();
}

$mysqli->close();
?>