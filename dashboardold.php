<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['role'])) {
    header("Location: index.php");
    exit;
}

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama'];

// Logika Simpan Saran
if (isset($_POST['kirim_saran'])) {
    if(!empty($_POST['isi']) && !empty($_POST['kategori'])){
        $isi = htmlspecialchars($_POST['isi']);
        $kategori = $_POST['kategori'];
        $stmt = $conn->prepare("INSERT INTO saran (user_id, isi_saran, kategori) VALUES (?, ?, ?)");
        if($stmt->execute([$user_id, $isi, $kategori])){
             $sukses = "Saran berhasil dikirim!";
        } else {
             $error = "Gagal mengirim saran.";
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
        .bg-role-mahasiswa { background-color: #3b82f6; } /* Blue */
        .bg-role-dosen { background-color: #10b981; }     /* Emerald */
        .bg-role-tendik { background-color: #f59e0b; }    /* Amber */
        .bg-role-yayasan { background-color: #8b5cf6; }   /* Violet */
        .navbar-brand { font-size: 1.4rem; }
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
            <li class="nav-item me-3 text-white d-none d-lg-block">
                <small>Login sebagai:</small><br>
                <strong><?php echo $nama; ?></strong> (<?php echo ucfirst($role); ?>)
            </li>
            <li class="nav-item mt-3 mt-lg-0">
                 <a href="logout.php" class="btn btn-light btn-sm text-dark fw-bold px-3"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </li>
        </ul>
    </div>
  </div>
</nav>

<div class="container">
    <?php if ($role == 'yayasan'): ?>
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="fw-bold mb-0"><i class="bi bi-speedometer2"></i> Dashboard Monitoring</h3>
                <p class="text-muted">Ringkasan aspirasi masuk di Universitas Graha Karya</p>
            </div>
        </div>
        <div class="row g-3 mb-4">
            <?php 
                $total = $conn->query("SELECT count(*) FROM saran")->fetchColumn();
                $mhs = $conn->query("SELECT count(*) FROM saran JOIN users ON saran.user_id = users.id WHERE users.role='mahasiswa'")->fetchColumn();
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card text-white bg-primary h-100 shadow-sm border-0">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h2 class="display-5 fw-bold mb-0"><?php echo $total; ?></h2>
                            <p class="mb-0">Total Saran Masuk</p>
                        </div>
                        <i class="bi bi-inbox-fill fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card text-white bg-success h-100 shadow-sm border-0">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h2 class="display-5 fw-bold mb-0"><?php echo $mhs; ?></h2>
                            <p class="mb-0">Dari Mahasiswa</p>
                        </div>
                        <i class="bi bi-people-fill fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0 fw-bold"><i class="bi bi-table"></i> Data Aspirasi Terbaru</h5>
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
                                <td><?php echo $row['kategori']; ?></td>
                                <td class="text-truncate" style="max-width: 300px;" title="<?php echo $row['isi_saran']; ?>"><?php echo $row['isi_saran']; ?></td>
                            </tr>
                        <?php 
                            }
                        else:
                        ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data saran.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-5 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 fw-bold"><i class="bi bi-pencil-square"></i> Tulis Aspirasi</div>
                    <div class="card-body">
                        <?php if(isset($sukses)) echo "<div class='alert alert-success alert-dismissible fade show'><i class='bi bi-check-circle'></i> $sukses <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>
                        <?php if(isset($error)) echo "<div class='alert alert-danger'><i class='bi bi-exclamation-circle'></i> $error</div>"; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option>Fasilitas Kampus</option>
                                    <option>Pelayanan Akademik</option>
                                    <option>Kebersihan & Keamanan</option>
                                    <option>Kegiatan Mahasiswa</option>
                                    <option>Lainnya</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold small">Isi Saran/Masukan</label>
                                <textarea name="isi" class="form-control" rows="6" required placeholder="Tuliskan aspirasi anda secara jelas dan sopan di sini..."></textarea>
                            </div>
                            <button type="submit" name="kirim_saran" class="btn btn-role-<?php echo $role; ?> w-100 py-2 fw-bold text-white"><i class="bi bi-send-fill me-2"></i> Kirim Aspirasi</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 fw-bold"><i class="bi bi-clock-history"></i> Riwayat Aspirasi Anda</div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                        <?php
                        $stmt = $conn->prepare("SELECT * FROM saran WHERE user_id = ? ORDER BY tanggal DESC");
                        $stmt->execute([$user_id]);
                        $riwayat = $stmt->fetchAll();

                        if(count($riwayat) > 0) {
                            foreach($riwayat as $r) {
                        ?>
                            <div class="list-group-item p-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-secondary"><i class="bi bi-tag"></i> <?php echo $r['kategori']; ?></span>
                                    <small class="text-muted"><i class="bi bi-calendar-event"></i> <?php echo date('d M Y, H:i', strtotime($r['tanggal'])); ?></small>
                                </div>
                                <p class="mb-0 text-dark" style="white-space: pre-line;"><?php echo $r['isi_saran']; ?></p>
                            </div>
                        <?php 
                            }
                        } else {
                            echo "<div class='text-center text-muted py-5'><i class='bi bi-inbox fs-1 d-block mb-3 opacity-50'></i>Belum ada riwayat saran yang anda kirim.</div>";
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