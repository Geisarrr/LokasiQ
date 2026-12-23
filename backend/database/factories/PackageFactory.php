<?php

namespace Database\Factories;

use App\Enums\PackageStatus;
use App\Models\Package;
use App\Models\PackageComponent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Package>
 */
class PackageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'pkg-'.fake()->unique()->lexify('??????'),
            'name' => 'Paket Riset Lokasi Coffee Shop',
            'description' => 'Pemilihan area, verifikasi 2–3 properti sewa Jabodetabek, laporan skor berbobot, dan konsultasi 30 menit.',
            'status' => PackageStatus::Draft,
            'terms_text' => 'SLA 2–3 hari kerja. Minimum 2 properti terverifikasi lolos kriteria wajib. Termasuk 1x pencarian pengganti dalam 7 hari dan 1x reschedule konsultasi minimal 24 jam sebelum sesi.',
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => PackageStatus::Active,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => PackageStatus::Archived,
        ]);
    }

    public function withStandardComponents(
        int $searchPriceIdr = 600000,
        int $analysisPriceIdr = 550000,
        int $consultationPriceIdr = 350000,
    ): static {
        return $this->afterCreating(function (Package $package) use ($searchPriceIdr, $analysisPriceIdr, $consultationPriceIdr): void {
            PackageComponent::query()->create([
                'package_id' => $package->id,
                'code' => 'property_search',
                'name' => 'Pencarian & Verifikasi Properti',
                'description' => 'Kurasi dan verifikasi jarak jauh 2–3 properti sewa sesuai kriteria wajib.',
                'price_idr' => $searchPriceIdr,
                'sort_order' => 1,
            ]);

            PackageComponent::query()->create([
                'package_id' => $package->id,
                'code' => 'analysis_report',
                'name' => 'Analisis Spasial & Laporan Berbobot',
                'description' => 'Analisis radius 500 m / 1 km, bobot khusus mitra 100%, dan laporan web + PDF.',
                'price_idr' => $analysisPriceIdr,
                'sort_order' => 2,
            ]);

            PackageComponent::query()->create([
                'package_id' => $package->id,
                'code' => 'consultation',
                'name' => 'Konsultasi Ahli 30 Menit',
                'description' => 'Sesi diskusi 30 menit bersama mitra untuk membahas hasil laporan dan langkah survei.',
                'price_idr' => $consultationPriceIdr,
                'sort_order' => 3,
            ]);
        });
    }
}
