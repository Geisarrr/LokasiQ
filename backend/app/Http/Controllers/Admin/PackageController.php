<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PackageStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePackageRequest;
use App\Models\Package;
use App\Services\Admin\PackageCatalogService;
use Illuminate\Http\RedirectResponse;

class PackageController extends Controller
{
    public function __construct(public PackageCatalogService $catalogService) {}

    public function update(UpdatePackageRequest $request, Package $package): RedirectResponse
    {
        $validated = $request->validated();

        $updated = $this->catalogService->updatePackage(
            admin: $request->user(),
            package: $package,
            packageData: [
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'status' => PackageStatus::from($validated['status']),
                'terms_text' => $validated['terms_text'] ?? null,
            ],
            componentsData: $validated['components'],
        );

        return redirect()
            ->route('admin.package')
            ->with('status', "Paket {$updated->name} berhasil diperbarui ({$updated->status->label()}).");
    }
}
