<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAreaRequest;
use App\Http\Requests\Admin\StoreAreaVersionRequest;
use App\Models\Area;
use App\Services\Admin\AreaCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AreaCatalogController extends Controller
{
    public function __construct(
        private readonly AreaCatalogService $catalogService,
    ) {}

    public function store(StoreAreaRequest $request): JsonResponse|RedirectResponse
    {
        $version = $this->catalogService->createArea($request->user(), $request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Zona komersial berhasil ditambahkan ke katalog.',
                'area' => $version->area,
                'area_version' => $version,
            ], 201);
        }

        return redirect()
            ->route('admin.areas')
            ->with('status', "Zona {$version->name} (v1) berhasil ditambahkan.");
    }

    public function storeVersion(StoreAreaVersionRequest $request, Area $area): JsonResponse|RedirectResponse
    {
        $version = $this->catalogService->createVersion($request->user(), $area, $request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Versi baru batas zona berhasil dibuat tanpa mengubah versi lama.',
                'area_version' => $version,
            ], 201);
        }

        return redirect()
            ->route('admin.areas')
            ->with('status', "Versi {$version->version} untuk {$version->name} berhasil dibuat.");
    }

    public function archive(Request $request, Area $area): JsonResponse|RedirectResponse
    {
        $archived = $this->catalogService->archiveArea($request->user(), $area);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Zona komersial berhasil diarsipkan.',
                'area' => $archived,
            ]);
        }

        return redirect()
            ->route('admin.areas')
            ->with('status', "Zona {$archived->name} telah diarsipkan.");
    }
}
