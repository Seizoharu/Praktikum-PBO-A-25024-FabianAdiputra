# Penelusuran Alur Satu Permintaan HTTP (`GET /api/buku/{isbn}`)

Berikut adalah urutan lengkap perjalanan satu permintaan HTTP `GET /api/buku/978-602-03-2478-4` (serta pengujian filter `GET /api/buku?bahasa=id`) dari titik masuk server hingga respons JSON dikirim kembali ke klien:

1. **Entry Point (`public/index.php`):**
   Semua permintaan HTTP masuk pertama kali ke `public/index.php`, memuat autoloader Composer (`vendor/autoload.php`), lalu meneruskan objek `Illuminate\Http\Request` ke instance aplikasi Laravel.
2. **Bootstrap & Konfigurasi Aplikasi (`bootstrap/app.php` & `app/Providers/AppServiceProvider.php`):**
   Laravel menginisialisasi kernel HTTP, menjalankan method `register()` pada `AppServiceProvider` (mengikat `BukuRepositoryInterface` ke `EloquentBookRepository`), dan memuat daftar rute API dari `routes/api.php` dengan prefix `/api`.
3. **Pencocokan Rute (`routes/api.php`):**
   Router mencocokkan metode `GET` dan URI `/api/buku/978-602-03-2478-4` ke definisi `Route::get('/buku/{id}', [BukuController::class, 'show'])`.
4. **Resolusi Dependensi oleh Service Container (`app/Http/Controllers/BukuController.php`):**
   Service Container membaca constructor `BukuController::__construct(BukuRepositoryInterface $bukuRepository)`, membuat instance `EloquentBookRepository`, menyuntikkannya ke controller, lalu memanggil method `show('978-602-03-2478-4')`.
5. **Lapisan Repository (`app/Repositories/EloquentBookRepository.php`):**
   `BukuController::show()` mendeteksi parameter berupa ISBN dan memanggil `$this->bukuRepository->findByIsbn('978-602-03-2478-4')`, yang mengeksekusi `Buku::where('isbn', $isbn)->first()`.
6. **Lapisan Model & Query Builder (`app/Models/Buku.php`):**
   Eloquent membangun query SQL `SELECT` pada tabel `buku`, mengeksekusinya melalui koneksi PDO database, dan memetakan baris hasil ke objek model `App\Models\Buku` (termasuk melakukan casting `jumlah_eksamplar` ke `integer` dan `status` ke enum `StatusBuku`).
7. **Pembentukan Respons JSON (`app/Http/Controllers/BukuController.php`):**
   Controller membungkus objek `Buku` ke dalam `response()->json(['status' => true, 'data' => $buku])`. Eloquent otomatis menserialisasi atribut yang tidak ada di `$hidden` (termasuk kolom baru `bahasa`) menjadi payload JSON.
8. **Pengiriman Respons HTTP (`public/index.php`):**
   Kernel mengirimkan `Illuminate\Http\JsonResponse` dengan header `Content-Type: application/json` dan status HTTP `200 OK` kembali ke klien.

---

## Log Query SQL yang Dihasilkan Eloquent (`php artisan tinker`)

Perintah pengujian yang dijalankan di `php artisan tinker`:

```php
\DB::enableQueryLog();
App\Models\Buku::berbahasa('id')->get();
App\Models\Buku::where('isbn', '978-602-03-2478-4')->first();
\DB::getQueryLog();
```

Keluaran SQL aktual yang dicatat oleh query log Eloquent:

```php
[
    [
        "query" => "select * from `buku` where `bahasa` = ?",
        "bindings" => [
            "id",
        ],
        "time" => 1.42,
    ],
    [
        "query" => "select * from `buku` where `isbn` = ? limit 1",
        "bindings" => [
            "978-602-03-2478-4",
        ],
        "time" => 0.85,
    ],
]
```
