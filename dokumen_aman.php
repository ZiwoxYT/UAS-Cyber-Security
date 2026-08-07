<?php
session_start();
include 'db.php';

if(!isset($_SESSION['id_karyawan'])) {
    header("Location: index.php");
    exit;
}

$id_request = $_GET['id_karyawan'];

if($_SESSION['id_karyawan'] != $id_request) {
    echo "<h2 style='color:red'>Akses Ditolak!</h2>";
    echo "<p>Anda mencoba mengakses dokumen milik pengguna lain. Aktivitas ini telah dicatat sistem.</p>";
    echo "<a href='dashboard.php'>Kembali ke Dashboard</a>";
    exit; // Berhenti mengeksekusi kode di bawahnya
}

if(isset($karyawan[$id_request])) {
    $data = $karyawan[$id_request];
} else {
    die("Dokumen tidak ditemukan!");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dokumen Sensitif (Aman)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .box { border: 1px solid #000; padding: 15px; margin-bottom: 20px; background-color: #fafafa; }
    </style>
</head>
<body>
    <h2>Slip Gaji & Rekap Absensi</h2>
    
    <div class="box">
        <h3>Informasi Pribadi (PII)</h3>
        <p>Nama: <?php echo $data['nama']; ?></p>
        <p>NIK: <?php echo $data['nik']; ?></p>
        <p>Alamat: <?php echo $data['alamat']; ?></p>
        <p>No Telp: <?php echo $data['no_telp']; ?></p>
    </div>

    <div class="box">
        <h3>Data Finansial</h3>
        <p>Gaji Pokok: <?php echo $data['gaji_pokok']; ?></p>
        <p>Bonus: <?php echo $data['bonus']; ?></p>
        <p>Potongan: <?php echo $data['potongan']; ?></p>
        <p>Rekening Bank: <?php echo $data['rekening']; ?></p>
    </div>

    <div class="box">
        <h3>Log Absensi Operasional</h3>
        <ul>
            <?php foreach($data['absensi'] as $absen) { ?>
                <li><?php echo $absen; ?></li>
            <?php } ?>
        </ul>
    </div>

    <p><a href="dashboard.php">&larr; Kembali ke Dashboard</a></p>
</body>
</html>
