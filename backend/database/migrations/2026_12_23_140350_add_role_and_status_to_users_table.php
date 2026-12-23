<?php

use App\Enums\UserRole;
use App\Enums\UserStatus;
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
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 24)->default(UserRole::Customer->value)->after('password');
            $table->string('status', 24)->default(UserStatus::Active->value)->after('role');
            $table->string('phone', 32)->nullable()->after('status');

            $table->index(['role', 'status']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE UNIQUE INDEX users_email_lower_unique ON users (LOWER(email))');
            DB::statement("CREATE UNIQUE INDEX users_single_active_admin_unique ON users (role) WHERE role = 'admin' AND status = 'active'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS users_single_active_admin_unique');
            DB::statement('DROP INDEX IF EXISTS users_email_lower_unique');
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['role', 'status']);
            $table->dropColumn(['role', 'status', 'phone']);
        });
    }
};
