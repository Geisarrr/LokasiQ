<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CreateOrderRequest;
use App\Models\Brief;
use App\Models\Package;
use App\Services\Customer\OrderCheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    public function __construct(public OrderCheckoutService $checkoutService) {}

    public function store(CreateOrderRequest $request): RedirectResponse
    {
        $brief = Brief::query()->findOrFail($request->validated('brief_id'));
        $package = Package::query()->findOrFail($request->validated('package_id'));

        Gate::authorize('view', $brief);

        $order = $this->checkoutService->createOrderFromBrief(
            customer: $request->user(),
            brief: $brief,
            package: $package,
        );

        return redirect()
            ->route('customer.checkout', ['order' => $order->id])
            ->with('status', "Pesanan {$order->public_number} berhasil dibuat. Tinjau rincian sebelum membayar.");
    }
}
