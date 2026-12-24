<?php

namespace Database\Seeders;

use App\Enums\AnalysisStatus;
use App\Enums\AppointmentReason;
use App\Enums\AppointmentStatus;
use App\Enums\CoffeeConcept;
use App\Enums\ConsultationStatus;
use App\Enums\CoordinatePrecision;
use App\Enums\CriterionDirection;
use App\Enums\OrderAreaStatus;
use App\Enums\OrderPropertyStage;
use App\Enums\OrderStatus;
use App\Enums\PartnerAssignmentStatus;
use App\Enums\PartnerOfferStatus;
use App\Enums\PaymentStatus;
use App\Enums\PropertyCatalogStatus;
use App\Enums\ReportType;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Enums\VerificationStatus;
use App\Models\Analysis;
use App\Models\AnalysisCriterion;
use App\Models\Area;
use App\Models\Brief;
use App\Models\BriefVersion;
use App\Models\CandidateAssessment;
use App\Models\Consultation;
use App\Models\ConsultationAppointment;
use App\Models\DataSource;
use App\Models\Order;
use App\Models\OrderArea;
use App\Models\OrderComponent;
use App\Models\OrderProperty;
use App\Models\Package;
use App\Models\PartnerAssignment;
use App\Models\PartnerOffer;
use App\Models\PartnerProfile;
use App\Models\Payment;
use App\Models\Property;
use App\Models\PropertyListing;
use App\Models\PropertyVerification;
use App\Models\Report;
use App\Models\ReportProperty;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PilotDemoSeeder extends Seeder
{
    /**
     * Seed a realistic Jabodetabek pilot dataset (orders, areas, verified properties,
     * immutable published report v1, and confirmed 30-min consultation) for live prototype demos.
     */
    public function run(): void
    {
        $this->call([
            IdentitySeeder::class,
            PackageSeeder::class,
            DataSourceSeeder::class,
            AreaCatalogSeeder::class,
        ]);

        $admin = User::query()->where('email', 'admin@lokasiq.test')->firstOrFail();
        $partner1 = User::query()->where('email', 'mitra@lokasiq.test')->firstOrFail();
        $customer = User::query()->where('email', 'pelanggan@lokasiq.test')->firstOrFail();

        $partner2 = User::query()->updateOrCreate(
            ['email' => 'mitra2@lokasiq.test'],
            [
                'name' => 'Nisa Putri',
                'password' => Hash::make('password123'),
                'role' => UserRole::Partner,
                'status' => UserStatus::Active,
                'email_verified_at' => now(),
            ],
        );

        PartnerProfile::query()->updateOrCreate(
            ['user_id' => $partner2->id],
            [
                'bio' => 'Analis lokasi F&B Jabodetabek untuk format dine-in dan residensial.',
                'supported_concepts' => ['takeaway', 'dine_in'],
                'accepting_offers' => true,
                'max_active_orders' => 2,
            ],
        );

        $package = Package::query()->with('components')->firstOrFail();
        $packageTotal = max(1_500_000, (int) $package->components->sum('price_idr'));
        $areas = Area::query()->with('latestVersion')->orderBy('id')->get();

        // 1. Order LQ-PILOT-001: Paid, Admin already sent 3 curated areas -> awaiting customer choice
        $brief1 = Brief::query()->firstOrCreate(
            ['customer_id' => $customer->id, 'title' => 'Kopi Pagi Blok M & Bintaro'],
        );
        $bv1 = BriefVersion::query()->firstOrCreate(
            ['brief_id' => $brief1->id, 'version' => 1],
            [
                'concept' => CoffeeConcept::Takeaway,
                'schema_version' => 1,
                'requirements' => [
                    'cities' => ['Jakarta Selatan', 'Kota Tangerang Selatan'],
                    'annual_rent_budget_idr' => 160_000_000,
                    'min_size_sqm' => 25,
                    'target_customers' => 'pekerja kantor komuter mrt ojol',
                ],
                'submitted_at' => now()->subHours(5),
            ],
        );

        $order1 = Order::query()->firstOrCreate(
            ['public_number' => 'LQ-PILOT-001'],
            [
                'customer_id' => $customer->id,
                'brief_id' => $brief1->id,
                'initial_brief_version_id' => $bv1->id,
                'current_brief_version_id' => $bv1->id,
                'package_id' => $package->id,
                'total_price_idr' => $packageTotal,
                'currency' => 'IDR',
                'status' => OrderStatus::AwaitingAreaChoice,
                'terms_snapshot' => ['package_name' => $package->name, 'sla_hours' => 24],
                'paid_at' => now()->subHours(4),
                'sla_started_at' => now()->subHours(4),
                'area_choice_due_at' => now()->addHours(4),
                'original_report_due_at' => now()->addHours(20),
                'current_report_due_at' => now()->addHours(20),
            ],
        );

        foreach ($package->components as $comp) {
            OrderComponent::query()->firstOrCreate(
                ['order_id' => $order1->id, 'code' => $comp->code],
                [
                    'package_component_id' => $comp->id,
                    'name' => $comp->name,
                    'description' => $comp->description,
                    'price_idr' => $comp->price_idr,
                    'sort_order' => $comp->sort_order,
                    'created_at' => now(),
                ],
            );
        }

        Payment::query()->firstOrCreate(
            ['merchant_reference' => 'PILOT-PAY-001'],
            [
                'order_id' => $order1->id,
                'provider' => 'midtrans',
                'amount_idr' => $order1->total_price_idr,
                'currency' => 'IDR',
                'status' => PaymentStatus::Settled,
                'settled_at' => now()->subHours(4),
                'allocated_at' => now()->subHours(4),
            ],
        );

        foreach ($areas->take(3) as $area) {
            if ($area->latestVersion === null) {
                continue;
            }
            OrderArea::query()->firstOrCreate(
                [
                    'order_id' => $order1->id,
                    'recommendation_round' => 1,
                    'area_version_id' => $area->latestVersion->id,
                ],
                [
                    'status' => OrderAreaStatus::Sent,
                    'reviewed_by' => $admin->id,
                    'sent_at' => now()->subHours(3),
                    'recommendation_snapshot' => [
                        'area_name' => $area->latestVersion->name,
                        'city' => $area->latestVersion->city,
                        'curation_rationale' => $area->latestVersion->curation_rationale,
                        'data_source_name' => $area->latestVersion->data_source_name,
                    ],
                ],
            );
        }

        // 2. Order LQ-PILOT-002: Full lifecycle with Published Immutable Report v1 + Confirmed Consultation
        $brief2 = Brief::query()->firstOrCreate(
            ['customer_id' => $customer->id, 'title' => 'Ruang Seduh Dine-In'],
        );
        $bv2 = BriefVersion::query()->firstOrCreate(
            ['brief_id' => $brief2->id, 'version' => 1],
            [
                'concept' => CoffeeConcept::DineIn,
                'schema_version' => 1,
                'requirements' => [
                    'cities' => ['Jakarta Selatan', 'Kota Bekasi'],
                    'annual_rent_budget_idr' => 180_000_000,
                    'min_size_sqm' => 70,
                    'target_customers' => 'pekerja remote wfc keluarga muda',
                ],
                'submitted_at' => now()->subDays(2),
            ],
        );

        $order2 = Order::query()->firstOrCreate(
            ['public_number' => 'LQ-PILOT-002'],
            [
                'customer_id' => $customer->id,
                'brief_id' => $brief2->id,
                'initial_brief_version_id' => $bv2->id,
                'current_brief_version_id' => $bv2->id,
                'package_id' => $package->id,
                'total_price_idr' => $packageTotal,
                'currency' => 'IDR',
                'status' => OrderStatus::ReportPublished,
                'terms_snapshot' => ['package_name' => $package->name, 'sla_hours' => 24],
                'paid_at' => now()->subDays(2),
                'sla_started_at' => now()->subDays(2),
                'area_choice_due_at' => now()->subDay(),
                'original_report_due_at' => now()->subHours(6),
                'current_report_due_at' => now()->subHours(6),
                'first_report_published_at' => now()->subHours(8),
                'replacement_window_ends_at' => now()->addDays(6),
            ],
        );

        $consultComponent = null;
        foreach ($package->components as $comp) {
            $oc = OrderComponent::query()->firstOrCreate(
                ['order_id' => $order2->id, 'code' => $comp->code],
                [
                    'package_component_id' => $comp->id,
                    'name' => $comp->name,
                    'description' => $comp->description,
                    'price_idr' => $comp->price_idr,
                    'sort_order' => $comp->sort_order,
                    'created_at' => now()->subDays(2),
                ],
            );
            if ($comp->code === 'consultation') {
                $consultComponent = $oc;
            }
        }

        Payment::query()->firstOrCreate(
            ['merchant_reference' => 'PILOT-PAY-002'],
            [
                'order_id' => $order2->id,
                'provider' => 'midtrans',
                'amount_idr' => $order2->total_price_idr,
                'currency' => 'IDR',
                'status' => PaymentStatus::Settled,
                'settled_at' => now()->subDays(2),
                'allocated_at' => now()->subDays(2),
            ],
        );

        $selectedArea = $areas->first();
        if ($selectedArea?->latestVersion !== null) {
            $oa2 = OrderArea::query()->firstOrCreate(
                [
                    'order_id' => $order2->id,
                    'recommendation_round' => 1,
                    'area_version_id' => $selectedArea->latestVersion->id,
                ],
                [
                    'status' => OrderAreaStatus::Selected,
                    'reviewed_by' => $admin->id,
                    'sent_at' => now()->subDays(2),
                    'selected_at' => now()->subDay(),
                    'recommendation_snapshot' => [
                        'area_name' => $selectedArea->latestVersion->name,
                        'city' => $selectedArea->latestVersion->city,
                    ],
                ],
            );

            $offer = PartnerOffer::query()->firstOrCreate(
                ['order_id' => $order2->id, 'sequence_number' => 1],
                [
                    'partner_id' => $partner1->id,
                    'offered_by' => $admin->id,
                    'status' => PartnerOfferStatus::Accepted,
                    'offered_at' => now()->subDay(),
                    'expires_at' => now()->subHours(20),
                    'responded_at' => now()->subHours(23),
                ],
            );

            $assignment = PartnerAssignment::query()->firstOrCreate(
                ['order_id' => $order2->id, 'partner_offer_id' => $offer->id],
                [
                    'partner_id' => $partner1->id,
                    'status' => PartnerAssignmentStatus::Active,
                    'started_at' => now()->subHours(23),
                ],
            );

            $prop1 = Property::query()->firstOrCreate(
                ['canonical_code' => 'PROP-TEBET-T01'],
                [
                    'name' => 'Ruko Tebet Timur T-01',
                    'address' => 'Jl. Tebet Timur Dalam No. 18, Jakarta Selatan',
                    'city' => 'Jakarta Selatan',
                    'unit_reference' => 'T-01',
                    'latitude' => -6.2307,
                    'longitude' => 106.8521,
                    'coordinate_precision' => CoordinatePrecision::Exact,
                    'status' => PropertyCatalogStatus::Active,
                    'metadata' => ['floor_area_sqm' => 90, 'power_va' => 5500],
                ],
            );
            $prop2 = Property::query()->firstOrCreate(
                ['canonical_code' => 'PROP-BINTARO-B04'],
                [
                    'name' => 'Unit Bintaro Sektor 7 B-04',
                    'address' => 'Jl. Boulevard Bintaro Sektor 7 No. 4, Tangerang Selatan',
                    'city' => 'Kota Tangerang Selatan',
                    'unit_reference' => 'B-04',
                    'latitude' => -6.2790,
                    'longitude' => 106.7190,
                    'coordinate_precision' => CoordinatePrecision::Exact,
                    'status' => PropertyCatalogStatus::Active,
                    'metadata' => ['floor_area_sqm' => 85, 'power_va' => 7700],
                ],
            );

            $source = DataSource::query()->firstOrFail();

            $listing1 = PropertyListing::query()->firstOrCreate(
                ['property_id' => $prop1->id, 'data_source_id' => $source->id, 'external_reference' => 'PILOT-LST-T01'],
                [
                    'source_url' => 'https://example.test/listing/tebet-t01',
                    'contact_share_allowed' => false,
                    'stated_price_idr' => 168_000_000,
                    'rent_period' => 'annual',
                    'stated_area_sqm' => 90,
                    'last_seen_at' => now()->subHours(16),
                ],
            );
            $listing2 = PropertyListing::query()->firstOrCreate(
                ['property_id' => $prop2->id, 'data_source_id' => $source->id, 'external_reference' => 'PILOT-LST-B04'],
                [
                    'source_url' => 'https://example.test/listing/bintaro-b04',
                    'contact_share_allowed' => false,
                    'stated_price_idr' => 175_000_000,
                    'rent_period' => 'annual',
                    'stated_area_sqm' => 85,
                    'last_seen_at' => now()->subHours(15),
                ],
            );

            $op1 = OrderProperty::query()->firstOrCreate(
                ['order_id' => $order2->id, 'property_id' => $prop1->id],
                ['order_area_id' => $oa2->id, 'stage' => OrderPropertyStage::Verified, 'added_by' => $admin->id],
            );
            $op2 = OrderProperty::query()->firstOrCreate(
                ['order_id' => $order2->id, 'property_id' => $prop2->id],
                ['order_area_id' => $oa2->id, 'stage' => OrderPropertyStage::Verified, 'added_by' => $admin->id],
            );

            $ver1 = PropertyVerification::query()->firstOrCreate(
                ['order_property_id' => $op1->id],
                [
                    'property_listing_id' => $listing1->id,
                    'status' => VerificationStatus::ConfirmedAvailable,
                    'verified_by' => $admin->id,
                    'verified_at' => now()->subHours(16),
                    'verification_method' => 'whatsapp_owner',
                    'quoted_rent_idr' => 168_000_000,
                    'rent_period' => 'annual',
                    'annual_rent_idr' => 168_000_000,
                    'conversion_rule' => 'direct_annual',
                    'area_sqm' => 90,
                    'mandatory_checks' => ['power_va' => '5.500 VA', 'water_ok' => true, 'fnb_allowed' => true],
                    'mandatory_passed' => true,
                    'property_snapshot' => ['code' => 'T-01', 'name' => $prop1->name, 'address' => $prop1->address, 'city' => $prop1->city],
                    'recorded_at' => now()->subHours(16),
                ],
            );
            $ver2 = PropertyVerification::query()->firstOrCreate(
                ['order_property_id' => $op2->id],
                [
                    'property_listing_id' => $listing2->id,
                    'status' => VerificationStatus::ConfirmedAvailable,
                    'verified_by' => $admin->id,
                    'verified_at' => now()->subHours(15),
                    'verification_method' => 'phone_agent',
                    'quoted_rent_idr' => 175_000_000,
                    'rent_period' => 'annual',
                    'annual_rent_idr' => 175_000_000,
                    'conversion_rule' => 'direct_annual',
                    'area_sqm' => 85,
                    'mandatory_checks' => ['power_va' => '7.700 VA', 'water_ok' => true, 'fnb_allowed' => true],
                    'mandatory_passed' => true,
                    'property_snapshot' => ['code' => 'B-04', 'name' => $prop2->name, 'address' => $prop2->address, 'city' => $prop2->city],
                    'recorded_at' => now()->subHours(15),
                ],
            );

            $analysis = Analysis::query()->firstOrCreate(
                ['order_id' => $order2->id, 'version' => 1],
                [
                    'assignment_id' => $assignment->id,
                    'brief_version_id' => $bv2->id,
                    'status' => AnalysisStatus::Published,
                    'input_revision' => (int) ($order2->analysis_input_revision ?? 1),
                    'method_version' => 'mcda-v1',
                    'primary_radius_meters' => 1000,
                    'partner_rationale' => 'Perbandingan dua unit ruko siap pakai untuk format dine-in.',
                    'reviewed_by' => $partner1->id,
                    'reviewed_at' => now()->subHours(9),
                ],
            );

            AnalysisCriterion::query()->firstOrCreate(
                ['analysis_id' => $analysis->id, 'code' => 'demand_and_access'],
                [
                    'label' => 'Permintaan & Akses',
                    'unit' => 'skor',
                    'direction' => CriterionDirection::HigherIsBetter,
                    'weight_percent' => 100,
                    'rationale' => 'Bobot gabungan prototipe pilot.',
                ],
            );

            $ca1 = CandidateAssessment::query()->firstOrCreate(
                ['analysis_id' => $analysis->id, 'order_property_id' => $op1->id],
                [
                    'verification_id' => $ver1->id,
                    'mandatory_pass' => true,
                    'total_score' => 82.5,
                    'indicator_snapshot' => [['code' => 'demand_and_access', 'score' => 82.5]],
                    'tradeoff_summary' => 'Akses jalan kaki kuat dan harga sewa masih di bawah anggaran.',
                ],
            );
            $ca2 = CandidateAssessment::query()->firstOrCreate(
                ['analysis_id' => $analysis->id, 'order_property_id' => $op2->id],
                [
                    'verification_id' => $ver2->id,
                    'mandatory_pass' => true,
                    'total_score' => 79.0,
                    'indicator_snapshot' => [['code' => 'demand_and_access', 'score' => 79.0]],
                    'tradeoff_summary' => 'Daya listrik lebih besar (7.700 VA) dan parkir nyaman untuk dine-in.',
                ],
            );

            $snapshot = [
                'order_public_number' => $order2->public_number,
                'report_version' => 1,
                'report_type' => ReportType::Initial->value,
                'published_at' => now()->subHours(8)->toIso8601String(),
                'published_by' => ['id' => $partner1->id, 'name' => $partner1->name],
                'brief' => ['version' => 1, 'concept' => 'dine_in', 'requirements' => $bv2->requirements],
                'properties' => [
                    [
                        'display_order' => 1,
                        'rank_position' => 1,
                        'total_score' => 82.5,
                        'property' => $ver1->property_snapshot,
                        'verification' => [
                            'status' => $ver1->status->value,
                            'verified_at' => $ver1->verified_at->toIso8601String(),
                            'annual_rent_idr' => $ver1->annual_rent_idr,
                            'area_sqm' => $ver1->area_sqm,
                            'mandatory_checks' => $ver1->mandatory_checks,
                        ],
                        'indicators' => [['score' => 85], ['score' => 82], ['score' => 78], ['score' => 85]],
                    ],
                    [
                        'display_order' => 2,
                        'rank_position' => 2,
                        'total_score' => 79.0,
                        'property' => $ver2->property_snapshot,
                        'verification' => [
                            'status' => $ver2->status->value,
                            'verified_at' => $ver2->verified_at->toIso8601String(),
                            'annual_rent_idr' => $ver2->annual_rent_idr,
                            'area_sqm' => $ver2->area_sqm,
                            'mandatory_checks' => $ver2->mandatory_checks,
                        ],
                        'indicators' => [['score' => 78], ['score' => 80], ['score' => 84], ['score' => 74]],
                    ],
                ],
            ];

            $report = Report::query()->firstOrCreate(
                ['order_id' => $order2->id, 'version' => 1],
                [
                    'analysis_id' => $analysis->id,
                    'report_type' => ReportType::Initial,
                    'published_by' => $partner1->id,
                    'published_at' => now()->subHours(8),
                    'snapshot_hash' => hash('sha256', (string) json_encode($snapshot)),
                    'snapshot' => $snapshot,
                    'created_at' => now()->subHours(8),
                ],
            );

            ReportProperty::query()->firstOrCreate(
                ['report_id' => $report->id, 'property_id' => $prop1->id],
                [
                    'candidate_assessment_id' => $ca1->id,
                    'display_order' => 1,
                    'rank_position' => 1,
                    'total_score' => 82.5,
                    'is_fulfillment_candidate' => true,
                    'property_snapshot' => $snapshot['properties'][0],
                ],
            );
            ReportProperty::query()->firstOrCreate(
                ['report_id' => $report->id, 'property_id' => $prop2->id],
                [
                    'candidate_assessment_id' => $ca2->id,
                    'display_order' => 2,
                    'rank_position' => 2,
                    'total_score' => 79.0,
                    'is_fulfillment_candidate' => true,
                    'property_snapshot' => $snapshot['properties'][1],
                ],
            );

            if ($consultComponent !== null) {
                $consultation = Consultation::query()->firstOrCreate(
                    ['order_id' => $order2->id],
                    [
                        'order_component_id' => $consultComponent->id,
                        'status' => ConsultationStatus::Confirmed,
                        'duration_minutes' => 30,
                    ],
                );

                ConsultationAppointment::query()->firstOrCreate(
                    ['consultation_id' => $consultation->id, 'reason' => AppointmentReason::Initial],
                    [
                        'assignment_id' => $assignment->id,
                        'scheduled_by' => $admin->id,
                        'status' => AppointmentStatus::Confirmed,
                        'starts_at' => now()->addDay()->setTime(10, 0),
                        'ends_at' => now()->addDay()->setTime(10, 30),
                        'meeting_channel' => 'Google Meet',
                        'meeting_url' => 'https://meet.google.com/lokasiq-pilot',
                        'requested_at' => now()->subHours(6),
                        'confirmed_at' => now()->subHours(4),
                    ],
                );
            }
        }
    }
}
