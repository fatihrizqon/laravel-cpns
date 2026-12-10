<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Paket soal (simulasi). Isinya berupa daftar soal nyata (package_questions),
        // bukan resep acak: semua peserta mengerjakan soal yang sama.
        Schema::create('packages', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('description')->nullable();

            $table->unsignedSmallInteger('duration_minutes')->default(100);

            // draft | published. Status "belum lengkap" tidak disimpan, tetapi dihitung
            // dari bagian paket supaya selalu sinkron dengan isi paket.
            $table->string('status', 20)->default('draft');

            // Diterapkan saat peserta memulai ujian, bukan saat paket dibuat.
            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('shuffle_options')->default(false);

            $table->timestamp('published_at')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
