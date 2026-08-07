<?php
session_start();
if(isset($_SESSION['id_karyawan'])) {
    header("Location: dashboard.php");
    exit;
}

$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Absensi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .login-box { border: 1px solid #ccc; padding: 20px; width: 350px; }
        .error-msg { color: red; font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login Portal Karyawan</h2>
        
        <?php if($error != '') { ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php } ?>

        <form action="login.php" method="POST">
            <label>Username:</label><br>
            <input type="text" name="username" required><br><br>
            
            <label>Password:</label><br>
            <input type="password" name="password" required><br><br>
            
            <input type="submit" value="Masuk">
        </form>

        <br>
        <p style="font-size: 12px;">
            <a href="index_aman.php">Login (Versi 2)</a>
        </p>
    </div>
</body>
</html>
