<?php

namespace App\Enums;

enum SupportRequestStatus: string
{
    case Open = 'open';
    case InReview = 'in_review';
    case Approved = 'approved';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Rejected = 'rejected';
    case AwaitingCustomerDecision = 'awaiting_customer_decision';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Dibuka',
            self::InReview => 'Ditinjau Admin',
            self::Approved => 'Disetujui',
            self::InProgress => 'Sedang Diproses',
            self::Resolved => 'Selesai',
            self::Rejected => 'Ditolak',
            self::AwaitingCustomerDecision => 'Menunggu Keputusan Pelanggan',
        };
    }
}
