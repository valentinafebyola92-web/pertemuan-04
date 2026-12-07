<?php

declare(strict_types=1);

require_once __DIR__ . '/Predikat.php';
require_once __DIR__ . '/Semester.php';

class Mahasiswa
{
    public const int BATAS_SKS = 24;

    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi = 'Pendidikan Teknologi Informasi',
        public float $ipk = 0.0,
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function predikat(): Predikat
    {
        return Predikat::dariIpk($this->ipk);
    }

    public function info(?Semester $semester = null): string
    {
        $base = "{$this->nim} | {$this->nama} | {$this->prodi} | IPK: "
            . number_format($this->ipk, 2)
            . " | Predikat: " . $this->predikat()->label();

        if ($semester !== null) {
            $base .= " | {$semester->label()}";
        }

        return $base;
    }
}
