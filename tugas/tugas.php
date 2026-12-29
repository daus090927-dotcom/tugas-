<?php
// 1. Deklarasi variabel
$namaProduk   = "Galaxora Kopi Aren";
$hargaSatuan  = 18000;
$jumlahBeli   = 3;
$diskonPersen = 0.1; // 10%
$tersedia     = true;
$varianRasa   = ["Original", "Aren Gula Merah", "Hazelnut", "Matcha"];

// 2. Perhitungan transaksi
$subtotal   = $hargaSatuan * $jumlahBeli;
$potongan   = $subtotal * $diskonPersen;
$totalBayar = $subtotal - $potongan;

// 3. Ringkasan transaksi menggunakan echo & number_format()
echo "=== RINGKASAN TRANSAKSI ===<br>";
echo "Nama Produk   : " . $namaProduk . "<br>";
echo "Status Stok   : " . ($tersedia ? "Tersedia" : "Habis") . "<br>";
echo "Varian Rasa   : " . implode(", ", $varianRasa) . "<br>";
echo "Harga Satuan  : Rp " . number_format($hargaSatuan, 0, ",", ".") . "<br>";
echo "Jumlah Beli   : " . $jumlahBeli . "<br>";
echo "Diskon        : " . ($diskonPersen * 100) . "%<br>";
echo "Subtotal      : Rp " . number_format($subtotal, 0, ",", ".") . "<br>";
echo "Potongan      : Rp " . number_format($potongan, 0, ",", ".") . "<br>";
echo "Total Bayar   : Rp " . number_format($totalBayar, 0, ",", ".") . "<br>";

// Bukti inspeksi tipe data menggunakan var_dump()
echo "<br>=== INSPEKSI TIPE DATA (var_dump) ===<br>";
echo "<pre>";
var_dump(
    $namaProduk,
    $hargaSatuan,
    $jumlahBeli,
    $diskonPersen,
    $tersedia,
    $varianRasa,
    $subtotal,
    $potongan,
    $totalBayar
);
echo "</pre>";
?>
