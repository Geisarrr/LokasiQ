<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Report;
use App\Services\Partner\ReportPublicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportPublicationService $publicationService,
    ) {}

    /**
     * Serve published immutable report snapshot strictly to the order owner (AC-12 / AC-38).
     */
    public function show(Request $request, Order $order, int $version): JsonResponse
    {
        Gate::authorize('view', $order);

        $report = Report::query()
            ->with('reportProperties')
            ->where('order_id', $order->id)
            ->where('version', $version)
            ->firstOrFail();

        return response()->json([
            'report' => $report,
        ]);
    }

    /**
     * Export printable HTML/PDF view built from the exact same immutable snapshot (AC-12 / AC-38).
     */
    public function export(Request $request, Order $order, int $version): Response
    {
        Gate::authorize('view', $order);

        $report = Report::query()
            ->where('order_id', $order->id)
            ->where('version', $version)
            ->firstOrFail();

        $html = $this->publicationService->renderPrintableHtml($report);

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => "inline; filename=\"laporan-{$order->public_number}-v{$report->version}.html\"",
        ]);
    }
}
