<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != "pengguna") {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pelanggan</title>
</head>
<body>
    <h2>Halo, <?php echo $_SESSION['nama']; ?> 👋</h2>

</body>
</html>