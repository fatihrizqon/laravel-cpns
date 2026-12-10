<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu baris per subtes dalam paket (TWK, TIU, TKP) beserta jumlah soal target.
        // Jumlah "terisi" tidak disimpan: dihitung dari package_questions.
        Schema::create('package_sections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('package_id')
                ->constrained('packages')
                ->cascadeOnDelete();

            // Akar subtes (categories.is_scored_root = true).
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('target_count')->default(0);
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique(['package_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_sections');
    }
};
