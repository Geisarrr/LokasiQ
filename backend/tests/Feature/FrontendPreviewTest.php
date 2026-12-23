<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_frontend_page_renders_with_its_role_and_local_assets(): void
    {
        $customer = User::factory()->customer()->create();
        $partner = User::factory()->partner()->create();
        $admin = User::factory()->admin()->create();

        foreach (config('frontend.pages') as $key => $definition) {
            $role = $definition[2];
            $order = str_starts_with($key, 'customer.') ? 103 : 102;
            $path = str_replace(['{order}', '{version}'], [(string) $order, '1'], $definition[0]);

            $actor = match ($role) {
                'customer' => $customer,
                'partner' => $partner,
                'admin' => $admin,
                default => null,
            };

            $request = $actor !== null ? $this->actingAs($actor) : $this;
            $response = $request->get($path);
            $response->assertOk();
            $response->assertSee('lang="id"', false);
            $response->assertSee('data-role="'.$role.'"', false);
            $response->assertSee('/assets/css/app.css', false);
            $response->assertDontSee('figma.com/api/mcp/asset', false);
        }
    }

    public function test_customer_cannot_open_another_example_order_or_unknown_report_version(): void
    {
        $customer = User::factory()->customer()->create();
        $partner = User::factory()->partner()->create();

        $this->actingAs($customer)->get('/pelanggan/pesanan/105')->assertNotFound();
        $this->actingAs($customer)->get('/pelanggan/pesanan/999')->assertNotFound();
        $this->actingAs($customer)->get('/pelanggan/pesanan/103/laporan/2')->assertNotFound();
        $this->actingAs($partner)->get('/mitra/penugasan/105')->assertNotFound();
    }

    public function test_guests_are_redirected_to_login_for_protected_workspaces_and_demo_respects_preview_flag(): void
    {
        config(['frontend.preview' => false]);
        $this->get('/demo')->assertNotFound();
        foreach (['/pelanggan', '/admin', '/mitra'] as $path) {
            $this->get($path)->assertRedirect('/masuk');
        }
        $this->get('/')->assertOk()->assertDontSee('Jelajahi role');
    }

    public function test_demo_is_not_exposed_in_production_even_if_flag_is_enabled(): void
    {
        config(['frontend.preview' => true]);
        $this->app['env'] = 'production';
        $this->get('/demo')->assertNotFound();
        $this->get('/admin')->assertRedirect('/masuk');
    }

    public function test_checkout_is_blocked_and_published_reports_are_separate_from_drafts(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get('/pelanggan/checkout/104')->assertOk()->assertSee('Pembayaran belum tersedia')->assertSee('Belum ditetapkan');
        $this->actingAs($customer)->get('/pelanggan/pesanan/101/laporan/1')->assertSee('Laporan belum terbit')->assertDontSee('Lolos kriteria wajib');
        $this->actingAs($customer)->get('/pelanggan/pesanan/103/laporan/1')->assertSee('LAPORAN VERSI 1')->assertSee('Rp120.000.000')->assertSee('80,5');
    }

    public function test_invalid_login_never_creates_an_authenticated_session(): void
    {
        $this->from('/masuk')
            ->post('/masuk', ['email' => 'customer@lokasiq.test', 'password' => 'wrong-password'])
            ->assertRedirect('/masuk')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_partner_shell_uses_website_navigation_instead_of_admin_sidebar(): void
    {
        $partner = User::factory()->partner()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($partner)->get('/mitra')->assertOk()->assertSee('Navigasi partner')->assertDontSee('id="workspace-nav"', false);
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('id="workspace-nav"', false);
    }
}
