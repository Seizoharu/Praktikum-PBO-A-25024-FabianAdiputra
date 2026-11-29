<?php

namespace App\Providers;

use App\Repositories\BukuRepositoryInterface;
use App\Repositories\EloquentBookRepository;
use App\Repositories\InMemoryBookRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BukuRepositoryInterface::class, EloquentBookRepository::class);

        // Untuk uji coba Langkah 6 (Service Container), ganti baris di atas dengan:
        // $this->app->singleton(BukuRepositoryInterface::class, InMemoryBookRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
