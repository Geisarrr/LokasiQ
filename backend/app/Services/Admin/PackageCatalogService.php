<?php

namespace App\Services\Admin;

use App\Enums\PackageStatus;
use App\Models\AuditEvent;
use App\Models\Package;
use App\Models\PackageComponent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PackageCatalogService
{
    /**
     * Update a package and its component pricing without altering existing order snapshots.
     *
     * @param  array{name: string, description?: ?string, status: PackageStatus, terms_text?: ?string}  $packageData
     * @param  array<int, array{code: string, name: string, description?: ?string, price_idr: int, sort_order?: int}>  $componentsData
     */
    public function updatePackage(User $admin, Package $package, array $packageData, array $componentsData): Package
    {
        if (! $admin->isAdmin()) {
            throw ValidationException::withMessages([
                'package' => 'Hanya admin pemilik yang dapat mengubah katalog paket.',
            ]);
        }

        $totalPriceIdr = array_sum(array_map(
            fn (array $component): int => (int) $component['price_idr'],
            $componentsData,
        ));

        if ($packageData['status'] === PackageStatus::Active) {
            $codes = array_column($componentsData, 'code');

            foreach (['property_search', 'analysis_report', 'consultation'] as $requiredCode) {
                if (! in_array($requiredCode, $codes, true)) {
                    throw ValidationException::withMessages([
                        'components' => "Paket aktif wajib memiliki komponen {$requiredCode}.",
                    ]);
                }
            }

            if ($totalPriceIdr <= 0) {
                throw ValidationException::withMessages([
                    'components' => 'Total harga paket aktif harus lebih besar dari Rp0.',
                ]);
            }
        }

        return DB::transaction(function () use ($admin, $package, $packageData, $componentsData, $totalPriceIdr): Package {
            $previousStatus = $package->status?->value;
            $previousTotal = $package->totalPriceIdr();

            $package->update([
                'name' => $packageData['name'],
                'description' => $packageData['description'] ?? $package->description,
                'status' => $packageData['status'],
                'terms_text' => $packageData['terms_text'] ?? $package->terms_text,
            ]);

            foreach ($componentsData as $index => $component) {
                PackageComponent::query()->updateOrCreate(
                    [
                        'package_id' => $package->id,
                        'code' => $component['code'],
                    ],
                    [
                        'name' => $component['name'],
                        'description' => $component['description'] ?? null,
                        'price_idr' => (int) $component['price_idr'],
                        'sort_order' => (int) ($component['sort_order'] ?? ($index + 1)),
                    ],
                );
            }

            AuditEvent::record(
                eventType: 'package.updated',
                actor: $admin,
                subject: $package,
                payload: [
                    'from_status' => $previousStatus,
                    'to_status' => $packageData['status']->value,
                    'from_total_price_idr' => $previousTotal,
                    'to_total_price_idr' => $totalPriceIdr,
                ],
            );

            return $package->fresh(['components']);
        });
    }
}
