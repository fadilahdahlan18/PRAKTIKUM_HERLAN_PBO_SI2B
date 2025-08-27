<?php

// Data Pinjaman
$jumlah_pinjaman = 1000000;
$bunga_persen = 10;
$waktu_angsuran = 5; // dalam bulan

// Data Keterlambatan
$hari_telat = 40;
$persen_denda = 0.15;

// Proses Perhitungan
$total_hutang = $jumlah_pinjaman + ($jumlah_pinjaman * $bunga_persen / 100);
$angsuran_bulanan = $total_hutang / $waktu_angsuran;
$jumlah_denda = ($angsuran_bulanan * ($persen_denda / 100)) * $hari_telat;
$total_bayar = $angsuran_bulanan + $jumlah_denda;

// Tampilan Hasil
// Baris di bawah ini yang dihapus dari kode sebelumnya
// echo "Program Penghitung Angsuran Hutang<br><br>";

echo "Jumlah Pinjaman : Rp. " . number_format($jumlah_pinjaman, 0, ',', '.') . "<br>";
echo "Bunga : " . $bunga_persen . "%<br>";
echo "Total Hutang : Rp. " . number_format($total_hutang, 0, ',', '.') . "<br>";
echo "Lama Angsuran : " . $waktu_angsuran . " bulan<br>";
echo "Angsuran Bulanan : Rp. " . number_format($angsuran_bulanan, 0, ',', '.') . "<br><br>";
echo "Keterlambatan : " . $hari_telat . " hari<br>";
echo "Denda : Rp. " . number_format($jumlah_denda, 0, ',', '.') . "<br>";
echo "Total Pembayaran : Rp. " . number_format($total_bayar, 0, ',', '.') . "<br>";

?>