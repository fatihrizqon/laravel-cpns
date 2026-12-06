<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();

            $table->string('q_key', 100)->unique(); // kunci upsert dari Excel, mis. TPA01-VER-029

            // Soal boleh menempel di node kategori mana pun.
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            // Akar subtes (TWK/TIU/TKP), diisi saat simpan agar penilaian cepat.
            $table->foreignId('scored_root_id')
                ->nullable()
                ->constrained('categories')
                ->restrictOnDelete();

            // Bacaan/gambar bersama (opsional).
            $table->foreignId('stimulus_id')
                ->nullable()
                ->constrained('stimuli')
                ->nullOnDelete();

            $table->longText('body')->nullable();               // boleh kosong jika soal hanya gambar
            $table->string('body_format', 10)->default('text'); // text | html | latex
            $table->string('image')->nullable();                // path file di storage

            $table->longText('explanation')->nullable();        // pembahasan umum
            $table->string('difficulty', 20)->nullable();

            $table->string('status', 20)->default('draft');     // draft | needs_review | published
            $table->text('review_note')->nullable();

            $table->timestamps();

            $table->index(['category_id', 'status']);
            $table->index(['scored_root_id', 'status']);
            $table->index('stimulus_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
