<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Tambah Transaksi</title>
</head>
<body>

<header>
    <h3>Form Tambah Transaksi</h3>
</header>

<form action="proses-tambah-transaksi.php" method="post">
    <fieldset>

        <!-- KODE TRANSAKSI -->
        <p>
            <label for="kode_transaksi">Kode Transaksi</label><br>
            <input type="text" name="kode_transaksi" id="kode_transaksi" placeholder="Kode Transaksi" required>
        </p>

        <!-- KODE BARANG -->
        <p>
            <label for="kode_barang">Kode Barang</label><br>
            <input type="text" name="kode_barang" id="kode_barang" placeholder="Kode Barang" required>
        </p>

        <p>
            <label for="nama_barang">Nama Barang</label><br>
            <input type="text" name="nama_barang" id="nama_barang" placeholder="Nama Barang" required>
        </p>

        <p>
            <label for="harga">Harga</label><br>
            <input type="number" name="harga" id="harga" placeholder="Harga" required>
        </p>

        <p>
            <label for="jumlah">Jumlah</label><br>
            <input type="number" name="jumlah" id="jumlah" placeholder="Jumlah" required>
        </p>

        <p>
            <label for="tanggal">Tanggal</label><br>
            <input type="date" name="tanggal" id="tanggal" required>
        </p>

        <p>
            <input type="submit" name="tambah" value="Tambah Transaksi">
        </p>

    </fieldset>
</form>

</body>
</html>
