<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Lowongan extends Model
{
    protected $table = 'lowongan';

    protected $fillable = ['posisi', 'kuota', 'status', 'deskripsi'];

    protected function casts(): array
    {
        return ['kuota' => 'integer'];
    }

    public function kandidat(): HasMany
    {
        return $this->hasMany(Kandidat::class);
    }

    public function hasil(): HasManyThrough
    {
        return $this->hasManyThrough(Hasil::class, Kandidat::class);
    }
}
