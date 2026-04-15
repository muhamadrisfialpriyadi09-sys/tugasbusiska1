<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if ($data) {
        $_SESSION['role'] = $data['role'];
        $_SESSION['nama'] = $data['nama']; 

        if ($data['role'] == "admin") {
            header("Location: admin.php");
        } elseif ($data['role'] == "mekanik") {
            header("Location: mekanik.php");
        } else {
            header("Location: pelanggan.php");
        }
    } else {
        echo "<script>alert('Email atau password salah!');</script>"; 
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <form method="POST">
        Email: <br>
        <input type="email" name="email" required><br><br>

        Password: <br>
        <input type="password" name="password" required><br><br>

        <button type="submit" name="login">Login</button>
    </form>

    <p>Belum punya akun? <a href="register.php">Daftar</a></p>
</body>
</html>