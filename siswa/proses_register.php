<?php

require_once '../config/koneksi.php';

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal!");
}

// Ambil data dari form
$nis = $_POST['nis'] ?? '';
$nama = $_POST['nama'] ?? '';
$username = $_POST['username'] ?? '';
$telp = $_POST['telp'] ?? '';
$password = $_POST['password'] ?? '';

// Validasi kosong
if (empty($nis) || empty($nama) || empty($username) || empty($telp) || empty($password)) {
    echo "<script>alert('Semua data wajib diisi!'); window.location='register.php';</script>";
    exit;
}

// Enkripsi password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Cek NIS sudah terdaftar
$cek = mysqli_query($koneksi, "SELECT nis FROM siswa WHERE nis='$nis'");
if (!$cek) {
    die("Query error: " . mysqli_error($koneksi));
}

if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('NIS sudah terdaftar!'); window.location='register.php';</script>";
    exit;
}

// Insert data siswa
$query = "INSERT INTO siswa (nis, nama, username, telp, password)
        VALUES ('$nis', '$nama', '$username', '$telp', '$password_hash')";

$simpan = mysqli_query($koneksi, $query);

if ($simpan) {
    echo "<script>alert('Registrasi berhasil! Silakan login'); window.location='login.php';</script>";
} else {
    echo "<script>alert('Registrasi gagal!'); window.location='register.php';</script>";
}

?>