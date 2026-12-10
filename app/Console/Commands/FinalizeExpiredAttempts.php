<?php

namespace App\Console\Commands;

use App\Services\AttemptService;
use Illuminate\Console\Command;

class FinalizeExpiredAttempts extends Command
{
    protected $signature = 'exam:finalize-expired';

    protected $description = 'Tutup dan nilai attempt ujian yang waktunya sudah habis (peserta menutup browser).';

    public function handle(AttemptService $service): int
    {
        $this->info($service->finalizeExpired() . ' attempt ditutup.');

        return self::SUCCESS;
    }
}
