<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerReferenceLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_area_recommendations_are_hidden_for_an_unpaid_draft(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get('/pelanggan/area?order=104')->assertOk()
            ->assertSee('Akses rekomendasi terkunci')
            ->assertDontSee('data-area-check', false)
            ->assertDontSee('data-confirm-areas', false);
        $this->actingAs($customer)->get('/pelanggan/area?order=101')->assertOk()
            ->assertSee('data-area-check', false)
            ->assertSee('data-confirm-areas', false);
        $this->actingAs($customer)->get('/pelanggan/area?order=105')->assertNotFound();
    }

    public function test_property_guides_require_a_published_report_and_a_known_candidate(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get('/pelanggan/pesanan/101/pilihan-ruko')->assertOk()
            ->assertSee('Pilihan ruko belum tersedia')
            ->assertDontSee('data-property-select', false);
        $this->actingAs($customer)->get('/pelanggan/pesanan/103/pilihan-ruko?unit=B-02')->assertOk()
            ->assertSee('Unit Boulevard')
            ->assertSee('data-property-select="B-02"', false);
        $this->actingAs($customer)->get('/pelanggan/pesanan/103/pilihan-ruko?unit=unknown')->assertNotFound();
    }

    public function test_consultation_and_claim_previews_keep_unconfirmed_outcomes_explicit(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get('/pelanggan/pesanan/101/ruang-konsultasi')->assertSee('Sesi belum terkonfirmasi');
        $this->actingAs($customer)->get('/pelanggan/pesanan/103/ruang-konsultasi')->assertSee('Tautan pertemuan belum tersedia');
        $this->actingAs($customer)->get('/pelanggan/pesanan/103/ringkasan-konsultasi')->assertSee('Contoh format, bukan hasil sesi yang telah berlangsung.');
        $this->actingAs($customer)->get('/pelanggan/pesanan/101/pengganti')->assertDontSee('name="evidence"', false);
        $this->actingAs($customer)->get('/pelanggan/pesanan/103/pengganti')->assertSee('name="evidence"', false)
            ->assertSee('Berkas tidak diunggah atau dikirim.');
    }

    public function test_customer_messages_remain_in_the_customer_admin_channel(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get('/pelanggan/pesanan/103/percakapan')->assertOk()
            ->assertSee('data-chat="customer-admin"', false)
            ->assertDontSee('data-chat="admin-partner"', false);
    }
}
