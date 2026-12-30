<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriteria';

    protected $fillable = ['kode', 'nama', 'jenis', 'bobot', 'nilai_min', 'nilai_maks', 'keterangan'];

    protected function casts(): array
    {
        return ['bobot' => 'float', 'nilai_min' => 'float', 'nilai_maks' => 'float'];
    }

    public static function totalBobot(): float
    {
        return round((float) static::sum('bobot'), 4);
    }
}
