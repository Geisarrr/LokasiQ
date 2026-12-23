<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->restrictOnDelete();
            $table->foreignId('order_component_id')->unique()->constrained('order_components')->restrictOnDelete();
            $table->string('status', 32)->default('pending_coordination')->index();
            $table->unsignedSmallInteger('duration_minutes')->default(30);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('consultation_appointments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations')->restrictOnDelete();
            $table->foreignId('assignment_id')->constrained('partner_assignments')->restrictOnDelete();
            $table->foreignId('scheduled_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('replaces_appointment_id')->nullable()->constrained('consultation_appointments')->restrictOnDelete();
            $table->string('reason', 32)->default('initial');
            $table->string('status', 32)->default('proposed')->index();
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->string('meeting_channel', 60)->nullable();
            $table->string('meeting_url', 500)->nullable();
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('customer_confirmed_at')->nullable();
            $table->timestamp('partner_confirmed_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('attended_at')->nullable();
            $table->text('summary_notes')->nullable();
            $table->text('change_notes')->nullable();
            $table->timestamps();

            $table->index(['consultation_id', 'status']);
        });

        Schema::create('support_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->foreignId('requested_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('report_id')->nullable()->constrained('reports')->restrictOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained('consultation_appointments')->restrictOnDelete();
            $table->string('type', 32)->index();
            $table->string('status', 36)->default('open')->index();
            $table->text('description');
            $table->json('eligibility_snapshot')->nullable();
            $table->text('resolution_notes')->nullable();
            $table->string('customer_decision', 64)->nullable();
            $table->timestamp('customer_decided_at')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'type', 'status']);
        });

        Schema::create('replacement_searches', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->restrictOnDelete();
            $table->foreignId('support_request_id')->unique()->constrained('support_requests')->restrictOnDelete();
            $table->string('status', 24)->default('in_progress')->index();
            $table->json('available_snapshot');
            $table->foreignId('started_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('started_at');
            $table->timestamp('due_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('outcome_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('refunds', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->foreignId('payment_id')->constrained('payments')->restrictOnDelete();
            $table->foreignId('support_request_id')->nullable()->constrained('support_requests')->restrictOnDelete();
            $table->foreignId('proposed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('idempotency_key', 120)->unique();
            $table->string('trigger_reason', 120);
            $table->json('calculation_snapshot');
            $table->unsignedBigInteger('amount_idr');
            $table->string('status', 32)->default('pending_approval')->index();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('provider_reference', 160)->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->index(['payment_id', 'status']);
        });

        Schema::create('refund_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('refund_id')->constrained('refunds')->restrictOnDelete();
            $table->foreignId('order_component_id')->constrained('order_components')->restrictOnDelete();
            $table->unsignedBigInteger('amount_idr');
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['refund_id', 'order_component_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE consultation_appointments ADD CONSTRAINT consultation_appointments_time_check CHECK (ends_at > starts_at)');
            DB::statement("CREATE UNIQUE INDEX consultation_one_active_confirmed ON consultation_appointments (consultation_id) WHERE status = 'confirmed'");
            DB::statement("CREATE UNIQUE INDEX consultation_one_standard_reschedule ON consultation_appointments (consultation_id) WHERE reason = 'standard_reschedule' AND confirmed_at IS NOT NULL");
            DB::statement("CREATE UNIQUE INDEX consultation_one_customer_exception ON consultation_appointments (consultation_id) WHERE reason = 'customer_exception' AND confirmed_at IS NOT NULL");
            DB::statement('ALTER TABLE refunds ADD CONSTRAINT refunds_amount_positive CHECK (amount_idr > 0)');
            DB::statement('ALTER TABLE refund_items ADD CONSTRAINT refund_items_amount_positive CHECK (amount_idr > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('refund_items');
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('replacement_searches');
        Schema::dropIfExists('support_requests');
        Schema::dropIfExists('consultation_appointments');
        Schema::dropIfExists('consultations');
    }
};
