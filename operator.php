<?php
$a = 10;
$b = 5;

$hasilTambah = $a + $b;
$hasilKurang = $a -$b;
$hasilKali = $a * $b;
$hasilBagi = $a / $b;
$sisaBagi = $a % $b;
$pangkat = $a ** $b; 

echo "Hasil Penjumlahan : $hasilTambah <br>";
echo "Hasil Pengurangan : $hasilKurang <br>";
echo "Hasil Perkalian : $hasilKali <br>";
echo "Hasil Pembagian : $hasilBagi <br>";
echo "Hasil Sisa Bagi : $sisaBagi <br>";
echo "Hasil Pangkat : $pangkat <br>";
echo "<br>";

$hasilSama = $a == $b;
$hasilTidakSama = $a != $b;
$hasilLebihKecil = $a < $b;
$hasilLebihBesar = $a > $b;
$hasilLebihKecilSama = $a <= $b;
$hasilLebihBesarSama = $a >= $b;

echo "Apakah $a sama dengan $b? ";
var_dump($hasilSama);
echo "<br>";

echo "Apakah $a tidak sama dengan $b? ";
var_dump($hasilTidakSama);
echo "<br>";

echo "Apakah $a Lebih Kecil $b? ";
var_dump($hasilLebihKecil);
echo "<br>";

echo "Apakah $a Lebih Besar $b? ";
var_dump($hasilLebihBesar);
echo "<br>";

echo "Apakah $a Lebih kecil atau sama denagn $b? ";
var_dump($hasilLebihKecilSama);
echo "<br>";

echo "Apakah $a Lebih besar atau sama denagn $b? ";
var_dump($hasilLebihBesarSama);
echo "<br>";
echo"<br>";

$hasilAnd = $a && $b;
$hasilOr = $a || $b;
$hasilNotA = !$a;
$hasilNotB = !$b;

echo "Hasil AND (a && b) : ";
var_dump($hasilAnd);
echo "<br>";

echo "Hasil OR (a || b) : ";
var_dump($hasilOr);
echo "<br>";

echo "Hasil NOT A (!a) : ";
var_dump($hasilNotA);
echo "<br>";

echo "Hasil NOT B (!b) : ";
var_dump($hasilNotB);
echo "<br><br>s";


$a += $b; 
echo "etelah a += b, nilai a = $a <br>";
$a -= $b; 
echo "Setelah a -= b, nilai a = $a <br>";
$a *= $b; 
echo "Setelah a *= b, nilai a = $a <br>";
$a /= $b; 
echo "Setelah a /= b, nilai a = $a <br>";
$a %= $b; 
echo "Setelah a %= b, nilai a = $a <br><br>";


$hasilIdentik = $a === $b;
$hasilTidakIdentik = $a !== $b;

echo "Nilai a: ";
var_dump($a);
echo "<br>Nilai b: ";
var_dump($b);
echo "<br><br>";

echo "Apakah $a identik dengan $b? ";
var_dump($hasilIdentik);
echo "<br>";

echo "Apakah $a tidak identik dengan $b? ";
var_dump($hasilTidakIdentik);
echo "<br><br>";

$totalKursi = 45;
$kursiTerisi = 28;
$kursiKosong = $totalKursi - $kursiTerisi;

$persentaseKosong = ($kursiKosong / $totalKursi) * 100;

echo "Total kursi: $totalKursi <br>";
echo "Kursi teris: $kursiTerisi <br>";
echo "Kursi Kosong: $kursiKosong <br>";
echo "Persentase kursi kosong: $persentaseKosong %<br>";

?>