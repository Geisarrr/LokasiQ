<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Customer\PaymentInitiationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PaymentController extends Controller
{
    public function __construct(public PaymentInitiationService $initiationService) {}

    public function initiate(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('checkout', $order);

        $payment = $this->initiationService->initiate($request->user(), $order);

        return redirect()
            ->route('customer.payment', ['order' => $order->id])
            ->with('status', "Permintaan pembayaran {$payment->merchant_reference} dibuat. Selesaikan pembayaran untuk memulai pengerjaan.")
            ->with('payment_checkout_url', $payment->checkout_url)
            ->with('payment_reference', $payment->merchant_reference);
    }
}
