<?php

namespace Tests\Feature;

use App\Enums\AnalysisStatus;
use App\Enums\AreaStatus;
use App\Enums\CoffeeConcept;
use App\Enums\OrderStatus;
use App\Enums\PartnerAssignmentStatus;
use App\Enums\PartnerOfferStatus;
use App\Enums\ReportType;
use App\Enums\VerificationStatus;
use App\Models\Area;
use App\Models\AreaVersion;
use App\Models\AuditEvent;
use App\Models\Brief;
use App\Models\BriefVersion;
use App\Models\Order;
use App\Models\OrderArea;
use App\Models\OrderProperty;
use App\Models\Package;
use App\Models\PartnerAssignment;
use App\Models\PartnerOffer;
use App\Models\PartnerProfile;
use App\Models\Property;
use App\Models\PropertyListing;
use App\Models\PropertyVerification;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalysisAndReportsModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_partner_offer_decline_auto_reoffers_escalates_and_rejects_expired_acceptance(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $partner1 = $this->createEligiblePartner('Mitra Satu');
        $partner2 = $this->createEligiblePartner('Mitra Dua');

        $order = $this->createSearchingOrder($customer);
        $originalDue = $order->current_report_due_at->toIso8601String();

        // Admin offers to partner 1.
        $offer1Response = $this->actingAs($admin)
            ->postJson(route('admin.orders.partner-offers.store', $order), [
                'partner_id' => $partner1->id,
                'ttl_hours' => 4,
            ])
            ->assertCreated();

        $offer1 = PartnerOffer::query()->findOrFail($offer1Response->json('offer.id'));

        // Partner 1 declines -> auto-reoffers sequentially to Partner 2 without changing SLA (AC-22).
        $decline1 = $this->actingAs($partner1)
            ->postJson(route('partner.offers.decline', $offer1), [
                'reason' => 'Jadwal minggu ini penuh.',
            ])
            ->assertOk()
            ->assertJsonPath('reoffered_to_partner_id', $partner2->id)
            ->assertJsonPath('escalated_to_admin', false);

        $this->assertSame($originalDue, $order->fresh()->current_report_due_at->toIso8601String());

        $offer2 = PartnerOffer::query()->where('order_id', $order->id)->where('partner_id', $partner2->id)->firstOrFail();

        // Expired offer cannot be accepted (AC-23).
        $offer2->update(['expires_at' => now()->subMinute()]);
        $this->actingAs($partner2)
            ->postJson(route('partner.offers.accept', $offer2))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('offer');
        $this->assertSame(PartnerOfferStatus::Expired, $offer2->fresh()->status);

        // Fresh offer to partner 2 declined when no other partners remain -> escalates to admin (AC-22).
        $freshOffer2Id = $this->actingAs($admin)
            ->postJson(route('admin.orders.partner-offers.store', $order), [
                'partner_id' => $partner2->id,
                'ttl_hours' => 2,
            ])
            ->assertCreated()
            ->json('offer.id');

        $this->actingAs($partner2)
            ->postJson(route('partner.offers.decline', $freshOffer2Id), [
                'reason' => 'Sedang cuti.',
            ])
            ->assertOk()
            ->assertJsonPath('escalated_to_admin', true);

        $this->assertTrue(
            AuditEvent::query()
                ->where('order_id', $order->id)
                ->where('event_type', 'partner_offer.escalated_to_admin')
                ->exists()
        );
    }

    public function test_invalid_weights_unknown_indicator_and_single_eligible_property_block_publication(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $partner = $this->createEligiblePartner('Mitra Analis');

        $order = $this->createSearchingOrder($customer);
        $this->assignPartner($admin, $partner, $order);

        [$candidate1] = $this->attachVerifiedCandidates($admin, $order, 1);

        // Total weight 110% rejected (AC-06).
        $this->actingAs($partner)
            ->postJson(route('partner.analyses.criteria.store', $order), [
                'criteria' => [
                    ['code' => 'traffic', 'label' => 'Trafik', 'weight_percent' => 60, 'rationale' => 'Penting'],
                    ['code' => 'rent', 'label' => 'Sewa', 'weight_percent' => 50, 'rationale' => 'Efisiensi'],
                ],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('criteria');

        // Negative weight rejected (AC-06).
        $this->actingAs($partner)
            ->postJson(route('partner.analyses.criteria.store', $order), [
                'criteria' => [
                    ['code' => 'traffic', 'label' => 'Trafik', 'weight_percent' => 110, 'rationale' => 'A'],
                    ['code' => 'rent', 'label' => 'Sewa', 'weight_percent' => -10, 'rationale' => 'B'],
                ],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('criteria');

        // Valid 100% weights saved.
        $analysisId = $this->actingAs($partner)
            ->postJson(route('partner.analyses.criteria.store', $order), [
                'primary_radius_meters' => 500,
                'criteria' => [
                    ['code' => 'traffic', 'label' => 'Trafik Kantor', 'weight_percent' => 60, 'rationale' => 'Utama takeaway'],
                    ['code' => 'rent', 'label' => 'Efisiensi Sewa', 'weight_percent' => 40, 'rationale' => 'Jaga margin'],
                ],
            ])
            ->assertCreated()
            ->json('analysis.id');

        // Unknown required indicator leaves total_score = NULL (never coerced to 0).
        $evalWithUnknown = $this->actingAs($partner)
            ->postJson(route('partner.analyses.evaluate', [$order, $analysisId]), [
                'candidates' => [
                    [
                        'order_property_id' => $candidate1->id,
                        'indicators' => [
                            'traffic' => ['score' => 85, 'raw_value' => 12, 'source' => 'OSM'],
                            'rent' => ['score' => null, 'raw_value' => null],
                        ],
                    ],
                ],
            ])
            ->assertOk();

        $this->assertNull($evalWithUnknown->json('analysis.assessments.0.total_score'));

        // Even after scoring candidate 1, only 1 eligible property exists -> publish rejected (AC-08).
        $this->actingAs($partner)
            ->postJson(route('partner.analyses.evaluate', [$order, $analysisId]), [
                'candidates' => [
                    [
                        'order_property_id' => $candidate1->id,
                        'indicators' => [
                            'traffic' => ['score' => 85],
                            'rent' => ['score' => 80],
                        ],
                    ],
                ],
            ])
            ->assertOk();

        $this->actingAs($partner)
            ->postJson(route('partner.analyses.publish', [$order, $analysisId]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('candidates');
    }

    public function test_active_partner_publishes_directly_with_two_eligible_properties_and_immutable_customer_access(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $otherCustomer = User::factory()->customer()->create();
        $partner = $this->createEligiblePartner('Mitra Utama');

        $order = $this->createSearchingOrder($customer);
        $this->assignPartner($admin, $partner, $order);

        [$candidate1, $candidate2] = $this->attachVerifiedCandidates($admin, $order, 2);

        $analysisId = $this->actingAs($partner)
            ->postJson(route('partner.analyses.criteria.store', $order), [
                'primary_radius_meters' => 500,
                'partner_rationale' => 'Fokus trafik pekerja dan efisiensi sewa.',
                'criteria' => [
                    ['code' => 'traffic', 'label' => 'Trafik', 'weight_percent' => 50, 'rationale' => 'Kantor sekitar'],
                    ['code' => 'rent', 'label' => 'Sewa', 'weight_percent' => 50, 'rationale' => 'Beban tetap'],
                ],
            ])
            ->assertCreated()
            ->json('analysis.id');

        // Tie scores -> both receive rank_position = 1 (PRD section 7).
        $this->actingAs($partner)
            ->postJson(route('partner.analyses.evaluate', [$order, $analysisId]), [
                'candidates' => [
                    [
                        'order_property_id' => $candidate1->id,
                        'indicators' => ['traffic' => ['score' => 80], 'rent' => ['score' => 90]],
                        'tradeoff_summary' => 'Dekat MRT, parkir terbatas.',
                    ],
                    [
                        'order_property_id' => $candidate2->id,
                        'indicators' => ['traffic' => ['score' => 90], 'rent' => ['score' => 80]],
                        'tradeoff_summary' => 'Parkir lebih lega, sewa sedikit lebih tinggi.',
                    ],
                ],
            ])
            ->assertOk();

        // Admin cannot publish on partner's behalf (AC-25).
        $this->actingAs($admin)
            ->postJson(route('partner.analyses.publish', [$order, $analysisId]))
            ->assertForbidden();

        // Active partner publishes directly with 2 properties (AC-07 / AC-25).
        $publishResponse = $this->actingAs($partner)
            ->postJson(route('partner.analyses.publish', [$order, $analysisId]))
            ->assertCreated()
            ->assertJsonPath('report.version', 1)
            ->assertJsonCount(2, 'report.report_properties');

        $this->assertSame(1, $publishResponse->json('report.report_properties.0.rank_position'));
        $this->assertSame(1, $publishResponse->json('report.report_properties.1.rank_position'));
        $this->assertSame(OrderStatus::ReportPublished, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->first_report_published_at);
        $this->assertNotNull($order->fresh()->replacement_window_ends_at);

        // Other customer gets 403 on report JSON and export (AC-12).
        $this->actingAs($otherCustomer)
            ->getJson(route('customer.reports.data', [$order, 1]))
            ->assertForbidden();
        $this->actingAs($otherCustomer)
            ->get(route('customer.reports.export', [$order, 1]))
            ->assertForbidden();

        // Mutating catalog property afterwards does NOT alter published report or export (AC-38).
        $originalName = $candidate1->property->name;
        $candidate1->property->update(['name' => 'Nama Katalog Diubah Pasca Terbit']);

        $this->actingAs($customer)
            ->getJson(route('customer.reports.data', [$order, 1]))
            ->assertOk()
            ->assertJsonPath('report.version', 1);

        $this->actingAs($customer)
            ->get(route('customer.reports.export', [$order, 1]))
            ->assertOk()
            ->assertSee($originalName)
            ->assertDontSee('Nama Katalog Diubah Pasca Terbit');
    }

    public function test_stale_review_blocked_correction_keeps_window_and_revoked_partner_loses_access(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $partner = $this->createEligiblePartner('Mitra Revisi');

        $order = $this->createSearchingOrder($customer);
        $assignment = $this->assignPartner($admin, $partner, $order);

        [$candidate1, $candidate2] = $this->attachVerifiedCandidates($admin, $order, 2);

        $analysis1Id = $this->actingAs($partner)
            ->postJson(route('partner.analyses.criteria.store', $order), [
                'criteria' => [
                    ['code' => 'traffic', 'label' => 'Trafik', 'weight_percent' => 100, 'rationale' => 'Utama'],
                ],
            ])
            ->assertCreated()
            ->json('analysis.id');

        $this->actingAs($partner)
            ->postJson(route('partner.analyses.evaluate', [$order, $analysis1Id]), [
                'candidates' => [
                    ['order_property_id' => $candidate1->id, 'indicators' => ['traffic' => ['score' => 88]]],
                    ['order_property_id' => $candidate2->id, 'indicators' => ['traffic' => ['score' => 82]]],
                ],
            ])
            ->assertOk();

        // Simulate data/brief change bumping analysis_input_revision -> stale review MUST be rejected (AC-26).
        $order->bumpAnalysisInputRevision();

        $this->actingAs($partner)
            ->postJson(route('partner.analyses.publish', [$order, $analysis1Id]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('analysis');

        // Re-evaluate on fresh revision and publish v1.
        $this->actingAs($partner)
            ->postJson(route('partner.analyses.evaluate', [$order, $analysis1Id]), [
                'candidates' => [
                    ['order_property_id' => $candidate1->id, 'indicators' => ['traffic' => ['score' => 88]]],
                    ['order_property_id' => $candidate2->id, 'indicators' => ['traffic' => ['score' => 82]]],
                ],
            ])
            ->assertOk();

        $this->actingAs($partner)
            ->postJson(route('partner.analyses.publish', [$order, $analysis1Id]))
            ->assertCreated();

        $firstPublishedAt = $order->fresh()->first_report_published_at->toIso8601String();
        $windowEndsAt = $order->fresh()->replacement_window_ends_at->toIso8601String();

        // Publish correction report v2 -> v1 stays intact & window does NOT reset (AC-13 / AC-42).
        $this->travel(2)->days();
        $analysis2Id = $this->actingAs($partner)
            ->postJson(route('partner.analyses.criteria.store', $order), [
                'criteria' => [
                    ['code' => 'traffic', 'label' => 'Trafik', 'weight_percent' => 100, 'rationale' => 'Koreksi'],
                ],
            ])
            ->assertCreated()
            ->json('analysis.id');

        $this->actingAs($partner)
            ->postJson(route('partner.analyses.evaluate', [$order, $analysis2Id]), [
                'candidates' => [
                    ['order_property_id' => $candidate1->id, 'indicators' => ['traffic' => ['score' => 91]]],
                    ['order_property_id' => $candidate2->id, 'indicators' => ['traffic' => ['score' => 84]]],
                ],
            ])
            ->assertOk();

        $this->actingAs($partner)
            ->postJson(route('partner.analyses.publish', [$order, $analysis2Id]), [
                'report_type' => ReportType::Correction->value,
                'revision_reason' => 'Pembaruan data sewa terverifikasi ulang.',
            ])
            ->assertCreated()
            ->assertJsonPath('report.version', 2);

        $this->assertSame(2, Report::query()->where('order_id', $order->id)->count());
        $this->assertSame($firstPublishedAt, $order->fresh()->first_report_published_at->toIso8601String());
        $this->assertSame($windowEndsAt, $order->fresh()->replacement_window_ends_at->toIso8601String());

        // Revoke assignment -> partner loses operational access while report attribution remains (AC-33).
        $this->actingAs($admin)
            ->patchJson(route('admin.partner-assignments.revoke', $assignment), [
                'reason' => 'Pergantian mitra untuk tahap lanjutan.',
            ])
            ->assertOk()
            ->assertJsonPath('assignment.status', PartnerAssignmentStatus::Revoked->value);

        $this->actingAs($partner)
            ->postJson(route('partner.analyses.criteria.store', $order), [
                'criteria' => [
                    ['code' => 'traffic', 'label' => 'Trafik', 'weight_percent' => 100, 'rationale' => 'Coba akses'],
                ],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('assignment');

        $reportV1 = Report::query()->where('order_id', $order->id)->where('version', 1)->firstOrFail();
        $this->assertSame($partner->id, $reportV1->published_by);
        $this->assertSame(AnalysisStatus::Published, $reportV1->analysis->status);
    }

    private function createEligiblePartner(string $name): User
    {
        $partner = User::factory()->partner()->create(['name' => $name]);

        PartnerProfile::factory()->create([
            'user_id' => $partner->id,
            'supported_concepts' => [CoffeeConcept::Takeaway->value, CoffeeConcept::DineIn->value],
            'accepting_offers' => true,
            'max_active_orders' => 2,
        ]);

        return $partner;
    }

    private function createSearchingOrder(User $customer): Order
    {
        $brief = Brief::factory()->create(['customer_id' => $customer->id]);
        $briefVersion = BriefVersion::factory()->create([
            'brief_id' => $brief->id,
            'concept' => CoffeeConcept::Takeaway,
            'requirements' => [
                'cities' => ['Jakarta Selatan'],
                'annual_rent_budget_idr' => 150_000_000,
                'min_size_sqm' => 25,
                'mandatory_criteria' => ['Listrik 3500 VA'],
            ],
        ]);
        $package = Package::factory()->active()->create();

        return Order::factory()->create([
            'customer_id' => $customer->id,
            'brief_id' => $brief->id,
            'initial_brief_version_id' => $briefVersion->id,
            'current_brief_version_id' => $briefVersion->id,
            'package_id' => $package->id,
            'total_price_idr' => 1_500_000,
            'status' => OrderStatus::SearchingProperties,
            'paid_at' => now()->subHours(5),
            'sla_started_at' => now()->subHours(5),
            'original_report_due_at' => now()->addDays(2),
            'current_report_due_at' => now()->addDays(2),
        ]);
    }

    private function assignPartner(User $admin, User $partner, Order $order): PartnerAssignment
    {
        $offerId = $this->actingAs($admin)
            ->postJson(route('admin.orders.partner-offers.store', $order), [
                'partner_id' => $partner->id,
            ])
            ->assertCreated()
            ->json('offer.id');

        $offer = PartnerOffer::query()->findOrFail($offerId);

        $this->actingAs($partner)
            ->postJson(route('partner.offers.accept', $offer))
            ->assertOk();

        return $order->fresh()->activeAssignment();
    }

    /**
     * @return array<int, OrderProperty>
     */
    private function attachVerifiedCandidates(User $admin, Order $order, int $count): array
    {
        $area = Area::factory()->create(['status' => AreaStatus::Active]);
        $version = AreaVersion::factory()->create(['area_id' => $area->id]);
        $orderArea = OrderArea::factory()->selected()->create([
            'order_id' => $order->id,
            'area_version_id' => $version->id,
        ]);

        $candidates = [];
        for ($i = 1; $i <= $count; $i++) {
            $property = Property::factory()->create(['name' => "Ruko Melawai Kandidat {$i}"]);
            $listing = PropertyListing::factory()->shareableContact()->create(['property_id' => $property->id]);
            $orderProperty = OrderProperty::factory()->create([
                'order_id' => $order->id,
                'property_id' => $property->id,
                'order_area_id' => $orderArea->id,
            ]);

            PropertyVerification::factory()->create([
                'order_property_id' => $orderProperty->id,
                'property_listing_id' => $listing->id,
                'verified_by' => $admin->id,
                'status' => VerificationStatus::ConfirmedAvailable,
                'mandatory_passed' => true,
                'property_snapshot' => [
                    'name' => $property->name,
                    'address' => $property->address,
                    'city' => $property->city,
                    'latitude' => $property->latitude,
                    'longitude' => $property->longitude,
                    'coordinate_precision' => 'exact',
                    'contact' => $listing->shareableContactSnapshot(),
                ],
            ]);

            $candidates[] = $orderProperty->fresh()->load('property');
        }

        return $candidates;
    }
}
