<?php
mysqli_report(MYSQLI_REPORT_OFF);

// Untuk localhost:
$host="localhost"; $user="root"; $pass=""; $db="pgsd_db";

// Untuk hosting, isi di server hosting saja, jangan di 【entity-GitHub¦canonical_name=GitHub】:
// $host="sqlxxx.infinityfree.com"; $user="if0_xxxx"; $pass=""; $db="if0_xxxx_pgsd_db";

$conn = new mysqli($host,$user,$pass,$db);
if($conn->connect_error){ die("Koneksi gagal: ".$conn->connect_error); }
$conn->set_charset("utf8mb4");
function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>