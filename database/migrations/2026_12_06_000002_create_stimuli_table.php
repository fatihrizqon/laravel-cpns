<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bacaan / gambar bersama yang dipakai beberapa soal.
        Schema::create('stimuli', function (Blueprint $table) {
            $table->id();

            $table->string('s_key', 100)->unique(); // kunci stabil untuk impor Excel
            $table->string('title')->nullable();    // label singkat, mis. "Cerita tentang Dodi"

            $table->longText('body')->nullable();
            $table->string('body_format', 10)->default('text'); // text | html | latex
            $table->string('image')->nullable();                 // path file di storage

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stimuli');
    }
};
