<?php

namespace Database\Seeders;

use App\Enums\DataSourceType;
use App\Enums\PropertyCatalogStatus;
use App\Models\DataSource;
use Illuminate\Database\Seeder;

class DataSourceSeeder extends Seeder
{
    public function run(): void
    {
        $sources = [
            [
                'code' => 'openstreetmap',
                'name' => 'OpenStreetMap (OSM)',
                'source_type' => DataSourceType::OpenStreetMap,
                'usage_policy_url' => 'https://www.openstreetmap.org/copyright',
                'attribution_text' => '© OpenStreetMap contributors (ODbL)',
                'usage_notes' => 'Untuk POI, geometri jalan/zona, dan jarak spasial. Tidak menjamin kelengkapan lapangan terkini.',
            ],
            [
                'code' => 'bps_public_stats',
                'name' => 'Statistik Publik BPS',
                'source_type' => DataSourceType::PublicStatistics,
                'usage_policy_url' => 'https://www.bps.go.id',
                'attribution_text' => 'Badan Pusat Statistik (tingkat kota/provinsi)',
                'usage_notes' => 'Hanya untuk konteks makro tingkat wilayah; tidak boleh dipresentasikan sebagai data satu titik ruko.',
            ],
            [
                'code' => 'agent_direct',
                'name' => 'Konfirmasi Agen Properti Langsung',
                'source_type' => DataSourceType::AgentDirect,
                'usage_policy_url' => null,
                'attribution_text' => 'Agen properti terverifikasi',
                'usage_notes' => 'Kontak hanya dibagikan ke pelanggan bila contact_share_allowed bernilai true.',
            ],
            [
                'code' => 'owner_direct',
                'name' => 'Konfirmasi Pemilik Properti Langsung',
                'source_type' => DataSourceType::OwnerDirect,
                'usage_policy_url' => null,
                'attribution_text' => 'Pemilik unit langsung',
                'usage_notes' => 'Simpan waktu dan sumber izin publikasi kontak sebelum dimasukkan ke laporan.',
            ],
        ];

        foreach ($sources as $source) {
            DataSource::query()->updateOrCreate(
                ['code' => $source['code']],
                [
                    'name' => $source['name'],
                    'source_type' => $source['source_type'],
                    'usage_policy_url' => $source['usage_policy_url'],
                    'attribution_text' => $source['attribution_text'],
                    'usage_notes' => $source['usage_notes'],
                    'terms_checked_at' => now(),
                    'status' => PropertyCatalogStatus::Active,
                ],
            );
        }
    }
}
