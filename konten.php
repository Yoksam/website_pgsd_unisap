<?php include 'auth.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
  $id=(int)$_POST['id'];
  $judul=$_POST['judul']; $isi=$_POST['isi'];
  $stmt=$conn->prepare("UPDATE konten SET judul=?, isi=? WHERE id=?");
  $stmt->bind_param("ssi",$judul,$isi,$id);
  $stmt->execute(); header('Location: konten.php'); exit;
}
$edit=null; if(isset($_GET['edit'])){ $id=(int)$_GET['edit']; $edit=$conn->query("SELECT * FROM konten WHERE id=$id")->fetch_assoc(); }
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Kelola Konten Menu</title><link rel="stylesheet" href="../style.css"></head>
<body><main><h2>Kelola Konten Semua Menu</h2><p><a href="dashboard.php">← Dashboard</a></p>
<?php if($edit): ?>
<form method="POST">
<input type="hidden" name="id" value="<?= e($edit['id']) ?>">
<label>Menu (Kunci)</label><input value="<?= e($edit['kunci']) ?>" disabled>
<label>Judul</label><input name="judul" value="<?= e($edit['judul']) ?>" required>
<label>Isi</label><textarea name="isi" rows="8" required><?= e($edit['isi']) ?></textarea>
<br><button>Update</button> <a class="btn" href="konten.php">Batal</a>
</form>
<?php endif; ?>
<table><tr><th>Menu</th><th>Judul</th><th>Aksi</th></tr>
<?php $q=$conn->query("SELECT * FROM konten ORDER BY id"); while($r=$q->fetch_assoc()): ?>
<tr><td><b><?= e($r['kunci']) ?></b></td><td><?= e($r['judul']) ?></td>
<td><a class="btn btn-small btn-edit" href="?edit=<?= $r['id'] ?>">Edit</a></td></tr>
<?php endwhile; ?></table></main></body></html>