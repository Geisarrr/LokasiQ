<?php

namespace App\Services\Admin;

use App\Enums\CoordinatePrecision;
use App\Enums\DataSourceType;
use App\Enums\PropertyCatalogStatus;
use App\Models\AuditEvent;
use App\Models\DataSource;
use App\Models\Property;
use App\Models\PropertyListing;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PropertyCatalogService
{
    /**
     * Register a licensed / permitted data source for listings or spatial datasets.
     *
     * @param  array<string, mixed>  $data
     */
    public function createDataSource(User $admin, array $data): DataSource
    {
        $this->ensureAdmin($admin);

        return DB::transaction(function () use ($admin, $data): DataSource {
            $source = DataSource::query()->create([
                'code' => (string) $data['code'],
                'name' => (string) $data['name'],
                'source_type' => DataSourceType::from((string) $data['source_type']),
                'usage_policy_url' => $data['usage_policy_url'] ?? null,
                'attribution_text' => $data['attribution_text'] ?? null,
                'usage_notes' => $data['usage_notes'] ?? null,
                'terms_checked_at' => $data['terms_checked_at'] ?? now(),
                'status' => PropertyCatalogStatus::Active,
            ]);

            AuditEvent::record(
                eventType: 'data_source.created',
                actor: $admin,
                subject: $source,
                payload: ['code' => $source->code, 'source_type' => $source->source_type->value],
            );

            return $source;
        });
    }

    /**
     * Create a canonical physical rentable unit in the shared catalog (FR-06, FR-30, AC-36).
     *
     * Two distinct units in the same building can be separate properties via distinct unit_reference.
     *
     * @param  array<string, mixed>  $data
     */
    public function createProperty(User $admin, array $data): Property
    {
        $this->ensureAdmin($admin);
        $this->ensureJabodetabekCity((string) ($data['city'] ?? ''));

        return DB::transaction(function () use ($admin, $data): Property {
            $canonicalCode = (string) ($data['canonical_code'] ?? ('PROP-'.Str::upper(Str::random(8))));

            $property = Property::query()->create([
                'canonical_code' => $canonicalCode,
                'name' => (string) $data['name'],
                'address' => (string) $data['address'],
                'city' => (string) $data['city'],
                'unit_reference' => $data['unit_reference'] ?? null,
                'latitude' => (float) $data['latitude'],
                'longitude' => (float) $data['longitude'],
                'coordinate_precision' => CoordinatePrecision::from((string) ($data['coordinate_precision'] ?? CoordinatePrecision::Exact->value)),
                'status' => PropertyCatalogStatus::Active,
                'metadata' => $data['metadata'] ?? null,
            ]);

            AuditEvent::record(
                eventType: 'property.created',
                actor: $admin,
                subject: $property,
                payload: [
                    'canonical_code' => $property->canonical_code,
                    'city' => $property->city,
                    'unit_reference' => $property->unit_reference,
                ],
            );

            return $property;
        });
    }

    /**
     * Attach a listing/advertisement from a data source to an existing physical property unit.
     * Supports deduplicating multiple agent ads onto ONE physical unit (FR-06, FR-30, AC-36).
     *
     * @param  array<string, mixed>  $data
     */
    public function attachListing(
        User $admin,
        Property $property,
        DataSource $source,
        array $data,
    ): PropertyListing {
        $this->ensureAdmin($admin);

        if ($source->status !== PropertyCatalogStatus::Active) {
            throw ValidationException::withMessages([
                'data_source_id' => 'Sumber data yang sudah diarsipkan tidak dapat dipakai untuk listing baru.',
            ]);
        }

        $contactShareAllowed = (bool) ($data['contact_share_allowed'] ?? false);

        return DB::transaction(function () use ($admin, $property, $source, $data, $contactShareAllowed): PropertyListing {
            $listing = PropertyListing::query()->create([
                'property_id' => $property->id,
                'data_source_id' => $source->id,
                'external_reference' => $data['external_reference'] ?? null,
                'source_url' => $data['source_url'] ?? null,
                'contact_name' => $data['contact_name'] ?? null,
                'contact_channel' => $data['contact_channel'] ?? null,
                'contact_value' => $data['contact_value'] ?? null,
                'contact_share_allowed' => $contactShareAllowed,
                'contact_permission_source' => $contactShareAllowed ? ($data['contact_permission_source'] ?? null) : null,
                'contact_permission_at' => $contactShareAllowed ? ($data['contact_permission_at'] ?? now()) : null,
                'stated_price_idr' => isset($data['stated_price_idr']) ? (int) $data['stated_price_idr'] : null,
                'rent_period' => (string) ($data['rent_period'] ?? 'yearly'),
                'stated_area_sqm' => isset($data['stated_area_sqm']) ? (float) $data['stated_area_sqm'] : null,
                'stated_details' => $data['stated_details'] ?? null,
                'last_seen_at' => $data['last_seen_at'] ?? now(),
            ]);

            AuditEvent::record(
                eventType: 'property_listing.attached',
                actor: $admin,
                subject: $listing,
                payload: [
                    'property_id' => $property->id,
                    'data_source_id' => $source->id,
                    'contact_share_allowed' => $contactShareAllowed,
                ],
            );

            return $listing->load(['property', 'dataSource']);
        });
    }

    private function ensureAdmin(User $admin): void
    {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya admin yang dapat mengelola katalog properti dan listing.',
            ]);
        }
    }

    private function ensureJabodetabekCity(string $city): void
    {
        $allowed = config('lokasiq.jabodetabek_cities', []);

        if (! in_array($city, $allowed, true)) {
            throw ValidationException::withMessages([
                'city' => 'Properti harus berada dalam cakupan wilayah Jabodetabek.',
            ]);
        }
    }
}
