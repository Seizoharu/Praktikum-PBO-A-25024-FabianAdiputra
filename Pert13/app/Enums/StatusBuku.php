<?php

namespace App\Enums;

enum StatusBuku: string
{
    case TERSEDIA = 'tersedia';
    case DIPINJAM = 'dipinjam';
    case RUSAK = 'rusak';
}
