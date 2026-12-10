<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu kali peserta mengerjakan sebuah paket.
        Schema::create('attempts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Paket yang sudah pernah dikerjakan tidak bisa dihapus.
            $table->foreignId('package_id')
                ->constrained('packages')
                ->restrictOnDelete();

            $table->timestamp('started_at');
            // Batas waktu dihitung server saat attempt dimulai. Timer di browser hanya tampilan.
            $table->timestamp('expires_at');
            $table->timestamp('finished_at')->nullable();

            // ongoing | submitted | expired
            $table->string('status', 20)->default('ongoing');

            // Diisi saat attempt selesai (skor disimpan, bukan dihitung ulang).
            $table->unsignedSmallInteger('score_total')->nullable();
            $table->unsignedSmallInteger('max_score')->nullable();
            $table->boolean('is_passed')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'package_id', 'status']);
            $table->index(['status', 'expires_at']);
        });

        // Satu peserta hanya boleh punya satu attempt "ongoing" per paket
        // (mencegah dobel mulai saat tombol ditekan dua kali).
        if (in_array(DB::getDriverName(), ['pgsql', 'sqlite'], true)) {
            DB::statement(
                "CREATE UNIQUE INDEX attempts_one_ongoing_per_user_package
                 ON attempts (user_id, package_id) WHERE status = 'ongoing'"
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('attempts');
    }
};
