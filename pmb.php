<?php $title='PMB'; $page='pmb'; include 'header.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
 $nama=$_POST['nama']; $hp=$_POST['hp']; $asal=$_POST['asal']; $jurusan=$_POST['jurusan']??'PGSD';
 $stmt=$conn->prepare("INSERT INTO pmb (nama,hp,asal_sekolah,jurusan) VALUES (?,?,?,?)"); $stmt->bind_param("ssss",$nama,$hp,$asal,$jurusan); $stmt->execute(); $ok=true;
}
?><main><h2>Penerimaan Mahasiswa Baru (PMB)</h2><p class="subtitle">Isi formulir, tim kami akan hubungi via WhatsApp</p>
<?php if(!empty($ok)): ?><div class="alert">✅ Pendaftaran berhasil! Terima kasih <?=e($_POST['nama'])?>, kami akan hubungi Anda.</div><?php endif; ?>
<form method="POST"><label>Nama Lengkap</label><input name="nama" required placeholder="Nama lengkap"><label>No. HP / WhatsApp</label><input name="hp" required placeholder="0812..."><label>Asal Sekolah</label><input name="asal" required placeholder="SMA/SMK ..."><label>Jurusan Pilihan</label><select name="jurusan"><option>PGSD</option></select><button type="submit">Daftar Sekarang →</button></form>
<div class="box"><b>Syarat:</b> Fotokopi Ijazah / SKL, KTP/KK, Pas Foto 3x4 (2 lembar). Gelombang 1: Januari - Juni 2026.</div></main><?php include 'footer.php'; ?>