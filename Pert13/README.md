# Sistem Manajemen Perpustakaan — Laravel 13

**Nama / NIM:** Fabian Adiputra / 4525210024  
**Mata Kuliah:** Pemrograman Berorientasi Objek

Aplikasi REST API Sistem Manajemen Perpustakaan berbasis Laravel 13 yang menerapkan arsitektur berlapis (**Controller → Service → Repository → Model/ORM**), _Dependency Injection_ via Service Container, _Form Request Validation_, _Query Scope_, serta _Custom Exception_ dengan HTTP rendering otomatis.

---

## Running

1. **Install dependensi & siapkan environment:**

    ```bash
    composer install
    cp .env.example .env
    php artisan key:generate
    ```

2. **Jalankan migrasi & seeder database:**
   _(Pastikan database `Perpustakaan` sudah dibuat di MySQL, atau ubah `DB_CONNECTION=sqlite` pada `.env`)_

    ```bash
    php artisan migrate:fresh --seed
    ```

3. **Jalankan pengujian otomatis (PHPUnit):**

    ```bash
    php artisan test
    ```

4. **Jalankan server lokal:**
    ```bash
    php artisan serve
    ```

---

## Daftar Endpoint API

| Method   | Endpoint                               | Keterangan                                                                           |
| -------- | -------------------------------------- | ------------------------------------------------------------------------------------ |
| `GET`    | `/api/buku` atau `/api/buku?bahasa=id` | Menampilkan daftar buku (mendukung filter query scope `bahasa`)                      |
| `GET`    | `/api/buku/{id_atau_isbn}`             | Menampilkan detail buku berdasarkan ID atau ISBN                                     |
| `POST`   | `/api/buku`                            | Menambahkan buku baru (validasi `bahasa`: `id`, `en`, `ar`)                          |
| `PATCH`  | `/api/buku/{id}`                       | Memperbarui data buku                                                                |
| `DELETE` | `/api/buku/{id}`                       | Menghapus data buku                                                                  |
| `GET`    | `/api/anggota`                         | Menampilkan daftar anggota                                                           |
| `POST`   | `/api/anggota`                         | Menambahkan anggota baru                                                             |
| `GET`    | `/api/pinjam-buku`                     | Menampilkan daftar transaksi peminjaman                                              |
| `POST`   | `/api/pinjam-buku/create`              | Mencatat peminjaman buku & mengurangi stok (menolak jika stok 0 atau status `rusak`) |
| `PATCH`  | `/api/pinjam-buku/update/{id}`         | Mencatat pengembalian buku & menambah stok kembali                                   |
