<?php

namespace App\Services\Admin;

use App\Enums\OrderAreaStatus;
use App\Enums\OrderPropertyStage;
use App\Enums\OrderStatus;
use App\Enums\VerificationStatus;
use App\Enums\WorkEventType;
use App\Models\AuditEvent;
use App\Models\Order;
use App\Models\OrderArea;
use App\Models\OrderProperty;
use App\Models\Property;
use App\Models\PropertyListing;
use App\Models\PropertyVerification;
use App\Models\User;
use App\Models\WorkEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderPropertyService
{
    /**
     * Explicitly record the real start of property search on the property_search component (FR-18, FR-25, AC-28).
     */
    public function startPropertySearch(User $admin, Order $order, ?string $notes = null): WorkEvent
    {
        $this->ensureAdmin($admin);

        return DB::transaction(function () use ($admin, $order, $notes): WorkEvent {
            $lockedOrder = Order::query()
                ->with(['components', 'selectedOrderAreas'])
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->selectedOrderAreas->isEmpty()) {
                throw ValidationException::withMessages([
                    'order' => 'Pencarian properti tidak dapat dimulai sebelum pelanggan memilih minimal satu area.',
                ]);
            }

            if (! in_array($lockedOrder->status, [OrderStatus::AwaitingAreaChoice, OrderStatus::SearchingProperties], true)) {
                throw ValidationException::withMessages([
                    'order' => 'Status pesanan tidak mengizinkan dimulainya pencarian properti.',
                ]);
            }

            $searchComponent = $lockedOrder->components->firstWhere('code', 'property_search');

            if ($searchComponent === null) {
                throw ValidationException::withMessages([
                    'order' => 'Komponen pencarian properti tidak ditemukan pada snapshot pesanan.',
                ]);
            }

            $existingStart = WorkEvent::query()
                ->where('order_component_id', $searchComponent->id)
                ->where('event_type', WorkEventType::Started->value)
                ->first();

            if ($existingStart !== null) {
                return $existingStart;
            }

            $now = now();

            $workEvent = WorkEvent::query()->create([
                'order_component_id' => $searchComponent->id,
                'actor_id' => $admin->id,
                'event_type' => WorkEventType::Started,
                'occurred_at' => $now,
                'recorded_at' => $now,
                'notes' => $notes ?? 'Pencarian dan verifikasi properti dimulai oleh admin.',
            ]);

            $lockedOrder->update([
                'status' => OrderStatus::SearchingProperties,
            ]);

            AuditEvent::record(
                eventType: 'property_search.started',
                actor: $admin,
                subject: $workEvent,
                orderId: $lockedOrder->id,
                payload: [
                    'order_component_id' => $searchComponent->id,
                    'occurred_at' => $now->toIso8601String(),
                ],
            );

            return $workEvent;
        });
    }

    /**
     * Attach a physical property unit to an order under a chosen primary area (FR-30, AC-36, AC-39).
     */
    public function attachCandidate(
        User $admin,
        Order $order,
        Property $property,
        OrderArea $primaryOrderArea,
    ): OrderProperty {
        $this->ensureAdmin($admin);

        return DB::transaction(function () use ($admin, $order, $property, $primaryOrderArea): OrderProperty {
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($lockedOrder->status, [OrderStatus::SearchingProperties, OrderStatus::InPartnerReview], true)) {
                throw ValidationException::withMessages([
                    'order' => 'Mulai tahap pencarian properti terlebih dahulu sebelum menambahkan kandidat.',
                ]);
            }

            // Enforce same-order ownership & customer-selected zone (AC-39).
            if ($primaryOrderArea->order_id !== $lockedOrder->id) {
                throw ValidationException::withMessages([
                    'order_area_id' => 'Zona utama harus berasal dari pesanan yang sama.',
                ]);
            }

            if ($primaryOrderArea->status !== OrderAreaStatus::Selected) {
                throw ValidationException::withMessages([
                    'order_area_id' => 'Kandidat properti hanya boleh ditautkan ke area yang sudah dipilih pelanggan.',
                ]);
            }

            // Enforce physical unit deduplication per order (AC-36).
            $alreadyAttached = OrderProperty::query()
                ->where('order_id', $lockedOrder->id)
                ->where('property_id', $property->id)
                ->exists();

            if ($alreadyAttached) {
                throw ValidationException::withMessages([
                    'property_id' => 'Unit fisik properti ini sudah terdaftar sebagai kandidat pada pesanan yang sama.',
                ]);
            }

            $orderProperty = OrderProperty::query()->create([
                'order_id' => $lockedOrder->id,
                'property_id' => $property->id,
                'order_area_id' => $primaryOrderArea->id,
                'stage' => OrderPropertyStage::Sourced,
                'added_by' => $admin->id,
            ]);

            $lockedOrder->bumpAnalysisInputRevision();

            AuditEvent::record(
                eventType: 'order_property.attached',
                actor: $admin,
                subject: $orderProperty,
                orderId: $lockedOrder->id,
                payload: [
                    'property_id' => $property->id,
                    'order_area_id' => $primaryOrderArea->id,
                ],
            );

            return $orderProperty->load(['property', 'primaryArea.areaVersion']);
        });
    }

    /**
     * Record an append-only, order-scoped verification row for an order property candidate.
     *
     * Enforces:
     * - Listing belongs to the exact same physical property (AC-39 / PRD 10.8)
     * - Per-order isolation (AC-37)
     * - Mandatory criteria evaluation where unknown/null never passes (FR-08 / AC-02)
     * - Immutable property snapshot with customer-safe contact rules (FR-31 / AC-38)
     *
     * @param  array<string, mixed>  $data
     */
    public function recordVerification(
        User $admin,
        OrderProperty $orderProperty,
        PropertyListing $listing,
        array $data,
    ): PropertyVerification {
        $this->ensureAdmin($admin);

        return DB::transaction(function () use ($admin, $orderProperty, $listing, $data): PropertyVerification {
            $lockedCandidate = OrderProperty::query()
                ->with(['order.currentBriefVersion', 'property'])
                ->whereKey($orderProperty->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($listing->property_id !== $lockedCandidate->property_id) {
                throw ValidationException::withMessages([
                    'property_listing_id' => 'Listing yang dirujuk harus berasal dari unit fisik properti yang sama.',
                ]);
            }

            $status = VerificationStatus::from((string) $data['status']);
            $rentPeriod = (string) ($data['rent_period'] ?? 'yearly');
            $quotedRent = isset($data['quoted_rent_idr']) ? (int) $data['quoted_rent_idr'] : null;
            [$annualRent, $conversionRule] = $this->normalizeAnnualRent($quotedRent, $rentPeriod);
            $areaSqm = isset($data['area_sqm']) ? (float) $data['area_sqm'] : null;

            $requirements = $lockedCandidate->order->currentBriefVersion?->requirements ?? [];
            [$mandatoryChecks, $mandatoryPassed] = $this->evaluateMandatoryCriteria(
                requirements: $requirements,
                annualRentIdr: $annualRent,
                areaSqm: $areaSqm,
                providedChecks: is_array($data['mandatory_checks'] ?? null) ? $data['mandatory_checks'] : [],
            );

            $property = $lockedCandidate->property;
            $snapshot = [
                'canonical_code' => $property->canonical_code,
                'name' => $property->name,
                'address' => $property->address,
                'city' => $property->city,
                'unit_reference' => $property->unit_reference,
                'latitude' => $property->latitude,
                'longitude' => $property->longitude,
                'coordinate_precision' => $property->coordinate_precision->value,
                'requires_estimate_disclaimer' => $property->coordinate_precision->requiresEstimateDisclaimer(),
                'listing_id' => $listing->id,
                'data_source_name' => $listing->dataSource?->name,
                'contact' => $listing->shareableContactSnapshot(),
            ];

            $verification = PropertyVerification::query()->create([
                'order_property_id' => $lockedCandidate->id,
                'property_listing_id' => $listing->id,
                'verified_by' => $admin->id,
                'status' => $status,
                'quoted_rent_idr' => $quotedRent,
                'rent_period' => $rentPeriod,
                'annual_rent_idr' => $annualRent,
                'conversion_rule' => $conversionRule,
                'area_sqm' => $areaSqm,
                'mandatory_checks' => $mandatoryChecks,
                'mandatory_passed' => $mandatoryPassed,
                'verification_method' => $data['verification_method'] ?? null,
                'respondent_name' => $data['respondent_name'] ?? null,
                'verified_at' => $data['verified_at'] ?? now(),
                'limitations_note' => $data['limitations_note'] ?? null,
                'property_snapshot' => $snapshot,
                'recorded_at' => now(),
            ]);

            $newStage = match ($status) {
                VerificationStatus::ConfirmedAvailable => $mandatoryPassed
                    ? OrderPropertyStage::Verified
                    : OrderPropertyStage::Rejected,
                VerificationStatus::Unavailable, VerificationStatus::Expired => OrderPropertyStage::Rejected,
                VerificationStatus::Found, VerificationStatus::Unconfirmed => OrderPropertyStage::Verifying,
            };

            $rejectionReason = match (true) {
                $status === VerificationStatus::Unavailable => 'Unit dinyatakan tidak tersedia oleh pihak listing.',
                $status === VerificationStatus::Expired => 'Konfirmasi ketersediaan sudah kedaluwarsa.',
                $status === VerificationStatus::ConfirmedAvailable && ! $mandatoryPassed => 'Unit tidak memenuhi seluruh kriteria wajib brief.',
                default => null,
            };

            $lockedCandidate->update([
                'stage' => $newStage,
                'rejection_reason' => $rejectionReason,
            ]);

            $lockedCandidate->order->bumpAnalysisInputRevision();

            AuditEvent::record(
                eventType: 'property_verification.recorded',
                actor: $admin,
                subject: $verification,
                orderId: $lockedCandidate->order_id,
                payload: [
                    'order_property_id' => $lockedCandidate->id,
                    'property_listing_id' => $listing->id,
                    'status' => $status->value,
                    'mandatory_passed' => $mandatoryPassed,
                    'eligible_for_fulfillment' => $verification->isEligibleForFulfillment(),
                ],
            );

            return $verification->load(['orderProperty.property', 'listing']);
        });
    }

    /**
     * @return array{0: int|null, 1: string|null}
     */
    private function normalizeAnnualRent(?int $quotedRent, string $rentPeriod): array
    {
        if ($quotedRent === null) {
            return [null, null];
        }

        return match ($rentPeriod) {
            'monthly' => [$quotedRent * 12, 'monthly_x_12'],
            'quarterly' => [$quotedRent * 4, 'quarterly_x_4'],
            'yearly' => [$quotedRent, 'yearly_direct'],
            default => throw ValidationException::withMessages([
                'rent_period' => 'Periode sewa harus monthly, quarterly, atau yearly.',
            ]),
        };
    }

    /**
     * Evaluate mandatory brief requirements. Unknown/null values NEVER pass (FR-08 & AC-02).
     *
     * @param  array<string, mixed>  $requirements
     * @param  array<string, mixed>  $providedChecks
     * @return array{0: array<string, mixed>, 1: bool}
     */
    private function evaluateMandatoryCriteria(
        array $requirements,
        ?int $annualRentIdr,
        ?float $areaSqm,
        array $providedChecks,
    ): array {
        $results = [];
        $allPassed = true;

        $maxBudget = isset($requirements['annual_rent_budget_idr'])
            ? (int) $requirements['annual_rent_budget_idr']
            : null;

        if ($maxBudget !== null) {
            $budgetPassed = $annualRentIdr !== null && $annualRentIdr <= $maxBudget;
            $results['annual_rent_budget_idr'] = [
                'required_max' => $maxBudget,
                'observed' => $annualRentIdr,
                'passed' => $budgetPassed,
                'status' => $annualRentIdr === null ? 'unknown' : ($budgetPassed ? 'passed' : 'failed'),
            ];

            if (! $budgetPassed) {
                $allPassed = false;
            }
        }

        $minSizeSqm = isset($requirements['min_size_sqm'])
            ? (float) $requirements['min_size_sqm']
            : null;

        if ($minSizeSqm !== null) {
            $sizePassed = $areaSqm !== null && $areaSqm >= $minSizeSqm;
            $results['min_size_sqm'] = [
                'required_min' => $minSizeSqm,
                'observed' => $areaSqm,
                'passed' => $sizePassed,
                'status' => $areaSqm === null ? 'unknown' : ($sizePassed ? 'passed' : 'failed'),
            ];

            if (! $sizePassed) {
                $allPassed = false;
            }
        }

        $mandatoryCriteria = is_array($requirements['mandatory_criteria'] ?? null)
            ? $requirements['mandatory_criteria']
            : [];

        foreach ($mandatoryCriteria as $criterion) {
            if (! is_string($criterion) || $criterion === '') {
                continue;
            }

            $entry = $providedChecks[$criterion] ?? null;
            $passedFlag = is_array($entry) ? ($entry['passed'] ?? null) : null;
            $evidence = is_array($entry) ? trim((string) ($entry['evidence'] ?? '')) : '';

            $criterionPassed = $passedFlag === true && $evidence !== '';
            $criterionStatus = match (true) {
                $passedFlag === null => 'unknown',
                $criterionPassed => 'passed',
                default => 'failed',
            };

            $results['criteria'][$criterion] = [
                'passed' => $criterionPassed,
                'status' => $criterionStatus,
                'evidence' => $evidence !== '' ? $evidence : null,
            ];

            if (! $criterionPassed) {
                $allPassed = false;
            }
        }

        return [$results, $allPassed];
    }

    private function ensureAdmin(User $admin): void
    {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya admin yang dapat mengelola pencarian dan verifikasi properti.',
            ]);
        }
    }
}
