<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

include 'db_config.php';

$id = '';
$nama_guru = '';
$status_absen = '';
$tanggal = '';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT nama_guru, status_absen, tanggal FROM absensi WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($nama_guru, $status_absen, $tanggal);
    $stmt->fetch();
    $stmt->close();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_guru = $_POST['nama_guru'];
    $status_absen = $_POST['status_absen'];
    $tanggal_absen = $_POST['tanggal_absen'];
    $id = $_POST['id'];

    // Prepare and bind
    $stmt = $conn->prepare("UPDATE absensi SET nama_guru = ?, status_absen = ?, tanggal = ? WHERE id = ?");
    $stmt->bind_param("sssi", $nama_guru, $status_absen, $tanggal_absen, $id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Data absensi berhasil diupdate!";
        header("location: view_absensi.php");
        exit;
    } else {
        echo "<p>Error: " . $stmt->error . "</p>";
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
    <title>Edit Absensi Guru</title>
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
            margin-left: 180px;
            padding: 20px;
            background-color: #f8f9fa;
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
        .btn-warning {
            background: linear-gradient(45deg, #ffc107, #e0a800);
            border: none;
        }
        .btn-warning:hover {
            background: linear-gradient(45deg, #e0a800, #d39e00);
            transform: scale(1.05);
        }
        .btn-secondary {
            background: linear-gradient(45deg, #6c757d, #5a6268);
            border: none;
        }
        .btn-secondary:hover {
            background: linear-gradient(45deg, #5a6268, #545b62);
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
                        <a class="nav-link active" href="view_absensi.php">
                            <i class="fas fa-list me-2"></i> Lihat Daftar Absensi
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
                <h1 class="h2">✏️ Edit Absensi Guru</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <span class="text-muted">Selamat datang, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</span>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Edit Data Absensi</h5>
                                <form method="POST" action="">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                                    <div class="mb-3">
                                        <label for="nama_guru" class="form-label">Nama Guru:</label>
                                        <input type="text" class="form-control" id="nama_guru" name="nama_guru" value="<?php echo htmlspecialchars($nama_guru); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="status_absen" class="form-label">Status Absen:</label>
                                        <select class="form-select" id="status_absen" name="status_absen" required>
                                            <option value="Hadir" <?php echo $status_absen == 'Hadir' ? 'selected' : ''; ?>>Hadir</option>
                                            <option value="Sakit" <?php echo $status_absen == 'Sakit' ? 'selected' : ''; ?>>Sakit</option>
                                            <option value="Izin" <?php echo $status_absen == 'Izin' ? 'selected' : ''; ?>>Izin</option>
                                            <option value="Alpha" <?php echo $status_absen == 'Alpha' ? 'selected' : ''; ?>>Alpha</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tanggal_absen" class="form-label">🗓️ Tanggal Absen:</label>
                                        <input type="date" class="form-control" id="tanggal_absen" name="tanggal_absen" value="<?php echo htmlspecialchars($tanggal); ?>" required>
                                    </div>
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-edit me-1"></i> Update Absensi
                                    </button>
                                    <a href="view_absensi.php" class="btn btn-secondary ms-2">
                                        <i class="fas fa-arrow-left me-1"></i> Batal
                                    </a>
                                </form>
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
