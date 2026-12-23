<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('areas', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 80)->unique();
            $table->string('name', 160);
            $table->string('city', 80)->index();
            $table->string('status', 20)->default('active')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('area_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('area_id')->constrained('areas')->restrictOnDelete();
            $table->unsignedInteger('version');
            $table->string('name', 160);
            $table->string('city', 80)->index();
            $table->json('boundary_geojson');
            $table->decimal('centroid_lat', 10, 7);
            $table->decimal('centroid_lng', 10, 7);
            $table->json('context_snapshot');
            $table->string('data_source_name', 160);
            $table->date('data_as_of_date')->nullable();
            $table->text('limitations_note')->nullable();
            $table->text('curation_rationale')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['area_id', 'version']);
            $table->index(['city', 'version']);
        });

        Schema::create('order_areas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->foreignId('area_version_id')->constrained('area_versions')->restrictOnDelete();
            $table->unsignedSmallInteger('recommendation_round')->default(1);
            $table->string('status', 24)->default('draft')->index();
            $table->json('recommendation_snapshot')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('sent_at')->nullable();
            $table->foreignId('selected_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('selected_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->unique(['order_id', 'recommendation_round', 'area_version_id'], 'order_areas_round_version_unique');
            $table->unique(['order_id', 'id'], 'order_areas_order_id_composite_unique');
            $table->index(['order_id', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE areas ADD CONSTRAINT areas_status_check CHECK (status IN ('active', 'archived'))");
            DB::statement("ALTER TABLE order_areas ADD CONSTRAINT order_areas_status_check CHECK (status IN ('draft', 'sent', 'selected', 'rejected', 'superseded'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_areas');
        Schema::dropIfExists('area_versions');
        Schema::dropIfExists('areas');
    }
};
