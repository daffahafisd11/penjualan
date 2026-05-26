<?php
include("../config.php");

if(!isset($_GET['kode_barang'])){
    header('location: data-barang.php');
}
$kode = $_GET['kode_barang'];

$sql = "SELECT * FROM barang WHERE kode_barang='$kode'";
$query = mysqli_query($db, $sql);
$dataBarang = mysqli_fetch_assoc($query);

if(mysqli_num_rows($query)<1){
    die("data tidak ditemukan..");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM Edit Barang</title>
</head>
<body>
    <header>
        <h3>Form Tambah barang</h3>
    </header>
    <form action="proses-edit.php" method="post">
        <fieldset>
            <input type="hidden" name="kode_barang" value="<?php echo $dataBarang['kode_barang']?>">
            <p>
                <label for="kode">Kode Barang</label>
                <input type="text" name="kode" value="<?php echo $dataBarang['kode_barang']?>" />
            </p>
            <p>
                <label for="kode">Nama Barang</label>
                <input type="text" name="nama" value="<?php echo $dataBarang['nama_barang']?>" />
            </p>
            <p>
                <label for="kode">Merk Barang</label>
                <input type="text" name="merk" value="<?php echo $dataBarang['merk']?>" />
            </p>
            <p>
                <label for="kode">Harga Barang</label>
                <input type="number" name="harga" value="<?php echo $dataBarang['harga']?>" />
            </p>
            <p>
                <label for="kode">Jumlah Barang</label>
                <input type="number" name="jumlah" value="<?php echo $dataBarang['jumlah']?>" />
            </p>
            <p>
                <input type="submit" value="Simpan" name="simpan">
            </p>
        </fieldset>
    </form>
</body>
</html>