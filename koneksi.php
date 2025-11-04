<?php
$host = "localhost";
$user = "xirpl3-11"; // ganti kalau punya user lain
$pass = "0084233237";     // isi password MySQL kamu jika ada
$db   = "db_xirpl3-11_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>