<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AttachOrderPropertyRequest;
use App\Http\Requests\Admin\RecordPropertyVerificationRequest;
use App\Models\Order;
use App\Models\OrderArea;
use App\Models\OrderProperty;
use App\Models\Property;
use App\Models\PropertyListing;
use App\Services\Admin\OrderPropertyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderPropertyController extends Controller
{
    public function __construct(
        private readonly OrderPropertyService $orderPropertyService,
    ) {}

    public function startSearch(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $workEvent = $this->orderPropertyService->startPropertySearch(
            admin: $request->user(),
            order: $order,
            notes: $validated['notes'] ?? null,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pencarian properti resmi dimulai dan tercatat pada log kerja.',
                'order_status' => $order->fresh()->status->value,
                'work_event' => $workEvent,
            ]);
        }

        return redirect()
            ->route('admin.order', ['order' => $order->id])
            ->with('status', 'Pencarian properti dimulai dan tercatat pada komponen pesanan.');
    }

    public function attach(AttachOrderPropertyRequest $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $property = Property::query()->findOrFail($validated['property_id']);
        $orderArea = OrderArea::query()->findOrFail($validated['order_area_id']);

        $candidate = $this->orderPropertyService->attachCandidate(
            admin: $request->user(),
            order: $order,
            property: $property,
            primaryOrderArea: $orderArea,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Kandidat properti berhasil ditautkan ke pesanan.',
                'order_property' => $candidate,
            ], 201);
        }

        return redirect()
            ->route('admin.order', ['order' => $order->id])
            ->with('status', "Kandidat {$property->name} berhasil ditambahkan ke pesanan.");
    }

    public function recordVerification(
        RecordPropertyVerificationRequest $request,
        Order $order,
        OrderProperty $orderProperty,
    ): JsonResponse|RedirectResponse {
        abort_if($orderProperty->order_id !== $order->id, 404, 'Kandidat properti tidak ditemukan pada pesanan ini.');

        $validated = $request->validated();
        $listing = PropertyListing::query()->findOrFail($validated['property_listing_id']);

        $verification = $this->orderPropertyService->recordVerification(
            admin: $request->user(),
            orderProperty: $orderProperty,
            listing: $listing,
            data: $validated,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Hasil verifikasi properti berhasil dicatat.',
                'verification' => $verification,
                'eligible_for_fulfillment' => $verification->isEligibleForFulfillment(),
            ], 201);
        }

        return redirect()
            ->route('admin.order', ['order' => $order->id])
            ->with('status', 'Verifikasi kandidat properti berhasil dicatat.');
    }
}
