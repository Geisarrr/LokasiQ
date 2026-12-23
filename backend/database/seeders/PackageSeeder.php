<?php

namespace Database\Seeders;

use App\Enums\PackageStatus;
use App\Models\Package;
use App\Models\PackageComponent;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Seed the baseline LokasiQ package catalog (kept in Draft until final pricing is approved).
     */
    public function run(): void
    {
        $package = Package::query()->updateOrCreate(
            ['code' => 'coffee_starter_v1'],
            [
                'name' => 'Paket Riset Lokasi Coffee Shop',
                'description' => 'Rekomendasi area pilihan, verifikasi jarak jauh 2–3 properti sewa di Jabodetabek, laporan perbandingan berbobot, dan konsultasi 30 menit.',
                'status' => PackageStatus::Draft,
                'terms_text' => 'SLA laporan 2–3 hari kerja setelah pembayaran dan brief lengkap. Minimum 2 properti terverifikasi lolos kriteria wajib. Hak 1x pencarian pengganti dalam 7 hari kalender dan 1x penjadwalan ulang konsultasi minimal 24 jam sebelum sesi.',
            ],
        );

        $components = [
            [
                'code' => 'property_search',
                'name' => 'Pencarian & Verifikasi Properti',
                'description' => 'Kurasi dan verifikasi ketersediaan jarak jauh 2–3 properti sewa sesuai kriteria wajib.',
                'price_idr' => 0,
                'sort_order' => 1,
            ],
            [
                'code' => 'analysis_report',
                'name' => 'Analisis Spasial & Laporan Berbobot',
                'description' => 'Analisis radius 500 m / 1 km, pembobotan khusus mitra (100%), serta laporan web dan PDF.',
                'price_idr' => 0,
                'sort_order' => 2,
            ],
            [
                'code' => 'consultation',
                'name' => 'Konsultasi Ahli 30 Menit',
                'description' => 'Sesi diskusi 30 menit bersama mitra untuk meninjau hasil laporan dan persiapan survei fisik.',
                'price_idr' => 0,
                'sort_order' => 3,
            ],
        ];

        foreach ($components as $component) {
            PackageComponent::query()->updateOrCreate(
                [
                    'package_id' => $package->id,
                    'code' => $component['code'],
                ],
                [
                    'name' => $component['name'],
                    'description' => $component['description'],
                    'price_idr' => $component['price_idr'],
                    'sort_order' => $component['sort_order'],
                ],
            );
        }
    }
}
