<?php
//data nilai
$nilai = [78, 55, 90, 64, 82, 47];
$kkm = 75;

//variabel jumlah lulus dan belum lulus
$lulus = 0;
$belum_lulus = 0;
$total = 0;

//menampilkan status setiap nilai
foreach ($nilai as $n) {
    if ($n >= $kkm) {
        echo $n . " - Lulus<br>";
        $lulus++;
    } else {
        echo $n . " - Belum Lulus<br>";
        $belum_lulus++;
    }

    $total += $n;
}

//menghitung rata-rata
$rata_rata = $total / count($nilai);

//menampilkan rekap
echo "Lulus: " . $lulus . ", Belum lulus: " . $belum_lulus . "<br>";
echo "Rata-rata: " . number_format($rata_rata, 2);
?>