<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

abstract class Controller
{
    /** Lowongan yang dipilih lewat ?lowongan=ID, atau yang terbaru. */
    protected function pilihLowongan(Request $request, Collection $daftar): ?Lowongan
    {
        return $daftar->firstWhere('id', $request->integer('lowongan')) ?? $daftar->first();
    }
}
