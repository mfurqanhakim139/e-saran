<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database - UGK E-Saran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="text-center mb-4">
         <i class="bi bi-building-fill fs-1 text-primary"></i>
         <h2 class="fw-bold text-primary">UGK</h2>
         <h5 class="text-muted">System Setup</h5>
    </div>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "db_saran_v2";

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Buat Database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $db_name");
    echo "<p class='text-success'><i class='bi bi-check-circle'></i> Database '$db_name' siap.</p>";
    
    // 2. Pilih Database
    $pdo->exec("USE $db_name");

    // 3. Buat Tabel Users
    $sql_users = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        nama_lengkap VARCHAR(100),
        role ENUM('mahasiswa', 'dosen', 'tendik', 'yayasan') NOT NULL
    )";
    $pdo->exec($sql_users);
    echo "<p class='text-success'><i class='bi bi-check-circle'></i> Tabel 'users' siap.</p>";

    // 4. Buat Tabel Saran
    $sql_saran = "CREATE TABLE IF NOT EXISTS saran (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        isi_saran TEXT,
        kategori VARCHAR(50),
        tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql_saran);
    echo "<p class='text-success'><i class='bi bi-check-circle'></i> Tabel 'saran' siap.</p>";

    // 5. Insert Dummy Users
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    if ($stmt->fetchColumn() == 0) {
        $passHash = password_hash('123', PASSWORD_DEFAULT);
        $sql_insert = "INSERT INTO users (username, password, nama_lengkap, role) VALUES 
            ('mhs', '$passHash', 'Budi Mahasiswa', 'mahasiswa'),
            ('dosen', '$passHash', 'Dr. Agus', 'dosen'),
            ('tendik', '$passHash', 'Siti Staff', 'tendik'),
            ('yayasan', '$passHash', 'Bapak Ketua', 'yayasan')";
        $pdo->exec($sql_insert);
        echo "<p class='text-info'><i class='bi bi-info-circle'></i> User dummy dibuat (Pass: 123).</p>";
    }

    echo "<hr><div class='text-center mt-4'><h3>Setup Selesai!</h3> <a href='index.php' class='btn btn-primary px-4'>Ke Halaman Login</a></div>";

} catch(PDOException $e) {
    die("<div class='alert alert-danger'>Error Setup: " . $e->getMessage() . "</div>");
}
?>
        </div>
    </div>
</div>
</body>
</html>