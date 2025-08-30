<?php
// program_berurutan.php
echo "<h2>Program Instruksi Berurutan</h2>";

// Step 1: Input data
$nama = "Andi Pratama";
$nilai_tugas = 80;
$nilai_uts = 75;
$nilai_uas = 85;

// Step 2: Proses perhitungan
$nilai_akhir = ($nilai_tugas * 0.3) + ($nilai_uts * 0.3) + ($nilai_uas * 0.4);

// Step 3: Tentukan grade
if ($nilai_akhir >= 85) {
    $grade = "A";
} elseif ($nilai_akhir >= 75) {
    $grade = "B";
} elseif ($nilai_akhir >= 65) {
    $grade = "C";
} elseif ($nilai_akhir >= 55) {
    $grade = "D";
} else {
    $grade = "E";
}

// Step 4: Output hasil
echo "Nama Mahasiswa: $nama<br>";
echo "Nilai Tugas: $nilai_tugas<br>";
echo "Nilai UTS: $nilai_uts<br>";
echo "Nilai UAS: $nilai_uas<br>";
echo "Nilai Akhir: $nilai_akhir<br>";
echo "Grade: $grade<br>";
?>