<?php

namespace App\Console\Commands;

use App\Jobs\SendConsultationRemindersJob;
use App\Services\Shared\AutomationSchedulerService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('lokasiq:send-consultation-reminders {--sync : Jalankan langsung tanpa masuk antrean}')]
#[Description('Kirim pengingat sesi konsultasi 30 menit yang telah terkonfirmasi ke Pelanggan & Mitra (FR-24)')]
class SendConsultationRemindersCommand extends Command
{
    public function handle(AutomationSchedulerService $service): int
    {
        if ($this->option('sync')) {
            $stats = $service->processConsultationReminders();
            $this->info("Selesai: {$stats['reminders_sent']} pengingat konsultasi dikirim.");

            return self::SUCCESS;
        }

        SendConsultationRemindersJob::dispatch();
        $this->info('Job SendConsultationRemindersJob berhasil dikirim ke antrean.');

        return self::SUCCESS;
    }
}
