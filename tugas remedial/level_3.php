<?php
//data nilai siswa
$siswa = [
    "Raka" => [88, 76, 92],
    "Sinta" => [65, 70, 60],
    "Fajar" => [95, 90, 98],
    "Maya" => [72, 68, 80]
];

//function menghitung rata-rata
function hitungRata($nilai) {
    return array_sum($nilai) / count($nilai);
}

//function menentukan grade
function tentukanGrade($nilai) {
    if ($nilai >= 85) {
        return "A";
    } elseif ($nilai >= 75) {
        return "B";
    } else {
        return "C";
    }
}

//variabel rekap kelas
$totalRata = 0;
$nilaiTertinggi = 0;
$siswaTertinggi = "";

foreach ($siswa as $nama => $nilai) {

    //menghitung rata-rata siswa
    $rata = hitungRata($nilai);

    //menentukan grade
    $grade = tentukanGrade($rata);

    //menentukan status kelulusan
    if ($rata >= 75) {
        $status = "Lulus";
    } else {
        $status = "Belum Lulus";
    }

    //menampilkan hasil siswa
    echo "$nama | " . number_format($rata, 2) . " | $grade | $status<br>";

    //menghitung total rata-rata
    $totalRata += $rata;

    //mencari nilai tertinggi
    if ($rata > $nilaiTertinggi) {
        $nilaiTertinggi = $rata;
        $siswaTertinggi = $nama;
    }
}

//menghitung rata-rata kelas
$rataKelas = $totalRata / count($siswa);

//menampilkan hasil akhir
echo "Rata-rata kelas: " . number_format($rataKelas, 2) . "<br>";
echo "Tertinggi: $siswaTertinggi (" . number_format($nilaiTertinggi, 2) . ")";
?>