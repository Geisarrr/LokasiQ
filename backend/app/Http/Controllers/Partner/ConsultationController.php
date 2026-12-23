<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\ConsultationAppointment;
use App\Services\Shared\ConsultationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function __construct(
        private readonly ConsultationService $consultationService,
    ) {}

    public function complete(Request $request, ConsultationAppointment $appointment): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'summary_notes' => ['required', 'string', 'max:5000'],
        ]);

        $completed = $this->consultationService->completeAppointment(
            partner: $request->user(),
            appointment: $appointment,
            summaryNotes: $validated['summary_notes'],
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Sesi konsultasi selesai dan ringkasan berhasil disimpan.',
                'appointment' => $completed,
            ]);
        }

        return redirect()
            ->route('partner.consultations')
            ->with('status', 'Ringkasan konsultasi berhasil disimpan.');
    }
}
