<?php include('koneksi.php'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Guru</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
</head>
<body>
  <div class="container mt-5">
    <h2>Tambah Data Guru</h2>
    <form action="simpan-guru.php" method="POST">
      <div class="form-group">
        <label>NIK</label>
        <input type="text" name="nik" class="form-control" required maxlength="16">
      </div>
      <div class="form-group">
        <label>Nama Guru</label>
        <input type="text" name="nama_guru" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-control" required>
          <option value="">Pilih</option>
          <option value="L">Laki-laki</option>
          <option value="P">Perempuan</option>
        </select>
      </div>
      <div class="form-group">
        <label>Mapel</label>
        <input type="text" name="mapel" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary">SIMPAN</button>
      <a href="data-guru.php" class="btn btn-secondary">KEMBALI</a>
    </form>
  </div>
</body>
</html>
