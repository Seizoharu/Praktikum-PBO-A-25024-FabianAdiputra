<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;
use App\Repositories\BukuRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function __construct(
        private readonly BukuRepositoryInterface $bukuRepository
    ) {}

    public function index(Request $request): JsonResponse
    {
        $bahasa = $request->query('bahasa');
        $buku = $this->bukuRepository->all($bahasa);

        return response()->json([
            'status' => true,
            'data' => $buku,
        ]);
    }

    public function store(StoreBukuRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['status'] = $validated['status'] ?? 'tersedia';

        $buku = $this->bukuRepository->create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Buku berhasil ditambahkan',
            'data' => $buku,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $buku = is_numeric($id)
            ? ($this->bukuRepository->findById($id) ?? $this->bukuRepository->findByIsbn($id))
            : $this->bukuRepository->findByIsbn($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'message' => 'Buku tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $buku,
        ]);
    }

    public function update(UpdateBukuRequest $request, string $id): JsonResponse
    {
        $buku = $this->bukuRepository->update($id, $request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil diperbarui',
            'data' => $buku,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $this->bukuRepository->delete($id);

        return response()->json([
            'status' => true,
            'message' => 'Buku berhasil dihapus',
        ]);
    }
}
