<?php

namespace App\Services\Admin;

use App\Enums\AreaStatus;
use App\Models\Area;
use App\Models\AreaVersion;
use App\Models\AuditEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AreaCatalogService
{
    /**
     * Create a new curated commercial zone along with its immutable version 1.
     *
     * @param  array<string, mixed>  $data
     */
    public function createArea(User $admin, array $data): AreaVersion
    {
        $this->ensureAdmin($admin);
        $this->ensureJabodetabekCity((string) ($data['city'] ?? ''));

        return DB::transaction(function () use ($admin, $data): AreaVersion {
            $area = Area::query()->create([
                'code' => (string) $data['code'],
                'name' => (string) $data['name'],
                'city' => (string) $data['city'],
                'status' => AreaStatus::Active,
                'created_by' => $admin->id,
            ]);

            $version = AreaVersion::query()->create([
                'area_id' => $area->id,
                'version' => 1,
                'name' => $area->name,
                'city' => $area->city,
                'boundary_geojson' => $data['boundary_geojson'],
                'centroid_lat' => (float) $data['centroid_lat'],
                'centroid_lng' => (float) $data['centroid_lng'],
                'context_snapshot' => $data['context_snapshot'] ?? [],
                'data_source_name' => (string) $data['data_source_name'],
                'data_as_of_date' => $data['data_as_of_date'] ?? now()->toDateString(),
                'limitations_note' => $data['limitations_note'] ?? null,
                'curation_rationale' => $data['curation_rationale'] ?? null,
                'created_by' => $admin->id,
                'created_at' => now(),
            ]);

            AuditEvent::record(
                eventType: 'area.created',
                actor: $admin,
                subject: $area,
                payload: [
                    'area_id' => $area->id,
                    'code' => $area->code,
                    'city' => $area->city,
                    'version' => 1,
                ],
            );

            return $version->load('area');
        });
    }

    /**
     * Create a new immutable version of an existing area without mutating past versions (AC-38).
     *
     * @param  array<string, mixed>  $data
     */
    public function createVersion(User $admin, Area $area, array $data): AreaVersion
    {
        $this->ensureAdmin($admin);

        $city = (string) ($data['city'] ?? $area->city);
        $this->ensureJabodetabekCity($city);

        return DB::transaction(function () use ($admin, $area, $data, $city): AreaVersion {
            $lockedArea = Area::query()->whereKey($area->id)->lockForUpdate()->firstOrFail();
            $nextVersion = ((int) $lockedArea->versions()->max('version')) + 1;
            $name = (string) ($data['name'] ?? $lockedArea->name);

            $version = AreaVersion::query()->create([
                'area_id' => $lockedArea->id,
                'version' => $nextVersion,
                'name' => $name,
                'city' => $city,
                'boundary_geojson' => $data['boundary_geojson'],
                'centroid_lat' => (float) $data['centroid_lat'],
                'centroid_lng' => (float) $data['centroid_lng'],
                'context_snapshot' => $data['context_snapshot'] ?? [],
                'data_source_name' => (string) $data['data_source_name'],
                'data_as_of_date' => $data['data_as_of_date'] ?? now()->toDateString(),
                'limitations_note' => $data['limitations_note'] ?? null,
                'curation_rationale' => $data['curation_rationale'] ?? null,
                'created_by' => $admin->id,
                'created_at' => now(),
            ]);

            $lockedArea->update([
                'name' => $name,
                'city' => $city,
            ]);

            AuditEvent::record(
                eventType: 'area.version_created',
                actor: $admin,
                subject: $version,
                payload: [
                    'area_id' => $lockedArea->id,
                    'version' => $nextVersion,
                    'city' => $city,
                ],
            );

            return $version->load('area');
        });
    }

    /**
     * Archive an area instead of deleting it so historical order references remain intact.
     */
    public function archiveArea(User $admin, Area $area): Area
    {
        $this->ensureAdmin($admin);

        return DB::transaction(function () use ($admin, $area): Area {
            $area->update(['status' => AreaStatus::Archived]);

            AuditEvent::record(
                eventType: 'area.archived',
                actor: $admin,
                subject: $area,
                payload: ['area_id' => $area->id, 'code' => $area->code],
            );

            return $area->fresh();
        });
    }

    private function ensureAdmin(User $admin): void
    {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya admin yang dapat mengelola katalog area.',
            ]);
        }
    }

    private function ensureJabodetabekCity(string $city): void
    {
        $allowed = config('lokasiq.jabodetabek_cities', []);

        if (! in_array($city, $allowed, true)) {
            throw ValidationException::withMessages([
                'city' => 'Zona komersial harus berada dalam cakupan wilayah Jabodetabek.',
            ]);
        }
    }
}
