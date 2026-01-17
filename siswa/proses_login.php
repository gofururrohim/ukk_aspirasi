<?php

session_start();
require_once '../config/koneksi.php';

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal!");
}

// Ambil data dari form
$nis = $_POST['nis'] ?? '';
$password = $_POST['password'] ?? '';

// Validasi kosong
if (empty($nis) || empty($password)) {
    echo "<script>alert('NIS dan password wajib diisi!'); window.location='login.php';</script>";
    exit;
}

// Cek NIS di database
$query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$nis'");
if (!$query) {
    die("Query error: " . mysqli_error($koneksi));
}

if (mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);
    
    // Verifikasi password
    if (password_verify($password, $user['password'])) {
        // Login berhasil
        $_SESSION['nis'] = $user['nis'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['login'] = true;
        echo "<script>alert('Login berhasil!'); window.location='dashboard.php';</script>";
        exit;
    } else {
        // Password salah
        echo "<script>alert('Password salah!'); window.location='login.php';</script>";
        exit;
    }
} else {
    // NIS tidak ditemukan
    echo "<script>alert('NIS tidak terdaftar!'); window.location='login.php';</script>";
    exit;
}

?>