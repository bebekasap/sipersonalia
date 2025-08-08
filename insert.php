<?php
include "config.php";
$conn = new mysqli("localhost", "root", "", "hr_db");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $departemen = $_POST['departemen'];
    $posisi = $_POST['posisi'];
    $status = $_POST['status'];
    $negara_asal = $_POST['negara_asal'];
    $email = $_POST['email'];
    $kontak = $_POST['kontak'];
    $nama_kontak_darurat = $_POST['nama_kontak_darurat'];
    $nomor_kontak_darurat = $_POST['nomor_kontak_darurat'];
    $gaji = $_POST['gaji'];

    // Query insert
    $sql = "INSERT INTO karyawan 
    (nama, tempat_lahir, tanggal_lahir, alamat, departemen, posisi, status, negara_asal, email, kontak, nama_kontak_darurat, nomor_kontak_darurat, gaji)
    VALUES 
    ('$nama', '$tempat_lahir', '$tanggal_lahir', '$alamat', '$departemen', '$posisi', '$status', '$negara_asal', '$email', '$kontak', '$nama_kontak_darurat', '$nomor_kontak_darurat', '$gaji')";

    if (mysqli_query($conn, $sql)) {
        echo "Berhasil disimpan";
        header("Location: hrdb.php"); // redirect ke list setelah sukses
        exit;
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>
