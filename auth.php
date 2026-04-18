<?php
session_start();
include 'db_connect.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if(empty($username) || empty($password)) {
     header("Location: index.php?pesan=Data tidak lengkap");
     exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) { 
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        header("Location: index.php?pesan=Username atau Password Salah");
        exit;
    }
} catch (Exception $e) {
    // Jika terjadi error (misal tabel belum ada), arahkan untuk setup
    header("Location: setup_db.php");
    exit;
}
?>