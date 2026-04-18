<?php
// Pastikan file ini ada di folder yang sama dengan db_connect.php
include 'db_connect.php';

$pesan = "";

if(isset($_POST['reset_default'])){
    $username = $_POST['username'];
    
    // Kita set password default menjadi "123"
    // Menggunakan password_hash agar sesuai dengan sistem login
    $password_baru = password_hash('123', PASSWORD_DEFAULT);
    
    try {
        // 1. Cek apakah username ada?
        $cek = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $cek->execute([$username]);
        
        if($cek->rowCount() > 0){
            // 2. Jika ada, Update passwordnya
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
            $stmt->execute([$password_baru, $username]);
            
            $pesan = "
            <div class='alert alert-success text-center'>
                <h4><i class='bi bi-check-circle-fill'></i> Berhasil!</h4>
                Password untuk user <b>$username</b> telah diubah menjadi: <h1>123</h1>
                <a href='index.php' class='btn btn-success fw-bold mt-2'>Login Sekarang</a>
            </div>";
        } else {
            $pesan = "
            <div class='alert alert-danger text-center'>
                <i class='bi bi-x-circle-fill'></i> Username <b>$username</b> tidak ditemukan di database.
            </div>";
        }
    } catch(PDOException $e) {
        $pesan = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - UGK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card-reset { width: 100%; max-width: 400px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <div class="card card-reset">
        <div class="card-header bg-warning text-dark text-center py-3">
            <h5 class="mb-0 fw-bold"><i class="bi bi-key-fill"></i> Reset Password Darurat</h5>
        </div>
        <div class="card-body p-4">
            
            <?php echo $pesan; ?>

            <?php if(empty($pesan) || strpos($pesan, 'alert-danger') !== false): ?>
                <p class="text-muted small text-center mb-4">
                    Fitur ini akan mereset password user menjadi <b>123</b>. Gunakan jika Anda lupa password admin/user.
                </p>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Masukkan Username</label>
                        <input type="text" name="username" class="form-control form-control-lg" placeholder="Contoh: yayasan" required>
                    </div>
                    <button type="submit" name="reset_default" class="btn btn-warning w-100 fw-bold py-2">
                        RESET PASSWORD
                    </button>
                </form>

                <div class="text-center mt-3">
                    <a href="index.php" class="text-decoration-none text-muted">Kembali ke Login</a>
                </div>
            <?php endif; ?>
            
        </div>
    </div>

</body>
</html>