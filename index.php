<?php
$nama = 'Dasa Okta Baskara Ramadhana';
$nim  = 'A11.2025.16182';

date_default_timezone_set('Asia/Jakarta');
// Artikel diambil dari database
require 'koneksi.php';
$artikel = [];
$hasil = mysqli_query($conn, "SELECT judul, isi, gambar FROM article ORDER BY tanggal DESC, id DESC");
while ($r = mysqli_fetch_assoc($hasil)) {
  $artikel[] = [$r['judul'], $r['isi'], $r['gambar'] ? 'img/' . $r['gambar'] : ''];
}
// GANTI: isi jadwal kuliahmu
$jadwal = [
  'SENIN' => [
    'Sistem Operasi<br>09.30-12.00 | H.5.11',
    'Keterampilan Interpersonal<br>12.30-14.10 | H.4.8',
    'Pendidikan Kewarganegaraan<br>18.30-20.10 | Kulino'
  ],
  'SELASA' => [
    'Basis Data<br>07.00-08.40 | D.3.M',
    'Basis Data<br>12.30-14.10 | H.5.9',
    'Pemrograman Berbasis Web<br>14.10-15.50 | D.2.K',
    'Technopreneurship<br>18.30-20.10 | Kulino'
  ],
  'RABU' => ['Probabilitas dan Statistik<br>07.00-09.30 | H.5.11'],
  'KAMIS' => ['Rekayasa Perangkat Lunak<br>07.00-09.30 | H.3.1'],
  'JUMAT' => ['FREE'],
  'SABTU' => ['FREE']
];

function tampilArtikel($daftar) {
  foreach ($daftar as $a) {
    [$judul, $isi, $foto] = array_map(fn($t) => htmlspecialchars((string)$t, ENT_QUOTES), $a);
    $img = $foto ? "<img src='$foto' class='card-img-top foto mb-3' alt='$judul'>" : "";
    echo "<div class='col'><div class='card vs-card h-100'><div class='card-header'><i class='bi bi-file-earmark-code me-1'></i> Artikel</div>
      <div class='card-body'>$img<h5 class='card-title'>$judul</h5><p class='card-text'>$isi</p></div></div></div>";
  }
  if (!$daftar) echo "<p class='text-center w-100'>Artikel tidak ditemukan</p>";
}

