<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hasil extends Model
{
    protected $table = 'hasil';

    protected $fillable = ['kandidat_id', 'skor', 'peringkat', 'keputusan'];

    protected function casts(): array
    {
        return ['skor' => 'float', 'peringkat' => 'integer'];
    }

    public function kandidat(): BelongsTo
    {
        return $this->belongsTo(Kandidat::class);
    }
}
