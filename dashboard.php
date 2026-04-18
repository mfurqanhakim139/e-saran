<?php
session_start();
include 'db_connect.php';

// Cek apakah user sudah login
if (!isset($_SESSION['role'])) {
    header("Location: index.php");
    exit;
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama'];

// --- LOGIKA 1: SIMPAN SARAN ---
if (isset($_POST['kirim_saran'])) {
    if(!empty($_POST['isi']) && !empty($_POST['kategori'])){
        $isi = htmlspecialchars($_POST['isi']);
        $kategori = $_POST['kategori'];
        
        try {
            $stmt = $conn->prepare("INSERT INTO saran (user_id, isi_saran, kategori) VALUES (?, ?, ?)");
            if($stmt->execute([$user_id, $isi, $kategori])){
                 header("Location: dashboard.php?status=sukses");
                 exit;
            }
        } catch(PDOException $e) {
            $error = "Gagal mengirim saran: " . $e->getMessage();
        }
    } else {
        $error = "Mohon lengkapi semua field.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - UGK E-Saran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* Definisi Warna Role */
        .bg-role-mahasiswa { background-color: #3b82f6 !important; border-color: #3b82f6 !important; }
        .bg-role-dosen { background-color: #10b981 !important; border-color: #10b981 !important; }
        .bg-role-tendik { background-color: #f59e0b !important; border-color: #f59e0b !important; }
        .bg-role-yayasan { background-color: #8b5cf6 !important; border-color: #8b5cf6 !important; }
        
        .navbar-brand { font-size: 1.4rem; }
        .card-hover:hover { transform: translateY(-2px); transition: 0.3s; }
    </style>
</head>
<body class="bg-light pb-5">

<nav class="navbar navbar-expand-lg navbar-dark bg-role-<?php echo $role; ?> mb-4 shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
        <i class="bi bi-building-fill me-2"></i> UGK <span class="fw-light mx-2">|</span> E-Saran
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav align-items-center">
            <li class="nav-item me-3 text-white d-none d-lg-block text-end">
                <small class="d-block" style="line-height: 1;">Login sebagai</small>
                <strong><?php echo $nama; ?></strong> <span class="badge bg-light text-dark ms-1"><?php echo ucfirst($role); ?></span>
            </li>
            <li class="nav-item mt-3 mt-lg-0">
                 <a href="logout.php" class="btn btn-light btn-sm text-dark fw-bold px-3 shadow-sm">
                    <i class="bi bi-box-arrow-right text-danger"></i> Logout
                 </a>
            </li>
        </ul>
    </div>
  </div>
</nav>

<div class="container">
    
    <?php if ($role == 'yayasan'): ?>
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="fw-bold mb-0 text-primary"><i class="bi bi-speedometer2"></i> Dashboard Monitoring</h3>
                <div class="alert alert-info mt-2"><i class="bi bi-info-circle"></i> Akun Yayasan hanya untuk memantau data (Read Only).</div>
            </div>
        </div>
        
        <div class="row g-3 mb-4">
            <?php 
                $total = $conn->query("SELECT count(*) FROM saran")->fetchColumn();
                $mhs = $conn->query("SELECT count(*) FROM saran JOIN users ON saran.user_id = users.id WHERE users.role='mahasiswa'")->fetchColumn();
                $dosen = $conn->query("SELECT count(*) FROM saran JOIN users ON saran.user_id = users.id WHERE users.role='dosen'")->fetchColumn();
            ?>
            <div class="col-md-4">
                <div class="card text-white bg-primary h-100 shadow-sm border-0 card-hover">
                    <div class="card-body">
                        <h2 class="display-4 fw-bold mb-0"><?php echo $total; ?></h2>
                        <p class="mb-0 opacity-75">Total Saran Masuk</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success h-100 shadow-sm border-0 card-hover">
                    <div class="card-body">
                        <h2 class="display-4 fw-bold mb-0"><?php echo $mhs; ?></h2>
                        <p class="mb-0 opacity-75">Dari Mahasiswa</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning h-100 shadow-sm border-0 card-hover">
                    <div class="card-body text-dark">
                        <h2 class="display-4 fw-bold mb-0"><?php echo $dosen; ?></h2>
                        <p class="mb-0 opacity-75">Dari Dosen</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold text-primary"><i class="bi bi-table"></i> Data Aspirasi Terbaru</h5>
                <button class="btn btn-sm btn-outline-success"><i class="bi bi-file-earmark-excel"></i> Export Data</button>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Tanggal</th>
                            <th>Pengirim</th>
                            <th>Role</th>
                            <th>Kategori</th>
                            <th>Isi Saran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT saran.*, users.nama_lengkap, users.role FROM saran JOIN users ON saran.user_id = users.id ORDER BY tanggal DESC LIMIT 50";
                        $stmt = $conn->query($sql);
                        if($stmt->rowCount() > 0):
                            foreach ($stmt as $row) {
                        ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?php echo date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                                <td class="fw-bold"><?php echo $row['nama_lengkap']; ?></td>
                                <td><span class="badge bg-role-<?php echo $row['role']; ?>"><?php echo ucfirst($row['role']); ?></span></td>
                                <td><span class="badge bg-light text-dark border"><?php echo $row['kategori']; ?></span></td>
                                <td><?php echo $row['isi_saran']; ?></td>
                            </tr>
                        <?php 
                            }
                        else:
                        ?>
                            <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data saran yang masuk.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>


    <?php else: ?>
        
        <?php 
        if(isset($_GET['status']) && $_GET['status'] == 'sukses') {
            echo "<div class='alert alert-success alert-dismissible fade show'><i class='bi bi-check-circle-fill me-2'></i>Saran berhasil dikirim! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        }
        if(isset($_GET['hapus']) && $_GET['hapus'] == 'sukses') {
            echo "<div class='alert alert-primary alert-dismissible fade show'><i class='bi bi-trash-fill me-2'></i>Saran berhasil dihapus. <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        }
        if(isset($error)) {
            echo "<div class='alert alert-danger'><i class='bi bi-exclamation-triangle-fill me-2'></i>$error</div>";
        }
        ?>

        <div class="row g-4">
            <div class="col-lg-5 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 fw-bold border-bottom-0">
                        <i class="bi bi-pencil-square text-primary me-2"></i> Tulis Aspirasi
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted">Kategori Masukan</label>
                                <select name="kategori" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <option>Fasilitas Kampus</option>
                                    <option>Pelayanan Akademik</option>
                                    <option>Kebersihan & Keamanan</option>
                                    <option>Kegiatan Mahasiswa</option>
                                    <option>Lainnya</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold small text-muted">Isi Saran/Keluhan</label>
                                <textarea name="isi" class="form-control bg-light" rows="6" required placeholder="Tuliskan aspirasi anda secara jelas dan sopan..."></textarea>
                            </div>
                            
                            <button type="submit" name="kirim_saran" class="btn text-white fw-bold w-100 py-2 shadow-sm bg-role-<?php echo $role; ?>">
                                <i class="bi bi-send-fill me-2"></i> Kirim Aspirasi
                            </button>
                            
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 fw-bold border-bottom-0 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-clock-history text-primary me-2"></i> Riwayat Aspirasi Anda</span>
                        <small class="text-muted fw-normal">Privat</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                        <?php
                        $stmt = $conn->prepare("SELECT * FROM saran WHERE user_id = ? ORDER BY tanggal DESC");
                        $stmt->execute([$user_id]);
                        $riwayat = $stmt->fetchAll();

                        if(count($riwayat) > 0) {
                            foreach($riwayat as $r) {
                        ?>
                            <div class="list-group-item p-4 border-bottom">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <span class="badge bg-primary bg-opacity-10 text-primary mb-1">
                                            <i class="bi bi-tag-fill me-1"></i> <?php echo $r['kategori']; ?>
                                        </span>
                                        <br>
                                        <small class="text-muted" style="font-size: 0.8rem;">
                                            <i class="bi bi-calendar-event me-1"></i> <?php echo date('d M Y, H:i', strtotime($r['tanggal'])); ?>
                                        </small>
                                    </div>
                                    <a href="hapus.php?id=<?php echo $r['id']; ?>" 
                                       class="btn btn-outline-danger btn-sm border-0 rounded-circle" 
                                       onclick="return confirm('Hapus saran ini?')"
                                       title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                                <p class="mb-0 text-dark mt-2"><?php echo nl2br($r['isi_saran']); ?></p>
                            </div>
                        <?php 
                            }
                        } else {
                            echo "<div class='text-center py-5 text-muted'><i class='bi bi-inbox fs-1 d-block mb-3 opacity-25'></i>Belum ada riwayat.</div>";
                        }
                        ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>