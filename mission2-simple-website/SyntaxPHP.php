<?php
// Ini adalah komentar satu baris

/* 
   Ini adalah komentar
   multi baris
*/

// Deklarasi variabel
$nama = "John Doe";
$umur = 25;
$nilai = 85.5;
$lulus = true;

// Output
echo "Nama: " . $nama . "<br>";
echo "Umur: $umur tahun<br>";
print "Nilai: $nilai<br>";

// Array
$hobi = ["Membaca", "Coding", "Gaming"];
$mahasiswa = [
    "nama" => "Budi",
    "nim" => "123456",
    "jurusan" => "Informatika"
];

// Function
function sapa($nama) {
    return "Halo, $nama!";
}

echo sapa("Ahmad");
?>