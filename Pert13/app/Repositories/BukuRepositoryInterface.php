<?php

namespace App\Repositories;

use App\Models\Buku;
use Illuminate\Support\Collection;

interface BukuRepositoryInterface
{
    public function all(?string $bahasa = null): Collection;

    public function findById(int|string $id): ?Buku;

    public function findByIsbn(string $isbn): ?Buku;

    public function create(array $data): Buku;

    public function update(int|string $id, array $data): Buku;

    public function delete(int|string $id): bool;
}
