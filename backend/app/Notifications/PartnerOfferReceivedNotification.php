<?php

namespace App\Notifications;

use App\Models\PartnerOffer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PartnerOfferReceivedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly PartnerOffer $offer,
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
        $offer = $this->offer->loadMissing('order.currentBriefVersion');
        $order = $offer->order;
        $concept = $order?->currentBriefVersion?->concept?->label() ?? 'Coffee Shop';
        $cities = implode(', ', (array) ($order?->currentBriefVersion?->requirements['cities'] ?? ['Jabodetabek']));
        $expiresWib = $offer->expires_at->copy()->timezone(config('lokasiq.timezone', 'Asia/Jakarta'))->format('d M Y, H:i').' WIB';

        return (new MailMessage)
            ->subject("[LokasiQ] Tawaran Penugasan Baru #{$order?->public_number}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Anda menerima tawaran penugasan riset lokasi baru untuk pesanan {$order?->public_number}.")
            ->line("Pratinjau terbatas — Konsep: {$concept} | Cakupan wilayah: {$cities} | Urutan tawaran: #{$offer->sequence_number}.")
            ->line("Batas waktu respons: {$expiresWib}. Tawaran yang melewati batas waktu akan kedaluwarsa otomatis dan ditawarkan ke mitra tersedia berikutnya.")
            ->line('Silakan masuk ke dasbor Mitra LokasiQ untuk menerima atau menolak tawaran ini.');
    }
}
