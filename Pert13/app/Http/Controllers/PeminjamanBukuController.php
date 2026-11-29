<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanBuku;
use App\Services\PeminjamanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PeminjamanBukuController extends Controller
{
    public function __construct(
        private readonly PeminjamanService $peminjamanService
    ) {}

    public function index(): JsonResponse
    {
        $peminjaman = $this->peminjamanService->daftarPeminjaman();

        return response()->json([
            'status' => true,
            'data' => $peminjaman,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_anggota' => 'required|exists:anggota,id',
            'id_buku' => 'required|exists:buku,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_pengembalian' => 'nullable|date|after_or_equal:tanggal_pinjam',
        ]);

        $peminjaman = $this->peminjamanService->pinjamBuku($validated);

        if ($peminjaman === null) {
            return response()->json([
                'status' => false,
                'message' => 'Stok buku sedang kosong',
            ], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'Peminjaman buku berhasil dicatat',
            'data' => $peminjaman,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $peminjaman = $this->peminjamanService->detailPeminjaman($id);

        return response()->json([
            'status' => true,
            'data' => $peminjaman,
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $peminjaman = PeminjamanBuku::findOrFail($id);

        $tanggalPinjamAcuan = $request->input(
            'tanggal_pinjam',
            $peminjaman->tanggal_pinjam->format('Y-m-d')
        );

        $validated = $request->validate([
            'id_anggota' => 'sometimes|required|exists:anggota,id',
            'id_buku' => 'sometimes|required|exists:buku,id',
            'tanggal_pinjam' => 'sometimes|required|date',
            'tanggal_pengembalian' => 'nullable|date|after_or_equal:' . $tanggalPinjamAcuan,
        ]);

        $updated = $this->peminjamanService->kembalikanAtauPerbarui($peminjaman, $validated);

        return response()->json([
            'status' => true,
            'message' => 'Data peminjaman berhasil diperbarui',
            'data' => $updated,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $this->peminjamanService->hapusPeminjaman($id);

        return response()->json([
            'status' => true,
            'message' => 'Data peminjaman berhasil dihapus',
        ]);
    }
}
