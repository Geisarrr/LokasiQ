<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\SelectOrderAreasRequest;
use App\Models\Order;
use App\Services\Customer\AreaSelectionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrderAreaController extends Controller
{
    public function __construct(
        private readonly AreaSelectionService $selectionService,
    ) {}

    /**
     * List only admin-sent/selected area recommendations for this order (never internal drafts per FR-04).
     */
    public function index(Request $request, Order $order): JsonResponse
    {
        Gate::authorize('view', $order);

        $areas = $order->orderAreas()
            ->visibleToCustomer()
            ->with('areaVersion.area')
            ->get();

        return response()->json([
            'order_id' => $order->id,
            'order_status' => $order->status->value,
            'area_choice_due_at' => $order->area_choice_due_at?->toIso8601String(),
            'max_selected_areas' => (int) config('lokasiq.max_selected_areas', 3),
            'areas' => $areas,
        ]);
    }

    public function select(SelectOrderAreasRequest $request, Order $order): JsonResponse|RedirectResponse
    {
        Gate::authorize('view', $order);

        $selected = $this->selectionService->selectAreas(
            customer: $request->user(),
            order: $order,
            orderAreaIds: $request->validated('order_area_ids'),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pilihan area berhasil disimpan.',
                'selected_areas' => $selected,
            ]);
        }

        return redirect()
            ->route('customer.order', ['order' => $order->id])
            ->with('status', "{$selected->count()} area rekomendasi berhasil dipilih.");
    }
}
