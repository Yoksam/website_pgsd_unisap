<?php require_once 'koneksi.php'; $page=$page??''; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title??'PGSD UNISAP') ?> - PGSD UNISAP</title><link rel="stylesheet" href="style.css?v=2"></head><body>
<div class="admin-bar"><span>PGSD UNISAP - Universitas San Pedro Kupang</span><span><a href="admin/">Login Admin</a></span></div>
<header class="topbar">
<a href="index.php" class="logo"><div class="logo-img"><?php if(file_exists('logo_unisap.png')): ?><img src="logo_unisap.png?v=2"><?php else: ?>🎓<?php endif; ?></div><span><b>PGSD UNISAP</b><small>Universitas San Pedro Kupang</small></span></a>
<button class="burger" aria-label="Menu" onclick="document.querySelector('.topbar nav').classList.toggle('open')">☰</button>
<nav>
<a href="index.php" class="<?= $page=='beranda'?'active':'' ?>">Beranda</a>
<a href="profil.php" class="<?= $page=='profil'?'active':'' ?>">Profil</a>
<a href="visi-misi.php" class="<?= $page=='visi'?'active':'' ?>">Visi Misi</a>
<a href="kurikulum.php" class="<?= $page=='kurikulum'?'active':'' ?>">Kurikulum</a>
<a href="dosen.php" class="<?= $page=='dosen'?'active':'' ?>">Dosen</a>
<a href="kehidupan-kampus.php" class="<?= $page=='kampus'?'active':'' ?>">Kehidupan Kampus</a>
<a href="berita.php" class="<?= $page=='berita'?'active':'' ?>">Berita</a>
<a href="pmb.php" class="<?= $page=='pmb'?'active':'' ?>">PMB</a>
<a href="kontak.php" class="<?= $page=='kontak'?'active':'' ?>">Kontak</a>
</nav>
<a href="pmb.php" class="btn-pmb">Daftar PMB →</a>
</header>