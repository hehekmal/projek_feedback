<?php
include "connect.php";
$nama = $_POST["nama"];
$kelas = $_POST["kelas"];
$tujuan = $_POST["tujuan"];
$umpanBalik = $_POST["umpanBalik"];
$jenis = $_POST["jenis"];
mysqli_query($connect, "insert into datafeedback (id, nama, kelas, tujuan, umpanBalik, penjawab, jawab, jenisUmpanBalik) values ('', '$nama', '$kelas', '$tujuan', '$umpanBalik', '', '', '$jenis')");
header("location:daftar-feedback.php");
?>