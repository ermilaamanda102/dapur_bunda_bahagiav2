<?php
include '../koneksi.php';

$success = false;
$error = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = md5($_POST['password']); // Gunakan md5 sesuai sistem lama

    // Cek username atau email sudah ada
    $check = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Username atau Email sudah terdaftar!";
    } else {
        mysqli_query($koneksi, "INSERT INTO admin (username, email, password) VALUES ('$username','$email','$password')");
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register Admin</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body { background:#f5f5f5; font-family:Arial, sans-serif; }
    .register-box {
      width:350px;
      margin:80px auto;
      background:#d98c8c;
      padding:25px;
      border-radius:10px;
      text-align:center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    /* Hapus underline di h2 */
    .register-box h2 { 
        margin:0; 
        font-size:20px; 
        font-weight:bold; 
        text-decoration: none; /* <-- underline dihapus */
        color: white; 
    }

    .register-box .logo-container { margin:5px 0 20px 0; }
    .register-box .logo-container img { width: 200px; height: auto; }

    .register-box input { width:90%; padding:10px; margin:8px 0; border:none; border-radius:5px; background:#ddd; font-size:14px; }
    .register-box button { padding:10px 20px; background:#a04444; color:white; border:none; border-radius:10px; cursor:pointer; margin-top:10px; width:95%; font-size:15px; }
    .register-box button:hover { background:#802f2f; }

    .login-link { font-size:12px; display:block; margin-top:5px; color:white; text-decoration:none; }
    .login-link:hover { text-decoration: underline; } /* underline hanya untuk hover */
  </style>
</head>
<body>

<div class="register-box">
  <h2>Register Admin</h2>
  <div class="logo-container">
    <img src="../img/logo.png" alt="Dapur Bunda Bahagia Logo">
  </div>

  <form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <a href="admin_login.php" class="login-link">Sudah punya akun? Login!</a>
    <br>
    <button type="submit" name="register">Register</button>
  </form>
</div>

<?php if ($success): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Berhasil!',
  text: 'Admin berhasil terdaftar!',
  confirmButtonText: 'Login Sekarang'
}).then(() => {
  window.location.href = "admin_login.php";
});
</script>
<?php endif; ?>

<?php if (!empty($error)): ?>
<script>
Swal.fire({
  icon: 'error',
  title: 'Gagal!',
  text: '<?= $error ?>'
});
</script>
<?php endif; ?>

</body>
</html>
