<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

include 'db_config.php';

// Get summary statistics
$sql_hadir = "SELECT COUNT(*) as jumlah FROM absensi WHERE status_absen = 'Hadir'";
$sql_sakit = "SELECT COUNT(*) as jumlah FROM absensi WHERE status_absen = 'Sakit'";
$sql_izin = "SELECT COUNT(*) as jumlah FROM absensi WHERE status_absen = 'Izin'";
$sql_alpha = "SELECT COUNT(*) as jumlah FROM absensi WHERE status_absen = 'Alpha'";

$result_hadir = $conn->query($sql_hadir);
$result_sakit = $conn->query($sql_sakit);
$result_izin = $conn->query($sql_izin);
$result_alpha = $conn->query($sql_alpha);

$hadir = ($result_hadir->num_rows > 0 ? $result_hadir->fetch_assoc()['jumlah'] : 0);
$sakit = ($result_sakit->num_rows > 0 ? $result_sakit->fetch_assoc()['jumlah'] : 0);
$izin = ($result_izin->num_rows > 0 ? $result_izin->fetch_assoc()['jumlah'] : 0);
$alpha = ($result_alpha->num_rows > 0 ? $result_alpha->fetch_assoc()['jumlah'] : 0);

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_guru = $_POST['nama_guru'];
    $status_absen = $_POST['status_absen'];
    $tanggal_absen = $_POST['tanggal_absen'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO absensi (nama_guru, status_absen, tanggal) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama_guru, $status_absen, $tanggal_absen);

if ($stmt->execute()) {
    $_SESSION['success_message'] = "Absensi berhasil tercatat!";
} else {
    $_SESSION['error_message'] = "Error: " . $stmt->error;
}
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Guru - Dashboard</title>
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
            position: relative;
            overflow: hidden;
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
        .alert-success {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            color: white;
        }

        /* Animation Effects */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animated-card {
            animation: fadeInUp 0.6s ease-out;
        }

        .animated-card:nth-child(1) { animation-delay: 0.1s; }
        .animated-card:nth-child(2) { animation-delay: 0.2s; }
        .animated-card:nth-child(3) { animation-delay: 0.3s; }
        .animated-card:nth-child(4) { animation-delay: 0.4s; }

        .content {
            animation: fadeInUp 0.8s ease-out;
        }

        /* Pulse effect for numbers */
        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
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
                        <a class="nav-link active" href="index.php">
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
                <h1 class="h2">📝 Form Absensi Guru</h1>
                <div class="welcome-message">
                    <i class="fas fa-user-circle fa-2x me-2 text-primary"></i>
                    <span class="fw-bold fs-5 text-primary">Selamat datang, <?php echo htmlspecialchars($_SESSION["username"]); ?>! 🎉</span>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2 animated-card">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Guru Hadir</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $hadir; ?> 👨‍🏫</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2 animated-card">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Guru Sakit</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $sakit; ?> 🤒</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-sick fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2 animated-card">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Guru Izin</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $izin; ?> 📝</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-danger shadow h-100 py-2 animated-card">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Guru Alpha</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $alpha; ?> 🚫</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <?php if (isset($_SESSION['success_message'])): ?>
                            <div class="alert alert-success" role="alert">
                                <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                            </div>
                        <?php endif; ?>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Tambah Absensi</h5>
                                <form method="POST" action="">
                                    <div class="mb-3">
                                        <label for="nama_guru" class="form-label">Nama Guru:</label>
                                        <input type="text" class="form-control" id="nama_guru" name="nama_guru" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="status_absen" class="form-label">Status Absen:</label>
                                        <select class="form-select" id="status_absen" name="status_absen" required>
                                            <option value="">Pilih Status</option>
                                            <option value="Hadir">Hadir</option>
                                            <option value="Sakit">Sakit</option>
                                            <option value="Izin">Izin</option>
                                            <option value="Alpha">Alpha</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tanggal_absen" class="form-label">🗓️ Tanggal Absen:</label>
                                        <input type="date" class="form-control" id="tanggal_absen" name="tanggal_absen" required value="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Simpan Absensi
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'contact_modal.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showContactModal() {
            var myModal = new bootstrap.Modal(document.getElementById('contactModal'), {});
            myModal.show();
        }
    </script>
</body>
</html>
