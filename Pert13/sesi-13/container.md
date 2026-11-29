# Percobaan Service Container — Mengganti Implementasi Repository

## Langkah Percobaan

1. Membuka `app/Providers/AppServiceProvider.php` pada method `register()` yang semula mengikat kontrak `BukuRepositoryInterface` ke `EloquentBookRepository`:
   ```php
   $this->app->bind(BukuRepositoryInterface::class, EloquentBookRepository::class);
   ```
2. Mengubah satu baris binding tersebut agar menunjuk ke implementasi `InMemoryBookRepository`:
   ```php
   $this->app->singleton(BukuRepositoryInterface::class, InMemoryBookRepository::class);
   ```
3. Menjalankan ulang server/pengujian dan mengirim permintaan `GET /api/buku` serta `POST /api/buku`.
4. Mengembalikan binding di `AppServiceProvider.php` ke `EloquentBookRepository::class` setelah pengamatan selesai.

## Hasil Pengamatan

* **Sumber data seluruh aplikasi berubah seketika:** Ketika binding diubah ke `InMemoryBookRepository`, endpoint `GET /api/buku` langsung menampilkan data buku dari array memori (`"Laskar Pelangi (In-Memory)"`) tanpa menyentuh tabel MySQL/SQLite sama sekali.
* **Controller dan Service tidak berubah satu baris pun:** Baik `BukuController` maupun `PeminjamanService` hanya bergantung pada abstraksi `BukuRepositoryInterface` melalui constructor injection. Keduanya tidak mengetahui apakah data berasal dari Eloquent ORM atau array in-memory.
* **Bukti Inversion of Control (IoC):** Perakitan objek sepenuhnya dikendalikan oleh Laravel Service Container dari satu titik konfigurasi (`AppServiceProvider`), sehingga penggantian mekanisme penyimpanan data bersifat *plug-and-play* tanpa melanggar prinsip Open/Closed (SOLID).
