<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $mapped = [];

        if ($this->has('judul') && !$this->has('title')) {
            $mapped['title'] = $this->input('judul');
        }
        if ($this->has('penulis') && !$this->has('nama_penulis')) {
            $mapped['nama_penulis'] = $this->input('penulis');
        }
        if ($this->has('jumlah_eksemplar') && !$this->has('jumlah_eksamplar')) {
            $mapped['jumlah_eksamplar'] = $this->input('jumlah_eksemplar');
        }

        if (!empty($mapped)) {
            $this->merge($mapped);
        }
    }

    public function rules(): array
    {
        return [
            'isbn' => 'required|string|max:20|unique:buku,isbn',
            'nama_penulis' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'jumlah_eksamplar' => 'required|integer|min:0',
            'bahasa' => 'required|string|in:id,en,ar',
            'status' => 'sometimes|string|in:tersedia,dipinjam,rusak',
        ];
    }

    public function messages(): array
    {
        return [
            'isbn.required' => 'Nomor ISBN wajib diisi.',
            'isbn.unique' => 'Nomor ISBN sudah terdaftar di sistem.',
            'nama_penulis.required' => 'Nama penulis wajib diisi.',
            'title.required' => 'Judul buku wajib diisi.',
            'jumlah_eksamplar.required' => 'Jumlah eksemplar wajib diisi.',
            'jumlah_eksamplar.integer' => 'Jumlah eksemplar harus berupa angka bulat.',
            'jumlah_eksamplar.min' => 'Jumlah eksemplar tidak boleh kurang dari 0.',
            'bahasa.required' => 'Kolom bahasa wajib diisi.',
            'bahasa.string' => 'Kolom bahasa harus berupa teks.',
            'bahasa.in' => 'Pilihan bahasa hanya boleh: id, en, atau ar.',
            'status.in' => 'Status buku hanya boleh: tersedia, dipinjam, atau rusak.',
        ];
    }
}
