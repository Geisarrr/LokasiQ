<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderMilestoneNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @param  'payment_verified'|'areas_sent'|'report_published'|'refund_succeeded'  $milestone
     * @param  array<string, mixed>  $context
     */
    public function __construct(
        public readonly Order $order,
        public readonly string $milestone,
        public readonly array $context = [],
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
        $orderNo = $this->order->public_number;

        return match ($this->milestone) {
            'payment_verified' => (new MailMessage)
                ->subject("[LokasiQ] Pembayaran Terverifikasi — {$orderNo}")
                ->greeting("Halo {$notifiable->name},")
                ->line("Pembayaran untuk pesanan {$orderNo} telah berhasil diverifikasi.")
                ->line('Tim LokasiQ kini mulai menyusun rekomendasi area komersial Jabodetabek sesuai brief Anda.'),

            'areas_sent' => (new MailMessage)
                ->subject("[LokasiQ] Rekomendasi Area Siap Dipilih — {$orderNo}")
                ->greeting("Halo {$notifiable->name},")
                ->line("Admin LokasiQ telah mengirimkan daftar rekomendasi area terkurasi untuk pesanan {$orderNo}.")
                ->line('Silakan pilih maksimal 3 area favorit Anda sebelum batas waktu pemilihan area berakhir.'),

            'report_published' => (new MailMessage)
                ->subject("[LokasiQ] Laporan Riset Lokasi Terbit — {$orderNo}")
                ->greeting("Halo {$notifiable->name},")
                ->line('Laporan riset lokasi resmi (Versi '.($this->context['report_version'] ?? 1).") untuk pesanan {$orderNo} telah diterbitkan oleh mitra peninjau.")
                ->line('Anda dapat membaca tabel skor, peta, catatan trade-off, dan mengunduh ekspor laporan di dasbor Pelanggan.'),

            'refund_succeeded' => (new MailMessage)
                ->subject("[LokasiQ] Pengembalian Dana Diproses — {$orderNo}")
                ->greeting("Halo {$notifiable->name},")
                ->line("Pengembalian dana untuk pesanan {$orderNo} sebesar Rp".number_format((int) ($this->context['amount_idr'] ?? 0), 0, ',', '.').' telah berhasil diproses.')
                ->line('Terima kasih telah menggunakan LokasiQ.'),

            default => (new MailMessage)
                ->subject("[LokasiQ] Pembaruan Pesanan — {$orderNo}")
                ->greeting("Halo {$notifiable->name},")
                ->line("Terdapat pembaruan status pada pesanan {$orderNo}."),
        };
    }
}
