<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_POST['email'], $_POST['password'])) {
    exit('Mohon isi kolom email dan password!');
}

$sql = "SELECT users.id, users.password, roles.nama_peran FROM users JOIN roles ON users.role_id = roles.id WHERE users.email = ?";
if ($stmt = $mysqli->prepare($sql)) {
    $stmt->bind_param('s', $_POST['email']);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $password_hash, $role);
        $stmt->fetch();
        if (password_verify($_POST['password'], $password_hash)) {
            session_regenerate_id();
            $_SESSION['loggedin'] = TRUE;
            $_SESSION['user_id'] = $id;
            $_SESSION['role'] = $role; // Peran dari DB: Admin, Staf, Supervisor
            header('Location: dashboard.php');
        } else {
            echo 'Email dan/atau password salah!';
        }
    } else {
        echo 'Email dan/atau password salah!';
    }
    $stmt->close();
}
$mysqli->close();
?>