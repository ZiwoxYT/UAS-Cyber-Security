<?php
session_start();
include 'db.php';

// Cek apakah user sudah login atau belum
if(!isset($_SESSION['id_karyawan'])) {
    header("Location: index.php");
    exit;
}

$my_id = $_SESSION['id_karyawan'];
$my_data = $karyawan[$my_id];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Karyawan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .menu { background-color: #f4f4f4; padding: 10px; border: 1px solid #ddd; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>Selamat Datang, <?php echo $my_data['nama']; ?></h2>
    <p>ID Karyawan Anda: <b><?php echo $my_id; ?></b> | Username: <b><?php echo $my_data['username']; ?></b></p>
    
    <div class="menu">
        <h3>Menu Karyawan</h3>
        <ul>
            <li><a href="dokumen.php?id_karyawan=<?php echo $my_id; ?>">Lihat Slip Gaji & Rekap Absensi (Versi 1)</a></li>
            <li><a href="dokumen_aman.php?id_karyawan=<?php echo $my_id; ?>">Lihat Slip Gaji & Rekap Absensi (Versi 2)</a></li>
            
            <br>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</body>
</html>
