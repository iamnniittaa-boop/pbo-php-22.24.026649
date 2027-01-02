<?php
// Nama: Nita
// NIM : 22.24.026649

require_once 'Mahasiswa.php';
require_once 'Produk.php';

// 3 object Mahasiswa
$mhs1 = new Mahasiswa('22.24.026649', 'Nita', 'Informatika', 3.80);
$mhs2 = new Mahasiswa('22.24.026650', 'Budi', 'Informatika', 3.20);
$mhs3 = new Mahasiswa('22.24.026651', 'Sari', 'Informatika', 2.90);

echo $mhs1->info() . " - " . $mhs1->predikat() . "\n";
echo $mhs2->info() . " - " . $mhs2->predikat() . "\n";
echo $mhs3->info() . " - " . $mhs3->predikat() . "\n";

// Object Produk
$produk1 = new Produk('Buku', 50000, 10);
$produk2 = new Produk('Pensil', 5000, 20);

echo $produk1->nama . " total nilai: " . $produk1->totalNilai() . "\n";
echo $produk2->nama . " total nilai: " . $produk2->totalNilai() . "\n";