<?php

namespace App\Services\Shared;

use App\Enums\ReplacementSearchStatus;
use App\Enums\SupportRequestStatus;
use App\Enums\SupportRequestType;
use App\Models\AuditEvent;
use App\Models\ConsultationAppointment;
use App\Models\Order;
use App\Models\Refund;
use App\Models\ReplacementSearch;
use App\Models\Report;
use App\Models\SupportRequest;
use App\Models\User;
use App\Services\Admin\RefundEngineService;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SupportAndReplacementService
{
    public function __construct(
        private readonly WorkingHoursCalculator $workingHoursCalculator,
        private readonly RefundEngineService $refundEngineService,
    ) {}

    /**
     * Submit a customer support request (correction, replacement, cancellation, reschedule, late_delivery).
     * Submitting a replacement request NEVER immediately consumes the one-time search right (FR-15 / AC-10 / AC-11).
     */
    public function submitRequest(
        User $customer,
        Order $order,
        SupportRequestType $type,
        string $description,
        ?int $reportId = null,
        ?int $appointmentId = null,
    ): SupportRequest {
        if (! $customer->isCustomer() || $order->customer_id !== $customer->id) {
            throw ValidationException::withMessages([
                'order' => 'Anda tidak memiliki akses mengajukan permintaan layanan untuk pesanan ini.',
            ]);
        }

        if ($reportId !== null) {
            $report = Report::query()->find($reportId);

            if ($report === null || $report->order_id !== $order->id) {
                throw ValidationException::withMessages([
                    'report_id' => 'Laporan yang dirujuk harus berasal dari pesanan yang sama.',
                ]);
            }
        }

        if ($appointmentId !== null) {
            $appointment = ConsultationAppointment::query()->with('consultation')->find($appointmentId);

            if ($appointment === null || $appointment->consultation->order_id !== $order->id) {
                throw ValidationException::withMessages([
                    'appointment_id' => 'Sesi konsultasi yang dirujuk harus berasal dari pesanan yang sama.',
                ]);
            }
        }

        return DB::transaction(function () use ($customer, $order, $type, $description, $reportId, $appointmentId): SupportRequest {
            $eligibility = [];
            $initialStatus = SupportRequestStatus::Open;

            if ($type === SupportRequestType::Replacement) {
                $withinWindow = $order->replacement_window_ends_at !== null
                    && now()->lessThanOrEqualTo($order->replacement_window_ends_at);
                $alreadyUsed = $order->replacementSearch()->exists();

                $eligibility = [
                    'within_7_day_window' => $withinWindow,
                    'replacement_window_ends_at' => $order->replacement_window_ends_at?->toIso8601String(),
                    'already_used' => $alreadyUsed,
                ];
            } elseif ($type === SupportRequestType::LateDelivery) {
                $initialStatus = SupportRequestStatus::AwaitingCustomerDecision;
                $eligibility = [
                    'original_report_due_at' => $order->original_report_due_at?->toIso8601String(),
                    'current_report_due_at' => $order->current_report_due_at?->toIso8601String(),
                ];
            }

            $request = SupportRequest::query()->create([
                'order_id' => $order->id,
                'requested_by' => $customer->id,
                'report_id' => $reportId,
                'appointment_id' => $appointmentId,
                'type' => $type,
                'status' => $initialStatus,
                'description' => trim($description),
                'eligibility_snapshot' => $eligibility,
            ]);

            AuditEvent::record(
                eventType: 'support_request.submitted',
                actor: $customer,
                subject: $request,
                orderId: $order->id,
                payload: ['type' => $type->value],
            );

            return $request;
        });
    }

    /**
     * Record explicit customer choice for late delivery: full_refund or new_deadline (FR-19 / AC-16).
     * Never overwrites original_report_due_at.
     */
    public function decideLateDelivery(
        User $customer,
        SupportRequest $supportRequest,
        string $decision,
        ?CarbonInterface $newDeadline = null,
    ): SupportRequest {
        if (! $customer->isCustomer() || $supportRequest->order->customer_id !== $customer->id) {
            throw ValidationException::withMessages([
                'order' => 'Anda tidak berwenang menetapkan keputusan keterlambatan pesanan ini.',
            ]);
        }

        if ($supportRequest->type !== SupportRequestType::LateDelivery) {
            throw ValidationException::withMessages([
                'support_request' => 'Keputusan ini hanya berlaku untuk permintaan keterlambatan laporan.',
            ]);
        }

        if (! in_array($decision, ['full_refund', 'new_deadline'], true)) {
            throw ValidationException::withMessages([
                'decision' => 'Pilihan harus berupa full_refund atau new_deadline.',
            ]);
        }

        if ($decision === 'new_deadline' && $newDeadline === null) {
            throw ValidationException::withMessages([
                'new_deadline' => 'Tenggat baru yang disepakati wajib diisi.',
            ]);
        }

        return DB::transaction(function () use ($customer, $supportRequest, $decision, $newDeadline): SupportRequest {
            $locked = SupportRequest::query()->with('order')->whereKey($supportRequest->id)->lockForUpdate()->firstOrFail();

            $locked->update([
                'customer_decision' => $decision,
                'customer_decided_at' => now(),
                'status' => SupportRequestStatus::InReview,
                'resolution_notes' => $decision === 'new_deadline'
                    ? 'Pelanggan menyetujui tenggat baru: '.$newDeadline?->toIso8601String()
                    : 'Pelanggan memilih refund penuh atas keterlambatan laporan.',
            ]);

            if ($decision === 'new_deadline' && $newDeadline !== null) {
                // Keep original_report_due_at intact! (AC-16)
                $locked->order->update([
                    'current_report_due_at' => $newDeadline,
                ]);
            }

            AuditEvent::record(
                eventType: 'support_request.late_delivery_decided',
                actor: $customer,
                subject: $locked,
                orderId: $locked->order_id,
                payload: [
                    'decision' => $decision,
                    'new_deadline' => $newDeadline?->toIso8601String(),
                ],
            );

            return $locked->fresh();
        });
    }

    /**
     * Admin verifies eligibility and explicitly starts the ONE-TIME replacement search (FR-15, AC-10, AC-11, AC-41).
     */
    public function startReplacementSearch(
        User $admin,
        SupportRequest $supportRequest,
        int $currentlyAvailableCount,
    ): ReplacementSearch {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya admin yang dapat memverifikasi dan memulai pencarian pengganti.',
            ]);
        }

        $outcome = DB::transaction(function () use ($admin, $supportRequest, $currentlyAvailableCount): ReplacementSearch|string {
            $lockedRequest = SupportRequest::query()->whereKey($supportRequest->id)->lockForUpdate()->firstOrFail();
            $lockedOrder = Order::query()->whereKey($lockedRequest->order_id)->lockForUpdate()->firstOrFail();

            if ($lockedRequest->type !== SupportRequestType::Replacement) {
                throw ValidationException::withMessages([
                    'support_request' => 'Permintaan ini bukan jenis pencarian pengganti properti.',
                ]);
            }

            $rejectionReason = null;

            if ($lockedOrder->first_report_published_at === null || $lockedOrder->replacement_window_ends_at === null) {
                $rejectionReason = 'Laporan awal belum diterbitkan sehingga jendela pengganti belum aktif.';
            } elseif ($lockedRequest->created_at->greaterThan($lockedOrder->replacement_window_ends_at)) {
                $rejectionReason = 'Permintaan diajukan di luar jendela 7 hari kalender sejak laporan awal terbit.';
            } elseif ($currentlyAvailableCount >= (int) config('lokasiq.min_fulfillment_properties', 2)) {
                $rejectionReason = 'Jumlah properti tersedia masih memenuhi minimum 2 kandidat.';
            } elseif (ReplacementSearch::query()->where('order_id', $lockedOrder->id)->exists()) {
                $rejectionReason = 'Hak satu kali pencarian pengganti untuk pesanan ini sudah digunakan.';
            }

            if ($rejectionReason !== null) {
                $lockedRequest->update([
                    'status' => SupportRequestStatus::Rejected,
                    'resolution_notes' => $rejectionReason,
                    'resolved_by' => $admin->id,
                    'resolved_at' => now(),
                ]);

                AuditEvent::record(
                    eventType: 'replacement_search.rejected',
                    actor: $admin,
                    subject: $lockedRequest,
                    orderId: $lockedOrder->id,
                    payload: ['reason' => $rejectionReason],
                );

                return $rejectionReason;
            }

            $startedAt = now();
            $dueAt = $this->workingHoursCalculator->addWorkingHours($startedAt, 24);

            $search = ReplacementSearch::query()->create([
                'order_id' => $lockedOrder->id,
                'support_request_id' => $lockedRequest->id,
                'status' => ReplacementSearchStatus::InProgress,
                'available_snapshot' => [
                    'currently_available_count' => $currentlyAvailableCount,
                    'evaluated_at' => $startedAt->toIso8601String(),
                ],
                'started_by' => $admin->id,
                'started_at' => $startedAt,
                'due_at' => $dueAt,
            ]);

            $lockedRequest->update([
                'status' => SupportRequestStatus::InProgress,
            ]);

            AuditEvent::record(
                eventType: 'replacement_search.started',
                actor: $admin,
                subject: $search,
                orderId: $lockedOrder->id,
                payload: [
                    'currently_available_count' => $currentlyAvailableCount,
                    'due_at' => $dueAt->toIso8601String(),
                ],
            );

            return $search;
        });

        if (is_string($outcome)) {
            throw ValidationException::withMessages([
                'replacement' => $outcome,
            ]);
        }

        return $outcome;
    }

    /**
     * Complete a replacement search. On failure, automatically propose a PendingApproval refund for
     * the locked `property_search` checkout component (FR-15 / AC-17 / AC-31).
     *
     * @return array{search: ReplacementSearch, proposed_refund: ?Refund}
     */
    public function completeReplacementSearch(
        User $admin,
        ReplacementSearch $search,
        bool $fulfilled,
        string $outcomeNotes,
    ): array {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya admin yang dapat menyelesaikan status pencarian pengganti.',
            ]);
        }

        $updatedSearch = DB::transaction(function () use ($admin, $search, $fulfilled, $outcomeNotes): ReplacementSearch {
            $locked = ReplacementSearch::query()
                ->with(['order', 'supportRequest'])
                ->whereKey($search->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== ReplacementSearchStatus::InProgress) {
                throw ValidationException::withMessages([
                    'replacement_search' => 'Pencarian pengganti ini sudah selesai diproses.',
                ]);
            }

            $now = now();

            $locked->update([
                'status' => $fulfilled ? ReplacementSearchStatus::Fulfilled : ReplacementSearchStatus::Failed,
                'completed_at' => $now,
                'outcome_notes' => $outcomeNotes,
            ]);

            $locked->supportRequest->update([
                'status' => SupportRequestStatus::Resolved,
                'resolution_notes' => $outcomeNotes,
                'resolved_by' => $admin->id,
                'resolved_at' => $now,
            ]);

            AuditEvent::record(
                eventType: $fulfilled ? 'replacement_search.fulfilled' : 'replacement_search.failed',
                actor: $admin,
                subject: $locked,
                orderId: $locked->order_id,
                payload: ['notes' => $outcomeNotes],
            );

            return $locked->fresh()->load(['order.components', 'supportRequest']);
        });

        $proposedRefund = null;

        if (! $fulfilled) {
            $searchComponent = $updatedSearch->order->components->firstWhere('code', 'property_search');

            if ($searchComponent !== null) {
                $proposedRefund = $this->refundEngineService->proposeRefund(
                    order: $updatedSearch->order,
                    triggerReason: 'replacement_search_failed',
                    componentAllocations: [$searchComponent->id => $searchComponent->price_idr],
                    proposer: $admin,
                    supportRequest: $updatedSearch->supportRequest,
                    idempotencyKey: "REF-REPL-{$updatedSearch->order_id}-{$updatedSearch->id}",
                );
            }
        }

        return [
            'search' => $updatedSearch,
            'proposed_refund' => $proposedRefund,
        ];
    }
}
