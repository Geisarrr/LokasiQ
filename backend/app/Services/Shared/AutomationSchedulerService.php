<?php

namespace App\Services\Shared;

use App\Enums\AppointmentStatus;
use App\Enums\OrderStatus;
use App\Enums\PartnerOfferStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\AuditEvent;
use App\Models\ConsultationAppointment;
use App\Models\Order;
use App\Models\PartnerOffer;
use App\Models\User;
use App\Notifications\AreaChoiceReminderNotification;
use App\Notifications\ConsultationReminderNotification;
use App\Notifications\SlaDeadlineAlertNotification;
use App\Services\Admin\PartnerAssignmentService;
use App\Services\Admin\RefundEngineService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class AutomationSchedulerService
{
    public function __construct(
        private readonly PartnerAssignmentService $partnerAssignmentService,
        private readonly RefundEngineService $refundEngineService,
    ) {}

    /**
     * Expire overdue open partner offers and automatically trigger sequential re-offer or admin escalation (FR-21 / AC-22).
     * Never extends customer SLA deadlines.
     *
     * @return array{expired_count: int, reoffered_count: int, escalated_count: int}
     */
    public function processExpiredPartnerOffers(): array
    {
        $now = now();
        $expiredOfferIds = PartnerOffer::query()
            ->where('status', PartnerOfferStatus::Offered->value)
            ->where('expires_at', '<=', $now)
            ->orderBy('id')
            ->pluck('id')
            ->all();

        $expiredCount = 0;
        $reofferedCount = 0;
        $escalatedCount = 0;

        foreach ($expiredOfferIds as $offerId) {
            $order = DB::transaction(function () use ($offerId, $now): ?Order {
                $lockedOffer = PartnerOffer::query()
                    ->with('order')
                    ->whereKey($offerId)
                    ->lockForUpdate()
                    ->first();

                if ($lockedOffer === null || $lockedOffer->status !== PartnerOfferStatus::Offered || $lockedOffer->expires_at->gt($now)) {
                    return null;
                }

                $lockedOffer->update([
                    'status' => PartnerOfferStatus::Expired,
                ]);

                AuditEvent::record(
                    eventType: 'partner_offer.expired',
                    actor: null,
                    subject: $lockedOffer,
                    orderId: $lockedOffer->order_id,
                    payload: [
                        'offer_id' => $lockedOffer->id,
                        'partner_id' => $lockedOffer->partner_id,
                        'sequence_number' => $lockedOffer->sequence_number,
                    ],
                );

                return $lockedOffer->order;
            });

            if ($order === null) {
                continue;
            }

            $expiredCount++;

            $ttlHours = (int) config('lokasiq.automation.partner_offer_ttl_hours', 4);
            $nextOffer = $this->partnerAssignmentService->offerNextAvailablePartner($order, null, $ttlHours);

            if ($nextOffer !== null) {
                $reofferedCount++;
            } else {
                $escalatedCount++;
            }
        }

        return [
            'expired_count' => $expiredCount,
            'reoffered_count' => $reofferedCount,
            'escalated_count' => $escalatedCount,
        ];
    }

    /**
     * Send area-choice deadline reminders and handle missed deadlines per AC-09:
     * - Never auto-selects areas for the customer.
     * - Proposes a full refund in PendingApproval status idempotently for Admin approval.
     *
     * @return array{reminders_sent: int, expired_handled: int, refunds_proposed: int}
     */
    public function processAreaChoiceRemindersAndDeadlines(): array
    {
        $now = now();
        $reminderWindowHours = max(1, (int) config('lokasiq.automation.area_choice_reminder_before_hours', 2));
        $reminderHorizon = $now->copy()->addHours($reminderWindowHours);

        $remindersSent = 0;
        $expiredHandled = 0;
        $refundsProposed = 0;

        // 1. Send upcoming deadline reminders (idempotent per order)
        $upcomingOrders = Order::query()
            ->with('customer')
            ->where('status', OrderStatus::AwaitingAreaChoice->value)
            ->whereNotNull('area_choice_due_at')
            ->where('area_choice_due_at', '>', $now)
            ->where('area_choice_due_at', '<=', $reminderHorizon)
            ->get();

        foreach ($upcomingOrders as $order) {
            if ($this->hasAuditEvent($order->id, 'reminder.area_choice_sent')) {
                continue;
            }

            if ($order->selectedOrderAreas()->exists()) {
                continue;
            }

            AuditEvent::record(
                eventType: 'reminder.area_choice_sent',
                actor: null,
                subject: $order,
                orderId: $order->id,
                payload: [
                    'area_choice_due_at' => $order->area_choice_due_at?->toIso8601String(),
                ],
            );

            if ($order->customer !== null) {
                $order->customer->notify(new AreaChoiceReminderNotification($order, 'reminder'));
            }

            $remindersSent++;
        }

        // 2. Handle missed area-choice deadlines (AC-09)
        $overdueOrders = Order::query()
            ->with(['customer', 'components'])
            ->where('status', OrderStatus::AwaitingAreaChoice->value)
            ->whereNotNull('area_choice_due_at')
            ->where('area_choice_due_at', '<=', $now)
            ->get();

        $admins = $this->activeAdmins();

        foreach ($overdueOrders as $order) {
            if ($this->hasAuditEvent($order->id, 'order.area_choice_expired')) {
                continue;
            }

            if ($order->selectedOrderAreas()->exists()) {
                continue;
            }

            $proposedRefundId = null;

            // AC-09: never auto-select areas; propose full refund in pending_approval if paid.
            if ($order->allocatedPayment() !== null && $order->components->isNotEmpty()) {
                $allocations = [];

                foreach ($order->components as $component) {
                    if ($component->price_idr > 0) {
                        $allocations[$component->id] = $component->price_idr;
                    }
                }

                if ($allocations !== []) {
                    $refund = $this->refundEngineService->proposeRefund(
                        order: $order,
                        triggerReason: 'Pelanggan tidak memilih area hingga batas waktu (AC-09 — refund penuh otomatis menunggu persetujuan Admin).',
                        componentAllocations: $allocations,
                        proposer: null,
                        supportRequest: null,
                        idempotencyKey: "AC09-AREA-TIMEOUT-{$order->id}",
                    );
                    $proposedRefundId = $refund->id;
                    $refundsProposed++;
                }
            }

            AuditEvent::record(
                eventType: 'order.area_choice_expired',
                actor: null,
                subject: $order,
                orderId: $order->id,
                payload: [
                    'area_choice_due_at' => $order->area_choice_due_at?->toIso8601String(),
                    'proposed_refund_id' => $proposedRefundId,
                    'auto_selected_areas' => false,
                ],
            );

            if ($order->customer !== null) {
                $order->customer->notify(new AreaChoiceReminderNotification($order, 'expired'));
            }

            if ($admins->isNotEmpty()) {
                Notification::send($admins, new AreaChoiceReminderNotification($order, 'expired'));
            }

            $expiredHandled++;
        }

        return [
            'reminders_sent' => $remindersSent,
            'expired_handled' => $expiredHandled,
            'refunds_proposed' => $refundsProposed,
        ];
    }

    /**
     * Monitor active orders approaching or breaching report SLA deadlines and alert Admin + active Partner once per threshold.
     *
     * @return array{warnings_sent: int, breaches_sent: int}
     */
    public function processSlaMonitoringAlerts(): array
    {
        $now = now();
        $warningWindowHours = max(1, (int) config('lokasiq.automation.sla_warning_before_hours', 4));
        $warningHorizon = $now->copy()->addHours($warningWindowHours);

        $activeStatuses = [
            OrderStatus::PreparingAreas->value,
            OrderStatus::AwaitingAreaChoice->value,
            OrderStatus::SearchingProperties->value,
            OrderStatus::InPartnerReview->value,
        ];

        $orders = Order::query()
            ->whereIn('status', $activeStatuses)
            ->whereNotNull('current_report_due_at')
            ->where('current_report_due_at', '<=', $warningHorizon)
            ->get();

        $admins = $this->activeAdmins();
        $warningsSent = 0;
        $breachesSent = 0;

        foreach ($orders as $order) {
            $isBreached = $order->current_report_due_at !== null && $order->current_report_due_at->lte($now);
            $eventType = $isBreached ? 'reminder.sla_breached_sent' : 'reminder.sla_warning_sent';
            $severity = $isBreached ? 'breached' : 'warning';

            if ($this->hasAuditEvent($order->id, $eventType)) {
                continue;
            }

            AuditEvent::record(
                eventType: $eventType,
                actor: null,
                subject: $order,
                orderId: $order->id,
                payload: [
                    'current_report_due_at' => $order->current_report_due_at?->toIso8601String(),
                    'order_status' => $order->status->value,
                ],
            );

            $recipients = $admins->values();
            $activePartner = $order->activeAssignment()?->partner;

            if ($activePartner !== null && $activePartner->isActive()) {
                $recipients = $recipients->push($activePartner)->unique('id')->values();
            }

            if ($recipients->isNotEmpty()) {
                Notification::send($recipients, new SlaDeadlineAlertNotification($order, $severity));
            }

            if ($isBreached) {
                $breachesSent++;
            } else {
                $warningsSent++;
            }
        }

        return [
            'warnings_sent' => $warningsSent,
            'breaches_sent' => $breachesSent,
        ];
    }

    /**
     * Send upcoming 30-minute consultation reminders to Customer & assigned Partner (FR-24).
     *
     * @return array{reminders_sent: int}
     */
    public function processConsultationReminders(): array
    {
        $now = now();
        $windowMinutes = max(5, (int) config('lokasiq.automation.consultation_reminder_before_minutes', 60));
        $horizon = $now->copy()->addMinutes($windowMinutes);

        $appointments = ConsultationAppointment::query()
            ->with(['consultation.order.customer', 'assignment.partner'])
            ->where('status', AppointmentStatus::Confirmed->value)
            ->where('starts_at', '>', $now)
            ->where('starts_at', '<=', $horizon)
            ->get();

        $remindersSent = 0;

        foreach ($appointments as $appointment) {
            $order = $appointment->consultation?->order;

            if ($order === null) {
                continue;
            }

            $alreadySent = AuditEvent::query()
                ->where('event_type', 'reminder.consultation_sent')
                ->where('subject_type', ConsultationAppointment::class)
                ->where('subject_id', $appointment->id)
                ->exists();

            if ($alreadySent) {
                continue;
            }

            AuditEvent::record(
                eventType: 'reminder.consultation_sent',
                actor: null,
                subject: $appointment,
                orderId: $order->id,
                payload: [
                    'appointment_id' => $appointment->id,
                    'starts_at' => $appointment->starts_at->toIso8601String(),
                ],
            );

            $recipients = collect([$order->customer, $appointment->assignment?->partner])
                ->filter(static fn (?User $u): bool => $u !== null && $u->isActive())
                ->unique('id')
                ->values();

            if ($recipients->isNotEmpty()) {
                Notification::send($recipients, new ConsultationReminderNotification($appointment));
            }

            $remindersSent++;
        }

        return [
            'reminders_sent' => $remindersSent,
        ];
    }

    private function hasAuditEvent(int $orderId, string $eventType): bool
    {
        return AuditEvent::query()
            ->where('order_id', $orderId)
            ->where('event_type', $eventType)
            ->exists();
    }

    /**
     * @return Collection<int, User>
     */
    private function activeAdmins(): Collection
    {
        return User::query()
            ->where('role', UserRole::Admin->value)
            ->where('status', UserStatus::Active->value)
            ->get();
    }
}
