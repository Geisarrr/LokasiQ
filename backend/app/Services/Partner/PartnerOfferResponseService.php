<?php

namespace App\Services\Partner;

use App\Enums\OrderStatus;
use App\Enums\PartnerAssignmentStatus;
use App\Enums\PartnerOfferStatus;
use App\Models\AuditEvent;
use App\Models\Order;
use App\Models\PartnerAssignment;
use App\Models\PartnerOffer;
use App\Models\User;
use App\Services\Admin\PartnerAssignmentService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PartnerOfferResponseService
{
    public function __construct(
        private readonly PartnerAssignmentService $assignmentService,
    ) {}

    /**
     * Atomically accept a valid, unexpired offer with order & capacity locking (FR-21 / AC-23).
     */
    public function accept(User $partner, PartnerOffer $offer): PartnerAssignment
    {
        if (! $partner->isPartner() || ! $partner->isActive() || $offer->partner_id !== $partner->id) {
            throw ValidationException::withMessages([
                'offer' => 'Anda tidak berwenang menerima tawaran penugasan ini.',
            ]);
        }

        $result = DB::transaction(function () use ($partner, $offer): PartnerAssignment|string {
            $lockedOrder = Order::query()
                ->whereKey($offer->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedOffer = PartnerOffer::query()
                ->whereKey($offer->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOffer->status !== PartnerOfferStatus::Offered) {
                throw ValidationException::withMessages([
                    'offer' => 'Tawaran penugasan ini sudah tidak berlaku dan tidak dapat diaktifkan ulang.',
                ]);
            }

            if ($lockedOffer->expires_at->isPast()) {
                $lockedOffer->update([
                    'status' => PartnerOfferStatus::Expired,
                ]);

                AuditEvent::record(
                    eventType: 'partner_offer.accept_rejected_expired',
                    actor: $partner,
                    subject: $lockedOffer,
                    orderId: $lockedOrder->id,
                );

                return 'expired';
            }

            if ($lockedOrder->activeAssignment() !== null) {
                throw ValidationException::withMessages([
                    'offer' => 'Pesanan ini sudah diterima oleh mitra aktif lain.',
                ]);
            }

            $profile = $partner->partnerProfile()->lockForUpdate()->first();

            if ($profile === null || ! $profile->accepting_offers) {
                throw ValidationException::withMessages([
                    'offer' => 'Profil mitra sedang tidak menerima penugasan baru.',
                ]);
            }

            $activeCount = PartnerAssignment::query()
                ->where('partner_id', $partner->id)
                ->where('status', PartnerAssignmentStatus::Active->value)
                ->count();

            if ($activeCount >= $profile->max_active_orders) {
                throw ValidationException::withMessages([
                    'offer' => 'Kapasitas penugasan aktif Anda sedang penuh.',
                ]);
            }

            $now = now();

            $lockedOffer->update([
                'status' => PartnerOfferStatus::Accepted,
                'responded_at' => $now,
            ]);

            $assignment = PartnerAssignment::query()->create([
                'order_id' => $lockedOrder->id,
                'partner_id' => $partner->id,
                'partner_offer_id' => $lockedOffer->id,
                'status' => PartnerAssignmentStatus::Active,
                'started_at' => $now,
            ]);

            if ($lockedOrder->status === OrderStatus::SearchingProperties) {
                $lockedOrder->update([
                    'status' => OrderStatus::InPartnerReview,
                ]);
            }

            AuditEvent::record(
                eventType: 'partner_offer.accepted',
                actor: $partner,
                subject: $assignment,
                orderId: $lockedOrder->id,
                payload: [
                    'offer_id' => $lockedOffer->id,
                    'assignment_id' => $assignment->id,
                ],
            );

            return $assignment->load(['order', 'partner']);
        });

        if ($result === 'expired') {
            throw ValidationException::withMessages([
                'offer' => 'Tawaran penugasan sudah kedaluwarsa dan tidak dapat diterima.',
            ]);
        }

        return $result;
    }

    /**
     * Decline an open offer and trigger sequential auto-reoffer or admin escalation (AC-22).
     *
     * @return array{offer: PartnerOffer, next_offer: ?PartnerOffer}
     */
    public function decline(User $partner, PartnerOffer $offer, string $reason): array
    {
        if (! $partner->isPartner() || $offer->partner_id !== $partner->id) {
            throw ValidationException::withMessages([
                'offer' => 'Anda tidak berwenang menolak tawaran penugasan ini.',
            ]);
        }

        $declined = DB::transaction(function () use ($partner, $offer, $reason): PartnerOffer {
            $lockedOffer = PartnerOffer::query()
                ->whereKey($offer->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOffer->status !== PartnerOfferStatus::Offered) {
                throw ValidationException::withMessages([
                    'offer' => 'Tawaran penugasan ini sudah tidak berstatus ditawarkan.',
                ]);
            }

            $lockedOffer->update([
                'status' => PartnerOfferStatus::Rejected,
                'responded_at' => now(),
                'decline_reason' => $reason,
            ]);

            AuditEvent::record(
                eventType: 'partner_offer.declined',
                actor: $partner,
                subject: $lockedOffer,
                orderId: $lockedOffer->order_id,
                payload: ['reason' => $reason],
            );

            return $lockedOffer->fresh();
        });

        $nextOffer = $this->assignmentService->offerNextAvailablePartner($declined->order, $partner);

        return [
            'offer' => $declined,
            'next_offer' => $nextOffer,
        ];
    }
}
