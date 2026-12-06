<?php $title='Visi Misi'; $page='visi'; include 'header.php';
function getKonten($conn,$k){ $r=@$conn->query("SELECT * FROM konten WHERE kunci='$k'")->fetch_assoc(); return $r['isi'] ?? ''; }
$visi=getKonten($conn,'visi'); $misi=getKonten($conn,'misi'); $tujuan=getKonten($conn,'tujuan'); $sasaran=getKonten($conn,'sasaran');
if(empty($visi)) $visi='Menjadi Program Studi Pendidikan Guru Sekolah Dasar yang unggul di tahun 2025';
if(empty($misi)) $misi="1. Menyelenggarakan pendidikan melalui proses pembelajaran bidang Pendidikan Guru Sekolah Dasar yang memenuhi standar mutu untuk menyiapkan lulusan yang berbudi pekerti luhur, kompetitif, dan berkarakter wirausaha\n2. Mengembangkan dan menyelenggarakan penelitian bidang ilmu PGSD yang sesuai dengan standar mutu guna memberikan kontribusi dalam perkembangan pendidikan di Indonesia.\n3. Menyebarluaskan hasil kajian keilmuan bidang Pendidikan Guru Sekolah Dasar melalui kegiatan pengabdian pada masyarakat dengan mengembangkan teknologi informasi, seni dan budaya.";
if(empty($tujuan)) $tujuan="1. Menghasilkan guru sekolah dasar yang berbudi pekerti luhur, kompetitif, dan berkarakter wirausaha.\n2. Menghasilkan karya ilmiah yang unggul dan inovatif serta menjadi rujukan dalam bidang ilmu Pendidikan Guru Sekolah Dasar\n3. Mampu melaksanakan dan menerapkan hasil-hasil penelitian dalam bidang ke-SD-an, dan Ilmu Sosial untuk memecahkan permasalahan di masyarakat, serta mampu melaksanakan pengabdian dalam berbagai bidang ilmu.";
if(empty($sasaran)) $sasaran="a. Menghasilkan lulusan yang memiliki karakter sebagai tenaga pendidik yang handal dan memiliki kompetensi guru yang baik\nb. Menghasilkan lulusan yang memiliki indeks prestasi kumulatif (IPK) minimal 3,00\nc. Menghasilkan lulusan yang memiliki pengetahuan dan pengalaman mengajar di Sekolah Dasar\nd. Menghasilkan lulusan tepat waktu (8 semester)\ne. Menghasilkan lulusan yang mampu bersaing di dunia kerja dan berkarakter wirausaha\nf. Meningkatkan kuantitas dan kualitas hasil penelitian, pengabdian kepada masyarakat dan publikasi ilmiah.";
?>
<style>
.vm-wrap{max-width:900px;margin:0 auto}
.vm-head{text-align:center;margin-bottom:28px}
.vm-head h2{font-size:30px;color:#0865ad;margin-bottom:4px}
.vm-head p{color:#666;font-size:15px}
.vm-card{background:#fff;border-radius:14px;padding:24px 28px;margin-bottom:18px;box-shadow:0 3px 12px rgba(0,0,0,.06);border-left:6px solid #0b7ed6}
.vm-card h3{color:#0865ad;font-size:19px;margin-bottom:12px}
.vm-card.visi{border-left-color:#ffd500;text-align:center}
.vm-card.visi p{font-style:italic;font-size:20px;line-height:1.6;color:#222}
.vm-card p, .vm-card li{font-size:15.5px;line-height:1.8;color:#333}
.vm-card ol{padding-left:20px;margin:0}
.vm-card ol li{margin-bottom:10px}
.vm-card .sasaran-list{list-style:none;padding:0;margin:10px 0 0}
.vm-card .sasaran-list li{padding-left:28px;position:relative;margin-bottom:10px}
.vm-card .sasaran-list li b{position:absolute;left:0;color:#0b7ed6}
</style>
<main><div class="vm-wrap">
<div class="vm-head"><h2>VISI MISI PGSD 2020-2025</h2><p>Program Studi Pendidikan Guru Sekolah Dasar<br>Universitas San Pedro Kupang</p></div>
<div class="vm-card visi"><h3>A. Visi Program Studi Pendidikan Guru Sekolah Dasar</h3><p>“<?= e($visi) ?>”</p></div>
<div class="vm-card"><h3>B. Misi Program Studi Pendidikan Guru Sekolah Dasar</h3><ol><?php foreach(explode("\n",$misi) as $baris): $baris=trim(preg_replace('/^[0-9]+\.\s*/','',$baris)); if($baris=='') continue; ?><li><?= e($baris) ?></li><?php endforeach; ?></ol></div>
<div class="vm-card"><h3>C. Tujuan Program Studi Pendidikan Guru Sekolah Dasar</h3><ol><?php foreach(explode("\n",$tujuan) as $baris): $baris=trim(preg_replace('/^[0-9]+\.\s*/','',$baris)); if($baris=='') continue; ?><li><?= e($baris) ?></li><?php endforeach; ?></ol></div>
<div class="vm-card"><h3>D. Sasaran Program Studi Pendidikan Guru Sekolah Dasar</h3><p>Sasaran dari Visi, Misi dan Tujuan Program Studi Pendidikan Guru Sekolah Dasar, yaitu:</p><ul class="sasaran-list"><?php foreach(explode("\n",$sasaran) as $baris): $baris=trim($baris); if($baris=='') continue; $huruf=''; if(preg_match('/^([a-f])\.\s*(.*)$/i',$baris,$m)){ $huruf=$m[1].'.'; $baris=$m[2]; } ?><li><b><?= e($huruf) ?></b><?= e($baris) ?></li><?php endforeach; ?></ul></div>
</div></main>
<?php include 'footer.php'; ?>