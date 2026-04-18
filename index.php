<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UGK E-Saran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card-login { width: 100%; max-width: 420px; border-radius: 15px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.2); }
        .logo-area { margin-bottom: 1.5rem; }
    </style>
</head>
<body>
    <div class="card card-login p-3 p-md-4">
        <div class="card-body">
            <div class="text-center logo-area">
                <i class="bi bi-building-fill fs-1 text-primary"></i>
                <h2 class="fw-bold text-primary m-0">UGK</h2>
                <p class="text-muted">Universitas Graha Karya</p>
            </div>
            
            <h5 class="text-center mb-4 fw-bold">Sistem E-Saran</h5>
            
            <?php if(isset($_GET['pesan'])) { ?>
                <div class="alert alert-danger py-2 small text-center"><?php echo htmlspecialchars($_GET['pesan']); ?></div>
            <?php } ?>
            
            <form action="auth.php" method="POST">
                <div class="form-floating mb-3">
                    <input type="text" name="username" class="form-control" id="floatingInput" required placeholder="Username">
                    <label for="floatingInput">Username</label>
                </div>
                <div class="form-floating mb-4">
                    <input type="password" name="password" class="form-control" id="floatingPassword" required placeholder="Password">
                    <label for="floatingPassword">Password</label>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">MASUK</button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <p class="text-muted small mb-2">Belum memiliki akun?</p>
                <a href="daftar.php" class="btn btn-outline-primary w-100 fw-bold">Daftar Akun Baru</a>
                
            </div>
        </div>
    </div>
</body>
</html>