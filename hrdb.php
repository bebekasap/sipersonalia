<?php
session_start();
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM karyawan");
?>

<?php
include 'config.php';

$sql = "SELECT * FROM karyawan";
$result = mysqli_query($conn, $sql);
?>

<?php
include 'config.php';
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';
$sql = "SELECT * FROM karyawan";

if (!empty($keyword)) {
  $sql .= " WHERE 
            nama LIKE '%$keyword%' OR 
            posisi LIKE '%$keyword%' OR 
            departemen LIKE '%$keyword%' OR 
            email LIKE '%$keyword%'";
}

$result = mysqli_query($conn, $sql);
$totalData = mysqli_num_rows($result);

$where = "";
if (isset($_GET['keyword']) && $_GET['keyword'] != '') {
  $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
  $where .= "nama LIKE '%$keyword%'";
}

if (isset($_GET['filter'], $_GET['value']) && $_GET['filter'] && $_GET['value']) {
  $filter = mysqli_real_escape_string($conn, $_GET['filter']);
  $value = mysqli_real_escape_string($conn, $_GET['value']);
  if ($where) $where .= " AND ";
  $where .= "$filter LIKE '%$value%'";
}

$sql = "SELECT * FROM karyawan";
if ($where) $sql .= " WHERE $where";

$result = mysqli_query($conn, $sql);
$totalData = mysqli_num_rows($result);

?>


<!DOCTYPE html>
<html lang="id">
<head>
  <style>
    .btn-primary {
      background-color: #17a2b8;
      border: none;
    }

    .btn-primary:hover {
      background-color: #138496;
    }

    .table thead {
      background-color: #003366;
      color: white;
    }

    .footer-icon {
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); }
      100% { transform: scale(1); }
    }
    <form class="row g-2 mb-4 sticky-search" method="GET" action="">
       ...
    </form>

  </style>

  <meta charset="UTF-8">
  <title>Data Karyawan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #9eb1c1ff;">

<div class="d-flex align-items-center mb-4">
  <img src="logo.jpg" alt="Logo Perusahaan" style="height: 60px; margin-right: 15px;">
  <div>
    <h2 class="mb-0">Data Karyawan</h2>
    <small class="text-muted">Manajemen Personalia</small>
  </div>
</div>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.html">Home</a>
    <div class="d-flex text-white">
      <span class="me-3">👤 Cowok Agil</span>
      <a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <a href="pform.php" class="btn btn-success mb-3">+ Tambah Karyawan</a>

  <div class="table-responsive">
  <form class="row g-2 mb-4" method="GET" action="">
    <div class="col-md-4">
      <input type="text" class="form-control" name="keyword" placeholder="Cari nama karyawan...." value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>">
    </div>
    <div class="col-md-3">
      <select name="filter" class="form-select">
        <option value="">Filter (opsional)</option>
        <option value="departemen" <?= (isset($_GET['filter']) && $_GET['filter'] == 'departemen') ? 'selected' : '' ?>>Departemen</option>
        <option value="status" <?= (isset($_GET['filter']) && $_GET['filter'] == 'status') ? 'selected' : '' ?>>Status</option>
      </select>
    </div>
    <div class="col-md-3">
      <input type="text" class="form-control" name="value" placeholder="Isi filter" value="<?= isset($_GET['value']) ? htmlspecialchars($_GET['value']) : '' ?>">
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-primary w-100">🔍 Cari</button>
    </div>
  </form>

    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Tempat Lahir</th> 
          <th>Tanggal Lahir</th>
          <th>Alamat</th>
          <th>Departemen</th>
          <th>Posisi</th>
          <th>Status</th>
          <th>Negara Asal</th>
          <th>Email</th>
          <th>Kontak</th>
          <th>Nama Kontak Darurat</th>
          <th>Nomor Kontak Darurat</th>
          <th>Gaji</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($totalData > 0): 
              $no = 1;
              while($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['tempat_lahir']);?></td>
            <td><?= htmlspecialchars($row['tanggal_lahir']); ?></td>
            <td><?= htmlspecialchars($row['alamat']); ?></td>
            <td><?= htmlspecialchars($row['departemen']); ?></td>
            <td><?= htmlspecialchars($row['posisi']); ?></td>
            <td><?= htmlspecialchars($row['status']); ?></td>
            <td><?= htmlspecialchars($row['negara_asal']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['kontak']); ?></td>
            <td><?= htmlspecialchars($row['nama_kontak_darurat']); ?></td>
            <td><?= htmlspecialchars($row['nomor_kontak_darurat']); ?></td>
            <td>Rp <?= number_format($row['gaji'], 0, ',', '.'); ?></td>
          </tr>
        <?php endwhile; else: ?>
          <tr>
            <td colspan="14" class="text-center text-danger fw-bold">🚫 Data tidak ditemukan.</td>
          </tr>
        <?php endif; ?>
      </tbody>

    </table>
  </div>
</div>

<footer class="text-center bg-dark text-white py-3 fixed-bottom border-top shadow-lg">
  <div class="d-flex justify-content-center align-items-center gap-2">
    <span class="animate__animated animate__fadeInLeft">&#128187;</span>
    <p class="mb-0">&copy; <?= date("Y"); ?> PT Harmoni TECH Indonesia. All Rights Reserved.</p>
    <span class="animate__animated animate__fadeInRight">&#128104;&#8205;&#128187;</span>
  </div>
</footer>er>


</body>
</html>
