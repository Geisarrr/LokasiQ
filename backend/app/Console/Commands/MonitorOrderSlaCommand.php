<?php

namespace App\Console\Commands;

use App\Jobs\MonitorOrderSlaJob;
use App\Services\Shared\AutomationSchedulerService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('lokasiq:monitor-sla {--sync : Jalankan langsung tanpa masuk antrean}')]
#[Description('Pantau pesanan yang mendekati atau melewati tenggat SLA laporan dan kirim peringatan ke Admin & Mitra')]
class MonitorOrderSlaCommand extends Command
{
    public function handle(AutomationSchedulerService $service): int
    {
        if ($this->option('sync')) {
            $stats = $service->processSlaMonitoringAlerts();
            $this->info("Selesai: {$stats['warnings_sent']} peringatan mendekati SLA, {$stats['breaches_sent']} notifikasi SLA terlewat.");

            return self::SUCCESS;
        }

        MonitorOrderSlaJob::dispatch();
        $this->info('Job MonitorOrderSlaJob berhasil dikirim ke antrean.');

        return self::SUCCESS;
    }
}
