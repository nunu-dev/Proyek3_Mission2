<?php
// pengulangan.php
echo "<h2>Contoh Pengulangan PHP</h2>";

// FOR Loop
echo "<h3>1. FOR Loop</h3>";
for ($i = 1; $i <= 5; $i++) {
    echo "Perulangan ke-$i<br>";
}

// WHILE Loop
echo "<h3>2. WHILE Loop</h3>";
$j = 1;
while ($j <= 5) {
    echo "While ke-$j<br>";
    $j++;
}

// DO-WHILE Loop
echo "<h3>3. DO-WHILE Loop</h3>";
$k = 1;
do {
    echo "Do-While ke-$k<br>";
    $k++;
} while ($k <= 5);

// FOREACH Loop
echo "<h3>4. FOREACH Loop</h3>";
$buah = ["Apel", "Jeruk", "Mangga", "Anggur"];
foreach ($buah as $index => $item) {
    echo "Buah ke-" . ($index + 1) . ": $item<br>";
}

// Nested Loop (Perulangan Bersarang)
echo "<h3>5. Nested Loop - Tabel Perkalian</h3>";
echo "<table border='1' cellpadding='5'>";
for ($baris = 1; $baris <= 5; $baris++) {
    echo "<tr>";
    for ($kolom = 1; $kolom <= 5; $kolom++) {
        $hasil = $baris * $kolom;
        echo "<td>$hasil</td>";
    }
    echo "</tr>";
}
echo "</table>";
?>