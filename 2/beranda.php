<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<h2>Selamat Datang!</h2>

<h3>Identitas Pengguna</h3>

<p>Nama: <?php echo $_SESSION['nama']; ?></p>

<p>Username: <?php echo $_SESSION['username']; ?></p>

<p>Status: Login</p>

<a href="logout.php"> 
    <button>Keluar</button>
</a>

