<?php
include('koneksi.php');

$id = $_POST['id_guru'];
$nik = $_POST['nik'];
$nama_guru = $_POST['nama_guru'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$mapel = $_POST['mapel'];

$query = "UPDATE tbl_guru SET nik='$nik', nama_guru='$nama_guru', jenis_kelamin='$jenis_kelamin', mapel='$mapel' WHERE id_guru='$id'";
mysqli_query($connection, $query);

header("Location: data-guru.php");
?>
