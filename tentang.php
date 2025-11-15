<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Aplikasi - Absensi Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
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
        .feature-card {
            background: linear-gradient(135deg, #ffffff, #f8f9fa);
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .icon-feature {
            font-size: 3rem;
            color: #007bff;
            margin-bottom: 1rem;
        }
        .btn-primary {
            background: linear-gradient(45deg, #007bff, #0056b3);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(45deg, #0056b3, #004085);
            transform: scale(1.05);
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
                        <a class="nav-link active" href="tentang.php">
                            <i class="fas fa-info-circle me-2"></i> Tentang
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
                <h1 class="h2">ℹ️ Tentang Aplikasi Absensi Guru</h1>
                <div class="welcome-message">
                    <i class="fas fa-user-circle fa-2x me-2 text-primary"></i>
                    <span class="fw-bold fs-5 text-primary">Selamat datang, <?php echo htmlspecialchars($_SESSION["username"]); ?>! 🎉</span>
                </div>
            </div>

            <div class="container-fluid">
                <!-- App Description -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card feature-card p-4">
                            <div class="row align-items-center">
                                <div class="col-md-4 text-center">
                                    <i class="fas fa-school icon-feature"></i>
                                </div>
                                <div class="col-md-8">
                                    <h3 class="text-primary mb-3">👨‍🏫 Sistem Absensi Guru v1.0</h3>
                                    <p class="mb-3">
                                        Aplikasi ini dirancang untuk membantu sekolah dalam mengelola absensi guru dengan efisien dan akurat.
                                        Dengan antarmuka yang user-friendly dan fitur lengkap, sistem ini memungkinkan administrator
                                        untuk mencatat, melihat, mengedit, dan menghapus data absensi guru.
                                    </p>
                                    <p class="mb-3">
                                        <strong>Fitur Utama:</strong><br>
                                        📊 Dashboard dengan statistik real-time<br>
                                        📝 Form input absensi dengan tanggal manual<br>
                                        📋 Laporan absensi lengkap<br>
                                        ✏️ Edit dan hapus data<br>
                                        🖨️ Cetak laporan<br>
                                        🔒 Sistem keamanan dengan login
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Developer Info -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card feature-card p-3 text-center h-100">
                            <div class="card-body">
                                <i class="fas fa-code icon-feature"></i>
                                <h5 class="card-title text-primary">👨‍💻 Developer</h5>
                                <p class="card-text">Dibuat dengan ❤️ menggunakan PHP, MySQL, Bootstrap 5, dan Font Awesome.</p>
                                <p class="card-text"><small class="text-muted">Semantic HTML, Responsive Design, Secure Coding</small></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card feature-card p-3 text-center h-100">
                            <div class="card-body">
                                <i class="fas fa-shield-alt icon-feature"></i>
                                <h5 class="card-title text-success">🔒 Keamanan</h5>
                                <p class="card-text">Sistem dilengkapi dengan password hashing, prepared statements, dan session management untuk melindungi data Anda.</p>
                                <p class="card-text"><small class="text-muted">Data Anda aman bersama kami!</small></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="index.php" class="btn btn-primary">
                        <i class="fas fa-home me-1"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
