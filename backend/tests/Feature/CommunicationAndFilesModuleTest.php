<?php

namespace Tests\Feature;

use App\Enums\AreaStatus;
use App\Enums\CoffeeConcept;
use App\Enums\OrderStatus;
use App\Enums\PartnerAssignmentStatus;
use App\Enums\PartnerOfferStatus;
use App\Enums\VerificationStatus;
use App\Models\Area;
use App\Models\AreaVersion;
use App\Models\Brief;
use App\Models\BriefVersion;
use App\Models\Message;
use App\Models\Order;
use App\Models\OrderArea;
use App\Models\OrderProperty;
use App\Models\Package;
use App\Models\PartnerAssignment;
use App\Models\PartnerOffer;
use App\Models\PartnerProfile;
use App\Models\Property;
use App\Models\PropertyListing;
use App\Models\PropertyVerification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CommunicationAndFilesModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_channels_and_attachments_are_strictly_isolated_between_customer_and_partner(): void
    {
        Storage::fake('local');

        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $otherCustomer = User::factory()->customer()->create();
        $partner = User::factory()->partner()->create();
        PartnerProfile::factory()->create(['user_id' => $partner->id]);

        $order = $this->createOrderWithActivePartner($customer, $partner);

        // Customer posts message with attachment in customer_admin channel.
        $custAttachment = UploadedFile::fake()->create('brief-referensi.pdf', 120, 'application/pdf');
        $custMsgResp = $this->actingAs($customer)
            ->post(route('customer.orders.conversations.store', $order), [
                'body' => 'Apakah ruko dekat MRT Blok M tersedia?',
                'attachment' => $custAttachment,
            ], ['Accept' => 'application/json'])
            ->assertCreated();

        $custFileId = $custMsgResp->json('data.attachments.0.id');
        $this->assertNotNull($custFileId);

        // Partner posts internal note with attachment in admin_partner channel.
        $partnerAttachment = UploadedFile::fake()->create('catatan-analis.pdf', 100, 'application/pdf');
        $partnerMsgResp = $this->actingAs($partner)
            ->post(route('partner.orders.conversations.store', $order), [
                'body' => 'Mohon admin konfirmasi ulang listrik unit B.',
                'attachment' => $partnerAttachment,
            ], ['Accept' => 'application/json'])
            ->assertCreated();

        $partnerFileId = $partnerMsgResp->json('data.attachments.0.id');
        $this->assertNotNull($partnerFileId);

        // Customer CAN read customer_admin & download customer_admin file, but CANNOT download admin_partner file (AC-24).
        $this->actingAs($customer)
            ->getJson(route('customer.orders.conversations.index', $order))
            ->assertOk()
            ->assertJsonCount(1, 'conversation.messages');

        $this->actingAs($customer)->get(route('files.download', $custFileId))->assertOk();
        $this->actingAs($customer)->get(route('files.download', $partnerFileId))->assertForbidden();

        // Partner CAN read admin_partner & download admin_partner file, but CANNOT download customer_admin file (AC-24).
        $this->actingAs($partner)
            ->getJson(route('partner.orders.conversations.index', $order))
            ->assertOk()
            ->assertJsonCount(1, 'conversation.messages');

        $this->actingAs($partner)->get(route('files.download', $partnerFileId))->assertOk();
        $this->actingAs($partner)->get(route('files.download', $custFileId))->assertForbidden();

        // Other customer gets 403 on everything (AC-12).
        $this->actingAs($otherCustomer)->getJson(route('customer.orders.conversations.index', $order))->assertForbidden();
        $this->actingAs($otherCustomer)->get(route('files.download', $custFileId))->assertForbidden();

        // Admin can access both channels & both files.
        $this->actingAs($admin)->getJson(route('admin.orders.conversations.index', [$order, 'customer_admin']))->assertOk();
        $this->actingAs($admin)->getJson(route('admin.orders.conversations.index', [$order, 'admin_partner']))->assertOk();
        $this->actingAs($admin)->get(route('files.download', $custFileId))->assertOk();
        $this->actingAs($admin)->get(route('files.download', $partnerFileId))->assertOk();
    }

    public function test_verification_evidence_hidden_from_customer_and_revoked_partner_loses_all_access(): void
    {
        Storage::fake('local');

        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $partner = User::factory()->partner()->create();
        PartnerProfile::factory()->create(['user_id' => $partner->id]);

        $order = $this->createOrderWithActivePartner($customer, $partner);
        $otherOrder = $this->createOrderWithActivePartner(User::factory()->customer()->create(), User::factory()->partner()->create());

        $area = Area::factory()->create(['status' => AreaStatus::Active]);
        $version = AreaVersion::factory()->create(['area_id' => $area->id]);
        $orderArea = OrderArea::factory()->selected()->create(['order_id' => $order->id, 'area_version_id' => $version->id]);
        $property = Property::factory()->create();
        $listing = PropertyListing::factory()->create(['property_id' => $property->id]);
        $orderProperty = OrderProperty::factory()->create([
            'order_id' => $order->id,
            'property_id' => $property->id,
            'order_area_id' => $orderArea->id,
        ]);
        $verification = PropertyVerification::factory()->create([
            'order_property_id' => $orderProperty->id,
            'property_listing_id' => $listing->id,
            'verified_by' => $admin->id,
            'status' => VerificationStatus::ConfirmedAvailable,
        ]);

        // Cross-order verification upload is rejected (AC-39).
        $this->actingAs($admin)
            ->post(route('admin.orders.verifications.files.store', [$otherOrder, $verification]), [
                'file' => UploadedFile::fake()->create('bukti-wa.png', 50, 'image/png'),
            ], ['Accept' => 'application/json'])
            ->assertNotFound();

        // Admin uploads verification evidence.
        $fileId = $this->actingAs($admin)
            ->post(route('admin.orders.verifications.files.store', [$order, $verification]), [
                'file' => UploadedFile::fake()->create('bukti-wa.png', 50, 'image/png'),
            ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->json('file.id');

        // Active partner can view internal verification evidence; customer CANNOT (FR-31 / AC-38).
        $this->actingAs($partner)->get(route('files.download', $fileId))->assertOk();
        $this->actingAs($customer)->get(route('files.download', $fileId))->assertForbidden();

        // Partner sends a note, then admin revokes partner assignment (AC-33).
        $msgId = $this->actingAs($partner)
            ->postJson(route('partner.orders.conversations.store', $order), [
                'body' => 'Catatan sebelum pencabutan.',
            ])
            ->assertCreated()
            ->json('data.id');

        $assignment = $order->activeAssignment();
        $this->actingAs($admin)
            ->patchJson(route('admin.partner-assignments.revoke', $assignment), [
                'reason' => 'Mitra diganti.',
            ])
            ->assertOk();

        // Revoked partner immediately loses operational access to channel & private files, while historical message remains (AC-33).
        $this->actingAs($partner)->getJson(route('partner.orders.conversations.index', $order))->assertForbidden();
        $this->actingAs($partner)->get(route('files.download', $fileId))->assertForbidden();
        $this->assertSame($partner->id, Message::query()->findOrFail($msgId)->sender_id);
    }

    private function createOrderWithActivePartner(User $customer, User $partner): Order
    {
        $brief = Brief::factory()->create(['customer_id' => $customer->id]);
        $briefVersion = BriefVersion::factory()->create([
            'brief_id' => $brief->id,
            'concept' => CoffeeConcept::Takeaway,
        ]);
        $package = Package::factory()->active()->create();

        $order = Order::factory()->create([
            'customer_id' => $customer->id,
            'brief_id' => $brief->id,
            'initial_brief_version_id' => $briefVersion->id,
            'current_brief_version_id' => $briefVersion->id,
            'package_id' => $package->id,
            'status' => OrderStatus::InPartnerReview,
        ]);

        $offer = PartnerOffer::query()->create([
            'order_id' => $order->id,
            'partner_id' => $partner->id,
            'sequence_number' => 1,
            'status' => PartnerOfferStatus::Accepted,
            'offered_at' => now()->subHours(2),
            'expires_at' => now()->addHours(2),
            'responded_at' => now()->subHour(),
        ]);

        PartnerAssignment::query()->create([
            'order_id' => $order->id,
            'partner_id' => $partner->id,
            'partner_offer_id' => $offer->id,
            'status' => PartnerAssignmentStatus::Active,
            'started_at' => now()->subHour(),
        ]);

        return $order;
    }
}
