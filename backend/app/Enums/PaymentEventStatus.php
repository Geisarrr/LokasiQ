<?php

namespace App\Enums;

enum PaymentEventStatus: string
{
    case Received = 'received';
    case Processed = 'processed';
    case IgnoredDuplicate = 'ignored_duplicate';
    case RejectedSignature = 'rejected_signature';
    case RejectedMismatch = 'rejected_mismatch';
    case FlaggedReconciliation = 'flagged_reconciliation';

    public function label(): string
    {
        return match ($this) {
            self::Received => 'Diterima',
            self::Processed => 'Diproses',
            self::IgnoredDuplicate => 'Duplikat Diabaikan',
            self::RejectedSignature => 'Signature Tidak Valid',
            self::RejectedMismatch => 'Nominal/Mata Uang Tidak Cocok',
            self::FlaggedReconciliation => 'Ditandai untuk Rekonsiliasi',
        };
    }
}
