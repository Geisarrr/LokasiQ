<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_sources', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 80)->unique();
            $table->string('name', 160);
            $table->string('source_type', 40)->index();
            $table->string('usage_policy_url', 255)->nullable();
            $table->string('attribution_text', 255)->nullable();
            $table->text('usage_notes')->nullable();
            $table->timestamp('terms_checked_at')->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('properties', function (Blueprint $table): void {
            $table->id();
            $table->string('canonical_code', 80)->unique();
            $table->string('name', 180);
            $table->text('address');
            $table->string('city', 80)->index();
            $table->string('unit_reference', 80)->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('coordinate_precision', 24)->default('exact');
            $table->string('status', 20)->default('active')->index();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['city', 'status']);
            $table->index(['latitude', 'longitude']);
        });

        Schema::create('property_listings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->restrictOnDelete();
            $table->foreignId('data_source_id')->constrained('data_sources')->restrictOnDelete();
            $table->string('external_reference', 160)->nullable();
            $table->string('source_url', 500)->nullable();
            $table->string('contact_name', 120)->nullable();
            $table->string('contact_channel', 40)->nullable();
            $table->string('contact_value', 160)->nullable();
            $table->boolean('contact_share_allowed')->default(false);
            $table->string('contact_permission_source', 160)->nullable();
            $table->timestamp('contact_permission_at')->nullable();
            $table->unsignedBigInteger('stated_price_idr')->nullable();
            $table->string('rent_period', 20)->default('yearly');
            $table->decimal('stated_area_sqm', 8, 2)->nullable();
            $table->json('stated_details')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();

            $table->unique(['property_id', 'id'], 'property_listings_property_id_composite_unique');
            $table->index(['property_id', 'data_source_id']);

            if (DB::getDriverName() !== 'pgsql') {
                $table->unique(['data_source_id', 'external_reference'], 'property_listings_source_ext_unique');
            }
        });

        Schema::create('order_properties', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->foreignId('property_id')->constrained('properties')->restrictOnDelete();
            $table->foreignId('order_area_id')->constrained('order_areas')->restrictOnDelete();
            $table->string('stage', 24)->default('sourced')->index();
            $table->text('rejection_reason')->nullable();
            $table->unsignedBigInteger('replacement_search_id')->nullable()->index();
            $table->foreignId('added_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['order_id', 'property_id'], 'order_properties_order_property_unique');
            $table->unique(['order_id', 'id'], 'order_properties_order_id_composite_unique');
            $table->index(['order_id', 'stage']);
        });

        Schema::create('property_verifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_property_id')->constrained('order_properties')->restrictOnDelete();
            $table->foreignId('property_listing_id')->constrained('property_listings')->restrictOnDelete();
            $table->foreignId('verified_by')->constrained('users')->restrictOnDelete();
            $table->string('status', 32)->index();
            $table->unsignedBigInteger('quoted_rent_idr')->nullable();
            $table->string('rent_period', 20)->default('yearly');
            $table->unsignedBigInteger('annual_rent_idr')->nullable();
            $table->string('conversion_rule', 120)->nullable();
            $table->decimal('area_sqm', 8, 2)->nullable();
            $table->json('mandatory_checks')->nullable();
            $table->boolean('mandatory_passed')->default(false)->index();
            $table->string('verification_method', 80)->nullable();
            $table->string('respondent_name', 120)->nullable();
            $table->timestamp('verified_at');
            $table->text('limitations_note')->nullable();
            $table->json('property_snapshot');
            $table->timestamp('recorded_at')->useCurrent();

            $table->index(['order_property_id', 'verified_at']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE UNIQUE INDEX property_listings_source_ext_unique ON property_listings (data_source_id, external_reference) WHERE external_reference IS NOT NULL');
            DB::statement('ALTER TABLE order_properties ADD CONSTRAINT order_properties_order_area_same_order_fk FOREIGN KEY (order_id, order_area_id) REFERENCES order_areas (order_id, id) ON DELETE RESTRICT');
            DB::statement("ALTER TABLE properties ADD CONSTRAINT properties_precision_check CHECK (coordinate_precision IN ('exact', 'street', 'approximate'))");
            DB::statement("ALTER TABLE property_verifications ADD CONSTRAINT property_verifications_status_check CHECK (status IN ('found', 'unconfirmed', 'confirmed_available', 'unavailable', 'expired'))");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('property_verifications');
        Schema::dropIfExists('order_properties');
        Schema::dropIfExists('property_listings');
        Schema::dropIfExists('properties');
        Schema::dropIfExists('data_sources');
    }
};
