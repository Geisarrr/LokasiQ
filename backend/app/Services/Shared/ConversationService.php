<?php

namespace App\Services\Shared;

use App\Enums\ConversationChannel;
use App\Models\AuditEvent;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ConversationService
{
    public function __construct(
        private readonly PrivateFileService $privateFileService,
    ) {}

    /**
     * Strict server-side channel & role access check (FR-22, FR-27, AC-24, AC-33).
     */
    public function canAccessChannel(User $user, Order $order, ConversationChannel $channel): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isCustomer()) {
            return $channel === ConversationChannel::CustomerAdmin
                && $order->customer_id === $user->id;
        }

        if ($user->isPartner()) {
            return $channel === ConversationChannel::AdminPartner
                && $order->activeAssignment()?->partner_id === $user->id;
        }

        return false;
    }

    public function getConversationWithMessages(User $user, Order $order, ConversationChannel $channel): Conversation
    {
        abort_unless($this->canAccessChannel($user, $order, $channel), 403, 'Anda tidak memiliki izin mengakses kanal percakapan ini.');

        $conversation = Conversation::query()->firstOrCreate([
            'order_id' => $order->id,
            'channel' => $channel->value,
        ]);

        return $conversation->load(['messages.sender', 'messages.attachments']);
    }

    public function postMessage(
        User $user,
        Order $order,
        ConversationChannel $channel,
        string $body,
        ?UploadedFile $attachment = null,
    ): Message {
        abort_unless($this->canAccessChannel($user, $order, $channel), 403, 'Anda tidak memiliki izin mengirim pesan pada kanal ini.');

        return DB::transaction(function () use ($user, $order, $channel, $body, $attachment): Message {
            $conversation = Conversation::query()->firstOrCreate([
                'order_id' => $order->id,
                'channel' => $channel->value,
            ]);

            $message = Message::query()->create([
                'conversation_id' => $conversation->id,
                'sender_id' => $user->id,
                'body' => trim($body),
                'created_at' => now(),
            ]);

            if ($attachment !== null) {
                $this->privateFileService->storeForMessage($user, $message, $attachment);
            }

            AuditEvent::record(
                eventType: 'conversation.message_posted',
                actor: $user,
                subject: $message,
                orderId: $order->id,
                payload: [
                    'channel' => $channel->value,
                    'has_attachment' => $attachment !== null,
                ],
            );

            return $message->load(['sender', 'attachments']);
        });
    }
}
