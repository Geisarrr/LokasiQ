<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Refund;
use App\Models\ReplacementSearch;
use App\Models\SupportRequest;
use App\Services\Admin\RefundEngineService;
use App\Services\Shared\SupportAndReplacementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SupportAndRefundController extends Controller
{
    public function __construct(
        private readonly SupportAndReplacementService $supportService,
        private readonly RefundEngineService $refundEngineService,
    ) {}

    public function startReplacement(Request $request, SupportRequest $supportRequest): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'currently_available_count' => ['required', 'integer', 'min:0', 'max:10'],
        ]);

        $search = $this->supportService->startReplacementSearch(
            admin: $request->user(),
            supportRequest: $supportRequest,
            currentlyAvailableCount: (int) $validated['currently_available_count'],
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pencarian pengganti resmi dimulai.',
                'replacement_search' => $search,
            ], 201);
        }

        return redirect()
            ->route('admin.requests')
            ->with('status', 'Pencarian pengganti telah dimulai.');
    }

    public function completeReplacement(Request $request, ReplacementSearch $replacementSearch): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'fulfilled' => ['required', 'boolean'],
            'outcome_notes' => ['required', 'string', 'max:2000'],
        ]);

        $result = $this->supportService->completeReplacementSearch(
            admin: $request->user(),
            search: $replacementSearch,
            fulfilled: (bool) $validated['fulfilled'],
            outcomeNotes: $validated['outcome_notes'],
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Status pencarian pengganti berhasil diselesaikan.',
                'replacement_search' => $result['search'],
                'proposed_refund' => $result['proposed_refund'],
            ]);
        }

        return redirect()
            ->route('admin.requests')
            ->with('status', 'Hasil pencarian pengganti berhasil disimpan.');
    }

    public function proposeRefund(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'trigger_reason' => ['required', 'string', 'max:120'],
            'support_request_id' => ['nullable', 'integer', 'exists:support_requests,id'],
            'idempotency_key' => ['nullable', 'string', 'max:120'],
            'allocations' => ['required', 'array', 'min:1'],
            'allocations.*.order_component_id' => ['required', 'integer', 'exists:order_components,id'],
            'allocations.*.amount_idr' => ['required', 'integer', 'min:1'],
        ]);

        $componentMap = [];
        foreach ($validated['allocations'] as $row) {
            $componentMap[(int) $row['order_component_id']] = (int) $row['amount_idr'];
        }

        $supportRequest = isset($validated['support_request_id'])
            ? SupportRequest::query()->where('order_id', $order->id)->findOrFail($validated['support_request_id'])
            : null;

        $refund = $this->refundEngineService->proposeRefund(
            order: $order,
            triggerReason: $validated['trigger_reason'],
            componentAllocations: $componentMap,
            proposer: $request->user(),
            supportRequest: $supportRequest,
            idempotencyKey: $validated['idempotency_key'] ?? null,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Usulan refund dicatat (menunggu persetujuan admin sebelum dikirim ke gateway).',
                'refund' => $refund,
            ], 201);
        }

        return redirect()
            ->route('admin.payments')
            ->with('status', 'Usulan refund berhasil dicatat untuk persetujuan.');
    }

    public function proposeCancellationRefund(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'support_request_id' => ['nullable', 'integer', 'exists:support_requests,id'],
        ]);

        $supportRequest = isset($validated['support_request_id'])
            ? SupportRequest::query()->where('order_id', $order->id)->findOrFail($validated['support_request_id'])
            : null;

        $refund = $this->refundEngineService->proposeVoluntaryCancellation(
            admin: $request->user(),
            order: $order,
            supportRequest: $supportRequest,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Perhitungan refund pembatalan berhasil diajukan berdasarkan snapshot & log kerja.',
                'refund' => $refund,
            ], 201);
        }

        return redirect()
            ->route('admin.payments')
            ->with('status', 'Usulan refund pembatalan berhasil dibuat.');
    }

    public function approveRefund(Request $request, Refund $refund): JsonResponse|RedirectResponse
    {
        $executed = $this->refundEngineService->approveAndExecute($request->user(), $refund);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Persetujuan dan eksekusi refund selesai diproses.',
                'refund' => $executed,
            ]);
        }

        return redirect()
            ->route('admin.payments')
            ->with('status', "Status refund: {$executed->status->label()}.");
    }
}
