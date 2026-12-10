<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu baris per soal per attempt. Dibuat semuanya saat peserta menekan Mulai,
        // sehingga daftar soal, urutan, dan urutan opsi ikut "dibekukan" untuk attempt ini
        // (refresh tidak mengubah urutan, edit paket tidak merusak riwayat).
        // option_id kosong berarti belum dijawab (skor 0).
        Schema::create('attempt_answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('attempt_id')
                ->constrained('attempts')
                ->cascadeOnDelete();

            // Soal yang pernah dikerjakan tidak bisa dihapus dari bank soal.
            $table->foreignId('question_id')
                ->constrained('questions')
                ->restrictOnDelete();

            // Akar subtes (TWK/TIU/TKP) saat attempt dimulai, dipakai untuk penilaian.
            $table->foreignId('scored_root_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('position');

            // Urutan id opsi yang ditampilkan untuk soal ini, mis. [12, 15, 11, 14, 13].
            $table->json('option_order')->nullable();

            // Opsi yang sudah pernah dipilih peserta tidak bisa dihapus dari bank soal
            // (kalau tidak, jawaban peserta diam-diam menjadi kosong).
            $table->foreignId('option_id')
                ->nullable()
                ->constrained('question_options')
                ->restrictOnDelete();

            // Snapshot skor opsi saat ujian dimulai: {"<option_id>": skor}. Penilaian memakai ini,
            // jadi admin yang mengedit skor opsi saat/sesudah ujian tidak mengubah hasil peserta.
            $table->json('option_scores')->nullable();

            $table->boolean('is_flagged')->default(false);
            $table->timestamp('answered_at')->nullable();

            // Diisi saat attempt selesai: skor opsi yang dipilih (0 bila kosong).
            $table->unsignedTinyInteger('score_obtained')->nullable();

            $table->timestamps();

            $table->unique(['attempt_id', 'question_id']);
            $table->index(['attempt_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attempt_answers');
    }
};
