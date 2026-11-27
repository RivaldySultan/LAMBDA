<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bidangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 50)->unique();
            $table->string('nama');
            $table->string('koordinator')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        $now = now();
        DB::table('bidangs')->insert([
            [
                'kode' => 'TEK-01',
                'nama' => 'Statistik Sosial & Kesejahteraan Rakyat',
                'koordinator' => 'Anita Rahminingrum',
                'status' => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'TEK-02',
                'nama' => 'Statistik Produksi & Distribusi',
                'koordinator' => 'Taufik Januar',
                'status' => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'TEK-03',
                'nama' => 'Integrasi Pengolahan & Diseminasi Statistik (IPDS)',
                'koordinator' => 'Admin BPS',
                'status' => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode' => 'TEK-04',
                'nama' => 'Neraca Wilayah & Analisis Statistik',
                'koordinator' => 'Wishnu Eka Saputra',
                'status' => 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('bidangs');
    }
};
