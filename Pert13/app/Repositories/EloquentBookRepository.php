<?php

namespace App\Repositories;

use App\Models\Buku;
use Illuminate\Support\Collection;

class EloquentBookRepository implements BukuRepositoryInterface
{
    public function all(?string $bahasa = null): Collection
    {
        return Buku::query()
            ->when($bahasa, fn ($query, $kodeBahasa) => $query->berbahasa($kodeBahasa))
            ->latest()
            ->get();
    }

    public function findById(int|string $id): ?Buku
    {
        return Buku::find($id);
    }

    public function findByIsbn(string $isbn): ?Buku
    {
        return Buku::where('isbn', $isbn)->first();
    }

    public function create(array $data): Buku
    {
        return Buku::create($data);
    }

    public function update(int|string $id, array $data): Buku
    {
        $buku = Buku::findOrFail($id);
        $buku->update($data);

        return $buku->fresh();
    }

    public function delete(int|string $id): bool
    {
        $buku = Buku::findOrFail($id);

        return (bool) $buku->delete();
    }
}
