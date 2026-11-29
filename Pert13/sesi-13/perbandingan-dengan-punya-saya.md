# Perbandingan Arsitektur Laravel 13 dengan Kode Refactoring Sesi 12

## Tiga Kemiripan Konkret

1. **Pemisahan Lapisan Controller – Service – Repository:**
   Pada `LibraryService` di Sesi 12 maupun `PeminjamanService` di Laravel 13, seluruh aturan bisnis (pengecekan ketersediaan stok, status kelayakan buku, serta pengurangan/penambahan jumlah eksemplar) dipusatkan di kelas Service, sedangkan lapisan presentasi/Controller hanya menerjemahkan input dan output.
2. **Ketergantungan pada Interface Repository (Dependency Inversion):**
   Sama seperti Sesi 12 yang memisahkan kontrak `BookRepository` dari implementasinya, `PeminjamanService` dan `BukuController` di Laravel bergantung pada `BukuRepositoryInterface`, bukan langsung pada kelas query database.
3. **Penanganan Error Bisnis Menggunakan Custom Exception:**
   Pada Sesi 12 maupun Laravel 13 (`BukuTidakBolehDipinjamException`), pelanggaran aturan domain dilempar sebagai objek exception khusus yang membawa konteks kesalahan (`isbn` dan `alasan`), bukan sekadar mengembalikan nilai `false` atau kode angka mentah.

## Tiga Perbedaan Konkret

1. **Perakitan Objek (Manual Wiring vs. Automatic Service Container):**
   Pada Sesi 12, perakitan objek dilakukan secara manual di file utama (`new EloquentBookRepository()`, lalu dimasukkan ke `new LibraryService($repo)`). Di Laravel 13, proses tersebut otomatis ditangani oleh **Service Container** menggunakan *Reflection API* setelah interface didaftarkan di `AppServiceProvider::register()`.
2. **Akses Basis Data (Query Manual/PDO vs. Active Record Eloquent ORM):**
   Pada implementasi manual, pemetaan baris tabel ke objek model dan penyusunan klausa `WHERE` ditulis eksplisit. Pada Laravel 13, model `Buku` mewarisi `Eloquent\Model` sehingga relasi (`hasMany`/`belongsTo`), transaksi (`DB::transaction`), dan filter (`scopeBerbahasa`) tersedia secara deklaratif.
3. **Konversi Exception ke Respons HTTP (`try-catch` Manual vs. Method `render()`):**
   Pada program mandiri Sesi 12, pemanggil harus membungkus pemanggilan service di dalam blok `try-catch` untuk memformat pesan error. Di Laravel 13, cukup mendefinisikan method `render(Request $request)` di dalam `BukuTidakBolehDipinjamException`, dan Exception Handler framework otomatis mengubahnya menjadi respons JSON HTTP 422.
