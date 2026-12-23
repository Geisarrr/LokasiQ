<?php

namespace App\Http\Controllers\Customer;

use App\Enums\CoffeeConcept;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\SaveBriefDraftRequest;
use App\Http\Requests\Customer\SubmitBriefRequest;
use App\Models\Brief;
use App\Services\Customer\BriefService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class BriefController extends Controller
{
    public function __construct(public BriefService $briefService) {}

    public function storeDraft(SaveBriefDraftRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $brief = $this->briefService->saveDraft(
            customer: $request->user(),
            draftPayload: Arr::except($validated, ['title']),
            title: $validated['title'] ?? null,
        );

        return redirect()
            ->route('customer.brief', ['brief' => $brief->id])
            ->with('status', 'Draf brief berhasil disimpan.');
    }

    public function updateDraft(SaveBriefDraftRequest $request, Brief $brief): RedirectResponse
    {
        Gate::authorize('update', $brief);

        $validated = $request->validated();

        $this->briefService->saveDraft(
            customer: $request->user(),
            draftPayload: Arr::except($validated, ['title']),
            title: $validated['title'] ?? $brief->title,
            brief: $brief,
        );

        return redirect()
            ->route('customer.brief', ['brief' => $brief->id])
            ->with('status', 'Perubahan draf brief berhasil disimpan.');
    }

    public function submit(SubmitBriefRequest $request, Brief $brief): RedirectResponse
    {
        Gate::authorize('submit', $brief);

        $validated = $request->validated();
        $concept = CoffeeConcept::from($validated['concept']);
        $requirements = Arr::except($validated, ['title', 'concept']);

        $version = $this->briefService->submitVersion(
            customer: $request->user(),
            brief: $brief,
            concept: $concept,
            requirements: $requirements,
            title: $validated['title'],
        );

        return redirect()
            ->route('customer.brief', ['brief' => $brief->id])
            ->with('status', "Brief versi {$version->version} berhasil disimpan dan siap untuk checkout.");
    }
}
