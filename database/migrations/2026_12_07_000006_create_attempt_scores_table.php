<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hasil per subtes untuk sebuah attempt. Tabel terpisah (bukan kolom score_twk/tiu/tkp)
        // supaya subtes baru tidak butuh migration.
        Schema::create('attempt_scores', function (Blueprint $table) {
            $table->id();

            $table->foreignId('attempt_id')
                ->constrained('attempts')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('score');
            $table->unsignedSmallInteger('max_score');

            // Passing grade dicatat ulang saat attempt selesai, supaya perubahan aturan
            // di tahun berikutnya tidak mengubah riwayat lama.
            $table->unsignedSmallInteger('passing_grade')->nullable();
            $table->boolean('passed');

            $table->timestamps();

            $table->unique(['attempt_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attempt_scores');
    }
};
