<?php

namespace Tests\Feature;

use App\Enums\AreaStatus;
use App\Enums\CoffeeConcept;
use App\Enums\OrderAreaStatus;
use App\Enums\OrderPropertyStage;
use App\Enums\OrderStatus;
use App\Enums\VerificationStatus;
use App\Enums\WorkEventType;
use App\Models\Area;
use App\Models\AreaVersion;
use App\Models\Brief;
use App\Models\BriefVersion;
use App\Models\DataSource;
use App\Models\Order;
use App\Models\OrderArea;
use App\Models\OrderComponent;
use App\Models\OrderProperty;
use App\Models\Package;
use App\Models\Property;
use App\Models\PropertyListing;
use App\Models\PropertyVerification;
use App\Models\User;
use App\Services\Shared\SpatialService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AreasAndPropertiesModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_versioned_curated_areas_without_mutating_older_versions(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();

        $polygonV1 = [
            'type' => 'MultiPolygon',
            'coordinates' => [[[
                [106.7940, -6.2500],
                [106.8050, -6.2500],
                [106.8050, -6.2380],
                [106.7940, -6.2380],
                [106.7940, -6.2500],
            ]]],
        ];

        $this->actingAs($customer)
            ->postJson(route('admin.areas.store'), [
                'code' => 'jaksel-senopati',
                'name' => 'Koridor Senopati',
                'city' => 'Jakarta Selatan',
                'boundary_geojson' => $polygonV1,
                'centroid_lat' => -6.2320,
                'centroid_lng' => 106.8110,
                'data_source_name' => 'OSM',
            ])
            ->assertForbidden();

        $createResponse = $this->actingAs($admin)
            ->postJson(route('admin.areas.store'), [
                'code' => 'jaksel-blok-m',
                'name' => 'Koridor Blok M v1',
                'city' => 'Jakarta Selatan',
                'boundary_geojson' => $polygonV1,
                'centroid_lat' => -6.2440,
                'centroid_lng' => 106.7995,
                'context_snapshot' => ['city_statistics_level' => 'city'],
                'data_source_name' => 'OpenStreetMap & Kurasi LokasiQ',
                'limitations_note' => 'Statistik makro tingkat kota.',
                'curation_rationale' => 'Akses MRT dan perkantoran.',
            ]);

        $createResponse->assertCreated()
            ->assertJsonPath('area_version.version', 1)
            ->assertJsonPath('area.code', 'jaksel-blok-m');

        $area = Area::query()->where('code', 'jaksel-blok-m')->firstOrFail();
        $version1 = AreaVersion::query()->where('area_id', $area->id)->where('version', 1)->firstOrFail();

        $polygonV2 = [
            'type' => 'MultiPolygon',
            'coordinates' => [[[
                [106.7900, -6.2520],
                [106.8100, -6.2520],
                [106.8100, -6.2350],
                [106.7900, -6.2350],
                [106.7900, -6.2520],
            ]]],
        ];

        $this->actingAs($admin)
            ->postJson(route('admin.areas.versions.store', $area), [
                'name' => 'Koridor Blok M - Melawai Expanded',
                'boundary_geojson' => $polygonV2,
                'centroid_lat' => -6.2435,
                'centroid_lng' => 106.8000,
                'data_source_name' => 'OpenStreetMap 2026 Q4',
                'curation_rationale' => 'Perluasan batas timur ke arah Melawai.',
            ])
            ->assertCreated()
            ->assertJsonPath('area_version.version', 2);

        $version1->refresh();
        $this->assertSame('Koridor Blok M v1', $version1->name);
        $this->assertSame($polygonV1, $version1->boundary_geojson);
        $this->assertSame(2, $area->versions()->count());

        $this->actingAs($admin)
            ->patchJson(route('admin.areas.archive', $area))
            ->assertOk()
            ->assertJsonPath('area.status', AreaStatus::Archived->value);
    }

    public function test_draft_area_candidates_are_hidden_and_customer_can_select_up_to_three_cross_city_areas(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $otherCustomer = User::factory()->customer()->create();

        $order = $this->createPaidOrder($customer, [
            'cities' => ['Jakarta Selatan', 'Kota Depok'],
            'annual_rent_budget_idr' => 150_000_000,
            'min_size_sqm' => 30,
            'mandatory_criteria' => ['Akses listrik minimal 3500 VA'],
        ], CoffeeConcept::Takeaway);

        $otherOrder = $this->createPaidOrder($otherCustomer, [
            'cities' => ['Jakarta Selatan'],
            'annual_rent_budget_idr' => 150_000_000,
            'min_size_sqm' => 30,
            'mandatory_criteria' => ['Akses listrik minimal 3500 VA'],
        ], CoffeeConcept::Takeaway);

        $jaksel1 = $this->createAreaWithVersion('jaksel-1', 'Koridor Blok M', 'Jakarta Selatan');
        $jaksel2 = $this->createAreaWithVersion('jaksel-2', 'Koridor Tebet', 'Jakarta Selatan');
        $depok1 = $this->createAreaWithVersion('depok-1', 'Koridor Margonda', 'Kota Depok');
        $depok2 = $this->createAreaWithVersion('depok-2', 'Koridor Cinere', 'Kota Depok');

        // Admin generates internal draft candidates (invisible to customer per FR-04).
        $draftResponse = $this->actingAs($admin)
            ->postJson(route('admin.orders.areas.drafts', $order), [
                'area_ids' => [$jaksel1->id, $jaksel2->id, $depok1->id, $depok2->id],
            ])
            ->assertCreated();

        $draftIds = collect($draftResponse->json('order_areas'))->pluck('id')->all();
        $this->assertCount(4, $draftIds);

        // Customer cannot see any internal drafts yet.
        $this->actingAs($customer)
            ->getJson(route('customer.orders.areas.index', $order))
            ->assertOk()
            ->assertJsonCount(0, 'areas');

        // Other customer gets 403.
        $this->actingAs($otherCustomer)
            ->getJson(route('customer.orders.areas.index', $order))
            ->assertForbidden();

        // Admin sends all 4 reviewed recommendations to customer.
        $this->actingAs($admin)
            ->postJson(route('admin.orders.areas.send', $order), [
                'order_area_ids' => $draftIds,
            ])
            ->assertOk()
            ->assertJsonPath('order_status', OrderStatus::AwaitingAreaChoice->value);

        $this->actingAs($customer)
            ->getJson(route('customer.orders.areas.index', $order))
            ->assertOk()
            ->assertJsonCount(4, 'areas');

        // Selecting > 3 areas is rejected (FR-05).
        $this->actingAs($customer)
            ->postJson(route('customer.orders.areas.select', $order), [
                'order_area_ids' => $draftIds,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('order_area_ids');

        // Cross-order area tampering is rejected (AC-39).
        $otherOrderArea = OrderArea::factory()->sent()->create([
            'order_id' => $otherOrder->id,
            'area_version_id' => $jaksel1->latestVersion->id,
        ]);

        $this->actingAs($customer)
            ->postJson(route('customer.orders.areas.select', $order), [
                'order_area_ids' => [$draftIds[0], $otherOrderArea->id],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('order_area_ids');

        // Customer selects 2 areas across two different Jabodetabek cities (AC-01).
        $this->actingAs($customer)
            ->postJson(route('customer.orders.areas.select', $order), [
                'order_area_ids' => [$draftIds[0], $draftIds[2]],
            ])
            ->assertOk()
            ->assertJsonCount(2, 'selected_areas');

        $this->assertSame(2, $order->selectedOrderAreas()->count());
        $this->assertSame(2, $order->orderAreas()->where('status', OrderAreaStatus::Rejected->value)->count());
        $this->assertSame(2, $order->fresh()->analysis_input_revision);
    }

    public function test_physical_unit_deduplication_and_distinct_units_in_same_building(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $otherCustomer = User::factory()->customer()->create();

        $order = $this->createPaidOrder($customer, [
            'cities' => ['Jakarta Selatan'],
            'annual_rent_budget_idr' => 160_000_000,
            'min_size_sqm' => 40,
            'mandatory_criteria' => ['Listrik 4400 VA'],
        ], CoffeeConcept::DineIn);
        $order->update(['status' => OrderStatus::AwaitingAreaChoice]);

        $otherOrder = $this->createPaidOrder($otherCustomer, [
            'cities' => ['Jakarta Selatan'],
            'annual_rent_budget_idr' => 160_000_000,
            'min_size_sqm' => 40,
            'mandatory_criteria' => ['Listrik 4400 VA'],
        ], CoffeeConcept::DineIn);

        $area = $this->createAreaWithVersion('jaksel-melawai', 'Koridor Melawai', 'Jakarta Selatan');
        $selectedArea = OrderArea::factory()->selected()->create([
            'order_id' => $order->id,
            'area_version_id' => $area->latestVersion->id,
        ]);
        $otherOrderArea = OrderArea::factory()->selected()->create([
            'order_id' => $otherOrder->id,
            'area_version_id' => $area->latestVersion->id,
        ]);

        // Admin explicitly starts property search -> creates WorkEvent::Started (FR-18 / AC-28).
        $this->actingAs($admin)
            ->postJson(route('admin.orders.search.start', $order), [
                'notes' => 'Mulai survei listing koridor Melawai.',
            ])
            ->assertOk()
            ->assertJsonPath('order_status', OrderStatus::SearchingProperties->value)
            ->assertJsonPath('work_event.event_type', WorkEventType::Started->value);

        $this->assertTrue($order->fresh()->hasPropertySearchStarted());

        // Create two distinct units in the same building (AC-36).
        $unitA1Response = $this->actingAs($admin)
            ->postJson(route('admin.properties.store'), [
                'canonical_code' => 'RUKO-MELAWAI-A1',
                'name' => 'Gedung Melawai Plaza',
                'address' => 'Jl. Melawai Raya No. 10',
                'city' => 'Jakarta Selatan',
                'unit_reference' => 'Lantai 1 Unit A1',
                'latitude' => -6.2445,
                'longitude' => 106.7998,
                'coordinate_precision' => 'exact',
            ])
            ->assertCreated();

        $unitA2Response = $this->actingAs($admin)
            ->postJson(route('admin.properties.store'), [
                'canonical_code' => 'RUKO-MELAWAI-A2',
                'name' => 'Gedung Melawai Plaza',
                'address' => 'Jl. Melawai Raya No. 10',
                'city' => 'Jakarta Selatan',
                'unit_reference' => 'Lantai 1 Unit A2',
                'latitude' => -6.2445,
                'longitude' => 106.7998,
                'coordinate_precision' => 'exact',
            ])
            ->assertCreated();

        $unitA1 = Property::query()->findOrFail($unitA1Response->json('property.id'));
        $unitA2 = Property::query()->findOrFail($unitA2Response->json('property.id'));

        // Attach 3 different agent listings onto ONE physical unit A1 (AC-36).
        $source1 = DataSource::factory()->create(['code' => 'portal_a']);
        $source2 = DataSource::factory()->create(['code' => 'portal_b']);
        $source3 = DataSource::factory()->create(['code' => 'agent_c']);

        foreach ([$source1, $source2, $source3] as $idx => $source) {
            $this->actingAs($admin)
                ->postJson(route('admin.properties.listings.store', $unitA1), [
                    'data_source_id' => $source->id,
                    'external_reference' => 'AD-'.($idx + 1),
                    'source_url' => "https://listings.example.test/ad-{$idx}",
                    'stated_price_idr' => 130_000_000,
                    'rent_period' => 'yearly',
                ])
                ->assertCreated();
        }

        $this->assertSame(3, $unitA1->listings()->count());

        // Cross-order area link is rejected (AC-39).
        $this->actingAs($admin)
            ->postJson(route('admin.orders.properties.attach', $order), [
                'property_id' => $unitA1->id,
                'order_area_id' => $otherOrderArea->id,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('order_area_id');

        // Attach Unit A1 once -> succeeds; attaching Unit A1 a second time fails deduplication (AC-36).
        $this->actingAs($admin)
            ->postJson(route('admin.orders.properties.attach', $order), [
                'property_id' => $unitA1->id,
                'order_area_id' => $selectedArea->id,
            ])
            ->assertCreated();

        $this->actingAs($admin)
            ->postJson(route('admin.orders.properties.attach', $order), [
                'property_id' => $unitA1->id,
                'order_area_id' => $selectedArea->id,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('property_id');

        // Distinct Unit A2 in the same building CAN be attached as a second candidate (AC-36).
        $this->actingAs($admin)
            ->postJson(route('admin.orders.properties.attach', $order), [
                'property_id' => $unitA2->id,
                'order_area_id' => $selectedArea->id,
            ])
            ->assertCreated();

        $this->assertSame(2, $order->orderProperties()->count());
    }

    public function test_per_order_verification_isolation_and_unconfirmed_not_eligible(): void
    {
        $admin = User::factory()->admin()->create();
        $customerA = User::factory()->customer()->create();
        $customerB = User::factory()->customer()->create();

        $requirements = [
            'cities' => ['Jakarta Selatan'],
            'annual_rent_budget_idr' => 150_000_000,
            'min_size_sqm' => 50,
            'mandatory_criteria' => ['Listrik 4400 VA'],
        ];

        $orderA = $this->createPaidOrder($customerA, $requirements, CoffeeConcept::DineIn);
        $orderB = $this->createPaidOrder($customerB, $requirements, CoffeeConcept::DineIn);
        $orderA->update(['status' => OrderStatus::SearchingProperties]);
        $orderB->update(['status' => OrderStatus::SearchingProperties]);

        $area = $this->createAreaWithVersion('jaksel-tebet', 'Koridor Tebet', 'Jakarta Selatan');
        $areaA = OrderArea::factory()->selected()->create(['order_id' => $orderA->id, 'area_version_id' => $area->latestVersion->id]);
        $areaB = OrderArea::factory()->selected()->create(['order_id' => $orderB->id, 'area_version_id' => $area->latestVersion->id]);

        $sharedProperty = Property::factory()->create();
        $unrelatedProperty = Property::factory()->create();
        $sharedListing = PropertyListing::factory()->create(['property_id' => $sharedProperty->id]);
        $unrelatedListing = PropertyListing::factory()->create(['property_id' => $unrelatedProperty->id]);

        $candidateA = OrderProperty::factory()->create([
            'order_id' => $orderA->id,
            'property_id' => $sharedProperty->id,
            'order_area_id' => $areaA->id,
        ]);
        $candidateB = OrderProperty::factory()->create([
            'order_id' => $orderB->id,
            'property_id' => $sharedProperty->id,
            'order_area_id' => $areaB->id,
        ]);

        // Linking a listing from another property is rejected (AC-39).
        $this->actingAs($admin)
            ->postJson(route('admin.orders.properties.verifications.store', [$orderA, $candidateA]), [
                'property_listing_id' => $unrelatedListing->id,
                'status' => VerificationStatus::ConfirmedAvailable->value,
                'quoted_rent_idr' => 120_000_000,
                'area_sqm' => 60,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('property_listing_id');

        // Confirm sharedProperty for Order A.
        $this->actingAs($admin)
            ->postJson(route('admin.orders.properties.verifications.store', [$orderA, $candidateA]), [
                'property_listing_id' => $sharedListing->id,
                'status' => VerificationStatus::ConfirmedAvailable->value,
                'quoted_rent_idr' => 120_000_000,
                'rent_period' => 'yearly',
                'area_sqm' => 60,
                'mandatory_checks' => [
                    'Listrik 4400 VA' => ['passed' => true, 'evidence' => 'Foto meteran PLN 4400 VA dari agen'],
                ],
                'verification_method' => 'whatsapp_confirmation',
                'respondent_name' => 'Budi (Agen)',
            ])
            ->assertCreated()
            ->assertJsonPath('eligible_for_fulfillment', true);

        // Order A is eligible, but Order B has NO verification yet and is NOT automatically passed (AC-37).
        $this->assertTrue($candidateA->fresh()->isEligibleForFulfillment());
        $this->assertFalse($candidateB->fresh()->isEligibleForFulfillment());

        // Recording 'unconfirmed' on Order B still does NOT make it eligible for minimum 2 (FR-07 / AC-04).
        $this->actingAs($admin)
            ->postJson(route('admin.orders.properties.verifications.store', [$orderB, $candidateB]), [
                'property_listing_id' => $sharedListing->id,
                'status' => VerificationStatus::Unconfirmed->value,
                'quoted_rent_idr' => 120_000_000,
                'rent_period' => 'yearly',
                'area_sqm' => 60,
                'mandatory_checks' => [
                    'Listrik 4400 VA' => ['passed' => true, 'evidence' => 'Tercantum di iklan'],
                ],
                'verification_method' => 'listing_active_check',
            ])
            ->assertCreated()
            ->assertJsonPath('eligible_for_fulfillment', false);

        $this->assertFalse($candidateB->fresh()->isEligibleForFulfillment());
        $this->assertSame(OrderPropertyStage::Verifying, $candidateB->fresh()->stage);
    }

    public function test_mandatory_criteria_gate_and_contact_share_snapshot_rules(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();

        $order = $this->createPaidOrder($customer, [
            'cities' => ['Jakarta Selatan'],
            'annual_rent_budget_idr' => 120_000_000,
            'min_size_sqm' => 55,
            'mandatory_criteria' => ['Listrik 4400 VA', 'Air PDAM'],
        ], CoffeeConcept::DineIn);
        $order->update(['status' => OrderStatus::SearchingProperties]);

        $area = $this->createAreaWithVersion('jaksel-kemang', 'Koridor Kemang', 'Jakarta Selatan');
        $selectedArea = OrderArea::factory()->selected()->create(['order_id' => $order->id, 'area_version_id' => $area->latestVersion->id]);

        $property = Property::factory()->create();
        $privateListing = PropertyListing::factory()->create([
            'property_id' => $property->id,
            'contact_name' => 'Agen Rahasia',
            'contact_value' => '081299998888',
            'contact_share_allowed' => false,
            'source_url' => 'https://listings.example.test/ruko-1',
        ]);
        $shareableListing = PropertyListing::factory()->shareableContact()->create([
            'property_id' => $property->id,
            'contact_name' => 'Pemilik Resmi',
            'contact_channel' => 'whatsapp',
            'contact_value' => '081377776666',
        ]);

        $candidate = OrderProperty::factory()->create([
            'order_id' => $order->id,
            'property_id' => $property->id,
            'order_area_id' => $selectedArea->id,
        ]);

        // Case 1: Monthly rent 12 jt -> 144 jt/yr exceeds 120 jt budget + unknown 'Air PDAM' => fails mandatory gate (FR-08 / AC-02).
        // Also privateListing has contact_share_allowed = false -> internal phone is hidden from snapshot (FR-31).
        $failResponse = $this->actingAs($admin)
            ->postJson(route('admin.orders.properties.verifications.store', [$order, $candidate]), [
                'property_listing_id' => $privateListing->id,
                'status' => VerificationStatus::ConfirmedAvailable->value,
                'quoted_rent_idr' => 12_000_000,
                'rent_period' => 'monthly',
                'area_sqm' => 60,
                'mandatory_checks' => [
                    'Listrik 4400 VA' => ['passed' => true, 'evidence' => 'Dikonfirmasi agen'],
                    // Air PDAM intentionally omitted -> unknown MUST fail!
                ],
            ])
            ->assertCreated()
            ->assertJsonPath('verification.annual_rent_idr', 144_000_000)
            ->assertJsonPath('verification.conversion_rule', 'monthly_x_12')
            ->assertJsonPath('verification.mandatory_passed', false)
            ->assertJsonPath('eligible_for_fulfillment', false);

        $failSnapshot = $failResponse->json('verification.property_snapshot');
        $this->assertFalse($failSnapshot['contact']['contact_share_allowed']);
        $this->assertArrayNotHasKey('contact_value', $failSnapshot['contact']);
        $this->assertSame('unknown', $failResponse->json('verification.mandatory_checks.criteria')['Air PDAM']['status']);

        // Case 2: All mandatory criteria verified with evidence & within budget/area + shareable contact frozen (AC-38).
        $passResponse = $this->actingAs($admin)
            ->postJson(route('admin.orders.properties.verifications.store', [$order, $candidate]), [
                'property_listing_id' => $shareableListing->id,
                'status' => VerificationStatus::ConfirmedAvailable->value,
                'quoted_rent_idr' => 110_000_000,
                'rent_period' => 'yearly',
                'area_sqm' => 62,
                'mandatory_checks' => [
                    'Listrik 4400 VA' => ['passed' => true, 'evidence' => 'Konfirmasi PLN 4400 VA'],
                    'Air PDAM' => ['passed' => true, 'evidence' => 'Tagihan PDAM aktif'],
                ],
            ])
            ->assertCreated()
            ->assertJsonPath('verification.mandatory_passed', true)
            ->assertJsonPath('eligible_for_fulfillment', true);

        $verificationId = $passResponse->json('verification.id');

        // Mutating catalog property/listing afterwards does NOT alter saved verification snapshot (AC-38).
        $property->update(['address' => 'Alamat Baru Setelah Diubah']);
        $shareableListing->update(['contact_value' => '089900001111']);

        $saved = PropertyVerification::query()->findOrFail($verificationId);
        $this->assertSame('081377776666', $saved->property_snapshot['contact']['contact_value']);
        $this->assertNotSame('Alamat Baru Setelah Diubah', $saved->property_snapshot['address']);
    }

    public function test_spatial_service_evaluates_500m_1km_radii_polygon_boundary_and_empty_poi_warning(): void
    {
        $spatial = app(SpatialService::class);

        $originLat = -6.2442;
        $originLng = 106.7995;

        $pois = [
            ['id' => 1, 'name' => 'Stasiun MRT Blok M', 'category' => 'transit', 'latitude' => -6.2444, 'longitude' => 106.7981], // ~155m
            ['id' => 2, 'name' => 'Kantor Kejaksaan', 'category' => 'office', 'latitude' => -6.2400, 'longitude' => 106.7995], // ~467m
            ['id' => 3, 'name' => 'Kampus Dekat 800m', 'category' => 'education', 'latitude' => -6.2370, 'longitude' => 106.7995], // ~800m
            ['id' => 4, 'name' => 'Objek Jauh 2km', 'category' => 'office', 'latitude' => -6.2260, 'longitude' => 106.7995], // ~2024m
        ];

        $evaluation = $spatial->evaluateStandardRadii($originLat, $originLng, $pois, 500);

        $this->assertSame(500, $evaluation['primary_radius_meters']);
        $this->assertSame(2, $evaluation['radii'][500]['total_mapped_objects']);
        $this->assertTrue($evaluation['radii'][500]['data_sufficient']);
        $this->assertNull($evaluation['radii'][500]['warning']);
        $this->assertSame(3, $evaluation['radii'][1000]['total_mapped_objects']);

        // Empty POI dataset MUST warn explicitly and never fabricate numbers (AC-05).
        $emptyEvaluation = $spatial->evaluateRadius($originLat, $originLng, [], 500);
        $this->assertSame(0, $emptyEvaluation['total_mapped_objects']);
        $this->assertFalse($emptyEvaluation['data_sufficient']);
        $this->assertNotNull($emptyEvaluation['warning']);

        // Boundary check on GeoJSON MultiPolygon.
        $boundary = [
            'type' => 'MultiPolygon',
            'coordinates' => [[[
                [106.7940, -6.2500],
                [106.8050, -6.2500],
                [106.8050, -6.2380],
                [106.7940, -6.2380],
                [106.7940, -6.2500],
            ]]],
        ];

        $this->assertTrue($spatial->isPointInBoundary(-6.2442, 106.7995, $boundary));
        $this->assertFalse($spatial->isPointInBoundary(-6.2100, 106.8500, $boundary));
    }

    /**
     * @param  array<string, mixed>  $requirements
     */
    private function createPaidOrder(User $customer, array $requirements, CoffeeConcept $concept): Order
    {
        $brief = Brief::factory()->create(['customer_id' => $customer->id]);
        $briefVersion = BriefVersion::factory()->create([
            'brief_id' => $brief->id,
            'concept' => $concept,
            'requirements' => $requirements,
        ]);
        $package = Package::factory()->active()->create();

        $order = Order::factory()->create([
            'customer_id' => $customer->id,
            'brief_id' => $brief->id,
            'initial_brief_version_id' => $briefVersion->id,
            'current_brief_version_id' => $briefVersion->id,
            'package_id' => $package->id,
            'total_price_idr' => 1_500_000,
            'status' => OrderStatus::PreparingAreas,
            'paid_at' => now()->subHour(),
            'sla_started_at' => now()->subHour(),
            'area_choice_due_at' => now()->addHours(6),
            'original_report_due_at' => now()->addDays(3),
            'current_report_due_at' => now()->addDays(3),
        ]);

        OrderComponent::factory()->create([
            'order_id' => $order->id,
            'code' => 'property_search',
            'name' => 'Pencarian & Verifikasi Properti',
            'price_idr' => 600_000,
            'sort_order' => 1,
        ]);

        return $order;
    }

    private function createAreaWithVersion(string $code, string $name, string $city): Area
    {
        $area = Area::factory()->create([
            'code' => $code,
            'name' => $name,
            'city' => $city,
            'status' => AreaStatus::Active,
        ]);

        AreaVersion::factory()->create([
            'area_id' => $area->id,
            'version' => 1,
            'name' => $name,
            'city' => $city,
        ]);

        return $area->load('latestVersion');
    }
}
