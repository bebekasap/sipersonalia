<?php
session_start();
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM karyawan");
?>

