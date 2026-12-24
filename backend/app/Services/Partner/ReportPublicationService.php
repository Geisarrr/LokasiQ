<?php

namespace App\Services\Partner;

use App\Enums\AnalysisStatus;
use App\Enums\OrderStatus;
use App\Enums\ReportType;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Analysis;
use App\Models\AuditEvent;
use App\Models\CandidateAssessment;
use App\Models\Order;
use App\Models\Report;
use App\Models\ReportProperty;
use App\Models\User;
use App\Notifications\OrderMilestoneNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class ReportPublicationService
{
    /**
     * Publish an immutable versioned report directly by the actively assigned partner (FR-11, AC-07, AC-08, AC-25, AC-26, AC-42).
     * Admin approval is NOT required; admin cannot publish on partner's behalf.
     */
    public function publish(
        User $partner,
        Analysis $analysis,
        ReportType $reportType = ReportType::Initial,
        ?string $revisionReason = null,
    ): Report {
        if (! $partner->isPartner() || ! $partner->isActive()) {
            throw ValidationException::withMessages([
                'role' => 'Hanya mitra aktif yang ditugaskan yang dapat menerbitkan laporan.',
            ]);
        }

        return DB::transaction(function () use ($partner, $analysis, $reportType, $revisionReason): Report {
            $lockedAnalysis = Analysis::query()
                ->with(['criteria', 'assessments.orderProperty.property', 'assessments.verification'])
                ->whereKey($analysis->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedOrder = Order::query()
                ->with(['currentBriefVersion', 'selectedOrderAreas.areaVersion', 'customer'])
                ->whereKey($lockedAnalysis->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            $activeAssignment = $lockedOrder->activeAssignment();

            if ($activeAssignment === null || $activeAssignment->partner_id !== $partner->id || $lockedAnalysis->assignment_id !== $activeAssignment->id) {
                throw ValidationException::withMessages([
                    'assignment' => 'Penerbitan ditolak: Anda tidak memiliki penugasan aktif untuk analisis ini.',
                ]);
            }

            if ($lockedAnalysis->status === AnalysisStatus::Published) {
                throw ValidationException::withMessages([
                    'analysis' => 'Versi analisis ini sudah pernah diterbitkan.',
                ]);
            }

            if ($lockedAnalysis->status !== AnalysisStatus::Approved || $lockedAnalysis->reviewed_at === null) {
                throw ValidationException::withMessages([
                    'analysis' => 'Analisis harus selesai dinilai dan berstatus siap diterbitkan sebelum dipublikasikan.',
                ]);
            }

            // Reject stale reviews after data/brief/weight changes (AC-26).
            if ($lockedAnalysis->input_revision !== $lockedOrder->analysis_input_revision) {
                throw ValidationException::withMessages([
                    'analysis' => 'Data atau bobot berubah setelah review terakhir. Evaluasi ulang analisis pada revisi data terkini sebelum menerbitkan.',
                ]);
            }

            $weightSum = (float) $lockedAnalysis->criteria->sum('weight_percent');

            if (abs($weightSum - 100.0) > 0.01) {
                throw ValidationException::withMessages([
                    'criteria' => 'Total bobot kriteria harus tepat 100% sebelum laporan diterbitkan.',
                ]);
            }

            // Collect eligible fulfillment candidates (distinct physical properties, mandatory pass, confirmed available, non-null score).
            $eligibleAssessments = $lockedAnalysis->assessments
                ->filter(function (CandidateAssessment $assessment): bool {
                    $verification = $assessment->verification;

                    return $assessment->mandatory_pass
                        && $assessment->total_score !== null
                        && $verification !== null
                        && $verification->isEligibleForFulfillment();
                })
                ->sortByDesc('total_score')
                ->unique(fn (CandidateAssessment $a): int => (int) $a->orderProperty->property_id)
                ->values();

            $minProps = (int) config('lokasiq.min_fulfillment_properties', 2);
            $maxProps = (int) config('lokasiq.max_fulfillment_properties', 3);

            if ($eligibleAssessments->count() < $minProps) {
                throw ValidationException::withMessages([
                    'candidates' => "Minimal {$minProps} unit fisik properti terkonfirmasi dan lolos kriteria wajib diperlukan untuk menerbitkan laporan (ditemukan {$eligibleAssessments->count()}).",
                ]);
            }

            $publishedAssessments = $eligibleAssessments->take($maxProps)->values();
            $publishedAt = now();

            // Build ranked property snapshots (preserving ties per PRD section 7).
            $rankedSnapshots = [];
            $currentRank = 0;
            $previousScore = null;

            foreach ($publishedAssessments as $index => $assessment) {
                $score = (float) $assessment->total_score;

                if ($previousScore === null || abs($score - $previousScore) > 0.001) {
                    $currentRank = $index + 1;
                    $previousScore = $score;
                }

                $verification = $assessment->verification;
                $propertySnapshot = [
                    'property' => $verification->property_snapshot,
                    'verification' => [
                        'status' => $verification->status->value,
                        'verified_at' => $verification->verified_at->toIso8601String(),
                        'verification_method' => $verification->verification_method,
                        'quoted_rent_idr' => $verification->quoted_rent_idr,
                        'rent_period' => $verification->rent_period,
                        'annual_rent_idr' => $verification->annual_rent_idr,
                        'conversion_rule' => $verification->conversion_rule,
                        'area_sqm' => $verification->area_sqm,
                        'mandatory_checks' => $verification->mandatory_checks,
                        'limitations_note' => $verification->limitations_note,
                    ],
                    'indicators' => $assessment->indicator_snapshot,
                    'tradeoff_summary' => $assessment->tradeoff_summary,
                ];

                $rankedSnapshots[] = [
                    'assessment' => $assessment,
                    'display_order' => $index + 1,
                    'rank_position' => $currentRank,
                    'total_score' => $score,
                    'property_snapshot' => $propertySnapshot,
                ];
            }

            $snapshot = [
                'order_public_number' => $lockedOrder->public_number,
                'report_version' => $lockedAnalysis->version,
                'report_type' => $reportType->value,
                'revision_reason' => $revisionReason,
                'published_at' => $publishedAt->toIso8601String(),
                'published_by' => [
                    'id' => $partner->id,
                    'name' => $partner->name,
                ],
                'brief' => [
                    'version' => $lockedOrder->currentBriefVersion?->version,
                    'concept' => $lockedOrder->currentBriefVersion?->concept?->value,
                    'requirements' => $lockedOrder->currentBriefVersion?->requirements,
                ],
                'selected_areas' => $lockedOrder->selectedOrderAreas->map(fn ($oa): array => [
                    'name' => $oa->areaVersion?->name,
                    'city' => $oa->areaVersion?->city,
                    'version' => $oa->areaVersion?->version,
                    'data_source_name' => $oa->areaVersion?->data_source_name,
                    'limitations_note' => $oa->areaVersion?->limitations_note,
                ])->all(),
                'method' => [
                    'method_version' => $lockedAnalysis->method_version,
                    'primary_radius_meters' => $lockedAnalysis->primary_radius_meters,
                    'formula' => 'total_score = sum((weight_percent / 100) * indicator_score)',
                    'partner_rationale' => $lockedAnalysis->partner_rationale,
                    'assumptions_notes' => $lockedAnalysis->assumptions_notes,
                    'criteria' => $lockedAnalysis->criteria->map(fn ($c): array => [
                        'code' => $c->code,
                        'label' => $c->label,
                        'unit' => $c->unit,
                        'direction' => $c->direction->value,
                        'weight_percent' => $c->weight_percent,
                        'rationale' => $c->rationale,
                    ])->all(),
                ],
                'properties' => array_map(fn (array $row): array => [
                    'display_order' => $row['display_order'],
                    'rank_position' => $row['rank_position'],
                    'total_score' => $row['total_score'],
                    ...$row['property_snapshot'],
                ], $rankedSnapshots),
            ];

            $snapshotHash = hash('sha256', (string) json_encode($snapshot));

            $report = Report::query()->create([
                'analysis_id' => $lockedAnalysis->id,
                'order_id' => $lockedOrder->id,
                'version' => $lockedAnalysis->version,
                'report_type' => $reportType,
                'published_by' => $partner->id,
                'published_at' => $publishedAt,
                'revision_reason' => $revisionReason,
                'snapshot_hash' => $snapshotHash,
                'snapshot' => $snapshot,
                'created_at' => $publishedAt,
            ]);

            foreach ($rankedSnapshots as $row) {
                ReportProperty::query()->create([
                    'report_id' => $report->id,
                    'candidate_assessment_id' => $row['assessment']->id,
                    'property_id' => $row['assessment']->orderProperty->property_id,
                    'display_order' => $row['display_order'],
                    'rank_position' => $row['rank_position'],
                    'total_score' => $row['total_score'],
                    'is_fulfillment_candidate' => true,
                    'property_snapshot' => $row['property_snapshot'],
                ]);
            }

            $lockedAnalysis->update([
                'status' => AnalysisStatus::Published,
            ]);

            $orderUpdates = [
                'status' => OrderStatus::ReportPublished,
            ];

            // Set initial publication & 7-day replacement window ONCE; never reset on corrections/replacements (AC-42).
            if ($lockedOrder->first_report_published_at === null) {
                $windowDays = (int) config('lokasiq.sla.replacement_window_days', 7);
                $orderUpdates['first_report_published_at'] = $publishedAt;
                $orderUpdates['replacement_window_ends_at'] = $publishedAt->copy()->addDays($windowDays);
            }

            $lockedOrder->update($orderUpdates);

            AuditEvent::record(
                eventType: 'report.published',
                actor: $partner,
                subject: $report,
                orderId: $lockedOrder->id,
                payload: [
                    'report_id' => $report->id,
                    'version' => $report->version,
                    'report_type' => $reportType->value,
                    'property_count' => count($rankedSnapshots),
                    'snapshot_hash' => $snapshotHash,
                ],
            );

            DB::afterCommit(static function () use ($lockedOrder, $report): void {
                $recipients = User::query()
                    ->where('role', UserRole::Admin->value)
                    ->where('status', UserStatus::Active->value)
                    ->get();

                if ($lockedOrder->customer !== null) {
                    $recipients = $recipients->push($lockedOrder->customer)->unique('id')->values();
                }

                if ($recipients->isNotEmpty()) {
                    Notification::send(
                        $recipients,
                        new OrderMilestoneNotification($lockedOrder, 'report_published', [
                            'report_version' => $report->version,
                        ]),
                    );
                }
            });

            return $report->load('reportProperties');
        });
    }

    /**
     * Render printable/PDF HTML strictly from the immutable snapshot so web and PDF never diverge (AC-38 / PRD 10.10).
     */
    public function renderPrintableHtml(Report $report): string
    {
        $snap = $report->snapshot ?? [];
        $orderNumber = e((string) ($snap['order_public_number'] ?? $report->order?->public_number));
        $version = (int) ($snap['report_version'] ?? $report->version);
        $concept = e((string) ($snap['brief']['concept'] ?? '-'));
        $publisher = e((string) ($snap['published_by']['name'] ?? '-'));
        $hash = e($report->snapshot_hash);

        $rows = '';
        foreach ($snap['properties'] ?? [] as $prop) {
            $name = e((string) ($prop['property']['name'] ?? '-'));
            $address = e((string) ($prop['property']['address'] ?? '-'));
            $rank = (int) ($prop['rank_position'] ?? 0);
            $score = number_format((float) ($prop['total_score'] ?? 0), 2);
            $rent = number_format((int) ($prop['verification']['annual_rent_idr'] ?? 0), 0, ',', '.');
            $contactAllowed = (bool) ($prop['property']['contact']['contact_share_allowed'] ?? false);
            $contactText = $contactAllowed
                ? e((string) ($prop['property']['contact']['contact_value'] ?? '-'))
                : e((string) ($prop['property']['contact']['source_url'] ?? 'Lihat tautan listing'));

            $rows .= "<tr><td>#{$rank}</td><td>{$name}<br><small>{$address}</small></td><td>Rp{$rent}/thn</td><td>{$score}</td><td>{$contactText}</td></tr>";
        }

        return <<<HTML
<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Laporan LokasiQ {$orderNumber} v{$version}</title></head>
<body>
  <h1>Laporan Riset Lokasi LokasiQ — {$orderNumber} (Versi {$version})</h1>
  <p>Konsep: {$concept} | Mitra Peninjau: {$publisher} | Hash Snapshot: {$hash}</p>
  <table border="1" cellpadding="6" cellspacing="0">
    <thead><tr><th>Peringkat</th><th>Unit Properti</th><th>Sewa Tahunan</th><th>Skor</th><th>Kontak / Sumber</th></tr></thead>
    <tbody>{$rows}</tbody>
  </table>
</body>
</html>
HTML;
    }
}
