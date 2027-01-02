<?php
declare(strict_types=1);
// Nama: Nita
// NIM : 22.24.026649

require_once 'Semester.php';
require_once 'Predikat.php';
require_once 'Mahasiswa.php';
require_once 'Produk.php';

$mhs1 = new Mahasiswa('22.24.026649', 'Nita', 'Informatika', 3.80);
$mhs2 = new Mahasiswa('22.24.026650', 'Budi', 'Informatika', 3.20);
$mhs3 = new Mahasiswa('22.24.026651', 'Sari', 'Informatika', 2.90);

echo $mhs1->info() . " - " . $mhs1->predikat()->label() . "\n";
echo $mhs2->info() . " - " . $mhs2->predikat()->label() . "\n";
echo $mhs3->info() . " - " . $mhs3->predikat()->label() . "\n";
echo "Batas SKS: " . Mahasiswa::BATAS_SKS . "\n";
echo "Jumlah mahasiswa: " . Mahasiswa::getJumlah() . "\n";
echo "Semester: " . Semester::from('ganjil')->value . "\n";

$produk1 = new Produk('Buku', 50000, 10);
echo $produk1->nama . " total nilai: " . $produk1->totalNilai() . "\n";

try {
    $mhs1->nim = '999';
} catch (Error $e) {
    echo "Error readonly: " . $e->getMessage() . "\n";
}