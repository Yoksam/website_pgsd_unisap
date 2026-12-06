<?php $title='Beranda'; $page='beranda'; include 'header.php'; ?>
<section class="hero"><h1>Program Studi<br>Pendidikan Guru Sekolah Dasar</h1><p>Mencetak guru SD yang profesional, berkarakter, dan siap mengabdi di Nusa Tenggara Timur dan Indonesia.</p><a class="btn" href="pmb.php">Daftar PMB Sekarang →</a></section>
<main>
<h2>Selamat Datang di PGSD UNISAP</h2><p class="subtitle">Universitas San Pedro Kupang</p>
<div class="grid">
<div class="card"><h3>🎓 Profil Prodi</h3><p>PGSD UNISAP fokus pada pendidikan dasar, pedagogik, dan praktik mengajar langsung di sekolah mitra.</p><a href="profil.php">Lihat Profil →</a></div>
<div class="card"><h3>📚 Kurikulum</h3><p>Kurikulum berbasis Merdeka Belajar, literasi, numerasi, dan teknologi pembelajaran.</p><a href="kurikulum.php">Lihat Kurikulum →</a></div>
<div class="card"><h3>👨‍🏫 Dosen</h3><p>Dosen berpengalaman di bidang pendidikan dasar, psikologi anak, dan media pembelajaran.</p><a href="dosen.php">Lihat Dosen →</a></div>
</div>
<h2 style="margin-top:30px">Berita Terbaru</h2>
<?php $q=$conn->query("SELECT * FROM berita ORDER BY id DESC LIMIT 3"); if($q&&$q->num_rows>0): ?><div class="grid"><?php while($r=$q->fetch_assoc()): ?><div class="card"><span class="tag"><?=e($r['tanggal'])?></span><h3><?=e($r['judul'])?></h3><p><?=e(substr($r['isi'],0,120))?>...</p></div><?php endwhile; ?></div><?php else: ?><div class="box">Belum ada berita. Silakan tambah dari Admin.</div><?php endif; ?>
</main>
<?php include 'footer.php'; ?>
