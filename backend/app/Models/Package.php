<?php

namespace App\Models;

use App\Enums\PackageStatus;
use Database\Factories\PackageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'description', 'status', 'terms_text'])]
class Package extends Model
{
    /** @use HasFactory<PackageFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => PackageStatus::class,
        ];
    }

    public function components(): HasMany
    {
        return $this->hasMany(PackageComponent::class)->orderBy('sort_order')->orderBy('id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isPurchasable(): bool
    {
        return $this->status?->isPurchasable() ?? false;
    }

    public function totalPriceIdr(): int
    {
        if ($this->relationLoaded('components')) {
            return (int) $this->components->sum('price_idr');
        }

        return (int) $this->components()->sum('price_idr');
    }
}
