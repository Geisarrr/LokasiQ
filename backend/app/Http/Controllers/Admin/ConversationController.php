<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ConversationChannel;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PropertyVerification;
use App\Services\Shared\ConversationService;
use App\Services\Shared\PrivateFileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function __construct(
        private readonly ConversationService $conversationService,
        private readonly PrivateFileService $privateFileService,
    ) {}

    public function index(Request $request, Order $order, string $channel): JsonResponse
    {
        $enum = ConversationChannel::tryFrom($channel);
        abort_if($enum === null, 404);

        $conversation = $this->conversationService->getConversationWithMessages(
            user: $request->user(),
            order: $order,
            channel: $enum,
        );

        return response()->json(['conversation' => $conversation]);
    }

    public function store(Request $request, Order $order, string $channel): JsonResponse|RedirectResponse
    {
        $enum = ConversationChannel::tryFrom($channel);
        abort_if($enum === null, 404);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png,webp,txt'],
        ]);

        $message = $this->conversationService->postMessage(
            user: $request->user(),
            order: $order,
            channel: $enum,
            body: $validated['body'],
            attachment: $request->file('attachment'),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pesan admin berhasil dikirim.',
                'data' => $message,
            ], 201);
        }

        return redirect()
            ->route('admin.order', ['order' => $order->id])
            ->with('status', 'Pesan berhasil dikirim.');
    }

    public function uploadVerificationEvidence(
        Request $request,
        Order $order,
        PropertyVerification $verification,
    ): JsonResponse|RedirectResponse {
        abort_if($verification->orderProperty->order_id !== $order->id, 404, 'Verifikasi tidak berasal dari pesanan ini.');

        $request->validate([
            'file' => ['required', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png,webp,txt'],
        ]);

        $privateFile = $this->privateFileService->storeForVerification(
            admin: $request->user(),
            verification: $verification,
            file: $request->file('file'),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Bukti verifikasi privat berhasil disimpan.',
                'file' => $privateFile,
            ], 201);
        }

        return redirect()
            ->route('admin.order', ['order' => $order->id])
            ->with('status', 'Bukti verifikasi berhasil diunggah.');
    }
}
