<?php
session_start();
include '../koneksi.php'; // pastikan koneksi ke database

$error = ''; // inisialisasi error

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' OR email='$username' LIMIT 1");
    $row = mysqli_fetch_assoc($query);

    if ($row) {
        // Cocokkan password dengan md5 (sesuai register lama)
        if ($row['password'] === md5($password)) {
            $_SESSION['admin'] = $row['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username atau Email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin</title>
  <style>
    body { 
      background: #f5f5f5; 
      font-family: Arial, sans-serif; 
    }

    .login-box {
      width: 350px;
      margin: 80px auto;
      background: #d98c8c;
      padding: 25px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    /* Judul tanpa underline */
    .login-box h2 { 
      margin: 0 0 15px 0; 
      font-size: 20px; 
      font-weight: bold; 
      text-decoration: none; 
      color: #fff; 
    }

    .login-box .logo-container { 
      margin: 5px 0 20px 0; 
    }
    .login-box .logo-container img { 
      width: 200px; 
      height: auto; 
    }

    .login-box input {
      width: 90%;
      padding: 10px;
      margin: 8px 0;
      border: none;
      border-radius: 5px;
      background: #f9f9f9;
      font-size: 14px;
    }

    .login-box button {
      padding: 10px 20px;
      background: #a04444;
      color: white;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      margin-top: 10px;
      width: 95%;
      font-size: 15px;
      transition: background 0.3s;
    }
    .login-box button:hover { 
      background: #802f2f; 
    }

    .register-link {
      font-size: 12px;
      display: block;
      margin-top: 8px;
      color: #fff;
      text-decoration: none;
    }
    .register-link:hover { 
      text-decoration: underline; 
    }

    .error {
      background: #ffcccc;
      color: #900;
      padding: 8px;
      border-radius: 5px;
      margin-bottom: 10px;
      font-size: 13px;
    }

    /* Tombol Kembali presisi */
    .back-btn {
      display: block;              /* agar tombol menempati satu baris penuh */
      margin: 15px auto 0 auto;    /* jarak atas 15px, center horizontal */
      font-size: 14px;
      color: #fff;
      text-decoration: none;       /* hapus underline */
      cursor: pointer;
      background: #a04444;
      padding: 12px 0;             /* tinggi tombol lebih presisi */
      border-radius: 10px;
      width: 95%;                  /* sama dengan tombol login */
      text-align: center;
      transition: background 0.3s;
    }
    .back-btn:hover { 
      color: #eee; 
      background: #802f2f; 
    }
  </style>
</head>
<body>

<div class="login-box">
  <h2>Login Admin</h2>
  <div class="logo-container">
    <img src="../img/logo.png" alt="Dapur Bunda Bahagia Logo">
  </div>

  <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

  <form method="POST">
    <input type="text" name="username" placeholder="Username / Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <a href="admin_register.php" class="register-link">Buat akun / Register</a>
    <button type="submit" name="login">Login</button>
  </form>

  <a href="../index.php" class="back-btn">&larr; Kembali ke Halaman Pelanggan</a>
</div>

</body>
</html>
