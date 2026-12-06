<?php
echo "Folder saat ini: " . getcwd() . "<br>";
echo "Cek logo.png: " . (file_exists('logo.png') ? 'KETEMU ✅' : 'TIDAK KETEMU ❌') . "<br>";
echo "Ukuran: " . (file_exists('logo.png') ? filesize('logo.png').' byte' : '0') . "<br>";
echo "<hr>";
echo "<b>Kalau gambar di bawah ini muncul, berarti file-nya benar:</b><br>";
echo '<img src="logo.png" style="width:150px;border:2px solid red">';
echo "<hr>";
echo "<b>Isi header.php baris logo:</b><br>";
$c = file_get_contents('header.php');
foreach(explode("\n", $c) as $baris){ if(strpos($baris,'logo')!==false) echo htmlspecialchars($baris)."<br>"; }
?>