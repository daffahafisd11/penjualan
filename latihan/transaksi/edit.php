<?php
include("../config.php");

if (!isset($_GET['kode_transaksi'])) {
    die("data tidak ditemukan..");
}

$kode_transaksi = $_GET['kode_transaksi'];

$query = mysqli_query(
    $db,
    "SELECT * FROM transaksi WHERE kode_transaksi='$kode_transaksi'"
);

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("data tidak ditemukan..");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM Edit Transaksi</title>
</head>
<body>
    <header>
        <h3>Form Tambah Transkasi</h3>
    </header>
    <form action="proses-edit.php" method="post">
        <input type="hidden" name="kode_transaksi"
            value="<?php echo $data['kode_transaksi']; ?>">

        <p>
            <label>Kode Barang</label>
            <input type="text" name="kode_barang"
                value="<?php echo $data['kode_barang']; ?>">
        </p>

        <p>
            <label>Nama Barang</label>
            <input type="text" name="nama_barang"
                value="<?php echo $data['nama_barang']; ?>">
        </p>

        <p>
            <label>Harga</label>
            <input type="number" name="harga"
                value="<?php echo $data['harga']; ?>">
        </p>

        <p>
            <label>Jumlah</label>
            <input type="number" name="jumlah"
                value="<?php echo $data['jumlah']; ?>">
        </p>

        <p>
            <label>Tanggal</label>
            <input type="date" name="tanggal"
                value="<?php echo $data['tanggal']; ?>">
        </p>

        <p>
            <input type="submit" name="simpan" value="Simpan">
        </p>
    </form>

</body>
</html>