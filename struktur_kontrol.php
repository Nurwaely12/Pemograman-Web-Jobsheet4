<?php
$nilaiNumerik = 92;

if ($nilaiNumerik >= 90 && $nilaiNumerik <= 100) {
    echo "Nilai huruf: A";
}elseif ($nilaiNumerik >= 80 && $nilaiNumerik < 90) {
    echo "Nilai huruf: B";
}elseif ($nilaiNumerik >= 70 && $nilaiNumerik < 80 ) {
    echo "Nilai huruf: C";
}elseif ($nilaiNumerik < 70) {
    echo "Nilai huruf: D";
}
echo "<br> <br> ";

$jarakSaatIni = 0;
$jarakTarget = 500;
$peningkatkanHarian = 30;
$hari = 0;

while ($jarakSaatIni < $jarakTarget) {
    $jarakSaatIni += $peningkatkanHarian;
    $hari++;
}
echo "Atlet tersebut memerlukan $hari hari untuk mencapai jarak 500 kilometer.";
echo "<br> <br>";

$jumlahLahan = 10;
$tanamanPerlahan = 5;
$buahPerTanaman = 10;
$jumlahBuah = 0;

for ($i = 1; $i <= $jumlahLahan; $i++) {
    $jumlahBuah += ($tanamanPerlahan *  $buahPerTanaman);
}

echo "Jumlah buah yang akan dipanen adalah: $jumlahBuah";
echo "<br><br>";

$skorUjian = [85, 92, 78, 96, 88];
$totalSkor = 0;

foreach ($skorUjian as $skor) {
    $totalSkor += $skor;
}

echo "Total skor ujian adalah: $totalSkor<br>";
echo "<br><br>";

$nilaiSiswa = [85, 92, 58, 64, 90, 55, 88, 79, 70, 96];

foreach ($nilaiSiswa as $nilai) {
    if ($nilai < 60 ) {
        echo "Nilai: $nilai (Tidak lulus) <br>";
        continue;
    }
    echo "Nilai: $nilai (Lulus) <br>";
} echo "<br>";

    $nilaiSiswa = [85, 92, 78, 64, 90, 75, 88, 79, 70, 96];
    sort ($nilaiSiswa);

    $nilaiDipkai = array_slice($nilaiSiswa, 2, count($nilaiSiswa) - 4);
    $totalNilai = array_sum($nilaiDipkai);
    
    echo "Daftar nilai setelah diurutkan: ". implode(", ", $nilaiSiswa). "<br>";
    echo "Nilai yang dipakai (setelah abaikan 2 terendah & 2 tertinggi) : " . implode(", ", $nilaiDipkai). "<br>"; 
    echo "Total nilai yang dipakai: $totalNilai<br> <br>";

    $hargaProduk = 120000;
    $diskonPersen = 20;
    $diskon = 0;

    if ($hargaProduk > 100000) {
        $diskon = 0.2 * $hargaProduk; 
    }

    $hargaBayar = $hargaProduk - $diskon;

    echo "Harga produk: Rp $hargaProduk<br>";
    echo "Diskon: Rp $diskon<br>";
    echo "Harga yang harus dibayar: Rp $hargaBayar <br><br>";

   
$totalPoin = 650;
echo "Total skor pemain adalah: $totalPoin<br>";
echo "Apakah pemain mendapatkan hadiah tambahan? " . ($totalPoin > 500 ? "YA" : "TIDAK");
echo "<br>";

$totalPoin = 450;
echo "Total skor pemain adalah: $totalPoin<br>";
echo "Apakah pemain mendapatkan hadiah tambahan? " . ($totalPoin > 500 ? "YA" : "TIDAK");
echo "<br><br>";

?>