<?php

namespace Database\Seeders;

use App\Enums\AreaStatus;
use App\Models\Area;
use App\Models\AreaVersion;
use Illuminate\Database\Seeder;

class AreaCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            [
                'code' => 'jaksel-blok-m-melawai',
                'name' => 'Koridor Blok M - Melawai',
                'city' => 'Jakarta Selatan',
                'lat' => -6.2442,
                'lng' => 106.7995,
                'rationale' => 'Simpul MRT Blok M, perkantoran, dan trafik pejalan kaki tinggi untuk takeaway maupun dine-in.',
                'context' => [
                    'level' => 'commercial_zone',
                    'city_statistics_level' => 'city',
                    'primary_segments' => ['pekerja_kantor', 'komuter_mrt', 'anak_muda'],
                ],
            ],
            [
                'code' => 'jaksel-tebet-barat',
                'name' => 'Koridor Tebet Barat - Prof. Dr. Soepomo',
                'city' => 'Jakarta Selatan',
                'lat' => -6.2305,
                'lng' => 106.8495,
                'rationale' => 'Campuran residensial padat, perkantoran menengah, dan akses KRL Tebet.',
                'context' => [
                    'level' => 'commercial_zone',
                    'city_statistics_level' => 'city',
                    'primary_segments' => ['pekerja_harian', 'komunitas_lokal'],
                ],
            ],
            [
                'code' => 'jakpus-cikini-menteng',
                'name' => 'Koridor Cikini - Menteng Timur',
                'city' => 'Jakarta Pusat',
                'lat' => -6.1916,
                'lng' => 106.8404,
                'rationale' => 'Dekat Stasiun Cikini, rumah sakit, kampus, dan perkantoran pusat.',
                'context' => [
                    'level' => 'commercial_zone',
                    'city_statistics_level' => 'city',
                    'primary_segments' => ['pekerja_kantor', 'mahasiswa', 'pengunjung_medis'],
                ],
            ],
            [
                'code' => 'depok-margonda-utara',
                'name' => 'Koridor Margonda Utara - Pondok Cina',
                'city' => 'Kota Depok',
                'lat' => -6.3688,
                'lng' => 106.8336,
                'rationale' => 'Koridor mahasiswa dan komuter KRL Pondok Cina dengan sewa relatif lebih terjangkau.',
                'context' => [
                    'level' => 'commercial_zone',
                    'city_statistics_level' => 'city',
                    'primary_segments' => ['mahasiswa', 'komuter_krl'],
                ],
            ],
            [
                'code' => 'tangsel-bintaro-sektor-9',
                'name' => 'Koridor Bintaro Jaya Sektor 9',
                'city' => 'Kota Tangerang Selatan',
                'lat' => -6.2779,
                'lng' => 106.7164,
                'rationale' => 'Area residensial kelas menengah-atas dengan klaster kuliner dan parkir luas untuk dine-in.',
                'context' => [
                    'level' => 'commercial_zone',
                    'city_statistics_level' => 'city',
                    'primary_segments' => ['keluarga_muda', 'pekerja_remote'],
                ],
            ],
            [
                'code' => 'bekasi-summarecon-bulevar',
                'name' => 'Koridor Bulevar Selatan Bekasi',
                'city' => 'Kota Bekasi',
                'lat' => -6.2266,
                'lng' => 107.0012,
                'rationale' => 'Zona komersial terencana dekat perkantoran dan perumahan padat Bekasi.',
                'context' => [
                    'level' => 'commercial_zone',
                    'city_statistics_level' => 'city',
                    'primary_segments' => ['pekerja_komuter', 'keluarga_muda'],
                ],
            ],
        ];

        foreach ($catalog as $item) {
            $area = Area::query()->updateOrCreate(
                ['code' => $item['code']],
                [
                    'name' => $item['name'],
                    'city' => $item['city'],
                    'status' => AreaStatus::Active,
                ],
            );

            $lat = $item['lat'];
            $lng = $item['lng'];
            $delta = 0.0055;

            AreaVersion::query()->firstOrCreate(
                [
                    'area_id' => $area->id,
                    'version' => 1,
                ],
                [
                    'name' => $item['name'],
                    'city' => $item['city'],
                    'boundary_geojson' => [
                        'type' => 'MultiPolygon',
                        'coordinates' => [[[
                            [$lng - $delta, $lat - $delta],
                            [$lng + $delta, $lat - $delta],
                            [$lng + $delta, $lat + $delta],
                            [$lng - $delta, $lat + $delta],
                            [$lng - $delta, $lat - $delta],
                        ]]],
                    ],
                    'centroid_lat' => $lat,
                    'centroid_lng' => $lng,
                    'context_snapshot' => $item['context'],
                    'data_source_name' => 'OpenStreetMap & Kurasi Zona LokasiQ',
                    'data_as_of_date' => now()->toDateString(),
                    'limitations_note' => 'Zona komersial terkurasi tidak mewakili seluruh pasar kota; statistik makro bersifat tingkat kota.',
                    'curation_rationale' => $item['rationale'],
                    'created_at' => now(),
                ],
            );
        }
    }
}
