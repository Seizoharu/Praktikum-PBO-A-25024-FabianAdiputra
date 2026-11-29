<?php

namespace App\Services;

use App\Enums\StatusBuku;
use App\Exceptions\BukuTidakBolehDipinjamException;
use App\Models\Buku;
use App\Models\PeminjamanBuku;
use App\Repositories\BukuRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PeminjamanService
{
    public function __construct(
        private readonly BukuRepositoryInterface $bukuRepository
    ) {}

    public function daftarPeminjaman(): Collection
    {
        return PeminjamanBuku::with(['anggota', 'buku'])->latest()->get();
    }

    public function detailPeminjaman(int|string $id): PeminjamanBuku
    {
        return PeminjamanBuku::with(['anggota', 'buku'])->findOrFail($id);
    }

    public function pinjamBuku(array $validated): ?PeminjamanBuku
    {
        $buku = $this->bukuRepository->findById($validated['id_buku'])
            ?? Buku::findOrFail($validated['id_buku']);

        if ($buku->status === StatusBuku::RUSAK) {
            throw new BukuTidakBolehDipinjamException(
                isbn: $buku->isbn,
                alasan: 'Buku dalam kondisi rusak dan tidak boleh dipinjam.'
            );
        }

        if ($buku->jumlah_eksamplar <= 0) {
            return null;
        }

        return DB::transaction(function () use ($validated, $buku) {
            $buku->decrement('jumlah_eksamplar');

            $peminjaman = PeminjamanBuku::create($validated);

            return $peminjaman->load(['anggota', 'buku']);
        });
    }

    public function kembalikanAtauPerbarui(PeminjamanBuku $peminjaman, array $validated): PeminjamanBuku
    {
        DB::transaction(function () use ($peminjaman, $validated) {
            $baruDikembalikan = $peminjaman->tanggal_pengembalian === null
                && !empty($validated['tanggal_pengembalian']);

            $peminjaman->update($validated);

            if ($baruDikembalikan) {
                $peminjaman->buku()->increment('jumlah_eksamplar');
            }
        });

        return $peminjaman->load(['anggota', 'buku']);
    }

    public function hapusPeminjaman(int|string $id): void
    {
        $peminjaman = PeminjamanBuku::findOrFail($id);

        DB::transaction(function () use ($peminjaman) {
            if ($peminjaman->tanggal_pengembalian === null) {
                $peminjaman->buku()->increment('jumlah_eksamplar');
            }

            $peminjaman->delete();
        });
    }
}
