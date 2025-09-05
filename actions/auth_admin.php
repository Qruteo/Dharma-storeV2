<?php
include '../includes/connection.php';

// Kalau belum login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../public/");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil role dari database
$query = "SELECT role FROM users WHERE google_id = $user_id LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    if ($row['role'] !== 'admin') {
        // Kalau bukan admin, tendang ke halaman utama
        header("Location: ../public/");
        exit;
    }
} /*else {
    // User tidak ditemukan
    header("Location: ../public/");
    exit;
}*/
?>
