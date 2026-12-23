<?php

namespace App\Models;

use App\Enums\CoffeeConcept;
use Database\Factories\BriefVersionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['brief_id', 'version', 'concept', 'schema_version', 'requirements', 'submitted_at'])]
class BriefVersion extends Model
{
    /** @use HasFactory<BriefVersionFactory> */
    use HasFactory;

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'concept' => CoffeeConcept::class,
            'schema_version' => 'integer',
            'requirements' => 'array',
            'submitted_at' => 'datetime',
        ];
    }

    public function brief(): BelongsTo
    {
        return $this->belongsTo(Brief::class);
    }
}
