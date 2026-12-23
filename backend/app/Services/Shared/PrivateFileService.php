<?php

namespace App\Services\Shared;

use App\Enums\ConversationChannel;
use App\Models\AuditEvent;
use App\Models\Message;
use App\Models\PrivateFile;
use App\Models\PropertyVerification;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PrivateFileService
{
    public const string DISK = 'local';

    public function storeForMessage(User $uploader, Message $message, UploadedFile $file): PrivateFile
    {
        $orderId = $message->conversation->order_id;

        return $this->storeUploadedFile(
            orderId: $orderId,
            uploader: $uploader,
            ownerType: 'messages',
            file: $file,
            ownerColumns: ['message_id' => $message->id],
        );
    }

    public function storeForVerification(User $admin, PropertyVerification $verification, UploadedFile $file): PrivateFile
    {
        abort_unless($admin->isAdmin(), 403, 'Hanya admin yang dapat mengunggah bukti verifikasi.');

        $orderId = $verification->orderProperty->order_id;

        return $this->storeUploadedFile(
            orderId: $orderId,
            uploader: $admin,
            ownerType: 'verifications',
            file: $file,
            ownerColumns: ['verification_id' => $verification->id],
        );
    }

    public function storeForReport(
        ?User $actor,
        Report $report,
        string $contents,
        string $originalName,
        string $mimeType = 'text/html',
    ): PrivateFile {
        $storageKey = "private/orders/{$report->order_id}/reports/".Str::uuid()->toString().'-'.Str::slug(pathinfo($originalName, PATHINFO_FILENAME)).'.'.pathinfo($originalName, PATHINFO_EXTENSION);
        Storage::disk(self::DISK)->put($storageKey, $contents);

        $privateFile = PrivateFile::query()->create([
            'order_id' => $report->order_id,
            'uploaded_by' => $actor?->id,
            'report_id' => $report->id,
            'disk' => self::DISK,
            'storage_key' => $storageKey,
            'original_name' => $originalName,
            'mime_type' => $mimeType,
            'size_bytes' => strlen($contents),
            'sha256_hash' => hash('sha256', $contents),
            'created_at' => now(),
        ]);

        AuditEvent::record(
            eventType: 'private_file.stored',
            actor: $actor,
            subject: $privateFile,
            orderId: $report->order_id,
            payload: ['owner_type' => 'report', 'report_id' => $report->id],
        );

        return $privateFile;
    }

    /**
     * Strict server-side authorization for every private file download (FR-22, FR-27, FR-31, AC-12, AC-24, AC-33).
     */
    public function canDownload(User $user, PrivateFile $file): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $order = $file->order;

        if ($file->message_id !== null) {
            $channel = $file->message?->conversation?->channel;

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

        if ($file->verification_id !== null) {
            // Internal verification evidence is strictly restricted to Admin and active assigned Partner (FR-31).
            return $user->isPartner()
                && $order->activeAssignment()?->partner_id === $user->id;
        }

        if ($file->report_id !== null) {
            if ($user->isCustomer()) {
                return $order->customer_id === $user->id;
            }

            if ($user->isPartner()) {
                return $order->activeAssignment()?->partner_id === $user->id;
            }
        }

        return false;
    }

    /**
     * @param  array<string, int>  $ownerColumns
     */
    private function storeUploadedFile(
        int $orderId,
        User $uploader,
        string $ownerType,
        UploadedFile $file,
        array $ownerColumns,
    ): PrivateFile {
        $extension = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $storageKey = "private/orders/{$orderId}/{$ownerType}/".Str::uuid()->toString().".{$extension}";
        $contents = (string) file_get_contents($file->getRealPath());

        Storage::disk(self::DISK)->put($storageKey, $contents);

        $privateFile = PrivateFile::query()->create(array_merge([
            'order_id' => $orderId,
            'uploaded_by' => $uploader->id,
            'disk' => self::DISK,
            'storage_key' => $storageKey,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType() ?: 'application/octet-stream',
            'size_bytes' => strlen($contents),
            'sha256_hash' => hash('sha256', $contents),
            'created_at' => now(),
        ], $ownerColumns));

        AuditEvent::record(
            eventType: 'private_file.stored',
            actor: $uploader,
            subject: $privateFile,
            orderId: $orderId,
            payload: [
                'owner_type' => $privateFile->ownerType(),
                'size_bytes' => $privateFile->size_bytes,
            ],
        );

        return $privateFile;
    }
}
