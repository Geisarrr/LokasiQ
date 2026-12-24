<?php

namespace App\Http\Controllers\Customer;

use App\Enums\CoffeeConcept;
use App\Exceptions\MlServiceException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\ExplorePointRequest;
use App\Services\Shared\MlServiceClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MapExplorationController extends Controller
{
    public function __construct(
        private readonly MlServiceClient $mlClient,
    ) {}

    /**
     * Return indicative spatial suitability score for any clicked Jabodetabek point (PRD v0.7 FR-32).
     */
    public function explorePoint(ExplorePointRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $result = $this->mlClient->explorePoint(
                lat: (float) $validated['lat'],
                lng: (float) $validated['lng'],
                concept: (string) ($validated['concept'] ?? CoffeeConcept::Takeaway->value),
                maxAlternatives: (int) ($validated['max_alternatives'] ?? 3),
                alternativeRadiusM: (int) ($validated['alternative_radius_m'] ?? 2000),
            );
        } catch (MlServiceException $exception) {
            return response()->json($exception->toResponseArray(), $exception->statusCode);
        }

        return response()->json($result);
    }

    /**
     * Return lightweight H3 res-8 hex grid cells for map visualization.
     */
    public function mapGrid(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'concept' => ['sometimes', 'string', Rule::in(CoffeeConcept::values())],
            'city' => ['nullable', 'string', 'max:100'],
            'min_score' => ['sometimes', 'numeric', 'between:0,100'],
            'south' => ['nullable', 'numeric', 'between:-90,90'],
            'north' => ['nullable', 'numeric', 'between:-90,90'],
            'west' => ['nullable', 'numeric', 'between:-180,180'],
            'east' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        try {
            $result = $this->mlClient->mapGrid(
                concept: (string) ($validated['concept'] ?? CoffeeConcept::Takeaway->value),
                filters: $validated,
            );
        } catch (MlServiceException $exception) {
            return response()->json($exception->toResponseArray(), $exception->statusCode);
        }

        return response()->json($result);
    }

    /**
     * Return curated 42-zone Jabodetabek overview ranked by concept.
     */
    public function zones(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'concept' => ['sometimes', 'string', Rule::in(CoffeeConcept::values())],
            'city' => ['nullable', 'string', 'max:100'],
            'tier' => ['nullable', 'string', 'max:50'],
            'limit' => ['sometimes', 'integer', 'between:1,42'],
        ]);

        try {
            $result = $this->mlClient->zones(
                concept: (string) ($validated['concept'] ?? CoffeeConcept::Takeaway->value),
                city: $validated['city'] ?? null,
                tier: $validated['tier'] ?? null,
                limit: (int) ($validated['limit'] ?? 42),
            );
        } catch (MlServiceException $exception) {
            return response()->json($exception->toResponseArray(), $exception->statusCode);
        }

        return response()->json($result);
    }
}
