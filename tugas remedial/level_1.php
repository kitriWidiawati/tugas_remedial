<?php
//harga dan jumlah barang
$buku_tulis = 5000 * 4;
$pulpen = 3000 * 3;
$penggaris = 4000 * 2;

//menghitung subtotal
$subtotal = $buku_tulis + $pulpen + $penggaris;

//menghitung diskon 10%
if ($subtotal >= 30000) {
    $diskon = $subtotal * 10 / 100;
} else {
    $diskon = 0;
}

//menghitung total bayar
$total_bayar = $subtotal -$diskon;

//menampilkan hasil
echo "Subtotal: ". $subtotal . "<br>";
echo "Diskon: " . $diskon . "<br>";
echo "Total bayar: " . $total_bayar;
?>