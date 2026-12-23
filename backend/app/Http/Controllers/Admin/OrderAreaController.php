<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SendOrderAreasRequest;
use App\Models\Order;
use App\Services\Admin\OrderAreaRecommendationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderAreaController extends Controller
{
    public function __construct(
        private readonly OrderAreaRecommendationService $recommendationService,
    ) {}

    public function generateDrafts(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'area_ids' => ['nullable', 'array'],
            'area_ids.*' => ['integer', 'exists:areas,id'],
        ]);

        $drafts = $this->recommendationService->generateDraftCandidates(
            admin: $request->user(),
            order: $order,
            areaIds: $validated['area_ids'] ?? null,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Draf kandidat area berhasil disusun untuk tinjauan admin.',
                'order_areas' => $drafts,
            ], 201);
        }

        return redirect()
            ->route('admin.order', ['order' => $order->id])
            ->with('status', "{$drafts->count()} draf kandidat area berhasil disusun.");
    }

    public function send(SendOrderAreasRequest $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $sent = $this->recommendationService->sendRecommendations(
            admin: $request->user(),
            order: $order,
            orderAreaIds: $validated['order_area_ids'],
            snapshotOverrides: $validated['snapshot_overrides'] ?? [],
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Rekomendasi area telah dikirim ke pelanggan.',
                'order_status' => $order->fresh()->status->value,
                'order_areas' => $sent,
            ]);
        }

        return redirect()
            ->route('admin.order', ['order' => $order->id])
            ->with('status', "{$sent->count()} rekomendasi area berhasil dikirim ke pelanggan.");
    }
}
