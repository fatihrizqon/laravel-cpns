<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            // Pohon kategori dengan kedalaman bebas.
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('code', 50)->unique();      // kunci stabil, dipakai di Excel (mis. TIU-VER-SIN)
            $table->string('number', 20)->nullable();  // nomor tampilan, mis. 1.1.1 (opsional)
            $table->string('name');

            $table->unsignedSmallInteger('sort_order')->default(0);

            // Diisi otomatis dari induk saat simpan/pindah node.
            $table->unsignedTinyInteger('depth')->default(0);
            $table->string('path')->nullable()->index(); // mis. /1/2/5/ untuk mencari turunan

            // Node yang menjadi subtes bernilai (TWK, TIU, TKP).
            $table->boolean('is_scored_root')->default(false);
            $table->unsignedSmallInteger('passing_grade')->nullable();      // hanya relevan di scored root
            $table->unsignedTinyInteger('points_per_correct')->nullable();  // diwariskan ke turunan jika kosong

            $table->timestamps();

            $table->index(['parent_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
