<?php
include "connect.php";
$nama = $_POST["nama"];
$kelas = $_POST["kelas"];
$tujuan = $_POST["tujuan"];
$umpanBalik = $_POST["umpanBalik"];
mysqli_query($connect, "insert into datafeedback (id, nama, kelas, umpanBalik, penjawab, jawab) values ('','$nama','$kelas','tujuan','$umpanBalik','','')");
?>