<?php
include('koneksi.php');

$nik = $_POST['nik'];
$nama_guru = $_POST['nama_guru'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$mapel = $_POST['mapel'];

$query = "INSERT INTO tbl_guru (nik, nama_guru, jenis_kelamin, mapel) VALUES ('$nik', '$nama_guru', '$jenis_kelamin', '$mapel')";
mysqli_query($connection, $query);

header("Location: data-guru.php");
?>
