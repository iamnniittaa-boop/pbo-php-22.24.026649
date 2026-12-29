<?php
// Nama: Nita
// NIM : 22.24.026649

class Buku {
    public $judul;
    public $penulis;
    public $tahun;

    public function __construct($judul, $penulis, $tahun) {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahun = $tahun;
    }

    public function tampil() {
        echo "Judul   : " . $this->judul . "\n";
        echo "Penulis : " . $this->penulis . "\n";
        echo "Tahun   : " . $this->tahun . "\n";
        echo "------------------------\n";
    }
}

echo "Nama : Nita\n";
echo "NIM  : 22.24.026649\n\n";
echo "DAFTAR BUKU (OOP)\n";
echo "========================\n";

$buku1 = new Buku("Laskar Pelangi", "Andrea Hirata", 2005);
$buku2 = new Buku("Bumi", "Tere Liye", 2014);
$buku3 = new Buku("Negeri 5 Menara", "Ahmad Fuadi", 2009);

$buku1->tampil();
$buku2->tampil();
$buku3->tampil();
