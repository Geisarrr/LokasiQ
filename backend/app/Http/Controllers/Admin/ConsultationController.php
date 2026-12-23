<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AppointmentReason;
use App\Http\Controllers\Controller;
use App\Models\ConsultationAppointment;
use App\Models\Order;
use App\Services\Shared\ConsultationService;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConsultationController extends Controller
{
    public function __construct(
        private readonly ConsultationService $consultationService,
    ) {}

    public function propose(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'starts_at' => ['required', 'date'],
            'reason' => ['nullable', 'string', Rule::enum(AppointmentReason::class)],
            'replaces_appointment_id' => ['nullable', 'integer', 'exists:consultation_appointments,id'],
            'meeting_channel' => ['nullable', 'string', 'max:60'],
            'meeting_url' => ['nullable', 'url', 'max:500'],
            'requested_at' => ['nullable', 'date'],
            'change_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $appointment = $this->consultationService->proposeAppointment(
            admin: $request->user(),
            order: $order,
            startsAt: CarbonImmutable::parse($validated['starts_at']),
            reason: AppointmentReason::from((string) ($validated['reason'] ?? AppointmentReason::Initial->value)),
            replacesAppointmentId: isset($validated['replaces_appointment_id']) ? (int) $validated['replaces_appointment_id'] : null,
            meetingChannel: $validated['meeting_channel'] ?? null,
            meetingUrl: $validated['meeting_url'] ?? null,
            requestedAt: isset($validated['requested_at']) ? CarbonImmutable::parse($validated['requested_at']) : null,
            changeNotes: $validated['change_notes'] ?? null,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Usulan jadwal konsultasi 30 menit berhasil dibuat (belum terkonfirmasi).',
                'appointment' => $appointment,
            ], 201);
        }

        return redirect()
            ->route('admin.consultations')
            ->with('status', 'Usulan jadwal konsultasi berhasil dicatat.');
    }

    public function confirm(Request $request, ConsultationAppointment $appointment): JsonResponse|RedirectResponse
    {
        $confirmed = $this->consultationService->confirmAppointment($request->user(), $appointment);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Jadwal konsultasi berhasil dikonfirmasi.',
                'appointment' => $confirmed,
            ]);
        }

        return redirect()
            ->route('admin.consultations')
            ->with('status', 'Jadwal konsultasi terkonfirmasi.');
    }

    public function markPartnerFailure(Request $request, ConsultationAppointment $appointment): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        $updated = $this->consultationService->recordPartnerFailure($request->user(), $appointment, $validated['notes']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Kendala kehadiran/pembatalan mitra tercatat. Hak reschedule pelanggan tetap utuh.',
                'appointment' => $updated,
            ]);
        }

        return redirect()
            ->route('admin.consultations')
            ->with('status', 'Status kendala mitra pada konsultasi telah dicatat.');
    }
}
