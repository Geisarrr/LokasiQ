<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AreaChoiceReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @param  'reminder'|'expired'  $mode
     */
    public function __construct(
        public readonly Order $order,
        public readonly string $mode = 'reminder',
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
        $dueWib = $this->order->area_choice_due_at
            ? $this->order->area_choice_due_at->copy()->timezone(config('lokasiq.timezone', 'Asia/Jakarta'))->format('d M Y, H:i').' WIB'
            : '-';

        if ($this->mode === 'expired') {
            return (new MailMessage)
                ->subject("[LokasiQ] Batas Pilih Area Terlewat — {$this->order->public_number}")
                ->greeting("Halo {$notifiable->name},")
                ->line("Batas waktu pemilihan area untuk pesanan {$this->order->public_number} ({$dueWib}) telah terlewat.")
                ->line('Sesuai kebijakan LokasiQ, sistem tidak memilihkan area secara otomatis. Pengajuan refund penuh telah dicatat untuk ditinjau dan disetujui Admin.')
                ->line('Silakan hubungi Admin melalui kanal pesan pesanan jika ada pertanyaan lebih lanjut.');
        }

        return (new MailMessage)
            ->subject("[LokasiQ] Pengingat Pemilihan Area — {$this->order->public_number}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Rekomendasi area untuk pesanan {$this->order->public_number} sedang menunggu pilihan Anda (maksimal 3 area).")
            ->line("Batas waktu pemilihan area: {$dueWib}.")
            ->line('Jika melewati tenggat, sistem tidak akan memilihkan area secara otomatis dan pesanan akan diproses untuk refund penuh.');
    }
}
