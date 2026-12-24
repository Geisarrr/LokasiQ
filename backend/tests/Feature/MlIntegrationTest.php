<?php

namespace Tests\Feature;

use App\Enums\AreaStatus;
use App\Enums\CoffeeConcept;
use App\Enums\OrderAreaStatus;
use App\Enums\OrderStatus;
use App\Models\Area;
use App\Models\AreaVersion;
use App\Models\AuditEvent;
use App\Models\Brief;
use App\Models\BriefVersion;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MlIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private const BPS_ATTRIBUTION = 'Layanan ini menggunakan API Badan Pusat Statistik (BPS).';

    public function test_customer_can_explore_map_points_with_ac43_concept_differentiation_and_role_guard(): void
    {
        $customer = User::factory()->customer()->create();
        $partner = User::factory()->partner()->create();

        Http::fake([
            '*/api/v1/explore-point' => function (Request $request) {
                $concept = $request['concept'];
                $isTakeaway = $concept === 'takeaway';

                return Http::response([
                    'ok' => true,
                    'status_skor' => 'indikatif, bukan laporan resmi',
                    'model_version' => 'lokasiq-hybrid-v2.1-t4',
                    'trained_at_utc' => '2026-12-24T09:10:26+00:00',
                    'h3_index' => '888c1078d7fffff',
                    'snap_distance_m' => 0,
                    'city' => 'Jakarta Selatan',
                    'konsep' => $concept,
                    'skor' => $isTakeaway ? 81.7 : 62.3,
                    'tier_kelayakan' => $isTakeaway ? 'Sangat Potensial' : 'Cukup Potensial',
                    'klaster_peringkat' => ['rank' => 1, 'label' => 'Sangat Potensial'],
                    'tipe_kawasan' => 'Pusat Bisnis & Kuliner Jenuh',
                    'saturasi' => 'Red Ocean (Sangat Jenuh)',
                    'ringkasan_data' => [
                        'penduduk_1km' => 42332,
                        'kafe_1km' => 230,
                        'jarak_halte_tj_m' => 124,
                        'enrichment_delta' => $isTakeaway ? 3.21 : 1.99,
                    ],
                    'breakdown' => [],
                    'enrichment_breakdown' => [],
                    'alasan' => [
                        'positif' => ['Akses Koridor Transit Regional kuat (sub-skor 91/100).'],
                        'negatif' => ['Persaingan sangat ketat (230 kafe dalam 1 km).'],
                    ],
                    'peringatan_khusus' => [],
                    'komponen_tidak_diketahui' => ['inarisk_risiko_banjir'],
                    'alternatif_terdekat' => [],
                    'atribusi' => self::BPS_ATTRIBUTION,
                    'disclaimer' => 'Skor bersifat indikatif berbasis data spasial publik dan bukan prediksi omzet/laba atau pengganti laporan terverifikasi mitra.',
                ], 200);
            },
        ]);

        // Unauthenticated and non-customer roles are rejected
        $this->postJson(route('customer.map.explore-point'), [
            'lat' => -6.2442,
            'lng' => 106.7995,
            'concept' => 'takeaway',
        ])->assertUnauthorized();

        $this->actingAs($partner)
            ->postJson(route('customer.map.explore-point'), [
                'lat' => -6.2442,
                'lng' => 106.7995,
                'concept' => 'takeaway',
            ])
            ->assertForbidden();

        // Customer AC-43: takeaway vs dine_in at Blok M
        $this->actingAs($customer)
            ->postJson(route('customer.map.explore-point'), [
                'lat' => -6.2442,
                'lng' => 106.7995,
                'concept' => 'takeaway',
            ])
            ->assertOk()
            ->assertJsonPath('status_skor', 'indikatif, bukan laporan resmi')
            ->assertJsonPath('model_version', 'lokasiq-hybrid-v2.1-t4')
            ->assertJsonPath('skor', 81.7)
            ->assertJsonPath('tier_kelayakan', 'Sangat Potensial')
            ->assertJsonPath('komponen_tidak_diketahui.0', 'inarisk_risiko_banjir')
            ->assertJsonPath('atribusi', self::BPS_ATTRIBUTION);

        $this->actingAs($customer)
            ->postJson(route('customer.map.explore-point'), [
                'lat' => -6.2442,
                'lng' => 106.7995,
                'concept' => 'dine_in',
            ])
            ->assertOk()
            ->assertJsonPath('skor', 62.3)
            ->assertJsonPath('tier_kelayakan', 'Cukup Potensial');
    }

    public function test_customer_explore_point_forwards_ac44_out_of_coverage_rejection(): void
    {
        $customer = User::factory()->customer()->create();

        Http::fake([
            '*/api/v1/explore-point' => Http::response([
                'ok' => false,
                'error_code' => 'OUT_OF_JABODETABEK_COVERAGE',
                'message' => 'Titik yang dipilih berada di luar cakupan Jabodetabek yang didukung LokasiQ.',
                'distance_outside_m' => 58477,
            ], 422),
        ]);

        $this->actingAs($customer)
            ->postJson(route('customer.map.explore-point'), [
                'lat' => -6.9175,
                'lng' => 107.6191,
                'concept' => 'takeaway',
            ])
            ->assertStatus(422)
            ->assertJsonPath('ok', false)
            ->assertJsonPath('error_code', 'OUT_OF_JABODETABEK_COVERAGE')
            ->assertJsonPath('distance_outside_m', 58477);
    }

    public function test_customer_map_grid_and_zones_use_cache_to_reduce_ml_calls(): void
    {
        Cache::flush();
        config()->set('services.ml.cache_ttl_seconds', 300);

        $customer = User::factory()->customer()->create();

        Http::fake([
            '*/api/v1/map-grid*' => Http::response([
                'status_skor' => 'indikatif, bukan laporan resmi',
                'model_version' => 'lokasiq-hybrid-v2.1-t4',
                'konsep' => 'takeaway',
                'h3_resolution' => 8,
                'total_cells' => 1,
                'cells' => [[
                    'h3_index' => '888c1078d7fffff',
                    'lat' => -6.2442,
                    'lng' => 106.7995,
                    'city' => 'Jakarta Selatan',
                    'skor' => 81.7,
                    'tier_kelayakan' => 'Sangat Potensial',
                    'cluster_tier_rank' => 1,
                    'cluster_tier_label' => 'Sangat Potensial',
                ]],
                'atribusi' => self::BPS_ATTRIBUTION,
            ], 200),
            '*/api/v1/zones*' => Http::response([
                'status_skor' => 'indikatif, bukan laporan resmi',
                'model_version' => 'lokasiq-hybrid-v2.1-t4',
                'konsep' => 'dine_in',
                'total' => 1,
                'zones' => [[
                    'rank' => 1,
                    'area_code' => 'jaksel-blok-m',
                    'name' => 'Koridor Blok M',
                    'city' => 'Jakarta Selatan',
                    'lat' => -6.2442,
                    'lng' => 106.7995,
                    'h3_index' => '888c1078d7fffff',
                    'skor' => 62.3,
                    'tier_kelayakan' => 'Cukup Potensial',
                    'klaster_peringkat' => ['rank' => 1, 'label' => 'Sangat Potensial'],
                    'tipe_kawasan' => 'Pusat Bisnis & Kuliner Jenuh',
                    'saturasi' => 'Red Ocean (Sangat Jenuh)',
                    'penduduk_1km' => 42332,
                    'kafe_1km' => 230,
                    'avg_annual_rent_idr' => 165000000,
                    'dominant_segment' => 'pekerja_kantor',
                    'komponen_tidak_diketahui' => ['inarisk_risiko_banjir'],
                ]],
                'atribusi' => self::BPS_ATTRIBUTION,
                'disclaimer' => 'Skor indikatif.',
            ], 200),
        ]);

        // Call map-grid twice with identical params -> only 1 upstream HTTP request
        $this->actingAs($customer)
            ->getJson(route('customer.map.grid', ['concept' => 'takeaway', 'city' => 'Jakarta Selatan']))
            ->assertOk()
            ->assertJsonPath('total_cells', 1);

        $this->actingAs($customer)
            ->getJson(route('customer.map.grid', ['concept' => 'takeaway', 'city' => 'Jakarta Selatan']))
            ->assertOk()
            ->assertJsonPath('cells.0.h3_index', '888c1078d7fffff');

        $this->actingAs($customer)
            ->getJson(route('customer.map.zones', ['concept' => 'dine_in', 'limit' => 5]))
            ->assertOk()
            ->assertJsonPath('zones.0.area_code', 'jaksel-blok-m');

        Http::assertSentCount(2);
    }

    public function test_admin_can_generate_ml_ranked_drafts_that_remain_hidden_from_customer_until_sent(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $package = Package::factory()->create();

        $brief = Brief::factory()->create([
            'customer_id' => $customer->id,
        ]);

        $briefVersion = BriefVersion::factory()->create([
            'brief_id' => $brief->id,
            'version' => 1,
            'concept' => CoffeeConcept::Takeaway,
            'requirements' => [
                'cities' => ['Jakarta Selatan', 'Jakarta Pusat'],
                'annual_rent_budget_idr' => 160_000_000,
                'min_size_sqm' => 25,
                'target_customers' => 'pekerja kantor komuter mrt',
            ],
        ]);

        $order = Order::factory()->create([
            'customer_id' => $customer->id,
            'package_id' => $package->id,
            'brief_id' => $brief->id,
            'current_brief_version_id' => $briefVersion->id,
            'status' => OrderStatus::PreparingAreas,
        ]);

        $areaBlokM = Area::factory()->create([
            'code' => 'jaksel-blok-m',
            'name' => 'Koridor Blok M',
            'city' => 'Jakarta Selatan',
            'status' => AreaStatus::Active,
            'created_by' => $admin->id,
        ]);
        $versionBlokM = AreaVersion::factory()->create([
            'area_id' => $areaBlokM->id,
            'version' => 1,
            'name' => 'Koridor Blok M',
            'city' => 'Jakarta Selatan',
            'centroid_lat' => -6.2442,
            'centroid_lng' => 106.7995,
            'context_snapshot' => [
                'avg_annual_rent_idr' => 155_000_000,
                'dominant_segment' => 'pekerja_kantor',
            ],
            'created_by' => $admin->id,
        ]);

        $areaBenhil = Area::factory()->create([
            'code' => 'jakpus-bendungan-hilir',
            'name' => 'Koridor Bendungan Hilir',
            'city' => 'Jakarta Pusat',
            'status' => AreaStatus::Active,
            'created_by' => $admin->id,
        ]);
        $versionBenhil = AreaVersion::factory()->create([
            'area_id' => $areaBenhil->id,
            'version' => 1,
            'name' => 'Koridor Bendungan Hilir',
            'city' => 'Jakarta Pusat',
            'centroid_lat' => -6.2121,
            'centroid_lng' => 106.8140,
            'context_snapshot' => [
                'avg_annual_rent_idr' => 145_000_000,
                'dominant_segment' => 'pekerja_kantor',
            ],
            'created_by' => $admin->id,
        ]);

        Http::fake([
            '*/api/v1/recommend-areas' => Http::response([
                'source' => 'lokasiq_spatial_hybrid_v2_1',
                'status_skor' => 'indikatif, bukan laporan resmi',
                'model_version' => 'lokasiq-hybrid-v2.1-t4',
                'atribusi' => self::BPS_ATTRIBUTION,
                'disclaimer' => 'Skor bersifat indikatif.',
                'recommendations' => [
                    [
                        'area_id' => $areaBenhil->id,
                        'area_version_id' => $versionBenhil->id,
                        'area_code' => 'jakpus-bendungan-hilir',
                        'name' => 'Koridor Bendungan Hilir',
                        'city' => 'Jakarta Pusat',
                        'rank' => 1,
                        'ml_score' => 85.4,
                        'tier_kelayakan' => 'Sangat Potensial',
                        'klaster_peringkat' => ['rank' => 1, 'label' => 'Sangat Potensial'],
                        'confidence' => 'high',
                        'missing_features' => [],
                        'top_positive_factors' => ['Akses transit kuat'],
                        'top_risk_factors' => ['Persaingan ketat'],
                        'limitations_note' => 'Skor indikatif untuk tinjauan Admin.',
                    ],
                    [
                        'area_id' => $areaBlokM->id,
                        'area_version_id' => $versionBlokM->id,
                        'area_code' => 'jaksel-blok-m',
                        'name' => 'Koridor Blok M',
                        'city' => 'Jakarta Selatan',
                        'rank' => 2,
                        'ml_score' => 81.7,
                        'tier_kelayakan' => 'Sangat Potensial',
                        'klaster_peringkat' => ['rank' => 1, 'label' => 'Sangat Potensial'],
                        'confidence' => 'high',
                        'missing_features' => ['inarisk_risiko_banjir'],
                        'top_positive_factors' => ['Ekosistem komersial padat'],
                        'top_risk_factors' => ['Red Ocean (230 kafe/1 km)'],
                        'limitations_note' => 'Skor indikatif untuk tinjauan Admin.',
                    ],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.orders.areas.ml-drafts', $order), ['top_k' => 5]);

        $response->assertCreated()
            ->assertJsonPath('model_version', 'lokasiq-hybrid-v2.1-t4')
            ->assertJsonPath('atribusi', self::BPS_ATTRIBUTION)
            ->assertJsonCount(2, 'order_areas')
            ->assertJsonPath('order_areas.0.status', OrderAreaStatus::Draft->value)
            ->assertJsonPath('order_areas.0.recommendation_snapshot.ml_recommendation.rank', 1)
            ->assertJsonPath('order_areas.0.recommendation_snapshot.ml_recommendation.ml_score', 85.4)
            ->assertJsonPath('order_areas.0.recommendation_snapshot.ml_recommendation.tier_kelayakan', 'Sangat Potensial');

        // Verify upstream request carried brief + coordinates
        Http::assertSent(function (Request $request): bool {
            return str_ends_with($request->url(), '/api/v1/recommend-areas')
                && $request['brief']['concept'] === 'takeaway'
                && count($request['candidates']) === 2;
        });

        // FR-04: Drafts generated by ML must remain invisible to customer until Admin explicitly sends them
        $this->actingAs($customer)
            ->getJson(route('customer.orders.areas.index', $order))
            ->assertOk()
            ->assertJsonCount(0, 'areas');

        $this->assertTrue(
            AuditEvent::query()
                ->where('order_id', $order->id)
                ->where('event_type', 'order_areas.ml_drafts_generated')
                ->exists()
        );
    }

    public function test_ml_health_and_graceful_503_when_ml_service_is_unreachable(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();

        Http::fake([
            '*/api/v1/health' => Http::response([
                'status' => 'ok',
                'model_version' => 'lokasiq-hybrid-v2.1-t4',
                'prd_version' => '0.7',
                'bps_attribution' => self::BPS_ATTRIBUTION,
            ], 200),
            '*/api/v1/explore-point' => function (): never {
                throw new ConnectionException('Connection refused to 127.0.0.1:8001');
            },
        ]);

        $this->actingAs($admin)
            ->getJson(route('admin.ml.health'))
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('model_version', 'lokasiq-hybrid-v2.1-t4');

        $this->actingAs($customer)
            ->postJson(route('customer.map.explore-point'), [
                'lat' => -6.2442,
                'lng' => 106.7995,
                'concept' => 'takeaway',
            ])
            ->assertStatus(503)
            ->assertJsonPath('ok', false)
            ->assertJsonPath('error_code', 'ML_SERVICE_UNAVAILABLE');
    }
}
