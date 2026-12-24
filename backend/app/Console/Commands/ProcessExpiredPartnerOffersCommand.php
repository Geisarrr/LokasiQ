<?php

namespace App\Console\Commands;

use App\Jobs\ProcessExpiredPartnerOffersJob;
use App\Services\Shared\AutomationSchedulerService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('lokasiq:process-partner-offers {--sync : Jalankan langsung tanpa masuk antrean}')]
#[Description('Kedaluwarsakan tawaran mitra yang lewat batas waktu dan tawarkan ulang otomatis ke mitra berikutnya (FR-21 / AC-22)')]
class ProcessExpiredPartnerOffersCommand extends Command
{
    public function handle(AutomationSchedulerService $service): int
    {
        if ($this->option('sync')) {
            $stats = $service->processExpiredPartnerOffers();
            $this->info("Selesai: {$stats['expired_count']} kedaluwarsa, {$stats['reoffered_count']} ditawarkan ulang, {$stats['escalated_count']} dieskalasi ke admin.");

            return self::SUCCESS;
        }

        ProcessExpiredPartnerOffersJob::dispatch();
        $this->info('Job ProcessExpiredPartnerOffersJob berhasil dikirim ke antrean.');

        return self::SUCCESS;
    }
}
