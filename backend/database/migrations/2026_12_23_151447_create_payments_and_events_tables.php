<?php

use App\Enums\PaymentEventStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->string('provider', 32)->default('midtrans');
            $table->string('merchant_reference', 64)->unique();
            $table->string('provider_reference', 120)->nullable();
            $table->string('payment_method', 64)->nullable();
            $table->unsignedBigInteger('amount_idr');
            $table->string('currency', 8)->default('IDR');
            $table->string('status', 24)->default(PaymentStatus::Pending->value);
            $table->string('checkout_url', 500)->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('settled_at')->nullable();
            $table->timestamp('allocated_at')->nullable();
            $table->timestamp('reconciliation_flagged_at')->nullable();
            $table->text('reconciliation_reason')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'status']);
            $table->index(['provider', 'provider_reference']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE UNIQUE INDEX payments_single_allocated_per_order_unique ON payments (order_id) WHERE allocated_at IS NOT NULL');
            DB::statement('CREATE UNIQUE INDEX payments_provider_reference_unique ON payments (provider, provider_reference) WHERE provider_reference IS NOT NULL');
        }

        Schema::create('payment_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->restrictOnDelete();
            $table->unsignedBigInteger('refund_id')->nullable()->index();
            $table->string('provider', 32)->default('midtrans');
            $table->string('event_type', 64);
            $table->string('deduplication_key', 160)->unique();
            $table->boolean('signature_valid')->default(false);
            $table->string('processing_status', 32)->default(PaymentEventStatus::Received->value);
            $table->json('payload')->nullable();
            $table->timestamp('provider_occurred_at')->nullable();
            $table->timestamp('received_at')->useCurrent();
            $table->timestamp('processed_at')->nullable();

            $table->index(['payment_id', 'received_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_events');

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS payments_provider_reference_unique');
            DB::statement('DROP INDEX IF EXISTS payments_single_allocated_per_order_unique');
        }

        Schema::dropIfExists('payments');
    }
};
