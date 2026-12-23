<?php

namespace App\Http\Controllers\Customer;

use App\Enums\SupportRequestType;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SupportRequest;
use App\Services\Shared\SupportAndReplacementService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class SupportRequestController extends Controller
{
    public function __construct(
        private readonly SupportAndReplacementService $supportService,
    ) {}

    public function store(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        Gate::authorize('view', $order);

        $validated = $request->validate([
            'type' => ['required', 'string', Rule::enum(SupportRequestType::class)],
            'description' => ['required', 'string', 'max:3000'],
            'report_id' => ['nullable', 'integer', 'exists:reports,id'],
            'appointment_id' => ['nullable', 'integer', 'exists:consultation_appointments,id'],
        ]);

        $supportRequest = $this->supportService->submitRequest(
            customer: $request->user(),
            order: $order,
            type: SupportRequestType::from($validated['type']),
            description: $validated['description'],
            reportId: isset($validated['report_id']) ? (int) $validated['report_id'] : null,
            appointmentId: isset($validated['appointment_id']) ? (int) $validated['appointment_id'] : null,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Permintaan layanan berhasil dicatat.',
                'support_request' => $supportRequest,
            ], 201);
        }

        return redirect()
            ->route('customer.support', ['order' => $order->id])
            ->with('status', 'Permintaan layanan Anda telah diterima untuk ditinjau admin.');
    }

    public function decideLateDelivery(Request $request, Order $order, SupportRequest $supportRequest): JsonResponse|RedirectResponse
    {
        Gate::authorize('view', $order);
        abort_if($supportRequest->order_id !== $order->id, 404);

        $validated = $request->validate([
            'decision' => ['required', 'string', Rule::in(['full_refund', 'new_deadline'])],
            'new_deadline' => ['nullable', 'date'],
        ]);

        $updated = $this->supportService->decideLateDelivery(
            customer: $request->user(),
            supportRequest: $supportRequest,
            decision: $validated['decision'],
            newDeadline: isset($validated['new_deadline']) ? CarbonImmutable::parse($validated['new_deadline']) : null,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Keputusan keterlambatan laporan berhasil disimpan.',
                'support_request' => $updated,
            ]);
        }

        return redirect()
            ->route('customer.support', ['order' => $order->id])
            ->with('status', 'Pilihan Anda terkait keterlambatan laporan telah dicatat.');
    }
}
