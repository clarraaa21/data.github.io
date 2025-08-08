<?php
include('koneksi.php');
$id = $_GET['id'];
$query = mysqli_query($connection, "SELECT * FROM tbl_guru WHERE id_guru='$id'");
$data = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Guru</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
</head>
<body>
  <div class="container mt-5">
    <h2>Edit Data Guru</h2>
    <form action="update-guru.php" method="POST">
      <input type="hidden" name="id_guru" value="<?= $data['id_guru']; ?>">
      <div class="form-group">
        <label>NIK</label>
        <input type="text" name="nik" class="form-control" value="<?= $data['nik']; ?>" required>
      </div>
      <div class="form-group">
        <label>Nama Guru</label>
        <input type="text" name="nama_guru" class="form-control" value="<?= $data['nama_guru']; ?>" required>
      </div>
      <div class="form-group">
        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-control" required>
          <option value="L" <?= $data['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
          <option value="P" <?= $data['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
        </select>
      </div>
      <div class="form-group">
        <label>Mapel</label>
        <input type="text" name="mapel" class="form-control" value="<?= $data['mapel']; ?>" required>
      </div>
      <button type="submit" class="btn btn-primary">UPDATE</button>
      <a href="data-guru.php" class="btn btn-secondary">KEMBALI</a>
    </form>
  </div>
</body>
</html>
