<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
date_default_timezone_set('Asia/Jakarta');
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Daily Journal | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <script>
function setTema(tema) {
  document.documentElement.setAttribute('data-bs-theme', tema);
  try { localStorage.setItem('tema', tema); } catch (e) {}
}
try { setTema(localStorage.getItem('tema') || 'dark'); } catch (e) { setTema('dark'); }
</script>
</head>
<body>
    <nav class="navbar vs-navbar mb-4">
        <div class="container">
            <span class="navbar-brand"><i class="bi bi-code-square me-2"></i>My Daily Journal | Admin</span>
            <div>
                <a href="index.php" class="btn btn-outline-secondary">Lihat Web</a>
                <a href="logout.php" class="btn btn-outline-danger">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="panel-admin py-3 mb-4">
            <?php include "article.php"; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>