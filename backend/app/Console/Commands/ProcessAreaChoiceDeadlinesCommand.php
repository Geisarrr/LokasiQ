<?php

namespace App\Console\Commands;

use App\Jobs\ProcessAreaChoiceDeadlinesJob;
use App\Services\Shared\AutomationSchedulerService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('lokasiq:process-area-deadlines {--sync : Jalankan langsung tanpa masuk antrean}')]
#[Description('Kirim pengingat batas pilih area dan ajukan refund penuh otomatis bila tenggat terlewat (AC-09)')]
class ProcessAreaChoiceDeadlinesCommand extends Command
{
    public function handle(AutomationSchedulerService $service): int
    {
        if ($this->option('sync')) {
            $stats = $service->processAreaChoiceRemindersAndDeadlines();
            $this->info("Selesai: {$stats['reminders_sent']} pengingat dikirim, {$stats['expired_handled']} lewat tenggat, {$stats['refunds_proposed']} refund diusulkan.");

            return self::SUCCESS;
        }

        ProcessAreaChoiceDeadlinesJob::dispatch();
        $this->info('Job ProcessAreaChoiceDeadlinesJob berhasil dikirim ke antrean.');

        return self::SUCCESS;
    }
}
