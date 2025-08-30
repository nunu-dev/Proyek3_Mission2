<?php
// tabel_looping.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tabel dengan Looping PHP</title>
    <style>
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #333;
            padding: 10px;
        }
        th {
            background-color: #333;
            color: white;
        }
        .even {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tabel Dinamis dengan Looping</h2>
        
        <h3>1. Tabel Bilangan Genap</h3>
        <table>
            <tr>
                <th>No</th>
                <th>Bilangan Genap</th>
                <th>Kuadrat</th>
            </tr>
            <?php
            for ($i = 1; $i <= 10; $i++) {
                $bilangan = $i * 2;
                $kuadrat = $bilangan * $bilangan;
                $class = $i % 2 == 0 ? 'even' : '';
                echo "<tr class='$class'>";
                echo "<td>$i</td>";
                echo "<td>$bilangan</td>";
                echo "<td>$kuadrat</td>";
                echo "</tr>";
            }
            ?>
        </table>
        
        <h3>2. Tabel Data Produk</h3>
        <?php
        $produk = [
            ["kode" => "P001", "nama" => "Laptop ASUS", "harga" => 7500000, "stok" => 15],
            ["kode" => "P002", "nama" => "Mouse Logitech", "harga" => 250000, "stok" => 50],
            ["kode" => "P003", "nama" => "Keyboard Mechanical", "harga" => 850000, "stok" => 25],
            ["kode" => "P004", "nama" => "Monitor LG 24\"", "harga" => 2500000, "stok" => 10],
            ["kode" => "P005", "nama" => "Webcam HD", "harga" => 450000, "stok" => 30]
        ];
        
        $total_nilai = 0;
        ?>
        
        <table>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Total Nilai</th>
            </tr>
            <?php
            $no = 1;
            foreach ($produk as $p) {
                $nilai = $p['harga'] * $p['stok'];
                $total_nilai += $nilai;
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $p['kode'] ?></td>
                    <td><?= $p['nama'] ?></td>
                    <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                    <td><?= $p['stok'] ?></td>
                    <td>Rp <?= number_format($nilai, 0, ',', '.') ?></td>
                </tr>
                <?php
            }
            ?>
            <tr>
                <th colspan="5">Total Keseluruhan</th>
                <th>Rp <?= number_format($total_nilai, 0, ',', '.') ?></th>
            </tr>
        </table>
    </div>
</body>
</html>