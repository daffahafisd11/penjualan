<?php
$server = "localhost";
$user = "root";
$password = "";
$dataBase = "penjualan_online";

$db = mysqli_connect($server, $user, $password, $dataBase);

if (!$db) {
    die("koneksi gagal: " . mysqli_connect_error());
}
?>