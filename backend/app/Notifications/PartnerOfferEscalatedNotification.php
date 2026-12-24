<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PartnerOfferEscalatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @param  array<int, int>  $triedPartnerIds
     */
    public function __construct(
        public readonly Order $order,
        public readonly array $triedPartnerIds = [],
        public readonly string $reason = 'Tidak ada mitra tersedia berikutnya untuk penawaran ulang otomatis.',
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
        $triedCount = count($this->triedPartnerIds);
        $dueText = $this->order->current_report_due_at
            ? $this->order->current_report_due_at->copy()->timezone(config('lokasiq.timezone', 'Asia/Jakarta'))->format('d M Y, H:i').' WIB'
            : 'Belum ditetapkan';

        return (new MailMessage)
            ->subject("[LokasiQ][Eskalasi] Tidak Ada Mitra Tersedia — {$this->order->public_number}")
            ->greeting("Halo Admin {$notifiable->name},")
            ->line("Penawaran ulang otomatis untuk pesanan {$this->order->public_number} memerlukan penanganan Admin.")
            ->line("Alasan: {$this->reason} (sudah dicoba ke {$triedCount} mitra).")
            ->line("Tenggat SLA laporan pelanggan tetap berjalan: {$dueText}.")
            ->line('Segera periksa kapasitas mitra atau lakukan penugasan manual di dasbor Admin LokasiQ.');
    }
}
