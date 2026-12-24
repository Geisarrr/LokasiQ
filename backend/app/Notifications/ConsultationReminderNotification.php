<?php

namespace App\Notifications;

use App\Models\ConsultationAppointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConsultationReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly ConsultationAppointment $appointment,
    ) {
        $this->afterCommit();
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $appointment = $this->appointment->loadMissing('consultation.order');
        $orderNumber = $appointment->consultation?->order?->public_number ?? '-';
        $startWib = $appointment->starts_at->copy()->timezone(config('lokasiq.timezone', 'Asia/Jakarta'))->format('d M Y, H:i').' WIB';
        $channel = $appointment->meeting_channel ?: 'Online Meeting';

        $mail = (new MailMessage)
            ->subject("[LokasiQ] Pengingat Sesi Konsultasi 30 Menit — {$orderNumber}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Sesi konsultasi 30 menit untuk pesanan {$orderNumber} akan segera dimulai.")
            ->line("Jadwal: {$startWib} | Kanal: {$channel}.");

        if ($appointment->meeting_url) {
            $mail->line("Tautan pertemuan: {$appointment->meeting_url}");
        }

        return $mail->line('Mohon hadir tepat waktu sesuai jadwal yang telah dikonfirmasi.');
    }
}
