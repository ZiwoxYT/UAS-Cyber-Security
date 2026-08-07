<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

if(!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = [];
}

if(isset($_SESSION['login_attempts'][$username])) {
    $attempts = $_SESSION['login_attempts'][$username];
    
    if($attempts['count'] >= 3) {
        $waktu_lockout = $attempts['waktu_terakhir'] + 60;
        
        if(time() < $waktu_lockout) {
            $sisa = $waktu_lockout - time();
            header("Location: index_aman.php?lockout=Akun '$username' TERKUNCI! Coba lagi dalam $sisa detik. (Account Lockout aktif setelah 3x gagal)");
            exit;
        } else {
            // Waktu lockout sudah habis, reset counter
            $_SESSION['login_attempts'][$username] = ['count' => 0, 'waktu_terakhir' => 0];
        }
    }
}

$login_berhasil = false;
foreach($karyawan as $id => $data) {
    if($data['username'] == $username && $data['password'] == $password) {
        $_SESSION['id_karyawan'] = $id;
        $login_berhasil = true;
        
        // Reset counter percobaan gagal karena sudah berhasil login
        unset($_SESSION['login_attempts'][$username]);
        break;
    }
}

if($login_berhasil) {
    header("Location: dashboard.php");
} else {
    if(!isset($_SESSION['login_attempts'][$username])) {
        $_SESSION['login_attempts'][$username] = ['count' => 0, 'waktu_terakhir' => 0];
    }
    
    $_SESSION['login_attempts'][$username]['count']++;
    $_SESSION['login_attempts'][$username]['waktu_terakhir'] = time();
    
    $gagal = $_SESSION['login_attempts'][$username]['count'];
    $sisa_percobaan = 3 - $gagal;
    
    if($sisa_percobaan <= 0) {
        header("Location: index_aman.php?lockout=Akun '$username' TERKUNCI selama 1 menit! Anda sudah gagal 3 kali berturut-turut.");
    } else {
        header("Location: index_aman.php?error=Login Gagal! Sisa percobaan: $sisa_percobaan dari 3 sebelum akun dikunci.");
    }
}
?>
