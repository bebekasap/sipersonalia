<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Login sederhana (bisa nanti ganti ke database)
    if ($username === 'kadek' && $password === '12345') {
        $_SESSION['username'] = $username;
        header('Location: dashboard.html');
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #446f8cff, #b0ba57ff, #7b3e3eff);
      background-size: cover;
      background-attachment: fixed;
    }
    .card {
      backdrop-filter: blur(5px);
      background-color: rgba(132, 61, 61, 0.14);
      border: none;
      border-radius: 1rem;
    }
    footer {
      text-align: center;
      color: #fff;
      margin-top: 20px;
    }
  </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
  <div class="card p-4 shadow w-100" style="max-width: 400px;">
    <h4 class="text-center mb-3">Login Dulu Gaes</h4>
    <?php if (!empty($error)) : ?>
      <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" class="form-control" name="username" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Masuk</button>
    </form>
  </div>
</div>

<footer class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
  <p>&copy; <?= date("Y"); ?> PT Harmoni TECH Indonesia. All Rights Reserved.</p>
</footer>

</body>
</html>
