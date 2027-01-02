<?php
// Nama: Nita
// NIM : 22.24.026649

require_once 'Rekening.php';
require_once 'Siswa.php';

// Contoh akses ilegal yang ditolak PHP (private):
// $rek1->saldo = 1000000;  // Error: Cannot access private property
// echo $rek1->saldo;       // Error: Cannot access private property

$rek1 = new Rekening('001', 'Nita');
$rek2 = new Rekening('002', 'Budi');

$rek1->setor(500000);
$rek1->tarik(100000);
$rek1->transfer($rek2, 150000);

echo "Saldo Nita: " . $rek1->getSaldo() . "\n";
echo "Saldo Budi: " . $rek2->getSaldo() . "\n";

foreach ($rek1->getRiwayat() as $r) {
    echo $r . "\n";
}

$siswa = new Siswa();
$siswa->setNama('Nita');
$siswa->setNilai(90);
echo $siswa->getNama() . " nilai: " . $siswa->getNilai() . "\n";