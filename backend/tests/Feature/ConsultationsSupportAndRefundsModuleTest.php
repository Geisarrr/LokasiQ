<?php

namespace Tests\Feature;

use App\Enums\AppointmentReason;
use App\Enums\AppointmentStatus;
use App\Enums\CoffeeConcept;
use App\Enums\ConsultationStatus;
use App\Enums\OrderStatus;
use App\Enums\PartnerAssignmentStatus;
use App\Enums\PartnerOfferStatus;
use App\Enums\PaymentStatus;
use App\Enums\RefundStatus;
use App\Enums\ReplacementSearchStatus;
use App\Enums\SupportRequestStatus;
use App\Enums\SupportRequestType;
use App\Enums\WorkEventType;
use App\Models\Brief;
use App\Models\BriefVersion;
use App\Models\Consultation;
use App\Models\ConsultationAppointment;
use App\Models\Order;
use App\Models\OrderComponent;
use App\Models\Package;
use App\Models\PartnerAssignment;
use App\Models\PartnerOffer;
use App\Models\PartnerProfile;
use App\Models\Payment;
use App\Models\Refund;
use App\Models\SupportRequest;
use App\Models\User;
use App\Models\WorkEvent;
use App\Services\Shared\Payments\MidtransGateway;
use App\Services\Shared\Payments\PaymentGatewayContract;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConsultationsSupportAndRefundsModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_consultation_quotas_separate_standard_reschedule_exception_and_partner_failure(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $partner = User::factory()->partner()->create();
        PartnerProfile::factory()->create(['user_id' => $partner->id]);

        $order = $this->createPaidPublishedOrder($customer, $partner);
        $initialStart = now()->addDays(3)->setTime(10, 0);

        // Propose initial slot -> stays Proposed (not auto-confirmed per AC-32).
        $initialId = $this->actingAs($admin)
            ->postJson(route('admin.consultations.appointments.propose', $order), [
                'starts_at' => $initialStart->toIso8601String(),
                'reason' => AppointmentReason::Initial->value,
                'meeting_channel' => 'google_meet',
                'meeting_url' => 'https://meet.example.test/lokasiq-1',
            ])
            ->assertCreated()
            ->assertJsonPath('appointment.status', AppointmentStatus::Proposed->value)
            ->json('appointment.id');

        $this->actingAs($admin)
            ->patchJson(route('admin.consultations.appointments.confirm', $initialId))
            ->assertOk()
            ->assertJsonPath('appointment.status', AppointmentStatus::Confirmed->value);

        // Reschedule requested < 24h before start -> rejected for standard_reschedule (AC-18).
        $this->actingAs($admin)
            ->postJson(route('admin.consultations.appointments.propose', $order), [
                'starts_at' => $initialStart->copy()->addDays(2)->toIso8601String(),
                'reason' => AppointmentReason::StandardReschedule->value,
                'replaces_appointment_id' => $initialId,
                'requested_at' => $initialStart->copy()->subHours(12)->toIso8601String(),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('reason');

        // Reschedule requested exactly 24h before start -> accepted; quota consumed ONLY on confirm (AC-18).
        $reschedId = $this->actingAs($admin)
            ->postJson(route('admin.consultations.appointments.propose', $order), [
                'starts_at' => $initialStart->copy()->addDays(2)->toIso8601String(),
                'reason' => AppointmentReason::StandardReschedule->value,
                'replaces_appointment_id' => $initialId,
                'requested_at' => $initialStart->copy()->subHours(24)->toIso8601String(),
            ])
            ->assertCreated()
            ->json('appointment.id');

        $consultation = Consultation::query()->where('order_id', $order->id)->firstOrFail();
        $this->assertFalse($consultation->hasUsedStandardReschedule());

        $this->actingAs($admin)
            ->patchJson(route('admin.consultations.appointments.confirm', $reschedId))
            ->assertOk();

        $this->assertTrue($consultation->fresh()->hasUsedStandardReschedule());
        $this->assertFalse($consultation->fresh()->hasUsedCustomerException());

        // Second standard reschedule rejected.
        $this->actingAs($admin)
            ->postJson(route('admin.consultations.appointments.propose', $order), [
                'starts_at' => $initialStart->copy()->addDays(4)->toIso8601String(),
                'reason' => AppointmentReason::StandardReschedule->value,
                'replaces_appointment_id' => $reschedId,
                'requested_at' => $initialStart->copy()->toIso8601String(),
            ])
            ->assertUnprocessable();

        // Separate customer_exception quota is STILL available (AC-29 / AC-34) and cannot be used twice!
        $excId = $this->actingAs($admin)
            ->postJson(route('admin.consultations.appointments.propose', $order), [
                'starts_at' => $initialStart->copy()->addDays(5)->toIso8601String(),
                'reason' => AppointmentReason::CustomerException->value,
                'replaces_appointment_id' => $reschedId,
            ])
            ->assertCreated()
            ->json('appointment.id');

        $this->actingAs($admin)
            ->patchJson(route('admin.consultations.appointments.confirm', $excId))
            ->assertOk();

        $this->assertTrue($consultation->fresh()->hasUsedCustomerException());

        $this->actingAs($admin)
            ->postJson(route('admin.consultations.appointments.propose', $order), [
                'starts_at' => $initialStart->copy()->addDays(6)->toIso8601String(),
                'reason' => AppointmentReason::CustomerException->value,
                'replaces_appointment_id' => $excId,
            ])
            ->assertUnprocessable();

        // Partner failure still allows free replacement via partner_failure without consuming customer quotas (AC-30).
        $this->actingAs($admin)
            ->patchJson(route('admin.consultations.appointments.partner-failure', $excId), [
                'notes' => 'Mitra berhalangan mendadak.',
            ])
            ->assertOk()
            ->assertJsonPath('appointment.status', AppointmentStatus::PartnerFailed->value);

        $partnerReplId = $this->actingAs($admin)
            ->postJson(route('admin.consultations.appointments.propose', $order), [
                'starts_at' => $initialStart->copy()->addDays(7)->toIso8601String(),
                'reason' => AppointmentReason::PartnerFailure->value,
                'replaces_appointment_id' => $excId,
            ])
            ->assertCreated()
            ->json('appointment.id');

        $this->actingAs($admin)
            ->patchJson(route('admin.consultations.appointments.confirm', $partnerReplId))
            ->assertOk();

        // Active partner completes consultation with summary notes.
        $this->actingAs($partner)
            ->postJson(route('partner.consultations.appointments.complete', $partnerReplId), [
                'summary_notes' => 'Rekomendasi final memilih Ruko Blok M dengan negosiasi sewa 2 tahun.',
            ])
            ->assertOk()
            ->assertJsonPath('appointment.status', AppointmentStatus::Completed->value);

        $this->assertSame(ConsultationStatus::Completed, $consultation->fresh()->status);
        $this->assertNotNull(ConsultationAppointment::query()->findOrFail($reschedId)->confirmed_at);
    }

    public function test_replacement_search_limits_failed_search_component_refund_and_late_delivery_decision(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $partner = User::factory()->partner()->create();
        PartnerProfile::factory()->create(['user_id' => $partner->id]);

        $order = $this->createPaidPublishedOrder($customer, $partner);
        $originalDue = $order->original_report_due_at->toIso8601String();

        // Correction request does NOT consume replacement right (AC-27).
        $this->actingAs($customer)
            ->postJson(route('customer.support-requests.store', $order), [
                'type' => SupportRequestType::Correction->value,
                'description' => 'Salah ketik angka luas pada kandidat 1.',
            ])
            ->assertCreated();

        // Late delivery customer decision updates current_report_due_at while preserving original_report_due_at (AC-16).
        $lateReqId = $this->actingAs($customer)
            ->postJson(route('customer.support-requests.store', $order), [
                'type' => SupportRequestType::LateDelivery->value,
                'description' => 'Laporan melewati 3 hari kerja.',
            ])
            ->assertCreated()
            ->assertJsonPath('support_request.status', SupportRequestStatus::AwaitingCustomerDecision->value)
            ->json('support_request.id');

        $newDeadline = now()->addDays(5)->startOfHour();
        $this->actingAs($customer)
            ->postJson(route('customer.support-requests.late-decision', [$order, $lateReqId]), [
                'decision' => 'new_deadline',
                'new_deadline' => $newDeadline->toIso8601String(),
            ])
            ->assertOk()
            ->assertJsonPath('support_request.customer_decision', 'new_deadline');

        $this->assertSame($originalDue, $order->fresh()->original_report_due_at->toIso8601String());
        $this->assertSame($newDeadline->toIso8601String(), $order->fresh()->current_report_due_at->toIso8601String());

        // Replacement search within 7 days & <2 available -> started ONCE (AC-10).
        $replReq1Id = $this->actingAs($customer)
            ->postJson(route('customer.support-requests.store', $order), [
                'type' => SupportRequestType::Replacement->value,
                'description' => 'Dua properti sudah tersewa dalam 4 hari.',
            ])
            ->assertCreated()
            ->json('support_request.id');

        $searchId = $this->actingAs($admin)
            ->postJson(route('admin.support-requests.replacement.start', $replReq1Id), [
                'currently_available_count' => 1,
            ])
            ->assertCreated()
            ->assertJsonPath('replacement_search.status', ReplacementSearchStatus::InProgress->value)
            ->json('replacement_search.id');

        // Second replacement request rejected & recorded in history without consuming anything else (AC-11).
        $replReq2Id = $this->actingAs($customer)
            ->postJson(route('customer.support-requests.store', $order), [
                'type' => SupportRequestType::Replacement->value,
                'description' => 'Minta cari pengganti kedua.',
            ])
            ->assertCreated()
            ->json('support_request.id');

        $this->actingAs($admin)
            ->postJson(route('admin.support-requests.replacement.start', $replReq2Id), [
                'currently_available_count' => 0,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('replacement');

        $this->assertSame(SupportRequestStatus::Rejected, SupportRequest::query()->findOrFail($replReq2Id)->status);

        // Failing replacement search auto-proposes PendingApproval refund for locked property_search price (AC-17 / AC-31).
        $completeResponse = $this->actingAs($admin)
            ->patchJson(route('admin.replacement-searches.complete', $searchId), [
                'fulfilled' => false,
                'outcome_notes' => 'Tidak ditemukan unit pengganti yang memenuhi kriteria wajib.',
            ])
            ->assertOk()
            ->assertJsonPath('replacement_search.status', ReplacementSearchStatus::Failed->value)
            ->assertJsonPath('proposed_refund.status', RefundStatus::PendingApproval->value)
            ->assertJsonPath('proposed_refund.amount_idr', 600_000);

        $refundId = $completeResponse->json('proposed_refund.id');
        $this->assertNull(Refund::query()->findOrFail($refundId)->approved_by);
    }

    public function test_voluntary_cancellation_refund_idempotency_balance_cap_and_gateway_failure(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $partner = User::factory()->partner()->create();
        PartnerProfile::factory()->create(['user_id' => $partner->id]);

        // Order 1: Voluntary cancellation BEFORE property search starts -> full refund (Rp1.500.000) (AC-28).
        $orderBefore = $this->createPaidPublishedOrder($customer, $partner, OrderStatus::AwaitingAreaChoice);
        $beforeResp = $this->actingAs($admin)
            ->postJson(route('admin.refunds.propose-cancellation', $orderBefore))
            ->assertCreated()
            ->assertJsonPath('refund.amount_idr', 1_500_000)
            ->assertJsonPath('refund.status', RefundStatus::PendingApproval->value);

        $refundBefore = Refund::query()->findOrFail($beforeResp->json('refund.id'));

        // Approve & execute once, then repeat approval -> idempotent, payment stays Settled (AC-19 / AC-31).
        $this->actingAs($admin)
            ->postJson(route('admin.refunds.approve', $refundBefore))
            ->assertOk()
            ->assertJsonPath('refund.status', RefundStatus::Succeeded->value);

        $providerRef = $refundBefore->fresh()->provider_reference;

        $this->actingAs($admin)
            ->postJson(route('admin.refunds.approve', $refundBefore))
            ->assertOk()
            ->assertJsonPath('refund.provider_reference', $providerRef);

        $this->assertSame(PaymentStatus::Settled, $orderBefore->allocatedPayment()->status);

        // Attempting another refund on already fully refunded payment is rejected (AC-19 / AC-40).
        $firstComp = $orderBefore->components()->firstOrFail();
        $this->actingAs($admin)
            ->postJson(route('admin.refunds.propose', $orderBefore), [
                'trigger_reason' => 'duplicate_attempt',
                'allocations' => [
                    ['order_component_id' => $firstComp->id, 'amount_idr' => 100_000],
                ],
            ])
            ->assertUnprocessable();

        // Order 2: Voluntary cancellation AFTER property search started -> only unstarted components (Rp900.000) (AC-28).
        $orderAfter = $this->createPaidPublishedOrder($customer, $partner, OrderStatus::SearchingProperties);
        $searchComp = $orderAfter->components()->where('code', 'property_search')->firstOrFail();
        WorkEvent::query()->create([
            'order_component_id' => $searchComp->id,
            'actor_id' => $admin->id,
            'event_type' => WorkEventType::Started,
            'occurred_at' => now()->subHour(),
            'recorded_at' => now()->subHour(),
        ]);

        // Cross-order component tampering rejected (AC-39).
        $this->actingAs($admin)
            ->postJson(route('admin.refunds.propose', $orderAfter), [
                'trigger_reason' => 'cross_order_tamper',
                'allocations' => [
                    ['order_component_id' => $firstComp->id, 'amount_idr' => 100_000],
                ],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('components');

        $afterRefundId = $this->actingAs($admin)
            ->postJson(route('admin.refunds.propose-cancellation', $orderAfter))
            ->assertCreated()
            ->assertJsonPath('refund.amount_idr', 900_000)
            ->json('refund.id');

        $this->assertNotNull($afterRefundId);
    }

    public function test_gateway_refund_failure_marks_refund_failed_without_claiming_success(): void
    {
        $this->app->instance(PaymentGatewayContract::class, new class extends MidtransGateway
        {
            public function requestRefund(Refund $refund, Payment $payment): array
            {
                return [
                    'status' => 'failed',
                    'provider_reference' => null,
                    'error' => 'Gateway timeout 504',
                ];
            }
        });

        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $partner = User::factory()->partner()->create();
        PartnerProfile::factory()->create(['user_id' => $partner->id]);

        $order = $this->createPaidPublishedOrder($customer, $partner, OrderStatus::AwaitingAreaChoice);

        $refundId = $this->actingAs($admin)
            ->postJson(route('admin.refunds.propose-cancellation', $order))
            ->assertCreated()
            ->json('refund.id');

        $this->actingAs($admin)
            ->postJson(route('admin.refunds.approve', $refundId))
            ->assertOk()
            ->assertJsonPath('refund.status', RefundStatus::Failed->value)
            ->assertJsonPath('refund.last_error', 'Gateway timeout 504');
    }

    private function createPaidPublishedOrder(User $customer, User $partner, OrderStatus $status = OrderStatus::ReportPublished): Order
    {
        $brief = Brief::factory()->create(['customer_id' => $customer->id]);
        $briefVersion = BriefVersion::factory()->create([
            'brief_id' => $brief->id,
            'concept' => CoffeeConcept::Takeaway,
        ]);
        $package = Package::factory()->active()->create();

        $order = Order::factory()->create([
            'customer_id' => $customer->id,
            'brief_id' => $brief->id,
            'initial_brief_version_id' => $briefVersion->id,
            'current_brief_version_id' => $briefVersion->id,
            'package_id' => $package->id,
            'total_price_idr' => 1_500_000,
            'status' => $status,
            'paid_at' => now()->subDays(4),
            'sla_started_at' => now()->subDays(4),
            'original_report_due_at' => now()->subDay(),
            'current_report_due_at' => now()->subDay(),
            'first_report_published_at' => $status === OrderStatus::ReportPublished ? now()->subDays(2) : null,
            'replacement_window_ends_at' => $status === OrderStatus::ReportPublished ? now()->addDays(5) : null,
        ]);

        OrderComponent::factory()->create([
            'order_id' => $order->id,
            'code' => 'property_search',
            'name' => 'Pencarian & Verifikasi Properti',
            'price_idr' => 600_000,
            'sort_order' => 1,
        ]);
        OrderComponent::factory()->create([
            'order_id' => $order->id,
            'code' => 'analysis_report',
            'name' => 'Analisis & Laporan',
            'price_idr' => 600_000,
            'sort_order' => 2,
        ]);
        OrderComponent::factory()->create([
            'order_id' => $order->id,
            'code' => 'consultation',
            'name' => 'Konsultasi 30 Menit',
            'price_idr' => 300_000,
            'sort_order' => 3,
        ]);

        Payment::factory()->settled()->create([
            'order_id' => $order->id,
            'amount_idr' => 1_500_000,
            'allocated_at' => now()->subDays(4),
        ]);

        $offer = PartnerOffer::query()->create([
            'order_id' => $order->id,
            'partner_id' => $partner->id,
            'sequence_number' => 1,
            'status' => PartnerOfferStatus::Accepted,
            'offered_at' => now()->subDays(3),
            'expires_at' => now()->subDays(2),
            'responded_at' => now()->subDays(3),
        ]);

        PartnerAssignment::query()->create([
            'order_id' => $order->id,
            'partner_id' => $partner->id,
            'partner_offer_id' => $offer->id,
            'status' => PartnerAssignmentStatus::Active,
            'started_at' => now()->subDays(3),
        ]);

        return $order;
    }
}
