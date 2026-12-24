<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SlaDeadlineAlertNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @param  'warning'|'breached'  $severity
     */
    public function __construct(
        public readonly Order $order,
        public readonly string $severity = 'warning',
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
        $dueWib = $this->order->current_report_due_at
            ? $this->order->current_report_due_at->copy()->timezone(config('lokasiq.timezone', 'Asia/Jakarta'))->format('d M Y, H:i').' WIB'
            : '-';

        if ($this->severity === 'breached') {
            return (new MailMessage)
                ->subject("[LokasiQ][SLA Terlewat] Pesanan {$this->order->public_number}")
                ->greeting("Halo {$notifiable->name},")
                ->line("Tenggat SLA penerbitan laporan untuk pesanan {$this->order->public_number} ({$dueWib}) telah terlewati.")
                ->line("Status pesanan saat ini: {$this->order->status?->label()}.")
                ->line('Segera tindak lanjuti penyelesaian laporan atau koordinasikan pilihan keterlambatan dengan pelanggan.');
        }

        return (new MailMessage)
            ->subject("[LokasiQ][Pengingat SLA] Pesanan {$this->order->public_number} Mendekati Tenggat")
            ->greeting("Halo {$notifiable->name},")
            ->line("Pesanan {$this->order->public_number} mendekati batas waktu SLA laporan ({$dueWib}).")
            ->line("Status pesanan saat ini: {$this->order->status?->label()}.")
            ->line('Pastikan verifikasi properti dan penilaian mitra diselesaikan tepat waktu.');
    }
}
