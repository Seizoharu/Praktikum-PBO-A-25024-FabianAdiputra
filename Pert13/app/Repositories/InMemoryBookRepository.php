<?php

namespace App\Repositories;

use App\Enums\StatusBuku;
use App\Models\Buku;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;

class InMemoryBookRepository implements BukuRepositoryInterface
{
    /** @var array<int, Buku> */
    private array $items = [];

    public function __construct()
    {
        $sample = new Buku([
            'isbn' => '978-602-03-2478-4',
            'nama_penulis' => 'Andrea Hirata',
            'title' => 'Laskar Pelangi (In-Memory)',
            'jumlah_eksamplar' => 5,
            'bahasa' => 'id',
            'status' => StatusBuku::TERSEDIA,
        ]);
        $sample->id = 1;
        $this->items[1] = $sample;
    }

    public function all(?string $bahasa = null): Collection
    {
        $collection = collect(array_values($this->items));

        if ($bahasa !== null && $bahasa !== '') {
            $collection = $collection->filter(fn (Buku $b) => $b->bahasa === $bahasa)->values();
        }

        return $collection;
    }

    public function findById(int|string $id): ?Buku
    {
        return $this->items[(int) $id] ?? null;
    }

    public function findByIsbn(string $isbn): ?Buku
    {
        foreach ($this->items as $buku) {
            if ($buku->isbn === $isbn) {
                return $buku;
            }
        }

        return null;
    }

    public function create(array $data): Buku
    {
        $nextId = empty($this->items) ? 1 : (max(array_keys($this->items)) + 1);
        $buku = new Buku($data);
        $buku->id = $nextId;
        $this->items[$nextId] = $buku;

        return $buku;
    }

    public function update(int|string $id, array $data): Buku
    {
        $buku = $this->findById($id);
        if (!$buku) {
            throw (new ModelNotFoundException())->setModel(Buku::class, [$id]);
        }

        $buku->fill($data);

        return $buku;
    }

    public function delete(int|string $id): bool
    {
        if (!isset($this->items[(int) $id])) {
            throw (new ModelNotFoundException())->setModel(Buku::class, [$id]);
        }

        unset($this->items[(int) $id]);

        return true;
    }
}
