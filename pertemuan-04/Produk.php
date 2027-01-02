<?php
declare(strict_types=1);
// Nama: Nita
// NIM : 22.24.026649

class Produk
{
    public function __construct(
        public string $nama,
        public int $harga,
        public int $stok
    ) {
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }
}