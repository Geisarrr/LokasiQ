<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\PilotDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PilotEndToEndReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_pilot_seeder_populates_real_database_workspaces_with_strict_customer_isolation(): void
    {
        $this->seed(PilotDemoSeeder::class);

        $customer = User::query()->where('email', 'pelanggan@lokasiq.test')->firstOrFail();
        $otherCustomer = User::factory()->customer()->create();
        $admin = User::query()->where('email', 'admin@lokasiq.test')->firstOrFail();
        $partner = User::query()->where('email', 'mitra@lokasiq.test')->firstOrFail();

        $orderPublished = Order::query()->where('public_number', 'LQ-PILOT-002')->firstOrFail();
        $orderAwaiting = Order::query()->where('public_number', 'LQ-PILOT-001')->firstOrFail();

        // Customer sees real DB orders & published immutable report snapshot on UI pages
        $this->actingAs($customer)
            ->get(route('customer.orders'))
            ->assertOk()
            ->assertSee('Kopi Pagi Blok M &amp; Bintaro', false)
            ->assertSee('Ruang Seduh Dine-In');

        $this->actingAs($customer)
            ->get(route('customer.report', ['order' => $orderPublished->id, 'version' => 1]))
            ->assertOk()
            ->assertSee('Ruko Tebet Timur T-01')
            ->assertSee('82,5');

        // Customer map exploration page exposes live ML exploration panel (FR-32)
        $this->actingAs($customer)
            ->get(route('customer.map', ['order' => $orderAwaiting->id]))
            ->assertOk()
            ->assertSee('data-ml-explorer', false)
            ->assertSee('indikatif, bukan laporan resmi');

        // Another customer MUST receive 403 when trying to open someone else's real DB order
        $this->actingAs($otherCustomer)
            ->get(route('customer.order', ['order' => $orderPublished->id]))
            ->assertForbidden();

        // Customer, Admin, and Partner home dashboards all render cleanly with real seeded DB data
        $this->actingAs($customer)
            ->get(route('customer.home'))
            ->assertOk()
            ->assertSee('5.815')
            ->assertSee('Kopi Pagi Blok M &amp; Bintaro', false);

        $this->actingAs($admin)
            ->get(route('admin.home'))
            ->assertOk()
            ->assertSee('Live Database')
            ->assertSee('Ruang Seduh Dine-In');

        $this->actingAs($partner)
            ->get(route('partner.home'))
            ->assertOk()
            ->assertSee('Ruang Seduh Dine-In');

        // Admin & Partner workspaces load real DB orders cleanly
        $this->actingAs($admin)
            ->get(route('admin.orders'))
            ->assertOk()
            ->assertSee('Ruang Seduh Dine-In');

        $this->actingAs($partner)
            ->get(route('partner.assignments'))
            ->assertOk()
            ->assertSee('Ruang Seduh Dine-In');

        // Published report JSON & printable HTML export share the exact immutable snapshot hash (AC-38)
        $jsonResp = $this->actingAs($customer)
            ->getJson(route('customer.reports.data', ['order' => $orderPublished->id, 'version' => 1]))
            ->assertOk();

        $snapshotHash = (string) $jsonResp->json('report.snapshot_hash');
        $this->assertNotEmpty($snapshotHash);

        $this->actingAs($customer)
            ->get(route('customer.reports.export', ['order' => $orderPublished->id, 'version' => 1]))
            ->assertOk()
            ->assertSee($snapshotHash)
            ->assertSee('Ruko Tebet Timur T-01');
    }

    public function test_pilot_customer_can_run_ml_exploration_and_admin_can_generate_ml_draft_end_to_end(): void
    {
        $this->seed(PilotDemoSeeder::class);

        $customer = User::query()->where('email', 'pelanggan@lokasiq.test')->firstOrFail();
        $admin = User::query()->where('email', 'admin@lokasiq.test')->firstOrFail();
        $order = Order::query()->where('public_number', 'LQ-PILOT-001')->firstOrFail();
        $order->update(['status' => OrderStatus::PreparingAreas]);

        Http::fake([
            '*/api/v1/explore-point' => Http::response([
                'ok' => true,
                'status_skor' => 'indikatif, bukan laporan resmi',
                'model_version' => 'lokasiq-hybrid-v2.1-t4',
                'trained_at_utc' => '2026-12-24T09:10:26+00:00',
                'h3_index' => '888c1078d7fffff',
                'snap_distance_m' => 0,
                'city' => 'Jakarta Selatan',
                'konsep' => 'takeaway',
                'skor' => 81.7,
                'tier_kelayakan' => 'Sangat Potensial',
                'klaster_peringkat' => ['rank' => 1, 'label' => 'Sangat Potensial'],
                'tipe_kawasan' => 'Pusat Bisnis & Kuliner Jenuh',
                'saturasi' => 'Red Ocean (Sangat Jenuh)',
                'ringkasan_data' => [
                    'penduduk_1km' => 42332,
                    'kafe_1km' => 230,
                    'jarak_halte_tj_m' => 124,
                    'enrichment_delta' => 3.21,
                ],
                'breakdown' => [],
                'enrichment_breakdown' => [],
                'alasan' => ['positif' => ['Akses transit kuat'], 'negatif' => ['Red Ocean']],
                'peringatan_khusus' => [],
                'komponen_tidak_diketahui' => ['inarisk_risiko_banjir'],
                'alternatif_terdekat' => [],
                'atribusi' => 'Layanan ini menggunakan API Badan Pusat Statistik (BPS).',
                'disclaimer' => 'Skor bersifat indikatif berbasis data spasial publik dan bukan prediksi omzet/laba atau pengganti laporan terverifikasi mitra.',
            ], 200),
            '*/api/v1/recommend-areas' => Http::response([
                'source' => 'lokasiq_spatial_hybrid_v2_1',
                'status_skor' => 'indikatif, bukan laporan resmi',
                'model_version' => 'lokasiq-hybrid-v2.1-t4',
                'atribusi' => 'Layanan ini menggunakan API Badan Pusat Statistik (BPS).',
                'disclaimer' => 'Skor bersifat indikatif.',
                'recommendations' => [
                    [
                        'area_code' => 'jaksel-blok-m',
                        'name' => 'Koridor Blok M',
                        'city' => 'Jakarta Selatan',
                        'rank' => 1,
                        'ml_score' => 81.7,
                        'tier_kelayakan' => 'Sangat Potensial',
                        'klaster_peringkat' => ['rank' => 1, 'label' => 'Sangat Potensial'],
                        'confidence' => 'high',
                        'missing_features' => ['inarisk_risiko_banjir'],
                        'top_positive_factors' => ['Akses transit kuat'],
                        'top_risk_factors' => ['Red Ocean'],
                        'limitations_note' => 'Skor indikatif untuk tinjauan Admin.',
                    ],
                ],
            ], 200),
        ]);

        // Customer explores Blok M directly
        $this->actingAs($customer)
            ->postJson(route('customer.map.explore-point'), [
                'lat' => -6.2442,
                'lng' => 106.7995,
                'concept' => 'takeaway',
            ])
            ->assertOk()
            ->assertJsonPath('tier_kelayakan', 'Sangat Potensial')
            ->assertJsonPath('status_skor', 'indikatif, bukan laporan resmi');

        // Admin generates ML-ranked internal drafts for LQ-PILOT-001
        $this->actingAs($admin)
            ->postJson(route('admin.orders.areas.ml-drafts', $order), ['top_k' => 3])
            ->assertCreated()
            ->assertJsonPath('model_version', 'lokasiq-hybrid-v2.1-t4');
    }
}
