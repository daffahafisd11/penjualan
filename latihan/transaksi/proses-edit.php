<?php
include("../config.php");

if(isset($_POST['simpan'])){

    $kode_transaksi = $_POST['kode_transaksi'];
    $kode           = $_POST['kode_barang'];
    $nama_barang    = $_POST['nama_barang'];
    $harga          = $_POST['harga'];
    $jumlah         = $_POST['jumlah'];
    $tanggal        = $_POST['tanggal'];

    $sql = "UPDATE transaksi SET
            kode_barang='$kode',
            nama_barang='$nama_barang',
            harga='$harga',
            jumlah='$jumlah',
            tanggal='$tanggal'
            WHERE kode_transaksi='$kode_transaksi'";

    $query = mysqli_query($db, $sql);

    if($query){
        header('Location: data-transaksi.php?status=sukses');
    } else{
        header('Location: data-transaksi.php?status=gagal');
    }

} else{
    die("Akses dilarang...!");
}
?>