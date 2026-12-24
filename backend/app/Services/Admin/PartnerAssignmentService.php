<?php

namespace App\Services\Admin;

use App\Enums\PartnerAssignmentStatus;
use App\Enums\PartnerOfferStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\AuditEvent;
use App\Models\Order;
use App\Models\PartnerAssignment;
use App\Models\PartnerOffer;
use App\Models\User;
use App\Notifications\PartnerOfferEscalatedNotification;
use App\Notifications\PartnerOfferReceivedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class PartnerAssignmentService
{
    /**
     * Send an assignment offer for an order to a specific eligible partner (FR-21).
     */
    public function offerToPartner(User $admin, Order $order, User $partner, int $ttlHours = 4): PartnerOffer
    {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya admin yang dapat menawarkan penugasan kepada mitra.',
            ]);
        }

        return DB::transaction(function () use ($admin, $order, $partner, $ttlHours): PartnerOffer {
            $lockedOrder = Order::query()
                ->with('currentBriefVersion')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->expireStaleOffers($lockedOrder);

            if ($lockedOrder->activeAssignment() !== null) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan ini sudah memiliki penugasan mitra aktif. Cabut penugasan lama terlebih dahulu bila perlu mengganti.',
                ]);
            }

            $hasOpenOffer = $lockedOrder->partnerOffers()
                ->where('status', PartnerOfferStatus::Offered->value)
                ->exists();

            if ($hasOpenOffer) {
                throw ValidationException::withMessages([
                    'order' => 'Sudah ada tawaran aktif yang menunggu respons mitra untuk pesanan ini.',
                ]);
            }

            $this->assertPartnerEligible($partner, $lockedOrder);

            return $this->createOfferRow($lockedOrder, $partner, $admin, $ttlHours);
        });
    }

    /**
     * Automatically offer the order to the next available partner, or escalate to admin if none exist (AC-22).
     * Never extends customer SLA.
     */
    public function offerNextAvailablePartner(Order $order, ?User $actor = null, int $ttlHours = 4): ?PartnerOffer
    {
        return DB::transaction(function () use ($order, $actor, $ttlHours): ?PartnerOffer {
            $lockedOrder = Order::query()
                ->with('currentBriefVersion')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->expireStaleOffers($lockedOrder);

            if ($lockedOrder->activeAssignment() !== null) {
                return null;
            }

            $hasOpenOffer = $lockedOrder->partnerOffers()
                ->where('status', PartnerOfferStatus::Offered->value)
                ->exists();

            if ($hasOpenOffer) {
                return null;
            }

            $alreadyOfferedPartnerIds = $lockedOrder->partnerOffers()
                ->pluck('partner_id')
                ->all();

            $concept = $lockedOrder->currentBriefVersion?->concept?->value;

            $candidates = User::query()
                ->with('partnerProfile')
                ->where('role', UserRole::Partner->value)
                ->where('status', UserStatus::Active->value)
                ->whereNotIn('id', $alreadyOfferedPartnerIds)
                ->orderBy('id')
                ->get();

            foreach ($candidates as $candidate) {
                $profile = $candidate->partnerProfile;

                if ($profile === null || ! $profile->accepting_offers) {
                    continue;
                }

                $supported = $profile->supported_concepts ?? [];

                if ($concept !== null && $supported !== [] && ! in_array($concept, $supported, true)) {
                    continue;
                }

                $activeCount = PartnerAssignment::query()
                    ->where('partner_id', $candidate->id)
                    ->where('status', PartnerAssignmentStatus::Active->value)
                    ->count();

                if ($activeCount >= $profile->max_active_orders) {
                    continue;
                }

                return $this->createOfferRow($lockedOrder, $candidate, $actor, $ttlHours);
            }

            AuditEvent::record(
                eventType: 'partner_offer.escalated_to_admin',
                actor: $actor,
                subject: $lockedOrder,
                orderId: $lockedOrder->id,
                payload: [
                    'reason' => 'Tidak ada mitra tersedia berikutnya untuk penawaran ulang otomatis.',
                    'tried_partner_ids' => $alreadyOfferedPartnerIds,
                ],
            );

            DB::afterCommit(static function () use ($lockedOrder, $alreadyOfferedPartnerIds): void {
                $admins = User::query()
                    ->where('role', UserRole::Admin->value)
                    ->where('status', UserStatus::Active->value)
                    ->get();

                if ($admins->isNotEmpty()) {
                    Notification::send(
                        $admins,
                        new PartnerOfferEscalatedNotification($lockedOrder, $alreadyOfferedPartnerIds),
                    );
                }
            });

            return null;
        });
    }

    /**
     * Revoke an active partner assignment (AC-33 / FR-27).
     * Immediately removes operational access while keeping historical attribution & audit records intact.
     */
    public function revokeAssignment(User $admin, PartnerAssignment $assignment, string $reason): PartnerAssignment
    {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya admin yang dapat mencabut penugasan mitra.',
            ]);
        }

        return DB::transaction(function () use ($admin, $assignment, $reason): PartnerAssignment {
            $locked = PartnerAssignment::query()
                ->whereKey($assignment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== PartnerAssignmentStatus::Active) {
                throw ValidationException::withMessages([
                    'assignment' => 'Hanya penugasan berstatus aktif yang dapat dicabut.',
                ]);
            }

            $locked->update([
                'status' => PartnerAssignmentStatus::Revoked,
                'ended_at' => now(),
                'revoked_by' => $admin->id,
                'revocation_reason' => $reason,
            ]);

            AuditEvent::record(
                eventType: 'partner_assignment.revoked',
                actor: $admin,
                subject: $locked,
                orderId: $locked->order_id,
                payload: [
                    'partner_id' => $locked->partner_id,
                    'reason' => $reason,
                ],
            );

            return $locked->fresh();
        });
    }

    private function expireStaleOffers(Order $order): void
    {
        $order->partnerOffers()
            ->where('status', PartnerOfferStatus::Offered->value)
            ->where('expires_at', '<=', now())
            ->update(['status' => PartnerOfferStatus::Expired]);
    }

    private function assertPartnerEligible(User $partner, Order $order): void
    {
        if (! $partner->isPartner() || ! $partner->isActive()) {
            throw ValidationException::withMessages([
                'partner_id' => 'Akun yang dipilih bukan mitra aktif.',
            ]);
        }

        $profile = $partner->partnerProfile;

        if ($profile === null || ! $profile->accepting_offers) {
            throw ValidationException::withMessages([
                'partner_id' => 'Mitra sedang tidak menerima penawaran penugasan baru.',
            ]);
        }

        $concept = $order->currentBriefVersion?->concept?->value;
        $supported = $profile->supported_concepts ?? [];

        if ($concept !== null && $supported !== [] && ! in_array($concept, $supported, true)) {
            throw ValidationException::withMessages([
                'partner_id' => 'Mitra tidak melayani konsep usaha pada pesanan ini.',
            ]);
        }

        $activeCount = PartnerAssignment::query()
            ->where('partner_id', $partner->id)
            ->where('status', PartnerAssignmentStatus::Active->value)
            ->count();

        if ($activeCount >= $profile->max_active_orders) {
            throw ValidationException::withMessages([
                'partner_id' => 'Kapasitas penugasan aktif mitra sedang penuh.',
            ]);
        }
    }

    private function createOfferRow(Order $order, User $partner, ?User $actor, int $ttlHours): PartnerOffer
    {
        $sequence = ((int) $order->partnerOffers()->max('sequence_number')) + 1;
        $now = now();

        $offer = PartnerOffer::query()->create([
            'order_id' => $order->id,
            'partner_id' => $partner->id,
            'offered_by' => $actor?->id,
            'sequence_number' => $sequence,
            'status' => PartnerOfferStatus::Offered,
            'offered_at' => $now,
            'expires_at' => $now->copy()->addHours(max(1, $ttlHours)),
        ]);

        AuditEvent::record(
            eventType: 'partner_offer.created',
            actor: $actor,
            subject: $offer,
            orderId: $order->id,
            payload: [
                'partner_id' => $partner->id,
                'sequence_number' => $sequence,
                'expires_at' => $offer->expires_at->toIso8601String(),
            ],
        );

        DB::afterCommit(static function () use ($partner, $offer): void {
            $partner->notify(new PartnerOfferReceivedNotification($offer));
        });

        return $offer->load('partner');
    }
}
