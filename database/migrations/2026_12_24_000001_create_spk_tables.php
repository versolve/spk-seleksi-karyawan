<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongan', function (Blueprint $table) {
            $table->id();
            $table->string('posisi', 100);
            $table->unsignedSmallInteger('kuota')->default(1);
            $table->enum('status', ['dibuka', 'ditutup'])->default('dibuka');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('kriteria', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 5)->unique();
            $table->string('nama', 100);
            $table->enum('jenis', ['benefit', 'cost']);
            $table->decimal('bobot', 5, 4);
            $table->decimal('nilai_min', 10, 2)->default(0);
            $table->decimal('nilai_maks', 10, 2)->default(100);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('kandidat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lowongan_id')->constrained('lowongan')->cascadeOnDelete();
            $table->string('nama', 100);
            $table->string('email')->nullable();
            $table->string('telepon', 20)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // Matriks keputusan: nilai tiap kandidat pada tiap kriteria.
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kandidat_id')->constrained('kandidat')->cascadeOnDelete();
            $table->foreignId('kriteria_id')->constrained('kriteria')->cascadeOnDelete();
            $table->decimal('nilai', 10, 2);
            $table->timestamps();
            $table->unique(['kandidat_id', 'kriteria_id']);
        });

        // Hasil ranking yang disimpan untuk laporan, beserta keputusan akhir.
        Schema::create('hasil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kandidat_id')->unique()->constrained('kandidat')->cascadeOnDelete();
            $table->decimal('skor', 8, 6);
            $table->unsignedSmallInteger('peringkat');
            $table->enum('keputusan', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['hasil', 'penilaian', 'kandidat', 'kriteria', 'lowongan'] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
