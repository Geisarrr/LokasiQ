<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\MlServiceException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SendOrderAreasRequest;
use App\Models\Order;
use App\Services\Admin\OrderAreaRecommendationService;
use App\Services\Shared\MlServiceClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderAreaController extends Controller
{
    public function __construct(
        private readonly OrderAreaRecommendationService $recommendationService,
        private readonly MlServiceClient $mlClient,
    ) {}

    public function mlHealth(): JsonResponse
    {
        try {
            return response()->json($this->mlClient->health());
        } catch (MlServiceException $exception) {
            return response()->json($exception->toResponseArray(), $exception->statusCode);
        }
    }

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

    public function generateMlDrafts(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'area_ids' => ['nullable', 'array'],
            'area_ids.*' => ['integer', 'exists:areas,id'],
            'top_k' => ['nullable', 'integer', 'between:1,50'],
        ]);

        try {
            $result = $this->recommendationService->generateMlDraftCandidates(
                admin: $request->user(),
                order: $order,
                areaIds: $validated['area_ids'] ?? null,
                topK: isset($validated['top_k']) ? (int) $validated['top_k'] : null,
            );
        } catch (MlServiceException $exception) {
            if ($request->expectsJson()) {
                return response()->json($exception->toResponseArray(), $exception->statusCode);
            }

            return redirect()
                ->route('admin.order', ['order' => $order->id])
                ->withErrors(['ml' => $exception->getMessage()]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Draf kandidat area berbasis ML berhasil disusun untuk tinjauan admin.',
                'model_version' => $result['model_version'],
                'status_skor' => $result['status_skor'],
                'atribusi' => $result['atribusi'],
                'disclaimer' => $result['disclaimer'],
                'order_areas' => $result['order_areas'],
            ], 201);
        }

        return redirect()
            ->route('admin.order', ['order' => $order->id])
            ->with('status', "{$result['order_areas']->count()} draf kandidat area berbasis ML berhasil disusun.");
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
