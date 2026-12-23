<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OfferPartnerRequest;
use App\Http\Requests\Admin\RevokePartnerAssignmentRequest;
use App\Models\Order;
use App\Models\PartnerAssignment;
use App\Models\User;
use App\Services\Admin\PartnerAssignmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class PartnerAssignmentController extends Controller
{
    public function __construct(
        private readonly PartnerAssignmentService $assignmentService,
    ) {}

    public function offer(OfferPartnerRequest $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $partner = User::query()->findOrFail($validated['partner_id']);

        $offer = $this->assignmentService->offerToPartner(
            admin: $request->user(),
            order: $order,
            partner: $partner,
            ttlHours: (int) ($validated['ttl_hours'] ?? 4),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Tawaran penugasan berhasil dikirim ke mitra.',
                'offer' => $offer,
            ], 201);
        }

        return redirect()
            ->route('admin.order', ['order' => $order->id])
            ->with('status', "Tawaran penugasan dikirim ke {$partner->name}.");
    }

    public function revoke(RevokePartnerAssignmentRequest $request, PartnerAssignment $assignment): JsonResponse|RedirectResponse
    {
        $revoked = $this->assignmentService->revokeAssignment(
            admin: $request->user(),
            assignment: $assignment,
            reason: $request->validated('reason'),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Penugasan mitra berhasil dicabut dan akses operasional dihentikan.',
                'assignment' => $revoked,
            ]);
        }

        return redirect()
            ->route('admin.order', ['order' => $revoked->order_id])
            ->with('status', 'Penugasan mitra berhasil dicabut.');
    }
}
