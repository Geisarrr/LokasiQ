<?php

namespace App\Models;

use App\Enums\DataSourceType;
use App\Enums\PropertyCatalogStatus;
use Database\Factories\DataSourceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code',
    'name',
    'source_type',
    'usage_policy_url',
    'attribution_text',
    'usage_notes',
    'terms_checked_at',
    'status',
])]
class DataSource extends Model
{
    /** @use HasFactory<DataSourceFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'source_type' => DataSourceType::class,
            'terms_checked_at' => 'datetime',
            'status' => PropertyCatalogStatus::class,
        ];
    }

    public function listings(): HasMany
    {
        return $this->hasMany(PropertyListing::class);
    }
}
