<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = ['kandidat_id', 'kriteria_id', 'nilai'];

    protected function casts(): array
    {
        return ['nilai' => 'float'];
    }
}
