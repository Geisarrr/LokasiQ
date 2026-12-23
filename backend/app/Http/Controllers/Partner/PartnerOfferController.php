<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Partner\DeclinePartnerOfferRequest;
use App\Models\PartnerOffer;
use App\Services\Partner\PartnerOfferResponseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PartnerOfferController extends Controller
{
    public function __construct(
        private readonly PartnerOfferResponseService $responseService,
    ) {}

    public function accept(Request $request, PartnerOffer $offer): JsonResponse|RedirectResponse
    {
        abort_if($offer->partner_id !== $request->user()->id, 403, 'Tawaran ini bukan untuk akun mitra Anda.');

        $assignment = $this->responseService->accept($request->user(), $offer);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Tawaran penugasan berhasil diterima.',
                'assignment' => $assignment,
            ]);
        }

        return redirect()
            ->route('partner.analysis', ['order' => $assignment->order_id])
            ->with('status', 'Tawaran penugasan diterima. Anda kini memiliki akses kerja pesanan ini.');
    }

    public function decline(DeclinePartnerOfferRequest $request, PartnerOffer $offer): JsonResponse|RedirectResponse
    {
        abort_if($offer->partner_id !== $request->user()->id, 403, 'Tawaran ini bukan untuk akun mitra Anda.');

        $result = $this->responseService->decline(
            partner: $request->user(),
            offer: $offer,
            reason: $request->validated('reason'),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Tawaran penugasan ditolak.',
                'offer' => $result['offer'],
                'reoffered_to_partner_id' => $result['next_offer']?->partner_id,
                'escalated_to_admin' => $result['next_offer'] === null,
            ]);
        }

        return redirect()
            ->route('partner.offers')
            ->with('status', 'Tawaran penugasan telah ditolak.');
    }
}
