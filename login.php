<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Cari karyawan berdasarkan username
$login_berhasil = false;
foreach($karyawan as $id => $data) {
    if($data['username'] == $username && $data['password'] == $password) {
        $_SESSION['id_karyawan'] = $id;
        $login_berhasil = true;
        break;
    }
}

if($login_berhasil) {
    header("Location: dashboard.php");
} else {
    header("Location: index.php?error=Login Gagal! Username atau Password salah.");
}
?>
