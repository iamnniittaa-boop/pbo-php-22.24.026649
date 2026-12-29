<?php
// Nama: Nita
// NIM : 22.24.026649

$buku = [
    ["judul" => "Laskar Pelangi", "penulis" => "Andrea Hirata", "tahun" => 2005],
    ["judul" => "Bumi", "penulis" => "Tere Liye", "tahun" => 2014],
    ["judul" => "Negeri 5 Menara", "penulis" => "Ahmad Fuadi", "tahun" => 2009],
];

echo "Nama : Nita\n";
echo "NIM  : 22.24.026649\n\n";
echo "DAFTAR BUKU (PROSEDURAL)\n";
echo "========================\n";

foreach ($buku as $item) {
    echo "Judul   : " . $item["judul"] . "\n";
    echo "Penulis : " . $item["penulis"] . "\n";
    echo "Tahun   : " . $item["tahun"] . "\n";
    echo "------------------------\n";
}