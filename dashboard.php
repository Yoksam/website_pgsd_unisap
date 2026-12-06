<?php include 'auth.php';
$dosen=$conn->query("SELECT COUNT(*) c FROM dosen")->fetch_assoc()['c'] ?? 0;
$kur=$conn->query("SELECT COUNT(*) c FROM kurikulum")->fetch_assoc()['c'] ?? 0;
$berita=$conn->query("SELECT COUNT(*) c FROM berita")->fetch_assoc()['c'] ?? 0;
$pmb=$conn->query("SELECT COUNT(*) c FROM pmb")->fetch_assoc()['c'] ?? 0;
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Dashboard Admin</title><link rel="stylesheet" href="../style.css"></head>
<body><main><h2>Dashboard Admin</h2><p>Halo, admin | <a href="logout.php">Logout</a> | <a href="../index.php">Lihat Website →</a></p>
<div class="grid">
<div class="card"><h3>Dosen: <?= $dosen ?></h3><p><a href="dosen.php">Kelola Dosen →</a></p></div>
<div class="card"><h3>Kurikulum: <?= $kur ?></h3><p><a href="kurikulum.php">Kelola Kurikulum →</a></p></div>
<div class="card"><h3>Berita: <?= $berita ?></h3><p><a href="berita.php">Kelola Berita →</a></p></div>
<div class="card"><h3>PMB: <?= $pmb ?></h3><p><a href="pmb.php">Lihat Pendaftar →</a></p></div>
<div class="card"><h3>🎯 Visi Misi</h3><p>Edit Visi & Misi PGSD</p><p><a href="visi-misi.php">Kelola Visi Misi →</a></p></div>
<div class="card"><h3>📝 Konten Menu</h3><p>Profil, Kampus, Kontak, Beranda</p><p><a href="konten.php">Kelola Konten →</a></p></div>
</div></main></body></html>