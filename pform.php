
<?php
include 'insert.php';


?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data Karyawan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #74ebd5, #ACB6E5);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      width: 100%;
      max-width: 800px;
      padding: 20px;
      border-radius: 20px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }
    footer {
      text-align: center;
      margin-top: 30px;
      color: #333;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="card bg-white">
    <h3 class="text-center mb-4">Form Tambah Data Karyawan</h3>
    <form action="insert.php" method="POST">

      <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Alamat</label>
        <input type="text" name="alamat" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Departemen</label>
        <input type="text" name="departemen" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Posisi</label>
        <input type="text" name="posisi" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
          <option value="">-- Pilih --</option>
          <option value="Magang">Magang</option>
          <option value="Kontrak">Kontrak</option>
          <option value="Tetap">Tetap</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Negara Asal</label>
        <input type="text" name="negara_asal" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">No. Kontak</label>
        <input type="text" name="kontak" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Nama Kontak Darurat</label>
        <input type="text" name="nama_kontak_darurat" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">No. Kontak Darurat</label>
        <input type="text" name="nomor_kontak_darurat" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Gaji</label>
        <input type="number" name="gaji" class="form-control" required>
      </div>

      <div class="col-12 text-end mt-4">
        <a href="index.php" class="btn btn-secondary">Kembali</a>
        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>

      </div>
    </form>
  </div>

  <footer>
    <p class="mt-4">&copy; <?= date("Y"); ?> PT Harmoni TECH Indonesia. All rights reserved.</p>
  </footer>
</div>

</body>
</html>
