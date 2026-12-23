<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Draft = 'draft';
    case AwaitingPayment = 'awaiting_payment';
    case PreparingAreas = 'preparing_areas';
    case AwaitingAreaChoice = 'awaiting_area_choice';
    case SearchingProperties = 'searching_properties';
    case InPartnerReview = 'in_partner_review';
    case ReportPublished = 'report_published';
    case Cancelled = 'cancelled';
    case Unfulfilled = 'unfulfilled';

    public function consumesCapacity(): bool
    {
        return in_array($this, self::capacityStatuses(), true);
    }

    /**
     * @return array<int, self>
     */
    public static function capacityStatuses(): array
    {
        return [
            self::PreparingAreas,
            self::AwaitingAreaChoice,
            self::SearchingProperties,
            self::InPartnerReview,
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function capacityStatusValues(): array
    {
        return array_map(fn (self $status): string => $status->value, self::capacityStatuses());
    }

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf Kebutuhan',
            self::AwaitingPayment => 'Menunggu Pembayaran',
            self::PreparingAreas => 'Menyiapkan Rekomendasi Area',
            self::AwaitingAreaChoice => 'Menunggu Pilihan Area',
            self::SearchingProperties => 'Pencarian & Verifikasi Properti',
            self::InPartnerReview => 'Peninjauan Mitra',
            self::ReportPublished => 'Laporan Terbit',
            self::Cancelled => 'Dibatalkan',
            self::Unfulfilled => 'Tidak Dapat Dipenuhi',
        };
    }
}
