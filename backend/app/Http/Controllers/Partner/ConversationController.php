<?php

namespace App\Http\Controllers\Partner;

use App\Enums\ConversationChannel;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Shared\ConversationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function __construct(
        private readonly ConversationService $conversationService,
    ) {}

    public function index(Request $request, Order $order): JsonResponse
    {
        $conversation = $this->conversationService->getConversationWithMessages(
            user: $request->user(),
            order: $order,
            channel: ConversationChannel::AdminPartner,
        );

        return response()->json(['conversation' => $conversation]);
    }

    public function store(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png,webp,txt'],
        ]);

        $message = $this->conversationService->postMessage(
            user: $request->user(),
            order: $order,
            channel: ConversationChannel::AdminPartner,
            body: $validated['body'],
            attachment: $request->file('attachment'),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Catatan internal berhasil dikirim ke admin.',
                'data' => $message,
            ], 201);
        }

        return redirect()
            ->route('partner.analysis', ['order' => $order->id])
            ->with('status', 'Catatan internal terkirim.');
    }
}
