<?php
$host = "localhost";
$user = "u6178854_ugk";
$pass = "ugkmb1!";
$db   = "u6178854_esaran";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Biarkan error diam jika dipanggil oleh setup_db.php sebelum db ada
}
?>