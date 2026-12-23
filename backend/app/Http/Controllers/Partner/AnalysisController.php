<?php

namespace App\Http\Controllers\Partner;

use App\Enums\ReportType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Partner\EvaluateCandidatesRequest;
use App\Http\Requests\Partner\PublishReportRequest;
use App\Http\Requests\Partner\SaveAnalysisCriteriaRequest;
use App\Models\Analysis;
use App\Models\Order;
use App\Services\Partner\AnalysisScoringService;
use App\Services\Partner\ReportPublicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnalysisController extends Controller
{
    public function __construct(
        private readonly AnalysisScoringService $scoringService,
        private readonly ReportPublicationService $publicationService,
    ) {}

    public function saveCriteria(SaveAnalysisCriteriaRequest $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $existing = isset($validated['analysis_id'])
            ? Analysis::query()->where('order_id', $order->id)->findOrFail($validated['analysis_id'])
            : null;

        $analysis = $this->scoringService->saveCriteria(
            partner: $request->user(),
            order: $order,
            data: $validated,
            analysis: $existing,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Kriteria dan bobot analisis berhasil disimpan.',
                'analysis' => $analysis,
            ], $existing === null ? 201 : 200);
        }

        return redirect()
            ->route('partner.analysis', ['order' => $order->id])
            ->with('status', "Kriteria analisis versi {$analysis->version} berhasil disimpan.");
    }

    public function requestFix(Request $request, Order $order, Analysis $analysis): JsonResponse|RedirectResponse
    {
        abort_if($analysis->order_id !== $order->id, 404);

        $validated = $request->validate([
            'notes' => ['required', 'string', 'max:2000'],
        ]);

        $updated = $this->scoringService->requestDataFix($request->user(), $analysis, $validated['notes']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Permintaan perbaikan data telah dikirim ke admin.',
                'analysis' => $updated,
            ]);
        }

        return redirect()
            ->route('partner.analysis', ['order' => $order->id])
            ->with('status', 'Catatan perbaikan bukti telah diteruskan ke admin.');
    }

    public function evaluate(EvaluateCandidatesRequest $request, Order $order, Analysis $analysis): JsonResponse|RedirectResponse
    {
        abort_if($analysis->order_id !== $order->id, 404);

        $evaluated = $this->scoringService->evaluateCandidates(
            partner: $request->user(),
            analysis: $analysis,
            candidateInputs: $request->validated('candidates'),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Penilaian kandidat berhasil dihitung dan siap diterbitkan.',
                'analysis' => $evaluated,
            ]);
        }

        return redirect()
            ->route('partner.analysis', ['order' => $order->id])
            ->with('status', 'Skor kandidat berhasil dihitung.');
    }

    public function publish(PublishReportRequest $request, Order $order, Analysis $analysis): JsonResponse|RedirectResponse
    {
        abort_if($analysis->order_id !== $order->id, 404);

        $validated = $request->validated();
        $reportType = ReportType::from((string) ($validated['report_type'] ?? ReportType::Initial->value));

        $report = $this->publicationService->publish(
            partner: $request->user(),
            analysis: $analysis,
            reportType: $reportType,
            revisionReason: $validated['revision_reason'] ?? null,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Laporan resmi berhasil diterbitkan oleh mitra.',
                'report' => $report,
            ], 201);
        }

        return redirect()
            ->route('partner.analysis', ['order' => $order->id])
            ->with('status', "Laporan versi {$report->version} berhasil diterbitkan.");
    }
}
