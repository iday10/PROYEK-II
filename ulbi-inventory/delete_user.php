<?php
require_once 'includes/auth_check.php';
// Hanya Admin yang boleh menghapus
check_role(['Admin']);
require_once 'includes/db_connect.php';

// Cek apakah ID ada di URL dan bukan ID admin utama (ID 1)
if (isset($_GET["id"]) && !empty(trim($_GET["id"])) && $_GET['id'] != 1) {
    $sql = "DELETE FROM users WHERE id = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("i", $param_id);
        $param_id = trim($_GET["id"]);

        if ($stmt->execute()) {
            header("location: users.php");
            exit();
        } else {
            echo "Oops! Terjadi kesalahan.";
        }
        $stmt->close();
    }
} else {
    // Jika ID tidak valid atau mencoba menghapus admin utama, kembali
    header("location: users.php");
    exit();
}

$mysqli->close();
?>