// Permintaan dari AJAX: kirim hanya kartu yang cocok
if (isset($_POST['keyword'])) {
  $kata = trim($_POST['keyword']);
  tampilArtikel(array_filter($artikel, fn($a) => $kata === '' || stripos($a[0] . ' ' . $a[1], $kata) !== false));
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>test ok</title>
<link rel="icon" type="image/png" href="img/icon.png">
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
<style>
  section{padding:5rem 0;scroll-margin-top:3rem}
  .pink, footer{background:var(--kaca)}
  h2{font-size:3.5rem;font-weight:700;text-align:center;margin-bottom:2rem}
  h2 span{background:var(--kaca);padding:0 1rem}
  .foto{width:100%;height:240px;object-fit:cover}
  .profil{width:240px;height:240px;border-radius:50%;object-fit:cover}
  .galeri{height:420px;object-fit:contain}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg vs-navbar sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#home">Daily Journal Dasa Okta</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="menu">
      <div class="navbar-nav ms-auto">
        <a class="nav-link" href="#home">Home</a>
        <a class="nav-link" href="#article">Article</a>
        <a class="nav-link" href="#gallery">Gallery</a>
        <a class="nav-link" href="#schedule">Schedule</a>
        <a class="nav-link" href="#about">About Me</a>
        <a class="nav-link" href="login.php">Login</a>
        <button class="btn btn-dark" onclick="setTema('dark')" aria-label="Gelap"><i class="bi bi-moon-stars-fill"></i></button>
        <button class="btn btn-danger" onclick="setTema('light')" aria-label="Terang"><i class="bi bi-brightness-high"></i></button>
      </div>
    </div>
  </div>
</nav>

<section id="home" class="pink">
  <div class="container row mx-auto align-items-center g-4">
    <div class="col-md-8">
      <div class="panel p-4">
      <h1 class="display-4 fw-bold">Testing Github repository and setup infinityfree</h1>
      <p class="lead fs-3">testing halo halo</p>
      </div>
    </div>
    <div class="col-md-4"><img src="img/profile2.jpeg" class="img-fluid" alt="Foto" onerror="this.onerror=null;this.src='Background.gif'"></div>
  </div>
</section>

<section id="article">
  <div class="container">
    <h2><span>article</span></h2>
    <input type="text" id="search" class="form-control mb-4" placeholder="Cari artikel...">
    <div class="row row-cols-1 row-cols-md-3 g-4" id="result">
<?php tampilArtikel($artikel); ?>
    </div>
  </div>
</section>

<section id="gallery" class="pink">
  <div class="container">
    <h2><span>gallery</span></h2>
    <div id="slide" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
          <div class="carousel-item active"><img src="for%20gallery/1.jpeg" class="d-block w-100 galeri" alt="Galeri 1"></div>
          <div class="carousel-item"><img src="for%20gallery/2.jpeg" class="d-block w-100 galeri" alt="Galeri 2"></div>
          <div class="carousel-item"><img src="for%20gallery/3.jpeg" class="d-block w-100 galeri" alt="Galeri 3"></div>
      </div>
      <button class="carousel-control-prev" data-bs-target="#slide" data-bs-slide="prev" aria-label="Sebelumnya"><span class="carousel-control-prev-icon"></span></button>
      <button class="carousel-control-next" data-bs-target="#slide" data-bs-slide="next" aria-label="Berikutnya"><span class="carousel-control-next-icon"></span></button>
    </div>
  </div>
</section>

<section id="schedule">
  <div class="container">
    <h2><span>schedule</span></h2>
    <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center text-center" >
<?php foreach ($jadwal as $hari => $daftar): ?>
      <div class="col"><div class="card vs-card h-100"><div class="card-header text-bg-danger"><?= $hari ?></div>
        <ul class="list-group list-group-flush">
<?php foreach ($daftar as $m): ?>
          <li class="list-group-item"><?= $m ?></li>
<?php endforeach; ?>
        </ul></div></div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<section id="about" class="pink">
  <div class="container panel p-4 d-flex flex-wrap justify-content-center align-items-center gap-5">
    <img src="img/profile.jpg" class="profil" alt="Foto profil" onerror="this.onerror=null;this.src='Background.gif'">
    <div>
      <p class="fs-5 mb-1"><?= $nim ?></p>
      <h3 class="display-5 fw-bold"><?= $nama ?></h3>
      <p class="mb-0">Program Studi Teknik Informatika</p>
      <a href="https://dinus.ac.id" class="fw-bold text-decoration-none">Universitas Dian Nuswantoro</a>
    </div>
  </div>
</section>

<footer class="text-center py-4">
  <a href="https://github.com/Dasa09" target="_blank" class="text-reset fs-2 mx-2" aria-label="GitHub"><i class="bi bi-github"></i></a>
  <a href="https://open.spotify.com/user/wk3owyy6mcor44v7qbxfx3z27" target="_blank" class="text-reset fs-2 mx-2" aria-label="Spotify"><i class="bi bi-spotify"></i></a>
  <a href="https://www.instagram.com/sukarwing998" target="_blank" class="text-reset fs-2 mx-2" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
function waktu(){ document.getElementById('jam').textContent = new Date().toLocaleString('id-ID'); }
waktu(); setInterval(waktu, 1000);

$('#search').on('keyup', function () {
  $.post('index.php', { keyword: $(this).val() }, function (data) {
    $('#result').html(data);
  });
});
</script>
</body>
</html>