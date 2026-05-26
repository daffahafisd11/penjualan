<?php include("../config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi</title>
</head>
<body>
    <h1>Data Transaksi</h1>
    <br>
    <nav>
        <a href="../index.php">[+]Balik ke halaman awal</a>
        <br>
        <a href="tambah-transaksi.php">[+] Tambah Baru</a>
    </nav>
    <table border="1">
        <thead>
            <tr>
                <th>Kode Transaksi</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Total Bayar</th>
                <th>tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM transaksi";
            $query = mysqli_query($db, $sql);
            while($dataTransaksi = mysqli_fetch_array($query)) {
                echo "<tr>";

                echo "<td>".$dataTransaksi ['kode_transaksi']."</td>";
                echo "<td>".$dataTransaksi ['kode_barang']."</td>";
                echo "<td>".$dataTransaksi ['nama_barang']."</td>";
                echo "<td>".$dataTransaksi ['harga']."</td>";
                echo "<td>".$dataTransaksi ['jumlah']."</td>";
                echo "<td>".$dataTransaksi ['total_bayar']."</td>";
                echo "<td>".$dataTransaksi ['tanggal']."</td>";

                echo "<td>";
                echo "<a href='edit.php?kode_transaksi=".$dataTransaksi['kode_transaksi']."'>Edit</a> | ";
                echo "<a href='hapus.php?kode_transaksi=".$dataTransaksi['kode_transaksi']."'>Hapus</a> | ";
                echo "</td>";

                echo "</tr>";

            }
            ?>
        </tbody>
    </table> 
    <p>total: <?php echo mysqli_num_rows($query) ?></p>
</body>
</body>
</html>