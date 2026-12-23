<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreatePartnerRequest;
use App\Models\AuditEvent;
use App\Models\PartnerProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PartnerAccountController extends Controller
{
    public function store(CreatePartnerRequest $request): RedirectResponse
    {
        $admin = $request->user();
        $validated = $request->validated();

        $partner = DB::transaction(function () use ($admin, $validated): User {
            $partner = User::query()->create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'phone' => $validated['phone'] ?? null,
                'role' => UserRole::Partner,
                'status' => UserStatus::Active,
                'email_verified_at' => now(),
            ]);

            PartnerProfile::query()->create([
                'user_id' => $partner->id,
                'bio' => $validated['bio'] ?? null,
                'supported_concepts' => $validated['supported_concepts'] ?? ['takeaway', 'dine_in'],
                'accepting_offers' => $validated['accepting_offers'] ?? true,
                'max_active_orders' => $validated['max_active_orders'] ?? 2,
            ]);

            AuditEvent::record(
                eventType: 'partner.account_created',
                actor: $admin,
                subject: $partner,
                payload: [
                    'supported_concepts' => $validated['supported_concepts'] ?? ['takeaway', 'dine_in'],
                    'max_active_orders' => $validated['max_active_orders'] ?? 2,
                ],
            );

            return $partner;
        });

        return redirect()
            ->route('admin.partners')
            ->with('status', "Akun mitra {$partner->name} berhasil dibuat.");
    }

    public function toggleStatus(Request $request, User $partner): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);
        abort_unless($partner->isPartner(), 404);

        $previousStatus = $partner->status;
        $nextStatus = $partner->isActive() ? UserStatus::Inactive : UserStatus::Active;

        DB::transaction(function () use ($request, $partner, $previousStatus, $nextStatus): void {
            $partner->update(['status' => $nextStatus]);

            AuditEvent::record(
                eventType: 'partner.status_updated',
                actor: $request->user(),
                subject: $partner,
                payload: [
                    'from' => $previousStatus?->value,
                    'to' => $nextStatus->value,
                ],
            );
        });

        return redirect()
            ->route('admin.partners')
            ->with('status', "Status mitra {$partner->name} diubah menjadi {$nextStatus->label()}.");
    }
}
