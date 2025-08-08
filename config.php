
<?php
$host = "localhost";     // atau 127.0.0.1
$user = "root";          // default XAMPP
$pass = "";              // default XAMPP (kosong)
$db   = "hr_db"; // ganti sesuai nama DB kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>


