<?php $title='Dosen'; $page='dosen'; include 'header.php'; ?>
<style>
.dosen-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;margin-top:18px}
.dosen-card{background:#fff;border-radius:14px;padding:16px;box-shadow:0 3px 12px rgba(0,0,0,.06);border:1px solid #e8eef3;overflow:hidden}
.dosen-foto{width:100%;height:320px;object-fit:cover;object-position:top center;border-radius:10px;margin-bottom:12px;background:#eef2f7;display:block}
.dosen-card h3{color:#0865ad;font-size:17px;line-height:1.4;margin:0 0 6px}
.dosen-card .tag{display:inline-block;background:#e3f2fd;color:#0b7ed6;font-size:12px;font-weight:700;padding:4px 10px;border-radius:999px;margin-bottom:8px}
.dosen-card p{font-size:13.5px;color:#444;line-height:1.6;word-break:break-word;white-space:pre-line}
.dosen-card a{color:#0b7ed6;word-break:break-all}
@media(max-width:820px){ .dosen-foto{height:280px} }
</style>
<main><h2>Dosen PGSD</h2><p class="subtitle">Program Studi Pendidikan Guru Sekolah Dasar - UNISAP</p>
<?php
$q = false;
try {
  $q = $conn->query("SELECT * FROM dosen ORDER BY id");
} catch (Exception $e) {
  $q = false;
}
?>
<?php if($q && $q->num_rows > 0): ?>
  <div class="dosen-grid">
  <?php while($r = $q->fetch_assoc()): ?>
    <div class="dosen-card">
      <?php $foto = $r['foto'] ?? ''; ?>
      <?php if(!empty($foto)): ?>
        <img class="dosen-foto" src="uploads/<?= e($foto) ?>" alt="<?= e($r['nama']) ?>">
      <?php endif; ?>
      <h3><?= e($r['nama']) ?></h3>
      <span class="tag"><?= e($r['bidang']) ?></span>
      <p><?= e($r['detail']) ?></p>
    </div>
  <?php endwhile; ?>
  </div>
<?php else: ?>
  <div class="box">Belum ada data dosen.<br><br>Jalankan dulu: <a href="fix_db.php">fix_db.php</a></div>
<?php endif; ?>
<p style="margin-top:20px"><a href="index.php">← Kembali ke Beranda</a></p>
</main>
<?php include 'footer.php'; ?>