<?php include ("../config.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
</head>
<body>
    <h1>Data Barang</h1>
    <br>
    <nav>
        <a href="../index.php">[+]Balik ke halaman awal</a>
        <br>
        <a href="tambah-barang.php">[+] Tambah Baru</a>
    </nav>
    <table border="1">
        <thead>
            <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Merk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM barang";
            $query = mysqli_query($db, $sql);
            while($dataBarang = mysqli_fetch_array($query)) {
                echo "<tr>";

                echo "<td>".$dataBarang ['kode_barang']."</td>";
                echo "<td>".$dataBarang ['nama_barang']."</td>";
                echo "<td>".$dataBarang ['merk']."</td>";
                echo "<td>".$dataBarang ['harga']."</td>";
                echo "<td>".$dataBarang ['jumlah']."</td>";

                echo "<td>";
                echo "<a href='edit.php?kode_barang=".$dataBarang['kode_barang']."'>Edit</a> | ";
                echo "<a href='hapus.php?kode_barang=".$dataBarang['kode_barang']."'>Hapus</a> | ";
                echo "</td>";

                echo "</tr>";

            }
            ?>
        </tbody>
    </table> 
    <p>total: <?php echo mysqli_num_rows($query) ?></p>
</body>
</html>