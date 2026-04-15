<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $nama = $_POST['nama'];       
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = "pengguna";

    $query = "INSERT INTO users (nama, email, password, role)
              VALUES ('$nama', '$email', '$password', '$role')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Registrasi berhasil!'); window.location='login.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h2>Register</h2>
    <form method="POST">
        Nama: <br>
        <input type="nama" name="nama" required><br><br>

        Email: <br>
        <input type="email" name="email" required><br><br>

        Password: <br>
        <input type="password" name="password" required><br><br>

        <button type="submit" name="register">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="login.php">Login</a></p>
</body>
</html>