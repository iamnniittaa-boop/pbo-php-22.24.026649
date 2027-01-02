<?php
declare(strict_types=1);
// Nama: Nita
// NIM : 22.24.026649

require_once 'Predikat.php';

class Mahasiswa
{
    public const BATAS_SKS = 24;
    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi = 'Informatika',
        public float $ipk = 0.0
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function info(): string
    {
        return "{$this->nim} - {$this->nama} ({$this->prodi}) IPK: {$this->ipk}";
    }

    public function predikat(): Predikat
    {
        if ($this->ipk >= 3.51) {
            return Predikat::Cumlaude;
        } elseif ($this->ipk >= 3.01) {
            return Predikat::SangatMemuaskan;
        }
        return Predikat::Memuaskan;
    }
}