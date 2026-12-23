<?php

namespace App\Services\Customer;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\AuditEvent;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\Shared\Payments\PaymentGatewayContract;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentInitiationService
{
    public function __construct(public PaymentGatewayContract $gateway) {}

    public function initiate(User $customer, Order $order): Payment
    {
        return DB::transaction(function () use ($customer, $order): Payment {
            /** @var Order|null $lockedOrder */
            $lockedOrder = Order::query()->with('customer')->lockForUpdate()->find($order->id);

            if ($lockedOrder === null || ! $customer->isCustomer() || $lockedOrder->customer_id !== $customer->id) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan tidak ditemukan atau bukan milik akun Anda.',
                ]);
            }

            if (! in_array($lockedOrder->status, [OrderStatus::Draft, OrderStatus::AwaitingPayment], true)) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan ini tidak berada pada tahap pembayaran.',
                ]);
            }

            if ($lockedOrder->payments()->whereNotNull('allocated_at')->exists()) {
                throw ValidationException::withMessages([
                    'order' => 'Pembayaran untuk pesanan ini sudah terverifikasi.',
                ]);
            }

            if ($lockedOrder->total_price_idr <= 0) {
                throw ValidationException::withMessages([
                    'order' => 'Nominal pesanan belum ditetapkan sehingga pembayaran belum dapat dimulai.',
                ]);
            }

            $maxCapacity = (int) config('lokasiq.max_active_orders_capacity', 2);
            if (Order::query()->consumingCapacity()->count() >= $maxCapacity) {
                throw ValidationException::withMessages([
                    'capacity' => 'Kapasitas layanan aktif sedang penuh. Pembayaran sementara ditutup.',
                ]);
            }

            $payment = Payment::query()->create([
                'order_id' => $lockedOrder->id,
                'provider' => $this->gateway->provider(),
                'merchant_reference' => $this->generateMerchantReference($lockedOrder),
                'amount_idr' => $lockedOrder->total_price_idr,
                'currency' => $lockedOrder->currency,
                'status' => PaymentStatus::Pending,
            ]);

            $session = $this->gateway->createCheckoutSession($payment, $lockedOrder);

            $payment->update([
                'checkout_url' => $session['checkout_url'],
                'provider_reference' => $session['provider_reference'],
                'expires_at' => $session['expires_at'],
            ]);

            if ($lockedOrder->status === OrderStatus::Draft) {
                $lockedOrder->update(['status' => OrderStatus::AwaitingPayment]);
            }

            AuditEvent::record(
                eventType: 'payment.initiated',
                actor: $customer,
                subject: $payment,
                orderId: $lockedOrder->id,
                payload: [
                    'merchant_reference' => $payment->merchant_reference,
                    'provider' => $payment->provider,
                    'amount_idr' => $payment->amount_idr,
                ],
            );

            return $payment->fresh();
        });
    }

    private function generateMerchantReference(Order $order): string
    {
        do {
            $reference = 'LQ-PAY-'.$order->id.'-'.strtoupper(Str::random(8));
        } while (Payment::query()->where('merchant_reference', $reference)->exists());

        return $reference;
    }
}
