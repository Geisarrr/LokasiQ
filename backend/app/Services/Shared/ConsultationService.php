<?php

namespace App\Services\Shared;

use App\Enums\AppointmentReason;
use App\Enums\AppointmentStatus;
use App\Enums\ConsultationStatus;
use App\Models\AuditEvent;
use App\Models\Consultation;
use App\Models\ConsultationAppointment;
use App\Models\Order;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ConsultationService
{
    public function ensureEntitlement(Order $order): Consultation
    {
        $component = $order->components()->where('code', 'consultation')->first();

        if ($component === null) {
            throw ValidationException::withMessages([
                'order' => 'Pesanan ini tidak memiliki komponen hak konsultasi.',
            ]);
        }

        return Consultation::query()->firstOrCreate(
            ['order_id' => $order->id],
            [
                'order_component_id' => $component->id,
                'status' => ConsultationStatus::PendingCoordination,
                'duration_minutes' => 30,
            ],
        );
    }

    /**
     * Propose a 30-minute consultation slot (does NOT auto-confirm per FR-24 / AC-32).
     */
    public function proposeAppointment(
        User $admin,
        Order $order,
        CarbonInterface $startsAt,
        AppointmentReason $reason = AppointmentReason::Initial,
        ?int $replacesAppointmentId = null,
        ?string $meetingChannel = null,
        ?string $meetingUrl = null,
        ?CarbonInterface $requestedAt = null,
        ?string $changeNotes = null,
    ): ConsultationAppointment {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya admin yang mengoordinasikan dan mengusulkan jadwal konsultasi.',
            ]);
        }

        return DB::transaction(function () use (
            $admin,
            $order,
            $startsAt,
            $reason,
            $replacesAppointmentId,
            $meetingChannel,
            $meetingUrl,
            $requestedAt,
            $changeNotes,
        ): ConsultationAppointment {
            $consultation = $this->ensureEntitlement($order);
            $lockedConsultation = Consultation::query()->whereKey($consultation->id)->lockForUpdate()->firstOrFail();

            if ($lockedConsultation->status === ConsultationStatus::Completed || $lockedConsultation->status === ConsultationStatus::Refunded) {
                throw ValidationException::withMessages([
                    'consultation' => 'Hak konsultasi sudah selesai atau telah direfund.',
                ]);
            }

            $assignment = $order->activeAssignment();

            if ($assignment === null) {
                throw ValidationException::withMessages([
                    'assignment' => 'Belum ada penugasan mitra aktif untuk sesi konsultasi pesanan ini.',
                ]);
            }

            $replaces = null;

            if ($replacesAppointmentId !== null) {
                $replaces = ConsultationAppointment::query()->find($replacesAppointmentId);

                if ($replaces === null || $replaces->consultation_id !== $lockedConsultation->id) {
                    throw ValidationException::withMessages([
                        'replaces_appointment_id' => 'Jadwal yang diganti harus berasal dari konsultasi pesanan yang sama.',
                    ]);
                }
            }

            $noticeTime = $requestedAt ?? now();

            if ($reason === AppointmentReason::StandardReschedule) {
                if ($lockedConsultation->hasUsedStandardReschedule()) {
                    throw ValidationException::withMessages([
                        'reason' => 'Hak satu kali penjadwalan ulang (>=24 jam) untuk pesanan ini sudah terpakai.',
                    ]);
                }

                if ($replaces === null) {
                    throw ValidationException::withMessages([
                        'replaces_appointment_id' => 'Jadwal sebelumnya wajib dirujuk untuk penjadwalan ulang.',
                    ]);
                }

                // FR-13 & AC-18: notice must be >= 24 hours before previous confirmed start time.
                if ($noticeTime->greaterThan($replaces->starts_at->copy()->subHours(24))) {
                    throw ValidationException::withMessages([
                        'reason' => 'Permintaan penjadwalan ulang di bawah 24 jam sebelum sesi. Gunakan jalur pengecualian pelanggan (customer_exception) bila kuota masih tersedia.',
                    ]);
                }
            }

            if ($reason === AppointmentReason::CustomerException && $lockedConsultation->hasUsedCustomerException()) {
                throw ValidationException::withMessages([
                    'reason' => 'Kuota satu kali pengecualian pelanggan (<24 jam / tidak hadir) sudah digunakan.',
                ]);
            }

            $appointment = ConsultationAppointment::query()->create([
                'consultation_id' => $lockedConsultation->id,
                'assignment_id' => $assignment->id,
                'scheduled_by' => $admin->id,
                'replaces_appointment_id' => $replaces?->id,
                'reason' => $reason,
                'status' => AppointmentStatus::Proposed,
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addMinutes($lockedConsultation->duration_minutes),
                'meeting_channel' => $meetingChannel,
                'meeting_url' => $meetingUrl,
                'requested_at' => $noticeTime,
                'change_notes' => $changeNotes,
            ]);

            if ($lockedConsultation->status === ConsultationStatus::PendingCoordination) {
                $lockedConsultation->update(['status' => ConsultationStatus::Proposed]);
            }

            AuditEvent::record(
                eventType: 'consultation.appointment_proposed',
                actor: $admin,
                subject: $appointment,
                orderId: $order->id,
                payload: [
                    'reason' => $reason->value,
                    'starts_at' => $startsAt->toIso8601String(),
                ],
            );

            return $appointment;
        });
    }

    /**
     * Confirm a proposed appointment after customer & partner agreement (AC-18, AC-29, AC-32, AC-34, AC-41).
     * Quota is ONLY consumed upon confirmation, and confirmed_at is NEVER cleared later.
     */
    public function confirmAppointment(User $admin, ConsultationAppointment $appointment): ConsultationAppointment
    {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya admin yang mengonfirmasi kesepakatan jadwal konsultasi.',
            ]);
        }

        return DB::transaction(function () use ($admin, $appointment): ConsultationAppointment {
            $lockedConsultation = Consultation::query()
                ->whereKey($appointment->consultation_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedAppointment = ConsultationAppointment::query()
                ->whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedAppointment->status === AppointmentStatus::Confirmed) {
                return $lockedAppointment;
            }

            if ($lockedAppointment->status !== AppointmentStatus::Proposed) {
                throw ValidationException::withMessages([
                    'appointment' => 'Hanya jadwal berstatus usulan yang dapat dikonfirmasi.',
                ]);
            }

            // Re-verify quotas atomically under lock (AC-41).
            if ($lockedAppointment->reason === AppointmentReason::StandardReschedule && $lockedConsultation->hasUsedStandardReschedule()) {
                throw ValidationException::withMessages([
                    'reason' => 'Hak penjadwalan ulang (>=24 jam) sudah digunakan.',
                ]);
            }

            if ($lockedAppointment->reason === AppointmentReason::CustomerException && $lockedConsultation->hasUsedCustomerException()) {
                throw ValidationException::withMessages([
                    'reason' => 'Kuota pengecualian pelanggan (<24 jam / tidak hadir) sudah digunakan.',
                ]);
            }

            // Cancel any prior confirmed appointment WITHOUT clearing its confirmed_at (PRD 10.6).
            ConsultationAppointment::query()
                ->where('consultation_id', $lockedConsultation->id)
                ->where('status', AppointmentStatus::Confirmed->value)
                ->update(['status' => AppointmentStatus::Cancelled]);

            $now = now();

            $lockedAppointment->update([
                'status' => AppointmentStatus::Confirmed,
                'customer_confirmed_at' => $now,
                'partner_confirmed_at' => $now,
                'confirmed_at' => $now,
            ]);

            $lockedConsultation->update([
                'status' => ConsultationStatus::Confirmed,
            ]);

            AuditEvent::record(
                eventType: 'consultation.appointment_confirmed',
                actor: $admin,
                subject: $lockedAppointment,
                orderId: $lockedConsultation->order_id,
                payload: [
                    'reason' => $lockedAppointment->reason->value,
                    'starts_at' => $lockedAppointment->starts_at->toIso8601String(),
                ],
            );

            return $lockedAppointment->fresh();
        });
    }

    /**
     * Mark a confirmed consultation as completed with summary notes by the active partner (FR-24).
     */
    public function completeAppointment(User $partner, ConsultationAppointment $appointment, string $summaryNotes): ConsultationAppointment
    {
        return DB::transaction(function () use ($partner, $appointment, $summaryNotes): ConsultationAppointment {
            $lockedAppointment = ConsultationAppointment::query()
                ->with('consultation.order')
                ->whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $order = $lockedAppointment->consultation->order;
            $activeAssignment = $order->activeAssignment();

            if (! $partner->isPartner() || $activeAssignment === null || $activeAssignment->partner_id !== $partner->id) {
                throw ValidationException::withMessages([
                    'role' => 'Hanya mitra aktif yang ditugaskan yang dapat menyelesaikan dan mengisi ringkasan sesi konsultasi.',
                ]);
            }

            if ($lockedAppointment->status !== AppointmentStatus::Confirmed) {
                throw ValidationException::withMessages([
                    'appointment' => 'Hanya jadwal terkonfirmasi yang dapat ditandai selesai.',
                ]);
            }

            $now = now();

            $lockedAppointment->update([
                'status' => AppointmentStatus::Completed,
                'attended_at' => $now,
                'summary_notes' => $summaryNotes,
            ]);

            $lockedAppointment->consultation->update([
                'status' => ConsultationStatus::Completed,
                'completed_at' => $now,
            ]);

            AuditEvent::record(
                eventType: 'consultation.completed',
                actor: $partner,
                subject: $lockedAppointment,
                orderId: $order->id,
            );

            return $lockedAppointment->fresh();
        });
    }

    /**
     * Record partner cancellation/no-show without consuming any customer reschedule quota (FR-26 / AC-30 / AC-34).
     */
    public function recordPartnerFailure(User $admin, ConsultationAppointment $appointment, string $notes): ConsultationAppointment
    {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya admin yang dapat mencatat pembatalan/ketidakhadiran mitra.',
            ]);
        }

        return DB::transaction(function () use ($admin, $appointment, $notes): ConsultationAppointment {
            $locked = ConsultationAppointment::query()
                ->with('consultation')
                ->whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $locked->update([
                'status' => AppointmentStatus::PartnerFailed,
                'change_notes' => $notes,
            ]);

            $locked->consultation->update([
                'status' => ConsultationStatus::PartnerFailed,
            ]);

            AuditEvent::record(
                eventType: 'consultation.partner_failed',
                actor: $admin,
                subject: $locked,
                orderId: $locked->consultation->order_id,
                payload: ['notes' => $notes],
            );

            return $locked->fresh();
        });
    }
}
