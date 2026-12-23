<?php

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
        Schema::create('briefs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->string('title', 120)->nullable();
            $table->json('draft_payload')->nullable();
            $table->timestamps();

            $table->index(['customer_id', 'updated_at']);
        });

        Schema::create('brief_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('brief_id')->constrained('briefs')->restrictOnDelete();
            $table->unsignedInteger('version');
            $table->string('concept', 24);
            $table->unsignedSmallInteger('schema_version')->default(1);
            $table->json('requirements');
            $table->timestamp('submitted_at')->useCurrent();

            $table->unique(['brief_id', 'version']);
            $table->unique(['brief_id', 'id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brief_versions');
        Schema::dropIfExists('briefs');
    }
};
