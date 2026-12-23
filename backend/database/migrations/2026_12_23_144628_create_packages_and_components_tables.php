<?php

use App\Enums\PackageStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->string('status', 24)->default(PackageStatus::Draft->value)->index();
            $table->text('terms_text')->nullable();
            $table->timestamps();
        });

        Schema::create('package_components', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->string('code', 64);
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price_idr')->default(0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['package_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_components');
        Schema::dropIfExists('packages');
    }
};
