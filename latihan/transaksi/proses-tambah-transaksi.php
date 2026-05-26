<?php
include("../config.php");

if (isset($_POST['tambah'])) {

    $kode_transaksi = $_POST['kode_transaksi'];
    $kode_barang    = $_POST['kode_barang'];
    $nama_barang    = $_POST['nama_barang'];
    $harga          = $_POST['harga'];
    $jumlah         = $_POST['jumlah'];
    $tanggal        = $_POST['tanggal'];

    // Hitung total bayar
    $total_bayar = $harga * $jumlah;

    $sql = "INSERT INTO transaksi 
            (kode_transaksi, kode_barang, nama_barang, harga, jumlah, total_bayar, tanggal)
            VALUES
            ('$kode_transaksi', '$kode_barang', '$nama_barang', '$harga', '$jumlah', '$total_bayar', '$tanggal')";

    $query = mysqli_query($db, $sql);

    if ($query) {
        header("Location: data-transaksi.php?status=sukses");
    } else {
        header("Location: data-transaksi.php?status=gagal");
    }

} else {
    die("Akses dilarang...!");
}
?>
