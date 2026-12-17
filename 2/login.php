<?php
session_start();

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "habib" && $password == "12345") {

        $_SESSION['username'] = $username;
        $_SESSION['nama'] = "Habib Abdul Ghani";

        header("Location: beranda.php");
        exit;

    } else {
        echo "Username atau password salah!";
    }
}
?>

<h2>Login User</h2>

<form method="POST">

    Username:
    <input type="text" name="username">
    <br><br>

    Password:
    <input type="password" name="password">
    <br><br>

    <button type="submit" name="login">Login</button>

</form>
