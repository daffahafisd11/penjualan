<?php
include("../config.php");

if(isset($_GET['kode_transaksi'])){
    $kode_transaksi = $_GET['kode_transaksi'];
    $sql = "DELETE FROM transaksi WHERE kode_transaksi='$kode_transaksi'";
    $query = mysqli_query($db, $sql);

    if($query){
        header('location: data-transaksi.php');
    } else{
        header("gagal mengapus...");
    }
} else {
    die("Akses dilarang...!");
}

?>