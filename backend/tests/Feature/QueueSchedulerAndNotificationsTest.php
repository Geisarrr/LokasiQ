<?php

namespace Tests\Feature;

use App\Enums\AppointmentReason;
use App\Enums\AppointmentStatus;
use App\Enums\AreaStatus;
use App\Enums\CoffeeConcept;
use App\Enums\ConsultationStatus;
use App\Enums\OrderStatus;
use App\Enums\PartnerAssignmentStatus;
use App\Enums\PartnerOfferStatus;
use App\Enums\PaymentStatus;
use App\Enums\RefundStatus;
use App\Jobs\MonitorOrderSlaJob;
use App\Jobs\ProcessAreaChoiceDeadlinesJob;
use App\Jobs\ProcessExpiredPartnerOffersJob;
use App\Jobs\SendConsultationRemindersJob;
use App\Models\Area;
use App\Models\AreaVersion;
use App\Models\AuditEvent;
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
use App\Models\User;
use App\Notifications\AreaChoiceReminderNotification;
use App\Notifications\ConsultationReminderNotification;
use App\Notifications\OrderMilestoneNotification;
use App\Notifications\PartnerOfferEscalatedNotification;
use App\Notifications\PartnerOfferReceivedNotification;
use App\Notifications\SlaDeadlineAlertNotification;
use App\Services\Admin\OrderAreaRecommendationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class QueueSchedulerAndNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_expired_partner_offers_auto_reoffer_then_escalate_without_extending_customer_sla(): void
    {
        Notification::fake();

        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $partnerA = User::factory()->partner()->create();
        $partnerB = User::factory()->partner()->create();

        PartnerProfile::query()->create([
            'user_id' => $partnerA->id,
            'competency_summary' => 'Takeaway specialist',
            'supported_concepts' => ['takeaway', 'dine_in'],
            'accepting_offers' => true,
            'max_active_orders' => 2,
        ]);
        PartnerProfile::query()->create([
            'user_id' => $partnerB->id,
            'competency_summary' => 'Jabodetabek analyst',
            'supported_concepts' => ['takeaway', 'dine_in'],
            'accepting_offers' => true,
            'max_active_orders' => 2,
        ]);

        $order = $this->createOrderWithBrief($customer, OrderStatus::SearchingProperties);
        $originalReportDue = now()->addHours(18)->startOfSecond();
        $order->update([
            'original_report_due_at' => $originalReportDue,
            'current_report_due_at' => $originalReportDue,
        ]);

        $offer1 = PartnerOffer::query()->create([
            'order_id' => $order->id,
            'partner_id' => $partnerA->id,
            'offered_by' => $admin->id,
            'sequence_number' => 1,
            'status' => PartnerOfferStatus::Offered,
            'offered_at' => now()->subHours(5),
            'expires_at' => now()->subMinutes(10),
        ]);

        // Run 1: Offer #1 expires -> automatically re-offered to Partner B
        $this->artisan('lokasiq:process-partner-offers', ['--sync' => true])
            ->assertExitCode(0);

        $this->assertSame(PartnerOfferStatus::Expired, $offer1->fresh()->status);

        $offer2 = PartnerOffer::query()
            ->where('order_id', $order->id)
            ->where('partner_id', $partnerB->id)
            ->first();

        $this->assertNotNull($offer2);
        $this->assertSame(PartnerOfferStatus::Offered, $offer2->status);
        $this->assertSame(2, $offer2->sequence_number);

        // Customer SLA deadline MUST NOT be extended (AC-22)
        $this->assertTrue($order->fresh()->current_report_due_at->equalTo($originalReportDue));

        Notification::assertSentTo($partnerB, PartnerOfferReceivedNotification::class);
        Notification::assertNotSentTo($admin, PartnerOfferEscalatedNotification::class);

        // Run 2: Expire offer #2 as well -> no partner left -> escalates to Admin
        $offer2->update(['expires_at' => now()->subMinutes(5)]);

        $this->artisan('lokasiq:process-partner-offers', ['--sync' => true])
            ->assertExitCode(0);

        $this->assertSame(PartnerOfferStatus::Expired, $offer2->fresh()->status);
        $this->assertTrue(
            AuditEvent::query()
                ->where('order_id', $order->id)
                ->where('event_type', 'partner_offer.escalated_to_admin')
                ->exists()
        );
        Notification::assertSentTo($admin, PartnerOfferEscalatedNotification::class);
    }

    public function test_area_choice_reminders_and_ac09_expired_full_refund_proposal_are_idempotent(): void
    {
        Notification::fake();

        $admin = User::factory()->admin()->create();
        $customerSoon = User::factory()->customer()->create();
        $customerLate = User::factory()->customer()->create();

        // Order 1: approaching deadline (in 1 hour) -> should receive reminder once
        $orderSoon = $this->createOrderWithBrief($customerSoon, OrderStatus::AwaitingAreaChoice);
        $orderSoon->update(['area_choice_due_at' => now()->addHour()]);

        // Order 2: missed deadline (15 min ago), paid, no selected areas -> AC-09 full refund proposal
        $orderLate = $this->createOrderWithBrief($customerLate, OrderStatus::AwaitingAreaChoice);
        $orderLate->update([
            'total_price_idr' => 1_500_000,
            'area_choice_due_at' => now()->subMinutes(15),
        ]);

        Payment::query()->create([
            'order_id' => $orderLate->id,
            'provider' => 'midtrans',
            'merchant_reference' => 'LQ-PAY-'.$orderLate->id,
            'amount_idr' => 1_500_000,
            'currency' => 'IDR',
            'status' => PaymentStatus::Settled,
            'settled_at' => now()->subHours(10),
            'allocated_at' => now()->subHours(10),
        ]);

        OrderComponent::factory()->create([
            'order_id' => $orderLate->id,
            'code' => 'property_search',
            'name' => 'Pencarian Properti',
            'price_idr' => 600_000,
            'sort_order' => 1,
        ]);
        OrderComponent::factory()->create([
            'order_id' => $orderLate->id,
            'code' => 'analysis_report',
            'name' => 'Laporan Analisis',
            'price_idr' => 600_000,
            'sort_order' => 2,
        ]);
        OrderComponent::factory()->create([
            'order_id' => $orderLate->id,
            'code' => 'consultation',
            'name' => 'Konsultasi 30 Menit',
            'price_idr' => 300_000,
            'sort_order' => 3,
        ]);

        // Run scheduler twice to prove strict idempotency
        $this->artisan('lokasiq:process-area-deadlines', ['--sync' => true])->assertExitCode(0);
        $this->artisan('lokasiq:process-area-deadlines', ['--sync' => true])->assertExitCode(0);

        // Reminder sent exactly once to customerSoon
        Notification::assertSentToTimes($customerSoon, AreaChoiceReminderNotification::class, 1);

        // AC-09: no area auto-selected; exactly 1 full refund proposed in pending_approval
        $this->assertSame(0, $orderLate->selectedOrderAreas()->count());
        $refunds = Refund::query()->where('order_id', $orderLate->id)->get();
        $this->assertCount(1, $refunds);
        $this->assertSame(RefundStatus::PendingApproval, $refunds->first()->status);
        $this->assertSame(1_500_000, $refunds->first()->amount_idr);
        $this->assertSame("AC09-AREA-TIMEOUT-{$orderLate->id}", $refunds->first()->idempotency_key);

        Notification::assertSentToTimes($customerLate, AreaChoiceReminderNotification::class, 1);
        Notification::assertSentToTimes($admin, AreaChoiceReminderNotification::class, 1);
    }

    public function test_sla_monitoring_alerts_warning_and_breach_once_each(): void
    {
        Notification::fake();

        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $partner = User::factory()->partner()->create();

        $warningOrder = $this->createOrderWithBrief($customer, OrderStatus::InPartnerReview);
        $warningOrder->update(['current_report_due_at' => now()->addHours(2)]);

        $breachedOrder = $this->createOrderWithBrief($customer, OrderStatus::InPartnerReview);
        $breachedOrder->update(['current_report_due_at' => now()->subMinutes(20)]);

        foreach ([$warningOrder, $breachedOrder] as $ord) {
            $offer = PartnerOffer::query()->create([
                'order_id' => $ord->id,
                'partner_id' => $partner->id,
                'offered_by' => $admin->id,
                'sequence_number' => 1,
                'status' => PartnerOfferStatus::Accepted,
                'offered_at' => now()->subHours(6),
                'expires_at' => now()->subHours(2),
                'responded_at' => now()->subHours(5),
            ]);

            PartnerAssignment::query()->create([
                'order_id' => $ord->id,
                'partner_id' => $partner->id,
                'partner_offer_id' => $offer->id,
                'status' => PartnerAssignmentStatus::Active,
                'started_at' => now()->subHours(5),
            ]);
        }

        // Run twice -> 1 warning + 1 breach per recipient (total 2 notifications per recipient)
        $this->artisan('lokasiq:monitor-sla', ['--sync' => true])->assertExitCode(0);
        $this->artisan('lokasiq:monitor-sla', ['--sync' => true])->assertExitCode(0);

        Notification::assertSentToTimes($admin, SlaDeadlineAlertNotification::class, 2);
        Notification::assertSentToTimes($partner, SlaDeadlineAlertNotification::class, 2);
    }

    public function test_consultation_reminders_notify_only_confirmed_upcoming_sessions_once(): void
    {
        Notification::fake();

        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $partner = User::factory()->partner()->create();
        $order = $this->createOrderWithBrief($customer, OrderStatus::ReportPublished);

        $offer = PartnerOffer::query()->create([
            'order_id' => $order->id,
            'partner_id' => $partner->id,
            'offered_by' => $admin->id,
            'sequence_number' => 1,
            'status' => PartnerOfferStatus::Accepted,
            'offered_at' => now()->subDays(2),
            'expires_at' => now()->subDay(),
            'responded_at' => now()->subDays(2),
        ]);

        $assignment = PartnerAssignment::query()->create([
            'order_id' => $order->id,
            'partner_id' => $partner->id,
            'partner_offer_id' => $offer->id,
            'status' => PartnerAssignmentStatus::Active,
            'started_at' => now()->subDays(2),
        ]);

        $consultComponent = OrderComponent::factory()->create([
            'order_id' => $order->id,
            'code' => 'consultation',
            'name' => 'Konsultasi 30 Menit',
            'price_idr' => 300_000,
            'sort_order' => 3,
        ]);

        $consultation = Consultation::query()->create([
            'order_id' => $order->id,
            'order_component_id' => $consultComponent->id,
            'status' => ConsultationStatus::Confirmed,
            'duration_minutes' => 30,
        ]);

        // Confirmed appointment starting in 40 minutes -> should remind
        ConsultationAppointment::query()->create([
            'consultation_id' => $consultation->id,
            'assignment_id' => $assignment->id,
            'scheduled_by' => $admin->id,
            'reason' => AppointmentReason::Initial,
            'status' => AppointmentStatus::Confirmed,
            'starts_at' => now()->addMinutes(40),
            'ends_at' => now()->addMinutes(70),
            'meeting_channel' => 'Google Meet',
            'meeting_url' => 'https://meet.google.com/lokasiq-demo',
            'requested_at' => now()->subDay(),
            'confirmed_at' => now()->subHours(12),
        ]);

        // Proposed (unconfirmed) appointment starting in 30 minutes -> must NOT remind
        ConsultationAppointment::query()->create([
            'consultation_id' => $consultation->id,
            'assignment_id' => $assignment->id,
            'scheduled_by' => $admin->id,
            'reason' => AppointmentReason::StandardReschedule,
            'status' => AppointmentStatus::Proposed,
            'starts_at' => now()->addMinutes(30),
            'ends_at' => now()->addMinutes(60),
            'requested_at' => now()->subHours(2),
        ]);

        $this->artisan('lokasiq:send-consultation-reminders', ['--sync' => true])->assertExitCode(0);
        $this->artisan('lokasiq:send-consultation-reminders', ['--sync' => true])->assertExitCode(0);

        Notification::assertSentToTimes($customer, ConsultationReminderNotification::class, 1);
        Notification::assertSentToTimes($partner, ConsultationReminderNotification::class, 1);
    }

    public function test_commands_dispatch_queued_jobs_and_area_send_triggers_milestone_email(): void
    {
        Queue::fake();
        Notification::fake();

        $this->artisan('lokasiq:process-partner-offers')->assertExitCode(0);
        $this->artisan('lokasiq:process-area-deadlines')->assertExitCode(0);
        $this->artisan('lokasiq:monitor-sla')->assertExitCode(0);
        $this->artisan('lokasiq:send-consultation-reminders')->assertExitCode(0);

        Queue::assertPushed(ProcessExpiredPartnerOffersJob::class);
        Queue::assertPushed(ProcessAreaChoiceDeadlinesJob::class);
        Queue::assertPushed(MonitorOrderSlaJob::class);
        Queue::assertPushed(SendConsultationRemindersJob::class);

        // Verify transactional milestone email when Admin sends curated areas
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $order = $this->createOrderWithBrief($customer, OrderStatus::PreparingAreas);

        $area = Area::factory()->create([
            'code' => 'jaksel-tebet',
            'name' => 'Koridor Tebet',
            'city' => 'Jakarta Selatan',
            'status' => AreaStatus::Active,
            'created_by' => $admin->id,
        ]);
        AreaVersion::factory()->create([
            'area_id' => $area->id,
            'version' => 1,
            'name' => 'Koridor Tebet',
            'city' => 'Jakarta Selatan',
            'created_by' => $admin->id,
        ]);

        $service = app(OrderAreaRecommendationService::class);
        $drafts = $service->generateDraftCandidates($admin, $order, [$area->id]);
        $service->sendRecommendations($admin, $order, [$drafts->first()->id]);

        Notification::assertSentTo(
            $customer,
            OrderMilestoneNotification::class,
            static fn (OrderMilestoneNotification $n): bool => $n->milestone === 'areas_sent'
        );
    }

    private function createOrderWithBrief(User $customer, OrderStatus $status): Order
    {
        $package = Package::factory()->create();
        $brief = Brief::factory()->create(['customer_id' => $customer->id]);
        $briefVersion = BriefVersion::factory()->create([
            'brief_id' => $brief->id,
            'version' => 1,
            'concept' => CoffeeConcept::Takeaway,
            'requirements' => [
                'cities' => ['Jakarta Selatan'],
                'annual_rent_budget_idr' => 150_000_000,
            ],
        ]);

        return Order::factory()->create([
            'customer_id' => $customer->id,
            'package_id' => $package->id,
            'brief_id' => $brief->id,
            'current_brief_version_id' => $briefVersion->id,
            'status' => $status,
        ]);
    }
}
