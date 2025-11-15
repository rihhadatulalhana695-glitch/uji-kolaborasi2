<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Load existing notes
$notes_file = 'absensi_notes.txt';
$current_notes = '';
if (file_exists($notes_file)) {
    $current_notes = file_get_contents($notes_file);
}

// Save notes if form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $notes = trim($_POST['notes']);
    file_put_contents($notes_file, $notes);
    $_SESSION['success_message'] = "Catatan absensi berhasil disimpan! 📝";
    header("location: notes.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Absensi - Absensi Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            height: 100vh;
            background: linear-gradient(to bottom, #003d7a, #001f3f);
            color: white;
            box-shadow: 2px 0 10px rgba(0,31,63,0.3);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.75);
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover {
            color: white;
            background-color: rgba(0,123,255,.2);
            text-decoration: none;
        }
        .sidebar .nav-link.active {
            color: white;
            background-color: #007bff;
            border-left: 4px solid #ff6b35;
        }
        .content {
            margin-left: 10px;
            padding: 20px;
            background: #e6f3ff;
        }
        @media (max-width: 768px) {
            .content {
                margin-left: 0;
            }
        }
        h1 {
            color: #001f3f;
        }
        .card {
            border: none;
            box-shadow: 0 4px 8px rgba(0,31,63,0.1);
            border-radius: 10px;
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-2px);
        }
        .btn-primary {
            background: linear-gradient(45deg, #007bff, #0056b3);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(45deg, #0056b3, #004085);
            transform: scale(1.05);
        }
        .btn-secondary {
            background: linear-gradient(45deg, #6c757d, #5a6268);
            border: none;
        }
        .btn-secondary:hover {
            background: linear-gradient(45deg, #5a6268, #545b62);
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar col-md-3 col-lg-2 d-md-block">
            <div class="position-sticky pt-3">
                <h4 class="px-3 mb-4">Absensi Guru</h4>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="view_absensi.php">
                            <i class="fas fa-list me-2"></i> Lihat Daftar Absensi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tentang.php">
                            <i class="fas fa-info-circle me-2"></i> Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="notes.php">
                            <i class="fas fa-sticky-note me-2"></i> Catatan Absensi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Content -->
        <div class="content flex-grow-1">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">📝 Catatan Absensi Guru</h1>
                <div class="welcome-message">
                    <i class="fas fa-user-circle fa-2x me-2 text-primary"></i>
                    <span class="fw-bold fs-5 text-primary">Selamat datang, <?php echo htmlspecialchars($_SESSION["username"]); ?>! 🎉</span>
                </div>
            </div>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <?php if (isset($_SESSION['success_message'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-edit me-2"></i>Ketik Catatan Absensi Hari Ini</h5>
                                <form method="POST" action="">
                                    <div class="mb-4">
                                        <label for="notes" class="form-label fw-bold">
                                            <i class="fas fa-sticky-note me-2"></i>Catatan Absensi Guru
                                        </label>
                                        <textarea
                                            class="form-control"
                                            id="notes"
                                            name="notes"
                                            rows="12"
                                            placeholder="Ketik catatan absensi guru hari ini di sini...&#10;&#10;Contoh:&#10;• Pak Ahmad izin sakit sampai Jum'at besok&#10;• Bu Siti terlambat 15 menit&#10;• Guru pengganti untuk kelas 8A adalah Pak Budi&#10;&#10;Atau tuliskan informasi penting terkait absensi guru lainnya..."
                                            style="resize: vertical; min-height: 300px; font-family: monospace;"><?php echo htmlspecialchars($current_notes); ?></textarea>
                                        <div class="form-text">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Tekan Enter untuk baris baru. Catatan ini akan disimpan otomatis dan bisa diakses kapan saja.
                                            </small>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="fas fa-save me-1"></i> Simpan Catatan
                                    </button>
                                    <a href="index.php" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                                    </a>
                                </form>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-body">
                                <h6 class="card-title text-muted">
                                    <i class="fas fa-history me-2"></i>Tips Menggunakan Catatan Absensi
                                </h6>
                                <ul class="mb-0 small">
                                    <li>Gunakan untuk mencatat informasi hari-hari penting</li>
                                    <li>Tulis pengingat untuk absensi besok</li>
                                    <li>Catat alasan spesial absensi guru tertentu</li>
                                    <li>Reminder pengajuan izin atau sakit</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
