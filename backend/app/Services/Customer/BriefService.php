<?php

namespace App\Services\Customer;

use App\Enums\CoffeeConcept;
use App\Enums\OrderStatus;
use App\Models\AuditEvent;
use App\Models\Brief;
use App\Models\BriefVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BriefService
{
    /**
     * Save or update a customer's draft brief payload.
     *
     * @param  array<string, mixed>  $draftPayload
     */
    public function saveDraft(User $customer, array $draftPayload, ?string $title = null, ?Brief $brief = null): Brief
    {
        return DB::transaction(function () use ($customer, $draftPayload, $title, $brief): Brief {
            if ($brief !== null) {
                $this->ensureEditableByCustomer($customer, $brief);

                $brief->update([
                    'title' => $title ?? $brief->title,
                    'draft_payload' => $draftPayload,
                ]);
            } else {
                $brief = Brief::query()->create([
                    'customer_id' => $customer->id,
                    'title' => $title,
                    'draft_payload' => $draftPayload,
                ]);
            }

            AuditEvent::record(
                eventType: 'brief.draft_saved',
                actor: $customer,
                subject: $brief,
                payload: ['brief_id' => $brief->id],
            );

            return $brief->fresh();
        });
    }

    /**
     * Create an immutable BriefVersion after validating required business rules.
     *
     * @param  array<string, mixed>  $requirements
     */
    public function submitVersion(
        User $customer,
        Brief $brief,
        CoffeeConcept $concept,
        array $requirements,
        ?string $title = null,
    ): BriefVersion {
        $this->ensureEditableByCustomer($customer, $brief);
        $this->ensureCitiesWithinJabodetabek($requirements['cities'] ?? []);

        return DB::transaction(function () use ($customer, $brief, $concept, $requirements, $title): BriefVersion {
            $nextVersion = ((int) $brief->versions()->lockForUpdate()->max('version')) + 1;

            $version = BriefVersion::query()->create([
                'brief_id' => $brief->id,
                'version' => $nextVersion,
                'concept' => $concept,
                'schema_version' => 1,
                'requirements' => $requirements,
                'submitted_at' => now(),
            ]);

            $brief->update([
                'title' => $title ?? $brief->title,
                'draft_payload' => array_merge($requirements, ['concept' => $concept->value]),
            ]);

            AuditEvent::record(
                eventType: 'brief.version_submitted',
                actor: $customer,
                subject: $version,
                payload: [
                    'brief_id' => $brief->id,
                    'version' => $version->version,
                    'concept' => $concept->value,
                ],
            );

            return $version;
        });
    }

    private function ensureEditableByCustomer(User $customer, Brief $brief): void
    {
        if (! $customer->isCustomer() || $brief->customer_id !== $customer->id) {
            throw ValidationException::withMessages([
                'brief' => 'Anda tidak memiliki akses untuk mengubah brief ini.',
            ]);
        }

        $order = $brief->order()->first();

        if ($order !== null && $order->status !== OrderStatus::Draft) {
            throw ValidationException::withMessages([
                'brief' => 'Brief yang sudah dipesan tidak dapat ditimpa langsung. Ajukan perubahan melalui admin.',
            ]);
        }
    }

    /**
     * @param  array<int, mixed>  $cities
     */
    private function ensureCitiesWithinJabodetabek(array $cities): void
    {
        $allowed = config('lokasiq.jabodetabek_cities', []);

        if ($cities === []) {
            throw ValidationException::withMessages([
                'cities' => 'Pilih minimal satu wilayah dalam cakupan Jabodetabek.',
            ]);
        }

        foreach ($cities as $city) {
            if (! is_string($city) || ! in_array($city, $allowed, true)) {
                throw ValidationException::withMessages([
                    'cities' => 'Wilayah yang dipilih harus berada dalam cakupan Jabodetabek.',
                ]);
            }
        }
    }
}
