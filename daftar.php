<?php
include 'db_connect.php';

// Logika Proses Pendaftaran
if(isset($_POST['register'])){
    $nama = htmlspecialchars($_POST['nama']);
    $user = htmlspecialchars($_POST['username']);
    $pass = $_POST['password'];
    $role = $_POST['role'];

    // 1. Cek apakah Username sudah ada
    $cek = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $cek->execute([$user]);
    
    if($cek->rowCount() > 0){
        $error = "Username '$user' sudah digunakan, silakan pilih yang lain.";
    } else {
        // 2. Hash Password (Enkripsi)
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        
        try {
            // 3. Simpan ke Database
            $sql = "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$user, $hashed, $nama, $role]);
            
            // Redirect ke login jika sukses
            header("Location: index.php?pesan=Pendaftaran Berhasil! Silakan Login.");
            exit;
        } catch(PDOException $e){
            $error = "Terjadi kesalahan sistem: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - UGK E-Saran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card-register { width: 100%; max-width: 450px; border-radius: 15px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.2); }
    </style>
</head>
<body>
    <div class="card card-register p-3 p-md-4">
        <div class="card-body">
            <div class="text-center mb-4">
                <i class="bi bi-building-fill fs-1 text-primary"></i>
                <h2 class="fw-bold text-primary m-0">UGK</h2>
                <p class="text-muted">Universitas Graha Karya</p>
            </div>
            
            <h5 class="text-center mb-4 fw-bold">Registrasi Akun Baru</h5>
            
            <?php if(isset($error)) { ?>
                <div class="alert alert-danger py-2 small">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> <?php echo $error; ?>
                </div>
            <?php } ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" name="nama" class="form-control" required placeholder="Contoh: Budi Santoso">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold small">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-at"></i></span>
                        <input type="text" name="username" class="form-control" required placeholder="Tanpa spasi, cth: budi123">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                        <input type="password" name="password" class="form-control" required minlength="4">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-bold small">Daftar Sebagai</label>
                    <select name="role" class="form-select" required>
                        <option value="" disabled selected>-- Pilih Posisi --</option>
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="dosen">Dosen</option>
                        <option value="tendik">Tenaga Kependidikan (Staff)</option>
                    </select>
                    <div class="form-text text-muted small fst-italic mt-1">
                        *Role Yayasan tidak dapat didaftarkan secara publik.
                    </div>
                </div>
                
                <button type="submit" name="register" class="btn btn-primary w-100 py-2 fw-bold">
                    <i class="bi bi-person-plus-fill me-1"></i> DAFTAR SEKARANG
                </button>
            </form>

            <div class="text-center mt-4 border-top pt-3">
                <span class="text-muted small">Sudah memiliki akun?</span>
                <a href="index.php" class="text-decoration-none fw-bold ms-1">Login disini</a>
            </div>
        </div>
    </div>
</body>
</html>