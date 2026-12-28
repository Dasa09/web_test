<?php
session_start();
require 'koneksi.php';
$error = '';

// buat tabel user dan akun admin kalau belum ada
$conn->query("CREATE TABLE IF NOT EXISTS user (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL
)");
$cek = $conn->query("SELECT COUNT(*) FROM user");
if ($cek && $cek->fetch_row()[0] == 0) {
    $hash = password_hash('123456', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO user (username, password) VALUES ('admin', '$hash')");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    $s = mysqli_prepare($conn, "SELECT password FROM user WHERE username=?");
    if (!$s) {
        die("Query gagal: " . $conn->error);
    }
    mysqli_stmt_bind_param($s, 's', $u);
    mysqli_stmt_execute($s);
    $r = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if ($r && password_verify($p, $r['password'])) {
        session_regenerate_id(true);
        $_SESSION['username'] = $u;
        header('Location: admin.php');
        exit;
    }
    $error = 'Username atau password salah';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Daily Journal | Login</title>
    <link rel="icon" href="img/logo.png">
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
<div class="container mt-5 p-4 login-card" style="max-width:400px">
  <h2>Login Admin</h2>
  <p class="text-danger"><?= $error ?></p>
  <form method="post">
    <input class="form-control mb-2" name="username" placeholder="Username" required>
    <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-danger w-100">Login</button>
  </form>
</div>
</body>
</html>