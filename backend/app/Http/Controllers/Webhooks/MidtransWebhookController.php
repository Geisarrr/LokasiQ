<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Services\Shared\PaymentWebhookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function __construct(public PaymentWebhookService $webhookService) {}

    public function __invoke(Request $request): JsonResponse
    {
        $result = $this->webhookService->handle($request->all());

        return response()->json([
            'status' => $result['processing_status']->value,
        ], $result['http_status']);
    }
}
