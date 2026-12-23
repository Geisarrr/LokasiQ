<?php

namespace App\Models;

use Database\Factories\AreaVersionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'area_id',
    'version',
    'name',
    'city',
    'boundary_geojson',
    'centroid_lat',
    'centroid_lng',
    'context_snapshot',
    'data_source_name',
    'data_as_of_date',
    'limitations_note',
    'curation_rationale',
    'created_by',
    'created_at',
])]
class AreaVersion extends Model
{
    /** @use HasFactory<AreaVersionFactory> */
    use HasFactory;

    public const UPDATED_AT = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'boundary_geojson' => 'array',
            'centroid_lat' => 'float',
            'centroid_lng' => 'float',
            'context_snapshot' => 'array',
            'data_as_of_date' => 'date',
            'created_at' => 'datetime',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function orderAreas(): HasMany
    {
        return $this->hasMany(OrderArea::class);
    }
}
