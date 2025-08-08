<?php include('koneksi.php'); ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Data Guru</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="//cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
</head>
<body>
  <div class="container" style="margin-top: 80px">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header bg-primary text-white">DATA GURU</div>
          <div class="card-body">
            <a href="tambah-guru.php" class="btn btn-success mb-3">TAMBAH DATA</a>
            <table class="table table-bordered table-striped" id="myTable">
              <thead class="thead-dark">
                <tr>
                  <th>NO</th>
                  <th>NIK</th>
                  <th>NAMA GURU</th>
                  <th>JENIS KELAMIN</th>
                  <th>MAPEL</th>
                  <th>AKSI</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  $no = 1;
                  $query = mysqli_query($connection,"SELECT * FROM tbl_guru");
                  while($row = mysqli_fetch_array($query)){
                ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $row['nik'] ?></td>
                  <td><?= $row['nama_guru'] ?></td>
                  <td><?= $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                  <td><?= $row['mapel'] ?></td>
                  <td class="text-center">
                    <a href="edit-guru.php?id=<?= $row['id_guru'] ?>" class="btn btn-sm btn-primary">EDIT</a>
                    <a href="hapus-guru.php?id=<?= $row['id_guru'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">HAPUS</a>
                  </td>
                </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
  <script src="//cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
  <script>
    $(document).ready(() => {
      $('#myTable').DataTable();
    });
  </script>
</body>
</html>
