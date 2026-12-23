<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_id',
    'uploaded_by',
    'message_id',
    'verification_id',
    'report_id',
    'disk',
    'storage_key',
    'original_name',
    'mime_type',
    'size_bytes',
    'sha256_hash',
    'created_at',
])]
class PrivateFile extends Model
{
    public const UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    public function verification(): BelongsTo
    {
        return $this->belongsTo(PropertyVerification::class, 'verification_id');
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function ownerType(): string
    {
        return match (true) {
            $this->message_id !== null => 'message',
            $this->verification_id !== null => 'verification',
            $this->report_id !== null => 'report',
            default => 'unknown',
        };
    }
}
