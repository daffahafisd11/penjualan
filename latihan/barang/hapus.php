<?php
include("../config.php");

if(isset($_GET['kode_barang'])){
    $kode = $_GET['kode_barang'];
    $sql = "DELETE FROM barang WHERE kode_barang='$kode'";
    $query = mysqli_query($db, $sql);

    if($query){
        header('Location: data-barang.php');
    } else{
        header("gagal mengapus...");
    }
} else {
    die("Akses dilarang...!");
}

?>