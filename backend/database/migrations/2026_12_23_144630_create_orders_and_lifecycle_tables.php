<?php

use App\Enums\OrderChangeStatus;
use App\Enums\OrderStatus;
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
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('public_number', 32)->unique();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('brief_id')->unique()->constrained('briefs')->restrictOnDelete();
            $table->foreignId('initial_brief_version_id')->constrained('brief_versions')->restrictOnDelete();
            $table->foreignId('current_brief_version_id')->constrained('brief_versions')->restrictOnDelete();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->unsignedBigInteger('total_price_idr')->default(0);
            $table->string('currency', 8)->default('IDR');
            $table->string('status', 32)->default(OrderStatus::Draft->value);
            $table->json('terms_snapshot');
            $table->unsignedInteger('analysis_input_revision')->default(1);
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('sla_started_at')->nullable();
            $table->timestamp('area_choice_due_at')->nullable();
            $table->timestamp('original_report_due_at')->nullable();
            $table->timestamp('current_report_due_at')->nullable();
            $table->timestamp('first_report_published_at')->nullable();
            $table->timestamp('replacement_window_ends_at')->nullable();
            $table->timestamps();

            $table->index(['customer_id', 'created_at']);
            $table->index(['status', 'current_report_due_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE orders ADD CONSTRAINT orders_initial_brief_version_same_brief_fk FOREIGN KEY (brief_id, initial_brief_version_id) REFERENCES brief_versions (brief_id, id) ON DELETE RESTRICT');
            DB::statement('ALTER TABLE orders ADD CONSTRAINT orders_current_brief_version_same_brief_fk FOREIGN KEY (brief_id, current_brief_version_id) REFERENCES brief_versions (brief_id, id) ON DELETE RESTRICT');
        }

        Schema::create('order_components', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->foreignId('package_component_id')->constrained('package_components')->restrictOnDelete();
            $table->string('code', 64);
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price_idr')->default(0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['order_id', 'code']);
        });

        Schema::create('order_changes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->foreignId('proposed_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('accepted_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('new_brief_version_id')->nullable()->constrained('brief_versions')->restrictOnDelete();
            $table->string('change_type', 32);
            $table->string('status', 24)->default(OrderChangeStatus::Proposed->value);
            $table->text('reason');
            $table->json('before_snapshot')->nullable();
            $table->json('after_snapshot')->nullable();
            $table->timestamp('proposed_at')->useCurrent();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'status']);
        });

        Schema::create('work_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_component_id')->constrained('order_components')->restrictOnDelete();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('event_type', 32);
            $table->text('reason')->nullable();
            $table->timestamp('occurred_at')->useCurrent();
            $table->timestamp('recorded_at')->useCurrent();

            $table->index(['order_component_id', 'recorded_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_events');
        Schema::dropIfExists('order_changes');
        Schema::dropIfExists('order_components');

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_current_brief_version_same_brief_fk');
            DB::statement('ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_initial_brief_version_same_brief_fk');
        }

        Schema::dropIfExists('orders');
    }
};
