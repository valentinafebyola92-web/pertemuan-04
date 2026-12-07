<?php

declare(strict_types=1);

require_once __DIR__ . '/Semester.php';
require_once __DIR__ . '/Predikat.php';
require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$semesterAktif = Semester::from('ganjil');

$m1 = new Mahasiswa('24.24.033026', 'Valentina Febyola Kurniawaty', 'Pendidikan Teknologi Informasi', 3.80);
$m2 = new Mahasiswa('24.24.033001', 'Rina Kartika', 'Pendidikan Teknologi Informasi', 3.20);
$m3 = new Mahasiswa('24.24.033002', 'Bima Pratama', 'Pendidikan Teknologi Informasi', 2.90);

echo "Batas SKS: " . Mahasiswa::BATAS_SKS . "\n";
echo "Total object Mahasiswa: " . Mahasiswa::getJumlah() . "\n";
echo "Semester: " . $semesterAktif->label() . "\n\n";

foreach ([$m1, $m2, $m3] as $mhs) {
    echo $mhs->info($semesterAktif) . "\n";
}

$p1 = new Produk('Buku OOP PHP 8', 95000, 4);
echo "\nProduk: {$p1->nama} | Total Nilai: " . $p1->totalNilai() . "\n";

/*
 * Bukti error saat mengubah properti readonly $nim:
 *
 * $m1->nim = '24.24.999999';
 * -> Ditolak PHP dengan Error:
 *    Uncaught Error: Cannot modify readonly property Mahasiswa::$nim
 */
