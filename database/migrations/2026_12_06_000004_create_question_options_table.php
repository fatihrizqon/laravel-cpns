<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_options', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_id')
                ->constrained('questions')
                ->cascadeOnDelete();

            $table->string('label', 2);                 // A, B, C, D, E
            $table->text('body')->nullable();           // kosong jika opsi hanya gambar
            $table->string('image')->nullable();        // path file di storage

            // TWK/TIU: 5 untuk benar, 0 untuk lainnya. TKP: 1-5 per opsi.
            // Kunci jawaban diturunkan dari skor tertinggi.
            $table->unsignedTinyInteger('score')->default(0);

            $table->text('explanation')->nullable();    // penjelasan per opsi (opsional)
            $table->unsignedTinyInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique(['question_id', 'label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_options');
    }
};
