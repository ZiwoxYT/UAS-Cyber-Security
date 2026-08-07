<?php
session_start();
if(isset($_SESSION['id_karyawan'])) {
    header("Location: dashboard.php");
    exit;
}

$error = isset($_GET['error']) ? $_GET['error'] : '';
$lockout = isset($_GET['lockout']) ? $_GET['lockout'] : '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Aman - Sistem Absensi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .login-box { border: 1px solid #ccc; padding: 20px; width: 350px; }
        .error-msg { color: red; font-weight: bold; margin-bottom: 10px; }
        .lockout-msg { color: white; background: red; font-weight: bold; padding: 10px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login Portal Karyawan (Versi 2)</h2>
        
        <?php if($lockout != '') { ?>
            <p class="lockout-msg">&#128274; <?php echo $lockout; ?></p>
        <?php } elseif($error != '') { ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php } ?>

        <form action="login_aman.php" method="POST">
            <label>Username:</label><br>
            <input type="text" name="username" required><br><br>
            
            <label>Password:</label><br>
            <input type="password" name="password" required><br><br>
            
            <input type="submit" value="Masuk (Aman)">
        </form>

        <br>
        <p style="font-size: 12px;">
            <a href="index.php">&larr; Kembali ke Login (Versi 1)</a>
        </p>
    </div>
</body>
</html>
