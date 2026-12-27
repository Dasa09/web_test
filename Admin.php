<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

$conn = new mysqli("localhost", "root", "", "web test");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// sementara, hanya untuk tes (belum ada login)
$_SESSION['username'] = $_SESSION['username'] ?? 'admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="py-4">
    <?php include "article.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>