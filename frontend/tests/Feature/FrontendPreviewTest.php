<?php

namespace Tests\Feature;

use Tests\TestCase;

class FrontendPreviewTest extends TestCase
{
    public function test_every_frontend_page_renders_with_its_role_and_local_assets(): void
    {
        config(['frontend.preview' => true]);
        foreach (config('frontend.pages') as $key => $definition) {
            $order = str_starts_with($key, 'customer.') ? 103 : 102;
            $path = str_replace(['{order}', '{version}'], [(string) $order, '1'], $definition[0]);
            $response = $this->get($path);
            $response->assertOk();
            $response->assertSee('lang="id"', false);
            $response->assertSee('data-role="'.$definition[2].'"', false);
            $response->assertSee('/assets/css/app.css', false);
            $response->assertDontSee('figma.com/api/mcp/asset', false);
        }
    }

    public function test_customer_cannot_open_another_example_order_or_unknown_report_version(): void
    {
        config(['frontend.preview' => true]);
        $this->get('/pelanggan/pesanan/105')->assertNotFound();
        $this->get('/pelanggan/pesanan/999')->assertNotFound();
        $this->get('/pelanggan/pesanan/103/laporan/2')->assertNotFound();
        $this->get('/mitra/penugasan/105')->assertNotFound();
    }

    public function test_preview_workspaces_are_unavailable_when_preview_is_disabled(): void
    {
        config(['frontend.preview' => false]);
        foreach (['/demo', '/pelanggan', '/admin', '/mitra'] as $path) {
            $this->get($path)->assertNotFound();
        }
        $this->get('/')->assertOk()->assertDontSee('Jelajahi role');
    }

    public function test_preview_workspaces_are_not_exposed_in_production_even_if_flag_is_enabled(): void
    {
        config(['frontend.preview' => true]);
        $this->app['env'] = 'production';
        $this->get('/admin')->assertNotFound();
        $this->get('/demo')->assertNotFound();
    }

    public function test_checkout_is_blocked_and_published_reports_are_separate_from_drafts(): void
    {
        config(['frontend.preview' => true]);
        $this->get('/pelanggan/checkout/104')->assertOk()->assertSee('Pembayaran belum tersedia')->assertSee('Belum ditetapkan');
        $this->get('/pelanggan/pesanan/101/laporan/1')->assertSee('Laporan belum terbit')->assertDontSee('Lolos kriteria wajib');
        $this->get('/pelanggan/pesanan/103/laporan/1')->assertSee('LAPORAN VERSI 1')->assertSee('Rp120.000.000')->assertSee('80,5');
    }

    public function test_authentication_preview_never_creates_an_authenticated_session(): void
    {
        $this->post('/masuk', ['email' => 'customer@lokasiq.test', 'password' => 'example-password'])->assertRedirect('/masuk');
        $this->assertGuest();
        $this->get('/masuk')->assertSee('Autentikasi belum terhubung');
    }

    public function test_partner_shell_uses_website_navigation_instead_of_admin_sidebar(): void
    {
        config(['frontend.preview' => true]);
        $this->get('/mitra')->assertOk()->assertSee('Navigasi partner')->assertDontSee('id="workspace-nav"', false);
        $this->get('/admin')->assertOk()->assertSee('id="workspace-nav"', false);
    }
}
