<?php

namespace Tests\Feature;

use App\Enums\CoffeeConcept;
use App\Enums\OrderStatus;
use App\Enums\PackageStatus;
use App\Models\Brief;
use App\Models\BriefVersion;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrdersModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_save_update_and_submit_multi_city_jabodetabek_brief(): void
    {
        $customer = User::factory()->customer()->create();

        $storeResponse = $this->actingAs($customer)->post('/pelanggan/brief', [
            'title' => 'Kopi Sudut',
            'concept' => CoffeeConcept::Takeaway->value,
            'cities' => ['Jakarta Selatan'],
        ]);

        $brief = Brief::query()->where('customer_id', $customer->id)->firstOrFail();
        $storeResponse->assertRedirect(route('customer.brief', ['brief' => $brief->id]))
            ->assertSessionHas('status');

        $this->actingAs($customer)->put("/pelanggan/brief/{$brief->id}", [
            'title' => 'Kopi Sudut Tebet',
            'concept' => CoffeeConcept::Takeaway->value,
            'cities' => ['Jakarta Selatan', 'Kota Depok'],
            'annual_rent_budget_idr' => 140000000,
        ])->assertRedirect(route('customer.brief', ['brief' => $brief->id]));

        $this->assertSame('Kopi Sudut Tebet', $brief->fresh()->title);

        $submitResponse = $this->actingAs($customer)->post("/pelanggan/brief/{$brief->id}/kirim", [
            'title' => 'Kopi Sudut Tebet',
            'concept' => CoffeeConcept::Takeaway->value,
            'cities' => ['Jakarta Selatan', 'Kota Depok'],
            'annual_rent_budget_idr' => 140000000,
            'min_size_sqm' => 30,
            'target_customers' => 'Komuter pagi dan pekerja kantor',
            'mandatory_criteria' => ['Akses jalan utama', 'Listrik minimal 5.500 VA'],
            'optional_preferences' => ['Dekat stasiun KRL'],
        ]);

        $submitResponse->assertRedirect(route('customer.brief', ['brief' => $brief->id]))
            ->assertSessionHas('status');

        $version = BriefVersion::query()->where('brief_id', $brief->id)->firstOrFail();
        $this->assertSame(1, $version->version);
        $this->assertSame(CoffeeConcept::Takeaway, $version->concept);
        $this->assertSame(['Jakarta Selatan', 'Kota Depok'], $version->requirements['cities']);

        $this->assertDatabaseHas('audit_events', [
            'actor_id' => $customer->id,
            'event_type' => 'brief.draft_saved',
        ]);
        $this->assertDatabaseHas('audit_events', [
            'actor_id' => $customer->id,
            'event_type' => 'brief.version_submitted',
            'subject_id' => $version->id,
        ]);
    }

    public function test_brief_submission_rejects_cities_outside_jabodetabek_and_missing_mandatory_fields(): void
    {
        $customer = User::factory()->customer()->create();
        $brief = Brief::factory()->create(['customer_id' => $customer->id]);

        $this->actingAs($customer)
            ->from('/pelanggan/brief/baru')
            ->post("/pelanggan/brief/{$brief->id}/kirim", [
                'title' => 'Kedai Bandung',
                'concept' => CoffeeConcept::DineIn->value,
                'cities' => ['Kota Bandung'],
                'annual_rent_budget_idr' => 150000000,
                'min_size_sqm' => 60,
                'target_customers' => 'Mahasiswa',
                'mandatory_criteria' => [],
            ])
            ->assertRedirect('/pelanggan/brief/baru')
            ->assertSessionHasErrors(['cities.0', 'mandatory_criteria']);

        $this->assertSame(0, BriefVersion::query()->where('brief_id', $brief->id)->count());
    }

    public function test_customer_cannot_update_or_submit_another_customers_brief(): void
    {
        $owner = User::factory()->customer()->create();
        $other = User::factory()->customer()->create();
        $brief = Brief::factory()->create(['customer_id' => $owner->id]);

        $this->actingAs($other)
            ->put("/pelanggan/brief/{$brief->id}", ['title' => 'Disusupi'])
            ->assertForbidden();

        $this->actingAs($other)
            ->post("/pelanggan/brief/{$brief->id}/kirim", [
                'title' => 'Disusupi',
                'concept' => CoffeeConcept::Takeaway->value,
                'cities' => ['Jakarta Selatan'],
                'annual_rent_budget_idr' => 120000000,
                'min_size_sqm' => 25,
                'target_customers' => 'Pekerja',
                'mandatory_criteria' => ['Listrik 5.500 VA'],
            ])
            ->assertForbidden();
    }

    public function test_checkout_is_blocked_when_package_is_draft_or_zero_priced(): void
    {
        $customer = User::factory()->customer()->create();
        $brief = Brief::factory()->create(['customer_id' => $customer->id]);
        BriefVersion::factory()->create(['brief_id' => $brief->id, 'version' => 1]);

        $draftPackage = Package::factory()->withStandardComponents(0, 0, 0)->create([
            'status' => PackageStatus::Draft,
        ]);

        $this->actingAs($customer)
            ->from('/pelanggan/brief/baru')
            ->post('/pelanggan/pesanan', [
                'brief_id' => $brief->id,
                'package_id' => $draftPackage->id,
            ])
            ->assertRedirect('/pelanggan/brief/baru')
            ->assertSessionHasErrors('package');

        $zeroActivePackage = Package::factory()->active()->withStandardComponents(0, 0, 0)->create();

        $this->actingAs($customer)
            ->from('/pelanggan/brief/baru')
            ->post('/pelanggan/pesanan', [
                'brief_id' => $brief->id,
                'package_id' => $zeroActivePackage->id,
            ])
            ->assertRedirect('/pelanggan/brief/baru')
            ->assertSessionHasErrors('package');

        $this->assertSame(0, Order::query()->count());
    }

    public function test_customer_can_create_order_lock_snapshot_and_other_customer_cannot_view_it(): void
    {
        $customer = User::factory()->customer()->create();
        $otherCustomer = User::factory()->customer()->create();

        $brief = Brief::factory()->create([
            'customer_id' => $customer->id,
            'title' => 'Ruang Seduh Selatan',
        ]);
        $version = BriefVersion::factory()->create([
            'brief_id' => $brief->id,
            'version' => 1,
            'concept' => CoffeeConcept::DineIn,
        ]);
        $package = Package::factory()->active()->withStandardComponents(600000, 550000, 350000)->create();

        $response = $this->actingAs($customer)->post('/pelanggan/pesanan', [
            'brief_id' => $brief->id,
            'package_id' => $package->id,
        ]);

        $order = Order::query()->where('customer_id', $customer->id)->firstOrFail();
        $response->assertRedirect(route('customer.checkout', ['order' => $order->id]))
            ->assertSessionHas('status');

        $this->assertSame(1500000, $order->total_price_idr);
        $this->assertSame(OrderStatus::AwaitingPayment, $order->status);
        $this->assertSame($version->id, $order->initial_brief_version_id);
        $this->assertSame($version->id, $order->current_brief_version_id);
        $this->assertCount(3, $order->components);

        $this->actingAs($customer)->get("/pelanggan/checkout/{$order->id}")
            ->assertOk()
            ->assertSee('Ruang Seduh Selatan');

        $this->actingAs($otherCustomer)->get("/pelanggan/checkout/{$order->id}")
            ->assertForbidden();

        // Ordered brief cannot be overwritten directly via draft update or ordered twice.
        $this->actingAs($customer)
            ->put("/pelanggan/brief/{$brief->id}", ['title' => 'Ubah Diam-Diam'])
            ->assertForbidden();

        $this->actingAs($customer)
            ->from('/pelanggan/brief/baru')
            ->post('/pelanggan/pesanan', [
                'brief_id' => $brief->id,
                'package_id' => $package->id,
            ])
            ->assertSessionHasErrors('brief');

        $this->assertDatabaseHas('audit_events', [
            'order_id' => $order->id,
            'actor_id' => $customer->id,
            'event_type' => 'order.created',
        ]);
    }

    public function test_updating_package_catalog_does_not_alter_existing_order_snapshot(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();

        $brief = Brief::factory()->create(['customer_id' => $customer->id]);
        BriefVersion::factory()->create(['brief_id' => $brief->id, 'version' => 1]);
        $package = Package::factory()->active()->withStandardComponents(600000, 550000, 350000)->create();

        $this->actingAs($customer)->post('/pelanggan/pesanan', [
            'brief_id' => $brief->id,
            'package_id' => $package->id,
        ])->assertRedirect();

        $order = Order::query()->firstOrFail();

        $this->actingAs($admin)->put("/admin/paket/{$package->id}", [
            'name' => 'Paket Riset Lokasi v2',
            'description' => 'Harga baru setelah evaluasi biaya.',
            'status' => PackageStatus::Active->value,
            'terms_text' => 'Ketentuan baru',
            'components' => [
                ['code' => 'property_search', 'name' => 'Pencarian Properti', 'price_idr' => 900000, 'sort_order' => 1],
                ['code' => 'analysis_report', 'name' => 'Analisis & Laporan', 'price_idr' => 800000, 'sort_order' => 2],
                ['code' => 'consultation', 'name' => 'Konsultasi 30 Menit', 'price_idr' => 500000, 'sort_order' => 3],
            ],
        ])->assertRedirect('/admin/paket')->assertSessionHas('status');

        $this->assertSame(2200000, $package->fresh()->totalPriceIdr());

        // Existing order snapshot remains locked to checkout prices (AC-20).
        $order->refresh();
        $this->assertSame(1500000, $order->total_price_idr);
        $this->assertSame(1500000, $order->terms_snapshot['total_price_idr']);
        $this->assertSame(600000, $order->components()->where('code', 'property_search')->value('price_idr'));
        $this->assertSame(350000, $order->components()->where('code', 'consultation')->value('price_idr'));

        $this->assertDatabaseHas('audit_events', [
            'actor_id' => $admin->id,
            'event_type' => 'package.updated',
            'subject_id' => $package->id,
        ]);
    }

    public function test_customer_can_create_multiple_orders_but_checkout_blocks_when_capacity_is_full(): void
    {
        config(['lokasiq.max_active_orders_capacity' => 2]);

        $customer = User::factory()->customer()->create();
        $package = Package::factory()->active()->withStandardComponents(600000, 550000, 350000)->create();

        // First independent order (takeaway)
        $brief1 = Brief::factory()->create(['customer_id' => $customer->id, 'title' => 'Order Takeaway']);
        BriefVersion::factory()->create(['brief_id' => $brief1->id, 'version' => 1, 'concept' => CoffeeConcept::Takeaway]);
        $this->actingAs($customer)->post('/pelanggan/pesanan', [
            'brief_id' => $brief1->id,
            'package_id' => $package->id,
        ])->assertRedirect();

        // Second independent order (dine-in)
        $brief2 = Brief::factory()->create(['customer_id' => $customer->id, 'title' => 'Order Dine-in']);
        BriefVersion::factory()->create(['brief_id' => $brief2->id, 'version' => 1, 'concept' => CoffeeConcept::DineIn]);
        $this->actingAs($customer)->post('/pelanggan/pesanan', [
            'brief_id' => $brief2->id,
            'package_id' => $package->id,
        ])->assertRedirect();

        $this->assertSame(2, Order::query()->where('customer_id', $customer->id)->count());

        // Move both orders into active capacity-consuming statuses.
        Order::query()->update(['status' => OrderStatus::SearchingProperties->value]);

        // Third order must be rejected because capacity is full (AC-35).
        $brief3 = Brief::factory()->create(['customer_id' => $customer->id, 'title' => 'Order Ketiga']);
        BriefVersion::factory()->create(['brief_id' => $brief3->id, 'version' => 1, 'concept' => CoffeeConcept::Takeaway]);

        $this->actingAs($customer)
            ->from('/pelanggan/brief/baru')
            ->post('/pelanggan/pesanan', [
                'brief_id' => $brief3->id,
                'package_id' => $package->id,
            ])
            ->assertRedirect('/pelanggan/brief/baru')
            ->assertSessionHasErrors('capacity');

        $this->assertSame(2, Order::query()->count());
    }

    public function test_only_admin_can_update_package_and_active_package_requires_canonical_components(): void
    {
        $customer = User::factory()->customer()->create();
        $admin = User::factory()->admin()->create();
        $package = Package::factory()->withStandardComponents(0, 0, 0)->create();

        $this->actingAs($customer)->put("/admin/paket/{$package->id}", [
            'name' => 'Ilegal',
            'status' => PackageStatus::Active->value,
            'components' => [
                ['code' => 'property_search', 'name' => 'Search', 'price_idr' => 100000],
            ],
        ])->assertForbidden();

        // Missing analysis_report & consultation when activating must fail.
        $this->actingAs($admin)
            ->from('/admin/paket')
            ->put("/admin/paket/{$package->id}", [
                'name' => 'Tidak Lengkap',
                'status' => PackageStatus::Active->value,
                'components' => [
                    ['code' => 'property_search', 'name' => 'Pencarian', 'price_idr' => 500000],
                ],
            ])
            ->assertRedirect('/admin/paket')
            ->assertSessionHasErrors('components');

        $this->assertSame(PackageStatus::Draft, $package->fresh()->status);
    }
}
