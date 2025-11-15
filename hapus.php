<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

include 'db_config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare and bind
    $stmt = $conn->prepare("DELETE FROM absensi WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Data absensi berhasil dihapus!";
    } else {
        $_SESSION['error_message'] = "Error menghapus data.";
    }
    $stmt->close();
} else {
    $_SESSION['error_message'] = "ID tidak valid.";
}

$conn->close();
header("location: view_absensi.php");
exit;
?>
