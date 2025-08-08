<?php
include('koneksi.php');

// Ambil data dari form
$id_siswa     = $_POST['id_siswa'];
$nisn         = $_POST['nisn'];
$nama_lengkap = $_POST['nama_lengkap'];
$alamat       = $_POST['alamat'];

// Update ke database
$query = "UPDATE tbl_siswa SET nisn='$nisn', nama_lengkap='$nama_lengkap', alamat='$alamat' WHERE id_siswa='$id_siswa'";
$result = mysqli_query($connection, $query);

// Cek hasil query
if ($result) {
    echo "<script>
            alert('Data berhasil diupdate');
            window.location.href = 'index.php'; // ganti dengan halaman utama jika perlu
          </script>";
} else {
    echo "Gagal mengupdate data: " . mysqli_error($connection);
}
?>
