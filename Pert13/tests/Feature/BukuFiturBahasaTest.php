<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuFiturBahasaTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_buku_tanpa_bahasa_ditolak_dengan_pesan_bahasa_indonesia(): void
    {
        $response = $this->postJson('/api/buku', [
            'isbn' => '978-602-1234-56-7',
            'title' => 'Pemrograman Laravel 13',
            'nama_penulis' => 'Fabian Adiputra',
            'jumlah_eksamplar' => 3,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['bahasa'])
            ->assertJsonFragment([
                'bahasa' => ['Kolom bahasa wajib diisi.'],
            ]);
    }

    public function test_post_buku_dengan_bahasa_berhasil_dan_filter_query_scope_berjalan(): void
    {
        $this->postJson('/api/buku', [
            'isbn' => '978-602-1234-56-7',
            'title' => 'Algoritma & Struktur Data',
            'nama_penulis' => 'Fabian Adiputra',
            'jumlah_eksamplar' => 4,
            'bahasa' => 'id',
        ])->assertStatus(201)
          ->assertJsonPath('data.bahasa', 'id');

        Buku::factory()->create([
            'isbn' => '978-0-13-110362-7',
            'title' => 'The C Programming Language',
            'bahasa' => 'en',
        ]);

        $filtered = $this->getJson('/api/buku?bahasa=id');
        $filtered->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.bahasa', 'id');
    }
}
