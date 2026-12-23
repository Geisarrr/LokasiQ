<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AttachPropertyListingRequest;
use App\Http\Requests\Admin\StorePropertyRequest;
use App\Models\DataSource;
use App\Models\Property;
use App\Services\Admin\PropertyCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class PropertyCatalogController extends Controller
{
    public function __construct(
        private readonly PropertyCatalogService $catalogService,
    ) {}

    public function store(StorePropertyRequest $request): JsonResponse|RedirectResponse
    {
        $property = $this->catalogService->createProperty($request->user(), $request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Unit fisik properti berhasil ditambahkan ke katalog bersama.',
                'property' => $property,
            ], 201);
        }

        return redirect()
            ->route('admin.properties')
            ->with('status', "Properti {$property->name} berhasil ditambahkan.");
    }

    public function attachListing(AttachPropertyListingRequest $request, Property $property): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $source = DataSource::query()->findOrFail($validated['data_source_id']);

        $listing = $this->catalogService->attachListing(
            admin: $request->user(),
            property: $property,
            source: $source,
            data: $validated,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Listing sumber berhasil ditautkan ke unit fisik properti.',
                'listing' => $listing,
            ], 201);
        }

        return redirect()
            ->route('admin.properties')
            ->with('status', "Listing baru berhasil ditautkan ke {$property->name}.");
    }
}
