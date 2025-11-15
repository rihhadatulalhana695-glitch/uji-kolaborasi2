<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

include 'db_config.php';

// Fetch all absensi records
$sql = "SELECT id, nama_guru, status_absen, tanggal FROM absensi ORDER BY tanggal DESC";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Absensi Guru - View</title>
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
        .table-dark {
            background: linear-gradient(45deg, #001f3f, #003d7a);
        }
        .btn-primary {
            background: linear-gradient(45deg, #007bff, #0056b3);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(45deg, #0056b3, #004085);
            transform: scale(1.05);
        }
        @media print {
            .sidebar, .no-print {
                display: none !important;
            }
            .content {
                margin-left: 0 !important;
            }
            .table {
                border-collapse: collapse;
            }
            .table th, .table td {
                border: 1px solid #000;
            }
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar col-md-3 col-lg-2 d-md-block no-print">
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
                <h1 class="h2">📊 Daftar Absensi Guru</h1>
                <div class="welcome-message no-print">
                    <i class="fas fa-user-circle fa-2x me-2 text-primary"></i>
                    <span class="fw-bold fs-5 text-primary">Selamat datang, <?php echo htmlspecialchars($_SESSION["username"]); ?>! 🎉</span>
                </div>
            </div>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <?php if (isset($_SESSION['success_message'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['error_message'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        <button class="btn btn-primary mb-3 no-print" onclick="window.print()">
                            <i class="fas fa-print me-1"></i> Cetak Laporan
                        </button>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Guru</th>
                                        <th>Status Absen</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>
                                                    <td>" . htmlspecialchars($row["id"]) . "</td>
                                                    <td>" . htmlspecialchars($row["nama_guru"]) . "</td>
                                                    <td>" . htmlspecialchars($row["status_absen"]) . "</td>
                                                    <td>" . htmlspecialchars($row["tanggal"]) . "</td>
                                                    <td class='no-print'>
                                                        <a href='edit.php?id=" . htmlspecialchars($row["id"]) . "' class='btn btn-sm btn-warning me-1' title='Edit'>✏️ Edit</a>
                                                        <a href='hapus.php?id=" . htmlspecialchars($row["id"]) . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin ingin menghapus data ini?\")' title='Hapus'>🗑️ Hapus</a>
                                                    </td>
                                                  </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center'>Tidak ada data absensi</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <a href="index.php" class="btn btn-secondary no-print">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Form Absensi
                        </a>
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
