<?php
include('koneksi.php');
$id = $_GET['id'];
$query = "DELETE FROM tbl_guru WHERE id_guru='$id'";

if (mysqli_query($connection, $query)) {
    header("Location: data-guru.php");
} else {
    echo "Gagal menghapus data!";
}
?>
