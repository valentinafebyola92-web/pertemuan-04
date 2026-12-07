# Catatan Refactor Pertemuan 4 (Sebelum vs Sesudah)

* **Sebelum Refactor (Pertemuan 2):**
  * `Mahasiswa.php` ditulis secara manual dengan deklarasi properti terpisah (`public string $nim;`, `public string $nama;`, dst.) serta penugasan satu per satu di dalam `__construct(...)` (~34 baris).
  * `Produk.php` juga mendeklarasikan properti dan assignment manual di constructor (~22 baris).
* **Sesudah Refactor (Pertemuan 4):**
  * Dengan **constructor promotion** dan `declare(strict_types=1)`, deklarasi properti dan inisialisasi di constructor digabung langsung ke parameter `__construct(...)`, sehingga *boilerplate* berkurang dan lebih ringkas meski ditambah `BATAS_SKS`, counter `static $jumlah`, `getJumlah()`, serta integrasi enum `Semester` dan `Predikat`.
  * Penambahan `readonly` pada `$nim` melindungi identitas agar tidak berubah setelah objek dibuat, dan enum membuat nilai semester (`ganjil`/`genap`) serta predikat lebih aman secara tipe data.
  * 
