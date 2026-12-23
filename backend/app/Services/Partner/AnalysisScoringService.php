<?php

namespace App\Services\Partner;

use App\Enums\AnalysisStatus;
use App\Enums\CriterionDirection;
use App\Models\Analysis;
use App\Models\AnalysisCriterion;
use App\Models\AuditEvent;
use App\Models\CandidateAssessment;
use App\Models\Order;
use App\Models\OrderProperty;
use App\Models\PartnerAssignment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AnalysisScoringService
{
    /**
     * Create a new draft analysis version (or update an unpublished draft) with partner-defined criteria.
     *
     * @param  array<string, mixed>  $data
     */
    public function saveCriteria(User $partner, Order $order, array $data, ?Analysis $analysis = null): Analysis
    {
        return DB::transaction(function () use ($partner, $order, $data, $analysis): Analysis {
            $lockedOrder = Order::query()
                ->with(['currentBriefVersion', 'orderProperties.latestVerification'])
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $assignment = $this->requireActiveAssignment($partner, $lockedOrder);

            $criteria = $data['criteria'] ?? [];

            if (! is_array($criteria) || $criteria === []) {
                throw ValidationException::withMessages([
                    'criteria' => 'Minimal satu kriteria penilaian harus ditetapkan mitra.',
                ]);
            }

            $this->validateCriteriaWeights($criteria);

            if ($analysis !== null) {
                $lockedAnalysis = Analysis::query()->whereKey($analysis->id)->lockForUpdate()->firstOrFail();

                if ($lockedAnalysis->order_id !== $lockedOrder->id || $lockedAnalysis->assignment_id !== $assignment->id) {
                    throw ValidationException::withMessages([
                        'analysis' => 'Analisis ini bukan milik penugasan aktif Anda.',
                    ]);
                }

                if ($lockedAnalysis->status === AnalysisStatus::Published) {
                    throw ValidationException::withMessages([
                        'analysis' => 'Analisis yang sudah diterbitkan tidak dapat diubah; buat versi analisis baru untuk koreksi/pengganti.',
                    ]);
                }

                $lockedAnalysis->update([
                    'brief_version_id' => $lockedOrder->current_brief_version_id,
                    'input_revision' => $lockedOrder->analysis_input_revision,
                    'status' => AnalysisStatus::Draft,
                    'primary_radius_meters' => (int) ($data['primary_radius_meters'] ?? $lockedAnalysis->primary_radius_meters),
                    'partner_rationale' => $data['partner_rationale'] ?? $lockedAnalysis->partner_rationale,
                    'assumptions_notes' => $data['assumptions_notes'] ?? $lockedAnalysis->assumptions_notes,
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                    'input_digest' => $this->computeInputDigest($lockedOrder),
                ]);
            } else {
                $nextVersion = ((int) $lockedOrder->analyses()->max('version')) + 1;

                $lockedAnalysis = Analysis::query()->create([
                    'order_id' => $lockedOrder->id,
                    'assignment_id' => $assignment->id,
                    'brief_version_id' => $lockedOrder->current_brief_version_id,
                    'version' => $nextVersion,
                    'input_revision' => $lockedOrder->analysis_input_revision,
                    'status' => AnalysisStatus::Draft,
                    'method_version' => 'v1',
                    'primary_radius_meters' => (int) ($data['primary_radius_meters'] ?? 500),
                    'partner_rationale' => $data['partner_rationale'] ?? null,
                    'assumptions_notes' => $data['assumptions_notes'] ?? null,
                    'input_digest' => $this->computeInputDigest($lockedOrder),
                ]);
            }

            $lockedAnalysis->criteria()->delete();

            foreach (array_values($criteria) as $index => $item) {
                AnalysisCriterion::query()->create([
                    'analysis_id' => $lockedAnalysis->id,
                    'code' => (string) $item['code'],
                    'label' => (string) $item['label'],
                    'unit' => $item['unit'] ?? null,
                    'direction' => CriterionDirection::from((string) ($item['direction'] ?? CriterionDirection::HigherIsBetter->value)),
                    'weight_percent' => round((float) $item['weight_percent'], 2),
                    'normalization_rule' => $item['normalization_rule'] ?? null,
                    'radius_meters' => isset($item['radius_meters']) ? (int) $item['radius_meters'] : null,
                    'data_source_requirement' => $item['data_source_requirement'] ?? null,
                    'rationale' => (string) $item['rationale'],
                    'is_required' => (bool) ($item['is_required'] ?? true),
                    'sort_order' => $index + 1,
                ]);
            }

            // Changing weights invalidates any prior review on this order (AC-26).
            $lockedOrder->bumpAnalysisInputRevision();
            $lockedAnalysis->update([
                'input_revision' => $lockedOrder->fresh()->analysis_input_revision,
            ]);

            AuditEvent::record(
                eventType: 'analysis.criteria_saved',
                actor: $partner,
                subject: $lockedAnalysis,
                orderId: $lockedOrder->id,
                payload: [
                    'version' => $lockedAnalysis->version,
                    'criteria_count' => count($criteria),
                    'input_revision' => $lockedAnalysis->input_revision,
                ],
            );

            return $lockedAnalysis->fresh()->load('criteria');
        });
    }

    /**
     * Request data/evidence fixes from admin via internal workflow (UC-M02).
     */
    public function requestDataFix(User $partner, Analysis $analysis, string $notes): Analysis
    {
        return DB::transaction(function () use ($partner, $analysis, $notes): Analysis {
            $lockedAnalysis = Analysis::query()->with('order')->whereKey($analysis->id)->lockForUpdate()->firstOrFail();
            $this->requireActiveAssignment($partner, $lockedAnalysis->order);

            if ($lockedAnalysis->status === AnalysisStatus::Published) {
                throw ValidationException::withMessages([
                    'analysis' => 'Analisis yang sudah diterbitkan tidak dapat dikembalikan ke status perbaikan.',
                ]);
            }

            $lockedAnalysis->update([
                'status' => AnalysisStatus::NeedsFix,
                'needs_fix_notes' => $notes,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ]);

            AuditEvent::record(
                eventType: 'analysis.needs_fix_requested',
                actor: $partner,
                subject: $lockedAnalysis,
                orderId: $lockedAnalysis->order_id,
                payload: ['notes' => $notes],
            );

            return $lockedAnalysis->fresh();
        });
    }

    /**
     * Evaluate all order candidates using consistent criteria weights (FR-10, AC-06, AC-26).
     *
     * Formula: total_score = Σ (weight_percent / 100 × normalized_score)
     * Unknown/null required indicators leave total_score = NULL (never coerced to 0).
     *
     * @param  array<int, array{order_property_id: int, indicators: array<string, array<string, mixed>>, tradeoff_summary?: ?string}>  $candidateInputs
     */
    public function evaluateCandidates(User $partner, Analysis $analysis, array $candidateInputs): Analysis
    {
        return DB::transaction(function () use ($partner, $analysis, $candidateInputs): Analysis {
            $lockedAnalysis = Analysis::query()
                ->with(['order', 'criteria'])
                ->whereKey($analysis->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedOrder = Order::query()
                ->whereKey($lockedAnalysis->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->requireActiveAssignment($partner, $lockedOrder);

            if ($lockedAnalysis->status === AnalysisStatus::Published) {
                throw ValidationException::withMessages([
                    'analysis' => 'Analisis yang sudah terbit tidak dapat dinilai ulang.',
                ]);
            }

            $criteria = $lockedAnalysis->criteria;

            if ($criteria->isEmpty()) {
                throw ValidationException::withMessages([
                    'criteria' => 'Tetapkan kriteria dan bobot terlebih dahulu sebelum menilai kandidat.',
                ]);
            }

            $this->validateCriteriaWeights($criteria->map(fn (AnalysisCriterion $c): array => [
                'code' => $c->code,
                'weight_percent' => $c->weight_percent,
            ])->all());

            if ($candidateInputs === []) {
                throw ValidationException::withMessages([
                    'candidates' => 'Minimal satu kandidat properti harus dinilai.',
                ]);
            }

            $criteriaCodes = $criteria->pluck('code')->all();

            foreach ($candidateInputs as $input) {
                $orderPropertyId = (int) $input['order_property_id'];

                /** @var OrderProperty|null $orderProperty */
                $orderProperty = OrderProperty::query()
                    ->with('latestVerification')
                    ->where('order_id', $lockedOrder->id)
                    ->whereKey($orderPropertyId)
                    ->first();

                if ($orderProperty === null) {
                    throw ValidationException::withMessages([
                        'candidates' => 'Terdapat kandidat properti yang tidak berasal dari pesanan ini.',
                    ]);
                }

                $verification = $orderProperty->latestVerification;

                if ($verification === null) {
                    throw ValidationException::withMessages([
                        'candidates' => "Kandidat properti #{$orderPropertyId} belum memiliki bukti verifikasi pesanan.",
                    ]);
                }

                $indicators = is_array($input['indicators'] ?? null) ? $input['indicators'] : [];

                // Reject inconsistent criteria keys outside the analysis's locked criteria set (AC-06).
                foreach (array_keys($indicators) as $submittedCode) {
                    if (! in_array($submittedCode, $criteriaCodes, true)) {
                        throw ValidationException::withMessages([
                            'candidates' => "Indikator '{$submittedCode}' tidak terdaftar pada template bobot analisis pesanan ini.",
                        ]);
                    }
                }

                $snapshot = [];
                $missingRequired = false;
                $weightedTotal = 0.0;

                foreach ($criteria as $criterion) {
                    $rawEntry = $indicators[$criterion->code] ?? null;
                    $normalizedScore = is_array($rawEntry) && array_key_exists('score', $rawEntry) && $rawEntry['score'] !== null
                        ? (float) $rawEntry['score']
                        : null;

                    if ($normalizedScore !== null && ($normalizedScore < 0.0 || $normalizedScore > 100.0)) {
                        throw ValidationException::withMessages([
                            'candidates' => "Skor indikator '{$criterion->code}' harus berada dalam rentang 0 hingga 100.",
                        ]);
                    }

                    if ($normalizedScore === null && $criterion->is_required) {
                        $missingRequired = true;
                    } elseif ($normalizedScore !== null) {
                        $weightedTotal += ($criterion->weight_percent / 100.0) * $normalizedScore;
                    }

                    $snapshot[$criterion->code] = [
                        'label' => $criterion->label,
                        'weight_percent' => $criterion->weight_percent,
                        'raw_value' => is_array($rawEntry) ? ($rawEntry['raw_value'] ?? null) : null,
                        'unit' => $criterion->unit,
                        'score' => $normalizedScore,
                        'status' => $normalizedScore === null ? 'unavailable' : 'scored',
                        'source' => is_array($rawEntry) ? ($rawEntry['source'] ?? null) : null,
                        'radius_meters' => is_array($rawEntry) ? ($rawEntry['radius_meters'] ?? $criterion->radius_meters) : $criterion->radius_meters,
                        'limitations' => is_array($rawEntry) ? ($rawEntry['limitations'] ?? null) : null,
                    ];
                }

                $mandatoryPass = $verification->isEligibleForFulfillment();
                $totalScore = (! $mandatoryPass || $missingRequired) ? null : round($weightedTotal, 2);

                CandidateAssessment::query()->updateOrCreate(
                    [
                        'analysis_id' => $lockedAnalysis->id,
                        'order_property_id' => $orderProperty->id,
                    ],
                    [
                        'verification_id' => $verification->id,
                        'mandatory_pass' => $mandatoryPass,
                        'total_score' => $totalScore,
                        'indicator_snapshot' => $snapshot,
                        'tradeoff_summary' => $input['tradeoff_summary'] ?? null,
                    ],
                );
            }

            $lockedAnalysis->update([
                'input_revision' => $lockedOrder->analysis_input_revision,
                'status' => AnalysisStatus::Approved,
                'reviewed_by' => $partner->id,
                'reviewed_at' => now(),
                'input_digest' => $this->computeInputDigest($lockedOrder),
            ]);

            AuditEvent::record(
                eventType: 'analysis.evaluated',
                actor: $partner,
                subject: $lockedAnalysis,
                orderId: $lockedOrder->id,
                payload: [
                    'version' => $lockedAnalysis->version,
                    'input_revision' => $lockedOrder->analysis_input_revision,
                    'assessments_count' => count($candidateInputs),
                ],
            );

            return $lockedAnalysis->fresh()->load(['criteria', 'assessments.orderProperty.property']);
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $criteria
     */
    private function validateCriteriaWeights(array $criteria): void
    {
        $codes = [];
        $totalWeight = 0.0;

        foreach ($criteria as $item) {
            $code = (string) ($item['code'] ?? '');
            $weight = (float) ($item['weight_percent'] ?? -1);

            if ($code === '' || in_array($code, $codes, true)) {
                throw ValidationException::withMessages([
                    'criteria' => 'Setiap kriteria harus memiliki kode unik yang tidak kosong.',
                ]);
            }

            if ($weight < 0.0 || $weight > 100.0) {
                throw ValidationException::withMessages([
                    'criteria' => 'Bobot indikator tidak boleh negatif atau melebihi 100%.',
                ]);
            }

            $codes[] = $code;
            $totalWeight += $weight;
        }

        if (abs($totalWeight - 100.0) > 0.01) {
            throw ValidationException::withMessages([
                'criteria' => sprintf('Total bobot kriteria harus tepat 100%% (saat ini %.2f%%).', $totalWeight),
            ]);
        }
    }

    private function requireActiveAssignment(User $partner, Order $order): PartnerAssignment
    {
        if (! $partner->isPartner() || ! $partner->isActive()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya mitra aktif yang dapat menyusun dan menilai analisis.',
            ]);
        }

        $assignment = $order->activeAssignment();

        if ($assignment === null || $assignment->partner_id !== $partner->id) {
            throw ValidationException::withMessages([
                'assignment' => 'Anda tidak memiliki penugasan aktif untuk pesanan ini.',
            ]);
        }

        return $assignment;
    }

    private function computeInputDigest(Order $order): string
    {
        $payload = [
            'brief_version_id' => $order->current_brief_version_id,
            'input_revision' => $order->analysis_input_revision,
            'selected_areas' => $order->selectedOrderAreas()->pluck('id')->all(),
            'verifications' => $order->orderProperties()
                ->with('latestVerification')
                ->get()
                ->mapWithKeys(fn (OrderProperty $op): array => [$op->id => $op->latestVerification?->id])
                ->all(),
        ];

        return hash('sha256', (string) json_encode($payload));
    }
}
