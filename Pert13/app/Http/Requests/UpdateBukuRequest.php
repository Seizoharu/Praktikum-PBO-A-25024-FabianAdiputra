<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBukuRequest extends FormRequest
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
        $bukuId = $this->route('id');

        return [
            'isbn' => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('buku', 'isbn')->ignore($bukuId),
            ],
            'nama_penulis' => 'sometimes|required|string|max:255',
            'title' => 'sometimes|required|string|max:255',
            'jumlah_eksamplar' => 'sometimes|required|integer|min:0',
            'bahasa' => 'sometimes|required|string|in:id,en,ar',
            'status' => 'sometimes|required|string|in:tersedia,dipinjam,rusak',
        ];
    }

    public function messages(): array
    {
        return [
            'isbn.unique' => 'Nomor ISBN sudah digunakan buku lain.',
            'jumlah_eksamplar.integer' => 'Jumlah eksemplar harus berupa angka bulat.',
            'jumlah_eksamplar.min' => 'Jumlah eksemplar tidak boleh negatif.',
            'bahasa.in' => 'Pilihan bahasa hanya boleh: id, en, atau ar.',
            'status.in' => 'Status buku hanya boleh: tersedia, dipinjam, atau rusak.',
        ];
    }
}
