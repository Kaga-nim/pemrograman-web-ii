<?php

$conn = mysqli_connect("localhost", "root", "", "uas_pwii");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi berhasil";

?>