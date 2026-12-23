<?php

namespace App\Services\Customer;

use App\Enums\OrderStatus;
use App\Models\AuditEvent;
use App\Models\Brief;
use App\Models\Order;
use App\Models\OrderComponent;
use App\Models\Package;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderCheckoutService
{
    public function createOrderFromBrief(User $customer, Brief $brief, Package $package): Order
    {
        return DB::transaction(function () use ($customer, $brief, $package): Order {
            if (! $customer->isCustomer() || $brief->customer_id !== $customer->id) {
                throw ValidationException::withMessages([
                    'brief' => 'Brief tidak ditemukan atau bukan milik akun Anda.',
                ]);
            }

            if ($brief->order()->lockForUpdate()->exists()) {
                throw ValidationException::withMessages([
                    'brief' => 'Brief ini sudah terhubung dengan pesanan. Buat brief baru untuk pesanan tambahan.',
                ]);
            }

            $briefVersion = $brief->latestVersion()->first();

            if ($briefVersion === null) {
                throw ValidationException::withMessages([
                    'brief' => 'Lengkapi dan kirim brief kebutuhan terlebih dahulu sebelum melanjutkan ke checkout.',
                ]);
            }

            /** @var Package|null $lockedPackage */
            $lockedPackage = Package::query()->with('components')->lockForUpdate()->find($package->id);

            if ($lockedPackage === null || ! $lockedPackage->isPurchasable()) {
                throw ValidationException::withMessages([
                    'package' => 'Pembayaran belum tersedia karena paket belum aktif.',
                ]);
            }

            if ($lockedPackage->components->isEmpty()) {
                throw ValidationException::withMessages([
                    'package' => 'Rincian komponen harga paket belum dikonfigurasi.',
                ]);
            }

            $totalPriceIdr = $lockedPackage->totalPriceIdr();

            if ($totalPriceIdr <= 0) {
                throw ValidationException::withMessages([
                    'package' => 'Harga resmi paket belum ditetapkan sehingga checkout belum dapat dilanjutkan.',
                ]);
            }

            $maxCapacity = (int) config('lokasiq.max_active_orders_capacity', 2);
            $activeOrdersCount = Order::query()->consumingCapacity()->count();

            if ($activeOrdersCount >= $maxCapacity) {
                throw ValidationException::withMessages([
                    'capacity' => 'Kapasitas layanan aktif sedang penuh. Silakan mendaftar ke daftar tunggu tanpa melakukan pembayaran.',
                ]);
            }

            $componentsSnapshot = $lockedPackage->components->map(fn ($component): array => [
                'package_component_id' => $component->id,
                'code' => $component->code,
                'name' => $component->name,
                'description' => $component->description,
                'price_idr' => $component->price_idr,
                'sort_order' => $component->sort_order,
            ])->all();

            $order = Order::query()->create([
                'public_number' => $this->generatePublicNumber(),
                'customer_id' => $customer->id,
                'brief_id' => $brief->id,
                'initial_brief_version_id' => $briefVersion->id,
                'current_brief_version_id' => $briefVersion->id,
                'package_id' => $lockedPackage->id,
                'total_price_idr' => $totalPriceIdr,
                'currency' => 'IDR',
                'status' => OrderStatus::AwaitingPayment,
                'terms_snapshot' => [
                    'package_code' => $lockedPackage->code,
                    'package_name' => $lockedPackage->name,
                    'terms_text' => $lockedPackage->terms_text,
                    'total_price_idr' => $totalPriceIdr,
                    'currency' => 'IDR',
                    'components' => $componentsSnapshot,
                    'sla' => config('lokasiq.sla'),
                    'locked_at' => now()->toIso8601String(),
                ],
                'analysis_input_revision' => 1,
            ]);

            foreach ($lockedPackage->components as $component) {
                OrderComponent::query()->create([
                    'order_id' => $order->id,
                    'package_component_id' => $component->id,
                    'code' => $component->code,
                    'name' => $component->name,
                    'description' => $component->description,
                    'price_idr' => $component->price_idr,
                    'sort_order' => $component->sort_order,
                    'created_at' => now(),
                ]);
            }

            AuditEvent::record(
                eventType: 'order.created',
                actor: $customer,
                subject: $order,
                orderId: $order->id,
                payload: [
                    'public_number' => $order->public_number,
                    'package_code' => $lockedPackage->code,
                    'total_price_idr' => $totalPriceIdr,
                    'brief_version' => $briefVersion->version,
                ],
            );

            return $order->load(['components', 'currentBriefVersion', 'package']);
        });
    }

    private function generatePublicNumber(): string
    {
        do {
            $candidate = 'LQ-'.now()->format('Y').'-'.strtoupper(Str::random(6));
        } while (Order::query()->where('public_number', $candidate)->exists());

        return $candidate;
    }
}
