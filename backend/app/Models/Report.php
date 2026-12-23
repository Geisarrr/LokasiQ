<?php

namespace App\Models;

use App\Enums\ReportType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'analysis_id',
    'order_id',
    'version',
    'report_type',
    'published_by',
    'published_at',
    'revision_reason',
    'snapshot_hash',
    'snapshot',
    'created_at',
])]
class Report extends Model
{
    public const UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'report_type' => ReportType::class,
            'published_at' => 'datetime',
            'snapshot' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function analysis(): BelongsTo
    {
        return $this->belongsTo(Analysis::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function reportProperties(): HasMany
    {
        return $this->hasMany(ReportProperty::class)->orderBy('display_order');
    }
}
