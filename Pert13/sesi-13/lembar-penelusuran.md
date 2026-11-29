# Lembar Penelusuran — Laravel 13

Nama / NIM: Fabian Adiputra / 4525210024
Proyek yang ditelusuri: `Perpustakaan/` (Laravel 13)

| Konsep OOP (pertemuan) | Wujudnya di Laravel | Berkas | Baris | Catatan Anda |
|---|---|---|---|---|
| Namespace & autoload (9) | PSR-4 `App\` → `app/` | `composer.json` | 28 | Memetakan namespace `App\` langsung ke direktori `app/` sehingga Composer otomatis memuat kelas tanpa `require` manual. |
| Pewarisan (4) | `class Buku extends Model` | `app/Models/Buku.php` | 11 | Kelas `Buku` mewarisi seluruh kemampuan ORM, query builder, dan serialisasi dari kelas induk Eloquent `Model`. |
| Enkapsulasi (2) | `$fillable` / `$casts` | `app/Models/Buku.php` | 17–29 | Membatasi atribut yang boleh diisi massal lewat `$fillable` agar kolom internal tidak dimodifikasi sembarangan dari input HTTP. |
| Polimorfisme (5) | Method yang di-override dan dipanggil framework (`render()`, `rules()`, `messages()`) | `app/Exceptions/BukuTidakBolehDipinjamException.php` | 19–27 | Framework memanggil `render()` secara polimorfik saat exception dilempar untuk mengubahnya menjadi respons JSON HTTP 422. |
| Trait (6) | `use HasFactory;` | `app/Models/Buku.php` | 13 | Menyisipkan kemampuan pembuatan data dummy factory ke dalam model `Buku` tanpa pewarisan ganda. |
| Enum (6) | `enum StatusBuku: string` | `app/Enums/StatusBuku.php` | 5–10 | Membatasi nilai status buku hanya pada konstanta bertipe string yang valid (`tersedia`, `dipinjam`, `rusak`). |
| Relasi objek (7) | `hasMany()` / `belongsTo()` | `app/Models/Buku.php` & `app/Models/PeminjamanBuku.php` | 32 & 34 | Menghubungkan satu `Buku` dengan banyak `PeminjamanBuku` dan sebaliknya lewat relasi objek Eloquent. |
| Abstraksi & interface (6) | Interface repository | `app/Repositories/BukuRepositoryInterface.php` | 8–21 | Mendefinisikan kontrak operasi data buku tanpa terikat pada detail penyimpanan MySQL/SQLite maupun memori. |
| Exception (10) | Custom exception + `render()` | `app/Exceptions/BukuTidakBolehDipinjamException.php` | 9–28 | Menangkap pelanggaran aturan bisnis saat buku rusak dipinjam dan otomatis merender respons JSON 422. |
| Collections (11) | `Illuminate\Support\Collection` | `app/Repositories/InMemoryBookRepository.php` | 31–38 | Membungkus array buku menjadi objek `Collection` sehingga bisa difilter secara deklaratif menggunakan `filter()`. |
| Repository & SOLID (12) | Repository + Service | `app/Repositories/EloquentBookRepository.php` & `app/Services/PeminjamanService.php` | 8 & 13 | Memisahkan akses basis data di Repository dan logika bisnis peminjaman di Service dari lapisan HTTP Controller. |
| Dependency Injection (13) | Constructor injection di Controller & Service | `app/Http/Controllers/BukuController.php` | 13–15 | Controller menerima `BukuRepositoryInterface` lewat constructor tanpa pernah menulis `new EloquentBookRepository()`. |
| Binding interface → implementasi (13) | Service Provider | `app/Providers/AppServiceProvider.php` | 14 | Mengikat kontrak `BukuRepositoryInterface` ke implementasi konkret `EloquentBookRepository` di dalam Service Container. |

---

## Pertanyaan lanjutan

**1. Apa yang diwarisi `Buku` dari `Model`?** Sebutkan minimal empat method yang tersedia tanpa Anda tulis sendiri.
Kelas `Buku` mewarisi seluruh fitur ORM Eloquent dari `Illuminate\Database\Eloquent\Model`. Empat contoh method yang langsung tersedia tanpa ditulis sendiri adalah `all()`, `findOrFail()`, `create()`, dan `update()` (serta `where()`, `delete()`, `save()`, dan `toArray()`).

**2. Apa yang terjadi bila `$fillable` dikosongkan?** Coba, lalu tuliskan.
Jika `$fillable` dikosongkan (`protected $fillable = [];`), Laravel akan menolak operasi mass-assignment seperti `Buku::create($validated)` dengan melempar `MassAssignmentException` (atau mengabaikan field saat pengisian atribut), sehingga data tidak tersimpan ke kolom tabel.

**3. Di mana objek `PeminjamanService` dibuat?** Cari — mungkin tidak ada di mana pun yang Anda tulis. Jelaskan siapa yang membuatnya.
Tidak ada baris `new PeminjamanService(...)` yang ditulis secara manual di kode aplikasi. Objek tersebut dibuat secara otomatis oleh **Laravel Service Container** menggunakan *PHP Reflection API* saat `PeminjamanBukuController` diinstansiasi; container membaca type-hint parameter constructor `PeminjamanService`, lalu otomatis menyuntikkan dependensi `BukuRepositoryInterface` di dalamnya.

**4. Bandingkan dengan kode Anda sendiri di sesi 12.** Sebutkan satu hal yang bentuknya SAMA PERSIS.
Alur pemisahan tanggung jawab berlapisnya sama persis: **Controller** hanya menerima input HTTP dan mengembalikan respons, **Service** memeriksa aturan bisnis (stok dan status buku) serta melempar custom exception jika tidak valid, dan **Repository** mengisolasi operasi baca/tulis data di balik sebuah interface.
