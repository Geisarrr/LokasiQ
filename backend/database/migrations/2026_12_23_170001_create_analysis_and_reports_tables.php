<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partner_offers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->foreignId('partner_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('offered_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->unsignedSmallInteger('sequence_number')->default(1);
            $table->string('status', 24)->default('offered')->index();
            $table->timestamp('offered_at');
            $table->timestamp('expires_at');
            $table->timestamp('responded_at')->nullable();
            $table->text('decline_reason')->nullable();
            $table->timestamps();

            $table->index(['status', 'expires_at']);
            $table->index(['order_id', 'status']);
            $table->index(['partner_id', 'status']);
        });

        Schema::create('partner_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->foreignId('partner_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('partner_offer_id')->unique()->constrained('partner_offers')->restrictOnDelete();
            $table->string('status', 24)->default('active')->index();
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();
            $table->foreignId('revoked_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->text('revocation_reason')->nullable();
            $table->timestamps();

            $table->index(['partner_id', 'status']);
            $table->index(['order_id', 'status']);
        });

        Schema::create('analyses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->foreignId('assignment_id')->constrained('partner_assignments')->restrictOnDelete();
            $table->foreignId('brief_version_id')->constrained('brief_versions')->restrictOnDelete();
            $table->unsignedInteger('version');
            $table->unsignedInteger('input_revision');
            $table->string('status', 24)->default('draft')->index();
            $table->string('method_version', 40)->default('v1');
            $table->unsignedSmallInteger('primary_radius_meters')->default(500);
            $table->text('partner_rationale')->nullable();
            $table->text('assumptions_notes')->nullable();
            $table->text('needs_fix_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('input_digest', 64)->nullable();
            $table->timestamps();

            $table->unique(['order_id', 'version']);
            $table->index(['order_id', 'status']);
        });

        Schema::create('analysis_criteria', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('analysis_id')->constrained('analyses')->restrictOnDelete();
            $table->string('code', 64);
            $table->string('label', 160);
            $table->string('unit', 40)->nullable();
            $table->string('direction', 32)->default('higher_is_better');
            $table->decimal('weight_percent', 5, 2);
            $table->text('normalization_rule')->nullable();
            $table->unsignedSmallInteger('radius_meters')->nullable();
            $table->string('data_source_requirement', 160)->nullable();
            $table->text('rationale');
            $table->boolean('is_required')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['analysis_id', 'code']);
        });

        Schema::create('candidate_assessments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('analysis_id')->constrained('analyses')->restrictOnDelete();
            $table->foreignId('order_property_id')->constrained('order_properties')->restrictOnDelete();
            $table->foreignId('verification_id')->constrained('property_verifications')->restrictOnDelete();
            $table->boolean('mandatory_pass')->default(false);
            $table->decimal('total_score', 6, 2)->nullable();
            $table->json('indicator_snapshot');
            $table->text('tradeoff_summary')->nullable();
            $table->timestamps();

            $table->unique(['analysis_id', 'order_property_id']);
        });

        Schema::create('reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('analysis_id')->unique()->constrained('analyses')->restrictOnDelete();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->unsignedInteger('version');
            $table->string('report_type', 24)->default('initial')->index();
            $table->foreignId('published_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('published_at');
            $table->text('revision_reason')->nullable();
            $table->string('snapshot_hash', 64);
            $table->json('snapshot');
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['order_id', 'version']);
            $table->index(['order_id', 'published_at']);
        });

        Schema::create('report_properties', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->restrictOnDelete();
            $table->foreignId('candidate_assessment_id')->unique()->constrained('candidate_assessments')->restrictOnDelete();
            $table->foreignId('property_id')->constrained('properties')->restrictOnDelete();
            $table->unsignedSmallInteger('display_order');
            $table->unsignedSmallInteger('rank_position');
            $table->decimal('total_score', 6, 2);
            $table->boolean('is_fulfillment_candidate')->default(true);
            $table->json('property_snapshot');

            $table->unique(['report_id', 'display_order']);
            $table->unique(['report_id', 'property_id']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("CREATE UNIQUE INDEX partner_offers_one_open_per_order ON partner_offers (order_id) WHERE status = 'offered'");
            DB::statement("CREATE UNIQUE INDEX partner_assignments_one_active_per_order ON partner_assignments (order_id) WHERE status = 'active'");
            DB::statement('ALTER TABLE analysis_criteria ADD CONSTRAINT analysis_criteria_weight_non_negative CHECK (weight_percent >= 0 AND weight_percent <= 100)');
            DB::statement('ALTER TABLE candidate_assessments ADD CONSTRAINT candidate_assessments_score_range CHECK (total_score IS NULL OR (total_score >= 0 AND total_score <= 100))');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('report_properties');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('candidate_assessments');
        Schema::dropIfExists('analysis_criteria');
        Schema::dropIfExists('analyses');
        Schema::dropIfExists('partner_assignments');
        Schema::dropIfExists('partner_offers');
    }
};
