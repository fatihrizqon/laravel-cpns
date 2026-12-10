<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Soal terpilih dari bank soal untuk sebuah paket (hasil auto-generate atau pilihan admin).
        Schema::create('package_questions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('package_id')
                ->constrained('packages')
                ->cascadeOnDelete();

            $table->foreignId('package_section_id')
                ->constrained('package_sections')
                ->cascadeOnDelete();

            // Soal yang sudah dipakai paket tidak bisa dihapus dari bank soal.
            $table->foreignId('question_id')
                ->constrained('questions')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('position')->default(0);

            $table->timestamps();

            // Satu soal hanya boleh muncul sekali dalam satu paket.
            $table->unique(['package_id', 'question_id']);
            $table->index(['package_section_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_questions');
    }
};
