<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\AuditEvent;
use App\Models\PartnerProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class IdentityAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_brief_and_all_role_workspaces(): void
    {
        foreach (['/pelanggan', '/pelanggan/brief/baru', '/mitra', '/admin', '/admin/mitra'] as $path) {
            $this->get($path)->assertRedirect('/masuk');
        }
    }

    public function test_public_registration_always_creates_customer_and_ignores_role_escalation(): void
    {
        $response = $this->post('/daftar', [
            'name' => '  Rina Wijaya  ',
            'email' => '  Rina@LokasiQ.Test ',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'terms' => '1',
            'role' => 'admin',
            'status' => 'inactive',
        ]);

        $response->assertRedirect('/pelanggan');
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'rina@lokasiq.test')->first();
        $this->assertNotNull($user);
        $this->assertSame('Rina Wijaya', $user->name);
        $this->assertSame(UserRole::Customer, $user->role);
        $this->assertSame(UserStatus::Active, $user->status);

        $this->assertDatabaseHas('audit_events', [
            'actor_id' => $user->id,
            'event_type' => 'user.registered',
            'subject_id' => $user->id,
        ]);
    }

    public function test_registration_rejects_duplicate_email_case_insensitively(): void
    {
        User::factory()->customer()->create([
            'email' => 'nara@lokasiq.test',
        ]);

        $response = $this->from('/daftar')->post('/daftar', [
            'name' => 'Nara Duplikat',
            'email' => 'NARA@LokasiQ.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'terms' => '1',
        ]);

        $response->assertRedirect('/daftar')->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertSame(1, User::query()->count());
    }

    public function test_login_redirects_each_role_to_its_own_home_and_records_audit_event(): void
    {
        $cases = [
            ['factory' => 'customer', 'expected' => '/pelanggan'],
            ['factory' => 'partner', 'expected' => '/mitra'],
            ['factory' => 'admin', 'expected' => '/admin'],
        ];

        foreach ($cases as $index => $case) {
            $factoryMethod = $case['factory'];
            $email = "{$factoryMethod}{$index}@lokasiq.test";
            $user = User::factory()->{$factoryMethod}()->create([
                'email' => $email,
                'password' => 'password123',
            ]);

            $this->post('/masuk', [
                'email' => strtoupper($email),
                'password' => 'password123',
            ])->assertRedirect($case['expected']);

            $this->assertAuthenticatedAs($user);
            $this->get('/masuk')->assertRedirect($case['expected']);
            $this->assertDatabaseHas('audit_events', [
                'actor_id' => $user->id,
                'event_type' => 'user.logged_in',
            ]);

            $this->post('/keluar')->assertRedirect('/');
            $this->assertGuest();
        }
    }

    public function test_login_rate_limits_repeated_failed_attempts(): void
    {
        User::factory()->customer()->create([
            'email' => 'limit@lokasiq.test',
            'password' => 'password123',
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from('/masuk')->post('/masuk', [
                'email' => 'limit@lokasiq.test',
                'password' => 'salah-terus',
            ])->assertRedirect('/masuk')->assertSessionHasErrors('email');
        }

        $response = $this->from('/masuk')->post('/masuk', [
            'email' => 'limit@lokasiq.test',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/masuk')->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            session('errors')->first('email'),
        );
    }

    public function test_cross_role_access_is_forbidden_on_server(): void
    {
        $customer = User::factory()->customer()->create();
        $partner = User::factory()->partner()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($customer)->get('/admin')->assertForbidden();
        $this->actingAs($customer)->get('/mitra')->assertForbidden();

        $this->actingAs($partner)->get('/admin')->assertForbidden();
        $this->actingAs($partner)->get('/pelanggan')->assertForbidden();

        $this->actingAs($admin)->get('/pelanggan')->assertForbidden();
        $this->actingAs($admin)->get('/mitra')->assertForbidden();
    }

    public function test_inactive_user_cannot_log_in_and_active_session_is_revoked_when_deactivated(): void
    {
        $inactive = User::factory()->customer()->inactive()->create([
            'email' => 'nonaktif@lokasiq.test',
            'password' => 'password123',
        ]);

        $this->from('/masuk')->post('/masuk', [
            'email' => $inactive->email,
            'password' => 'password123',
        ])->assertRedirect('/masuk')->assertSessionHasErrors('email');
        $this->assertGuest();

        $activePartner = User::factory()->partner()->create();
        $this->actingAs($activePartner)->get('/mitra')->assertOk();

        $activePartner->update(['status' => UserStatus::Inactive]);

        $this->actingAs($activePartner->fresh())
            ->get('/mitra')
            ->assertRedirect('/masuk')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout_clears_session_records_audit_event_and_blocks_protected_pages(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)
            ->post('/keluar')
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertDatabaseHas('audit_events', [
            'actor_id' => $customer->id,
            'event_type' => 'user.logged_out',
        ]);
        $this->get('/pelanggan')->assertRedirect('/masuk');
    }

    public function test_only_admin_can_create_and_toggle_partner_accounts_with_profile_and_audit(): void
    {
        $customer = User::factory()->customer()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($customer)->post('/admin/mitra', [
            'name' => 'Mitra Tidak Sah',
            'email' => 'illegal@lokasiq.test',
            'password' => 'password123',
        ])->assertForbidden();

        $this->actingAs($admin)->post('/admin/mitra', [
            'name' => 'Nisa Putri',
            'email' => 'Nisa@LokasiQ.test',
            'password' => 'password123',
            'phone' => '+628123456789',
            'bio' => 'Konsultan coffee shop dine-in Jabodetabek.',
            'supported_concepts' => ['dine_in'],
            'max_active_orders' => 3,
        ])->assertRedirect('/admin/mitra')->assertSessionHas('status');

        $partner = User::query()->where('email', 'nisa@lokasiq.test')->first();
        $this->assertNotNull($partner);
        $this->assertSame(UserRole::Partner, $partner->role);
        $this->assertSame(UserStatus::Active, $partner->status);

        $profile = PartnerProfile::query()->find($partner->id);
        $this->assertNotNull($profile);
        $this->assertSame(['dine_in'], $profile->supported_concepts);
        $this->assertSame(3, $profile->max_active_orders);

        $this->assertDatabaseHas('audit_events', [
            'actor_id' => $admin->id,
            'event_type' => 'partner.account_created',
            'subject_id' => $partner->id,
        ]);

        $this->actingAs($admin)
            ->patch("/admin/mitra/{$partner->id}/status")
            ->assertRedirect('/admin/mitra');

        $this->assertSame(UserStatus::Inactive, $partner->fresh()->status);
        $this->assertDatabaseHas('audit_events', [
            'actor_id' => $admin->id,
            'event_type' => 'partner.status_updated',
            'subject_id' => $partner->id,
        ]);
    }

    public function test_forgot_password_is_neutral_and_reset_password_updates_credentials(): void
    {
        Notification::fake();

        $this->from('/lupa-password')
            ->post('/lupa-password', ['email' => 'tidak-terdaftar@lokasiq.test'])
            ->assertRedirect('/lupa-password')
            ->assertSessionHas('status', 'Jika alamat email tersebut terdaftar, tautan pemulihan kata sandi telah dikirim.');

        $user = User::factory()->customer()->create([
            'email' => 'reset@lokasiq.test',
            'password' => 'lama12345',
        ]);

        $token = Password::broker()->createToken($user);

        $this->get("/reset-password/{$token}?email={$user->email}")
            ->assertOk()
            ->assertSee($token, false)
            ->assertSee($user->email, false);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'baru67890',
            'password_confirmation' => 'baru67890',
        ])->assertRedirect('/masuk')->assertSessionHas('status');

        $this->assertTrue(Hash::check('baru67890', $user->fresh()->password));
        $this->assertSame(
            1,
            AuditEvent::query()->where('event_type', 'user.password_reset')->where('actor_id', $user->id)->count(),
        );

        $this->post('/masuk', [
            'email' => $user->email,
            'password' => 'baru67890',
        ])->assertRedirect('/pelanggan');
        $this->assertAuthenticatedAs($user);
    }
}
