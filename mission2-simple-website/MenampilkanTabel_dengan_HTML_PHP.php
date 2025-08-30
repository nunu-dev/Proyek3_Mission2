<?php
// tabel_html_php.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tabel HTML & PHP</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
    </style>
</head>
<body>
    <h2>Data Mahasiswa</h2>
    
    <?php
    // Data mahasiswa (array associative)
    $mahasiswa = [
        ["nim" => "2021001", "nama" => "Ahmad Fauzi", "jurusan" => "Teknik Informatika", "ipk" => 3.45],
        ["nim" => "2021002", "nama" => "Siti Nurhaliza", "jurusan" => "Sistem Informasi", "ipk" => 3.67],
        ["nim" => "2021003", "nama" => "Budi Santoso", "jurusan" => "Teknik Informatika", "ipk" => 3.21],
        ["nim" => "2021004", "nama" => "Diana Putri", "jurusan" => "Sistem Informasi", "ipk" => 3.89],
        ["nim" => "2021005", "nama" => "Eko Prasetyo", "jurusan" => "Teknik Informatika", "ipk" => 3.55]
    ];
    ?>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>IPK</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($mahasiswa as $mhs): 
                $status = $mhs['ipk'] >= 3.5 ? "Cum Laude" : "Memuaskan";
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $mhs['nim'] ?></td>
                <td><?= $mhs['nama'] ?></td>
                <td><?= $mhs['jurusan'] ?></td>
                <td><?= number_format($mhs['ipk'], 2) ?></td>
                <td><?= $status ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>