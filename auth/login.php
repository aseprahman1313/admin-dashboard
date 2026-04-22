<?php
session_start();
include '../config/database.php';

if (isset($_SESSION['login'])) {
    header('Location: ../index.php');
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $user = mysqli_fetch_assoc($query);

    if ($user) {
        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

        header('Location: ../index.php');
        exit;
    } else {
        $error = 'Username atau password salah';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #020617, #0f172a, #1d4ed8);
        }
        .login-box {
            width: 100%;
            max-width: 420px;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 24px;
            padding: 32px;
            color: white;
            box-shadow: 0 20px 50px rgba(0,0,0,0.35);
        }
        .login-box h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }
        .login-box p {
            color: #cbd5e1;
            margin-bottom: 24px;
        }
        .login-box label {
            display: block;
            margin-bottom: 8px;
            margin-top: 16px;
            font-size: 14px;
        }
        .login-box input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 14px;
            border: none;
            outline: none;
        }
        .login-box button {
            width: 100%;
            margin-top: 22px;
            padding: 14px;
            border: none;
            border-radius: 14px;
            background: #ef4444;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        .error {
            margin-top: 14px;
            color: #fecaca;
            background: rgba(239, 68, 68, 0.15);
            padding: 10px 12px;
            border-radius: 12px;
        }
        .demo {
            margin-top: 18px;
            font-size: 13px;
            color: #cbd5e1;
        }
    </style>
</head>
<body>
    <form class="login-box" method="POST">
        <h1>JT Admin</h1>
        <p>Login untuk masuk ke dashboard user</p>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>

        <?php if ($error) : ?>
            <div class="error"><?= $error; ?></div>
        <?php endif; ?>

        <div class="demo">
            Demo login: velaaasephardi / 1
        </div>
    </form>
</body>
</html>