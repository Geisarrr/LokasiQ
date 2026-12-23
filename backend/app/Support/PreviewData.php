<?php

namespace App\Support;

class PreviewData
{
    /** @return array<int, array<string, mixed>> */
    public static function orders(): array
    {
        return [
            101 => ['id' => 101, 'name' => 'Ruang Seduh', 'concept' => 'Dine-in specialty', 'city' => 'Jakarta Selatan', 'area' => 'Tebet & Bintaro', 'status' => 'Perlu pilihan area', 'tone' => 'warning', 'stage' => 2, 'payment' => 'Terverifikasi', 'deadline' => '28 Okt 2026, 17.00 WIB', 'budget' => 180000000, 'size' => 80, 'partner' => 'Raka Pradana'],
            102 => ['id' => 102, 'name' => 'Sela Kedua', 'concept' => 'Takeaway', 'city' => 'Tangerang Selatan', 'area' => 'Bintaro Sektor 7', 'status' => 'Review mitra', 'tone' => 'info', 'stage' => 3, 'payment' => 'Terverifikasi', 'deadline' => '29 Okt 2026, 17.00 WIB', 'budget' => 150000000, 'size' => 40, 'partner' => 'Raka Pradana'],
            103 => ['id' => 103, 'name' => 'Kopi Sela', 'concept' => 'Takeaway', 'city' => 'Tangerang Selatan', 'area' => 'Bintaro Sektor 7', 'status' => 'Laporan terbit', 'tone' => 'success', 'stage' => 4, 'payment' => 'Terverifikasi', 'deadline' => '23 Okt 2026, 16.20 WIB', 'budget' => 150000000, 'size' => 40, 'partner' => 'Raka Pradana'],
            104 => ['id' => 104, 'name' => 'Kopi Halaman', 'concept' => 'Dine-in', 'city' => 'Depok', 'area' => 'Belum dipilih', 'status' => 'Draf kebutuhan', 'tone' => 'neutral', 'stage' => 0, 'payment' => 'Belum dibayar', 'deadline' => 'Belum dimulai', 'budget' => 160000000, 'size' => 65, 'partner' => 'Belum ditugaskan'],
            105 => ['id' => 105, 'name' => 'Ruang Pagi', 'concept' => 'Dine-in', 'city' => 'Bekasi', 'area' => 'Bekasi Barat', 'status' => 'Refund diusulkan', 'tone' => 'danger', 'stage' => 2, 'payment' => 'Terverifikasi', 'deadline' => 'Perlu keputusan', 'budget' => 170000000, 'size' => 75, 'partner' => 'Nisa Putri'],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    public static function properties(int $orderId = 101): array
    {
        if (in_array($orderId, [102, 103], true)) {
            return [
                ['id' => 'B-01', 'name' => 'Ruko Sektor 7', 'area' => 'Bintaro', 'rent' => 120000000, 'size' => 52, 'power' => '5.500 VA', 'status' => 'Tersedia terkonfirmasi', 'score' => '80,5', 'values' => [80, 85, 70, 90], 'source' => 'Konfirmasi contoh · 23 Okt 2026, 08.50 WIB'],
                ['id' => 'B-02', 'name' => 'Unit Boulevard', 'area' => 'Bintaro', 'rent' => 138000000, 'size' => 60, 'power' => '7.700 VA', 'status' => 'Tersedia terkonfirmasi', 'score' => '78,0', 'values' => [75, 80, 85, 70], 'source' => 'Konfirmasi contoh · 23 Okt 2026, 10.20 WIB'],
            ];
        }

        return [
            ['id' => 'T-01', 'name' => 'Ruko Tebet T-01', 'area' => 'Tebet Timur', 'rent' => 168000000, 'size' => 90, 'power' => '5.500 VA', 'status' => 'Tersedia terkonfirmasi', 'score' => '80,5', 'values' => [80, 85, 70, 90], 'source' => 'Konfirmasi contoh · 24 Okt 2026, 08.50 WIB'],
            ['id' => 'B-04', 'name' => 'Unit Bintaro B-04', 'area' => 'Bintaro Sektor 7', 'rent' => 175000000, 'size' => 85, 'power' => '7.700 VA', 'status' => 'Tersedia terkonfirmasi', 'score' => '78,0', 'values' => [75, 80, 85, 70], 'source' => 'Konfirmasi contoh · 24 Okt 2026, 10.20 WIB'],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    public static function areas(): array
    {
        return [
            ['id' => 'tebet', 'name' => 'Koridor Tebet', 'city' => 'Jakarta Selatan', 'description' => 'Kawasan hunian dan komersial dengan akses angkutan umum. Tinjau kesesuaian dengan target kedai.', 'context' => 'Hunian · komersial · transportasi', 'source' => 'Kurasi contoh · 22 Okt 2026', 'lat' => -6.2307, 'lon' => 106.8521],
            ['id' => 'bintaro', 'name' => 'Bintaro Sektor 7', 'city' => 'Tangerang Selatan', 'description' => 'Kawasan permukiman dan aktivitas komersial. Alasan pemilihan ditinjau per pesanan.', 'context' => 'Permukiman · keluarga · komersial', 'source' => 'Kurasi contoh · 23 Okt 2026', 'lat' => -6.279, 'lon' => 106.719],
            ['id' => 'margonda', 'name' => 'Koridor Margonda', 'city' => 'Depok', 'description' => 'Koridor pendidikan dan perdagangan. Data contoh tidak menyatakan tingkat traffic.', 'context' => 'Pendidikan · perdagangan', 'source' => 'Kurasi contoh · 20 Okt 2026', 'lat' => -6.368, 'lon' => 106.834],
        ];
    }

    /** @return array<int, array<string, mixed>> */
    public static function sessions(): array
    {
        return [
            ['order' => 103, 'name' => 'Kopi Sela', 'date' => '27 Oktober 2026', 'time' => '10.00–10.30 WIB', 'status' => 'Terkonfirmasi', 'tone' => 'success', 'partner' => 'Raka Pradana'],
            ['order' => 102, 'name' => 'Sela Kedua', 'date' => '28 Oktober 2026', 'time' => '13.00–13.30 WIB', 'status' => 'Menunggu kesepakatan', 'tone' => 'warning', 'partner' => 'Raka Pradana'],
        ];
    }

    /** @return array<int, array{label: string, name: string, icon: string}> */
    public static function navigation(string $role): array
    {
        $items = match ($role) {
            'admin' => [['Ringkasan', 'admin.home', 'layout-dashboard'], ['Pesanan', 'admin.orders', 'clipboard-list'], ['Katalog area', 'admin.areas', 'map'], ['Properti', 'admin.properties', 'building-2'], ['Mitra', 'admin.partners', 'users'], ['Paket layanan', 'admin.package', 'package'], ['Pembayaran & refund', 'admin.payments', 'wallet'], ['Konsultasi', 'admin.consultations', 'calendar-days'], ['Permintaan layanan', 'admin.requests', 'life-buoy'], ['Operasional', 'admin.settings', 'settings'], ['Profil & keamanan', 'admin.profile', 'user-round']],
            'partner' => [['Beranda', 'partner.home', 'house'], ['Tawaran', 'partner.offers', 'mail'], ['Penugasan', 'partner.assignments', 'clipboard-list'], ['Konsultasi', 'partner.consultations', 'calendar-days']],
            'customer' => [['Beranda', 'customer.home', 'house'], ['Pesanan saya', 'customer.orders', 'clipboard-list'], ['Area', 'customer.map', 'map'], ['Laporan', 'customer.reports', 'file-text'], ['Konsultasi', 'customer.consultations', 'calendar-days']],
            default => [['Beranda', 'home', 'house'], ['Layanan', 'package', 'scan-search']],
        };

        return array_map(fn (array $item): array => ['label' => $item[0], 'name' => $item[1], 'icon' => $item[2]], $items);
    }
}
