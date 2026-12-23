<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->string('channel', 32);
            $table->timestamps();

            $table->unique(['order_id', 'channel']);
        });

        Schema::create('messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->restrictOnDelete();
            $table->foreignId('sender_id')->constrained('users')->restrictOnDelete();
            $table->text('body');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['conversation_id', 'created_at', 'id']);
        });

        Schema::create('private_files', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('message_id')->nullable()->constrained('messages')->restrictOnDelete();
            $table->foreignId('verification_id')->nullable()->constrained('property_verifications')->restrictOnDelete();
            $table->foreignId('report_id')->nullable()->constrained('reports')->restrictOnDelete();
            $table->string('disk', 40)->default('local');
            $table->string('storage_key', 255)->unique();
            $table->string('original_name', 255);
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('size_bytes');
            $table->string('sha256_hash', 64);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['order_id', 'created_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE conversations ADD CONSTRAINT conversations_channel_check CHECK (channel IN ('customer_admin', 'admin_partner'))");
            DB::statement('ALTER TABLE private_files ADD CONSTRAINT private_files_single_owner_check CHECK ((CASE WHEN message_id IS NOT NULL THEN 1 ELSE 0 END + CASE WHEN verification_id IS NOT NULL THEN 1 ELSE 0 END + CASE WHEN report_id IS NOT NULL THEN 1 ELSE 0 END) = 1)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('private_files');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};
