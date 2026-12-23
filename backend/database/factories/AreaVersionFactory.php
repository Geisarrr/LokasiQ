<?php

namespace Database\Factories;

use App\Models\Area;
use App\Models\AreaVersion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AreaVersion>
 */
class AreaVersionFactory extends Factory
{
    protected $model = AreaVersion::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lat = -6.2450;
        $lng = 106.8050;

        return [
            'area_id' => Area::factory(),
            'version' => 1,
            'name' => 'Koridor Blok M - Melawai',
            'city' => 'Jakarta Selatan',
            'boundary_geojson' => [
                'type' => 'MultiPolygon',
                'coordinates' => [[[
                    [$lng - 0.006, $lat - 0.006],
                    [$lng + 0.006, $lat - 0.006],
                    [$lng + 0.006, $lat + 0.006],
                    [$lng - 0.006, $lat + 0.006],
                    [$lng - 0.006, $lat - 0.006],
                ]]],
            ],
            'centroid_lat' => $lat,
            'centroid_lng' => $lng,
            'context_snapshot' => [
                'level' => 'commercial_zone',
                'city_statistics_level' => 'city',
                'transit_access' => 'MRT & TransJakarta',
                'dominant_activity' => ['perkantoran', 'komersial'],
            ],
            'data_source_name' => 'OpenStreetMap & Kurasi Internal LokasiQ',
            'data_as_of_date' => now()->toDateString(),
            'limitations_note' => 'Statistik makro berlaku pada tingkat kota, bukan satu titik ruko.',
            'curation_rationale' => 'Kepadatan aktivitas pekerja dan akses transit kuat untuk kedai kopi.',
            'created_by' => null,
            'created_at' => now(),
        ];
    }
}
