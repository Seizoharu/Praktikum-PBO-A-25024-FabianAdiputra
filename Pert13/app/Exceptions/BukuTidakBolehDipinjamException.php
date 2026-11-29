<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class BukuTidakBolehDipinjamException extends RuntimeException
{
    public function __construct(
        public readonly string $isbn,
        public readonly string $alasan,
        string $message = 'Buku tidak dapat dipinjam saat ini.'
    ) {
        parent::__construct($message);
    }

    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => $this->getMessage(),
            'isbn' => $this->isbn,
            'alasan' => $this->alasan,
        ], 422);
    }
}
