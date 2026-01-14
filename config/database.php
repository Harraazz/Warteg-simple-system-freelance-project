<?php
$host = "localhost";   // biasanya localhost
$user = "root";        // default XAMPP
$pass = "";            // default kosong
$db   = "warteg2";   // nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
