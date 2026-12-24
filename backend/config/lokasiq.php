<?php

return [
    'timezone' => 'Asia/Jakarta',

    'max_active_orders_capacity' => (int) env('LOKASIQ_MAX_ACTIVE_ORDERS', 2),

    'max_selected_areas' => 3,

    'min_fulfillment_properties' => 2,

    'max_fulfillment_properties' => 3,

    'sla' => [
        'working_days' => [1, 2, 3, 4, 5],
        'workday_start' => '09:00',
        'workday_end' => '17:00',
        'holidays' => [],
        'area_recommendation_hours' => 4,
        'area_choice_hours' => 8,
        'report_working_hours' => 24,
        'replacement_window_days' => 7,
    ],

    'automation' => [
        'partner_offer_ttl_hours' => (int) env('LOKASIQ_PARTNER_OFFER_TTL_HOURS', 4),
        'area_choice_reminder_before_hours' => (int) env('LOKASIQ_AREA_REMINDER_HOURS', 2),
        'sla_warning_before_hours' => (int) env('LOKASIQ_SLA_WARNING_HOURS', 4),
        'consultation_reminder_before_minutes' => (int) env('LOKASIQ_CONSULTATION_REMINDER_MINUTES', 60),
    ],

    'jabodetabek_cities' => [
        'Jakarta Pusat',
        'Jakarta Utara',
        'Jakarta Barat',
        'Jakarta Selatan',
        'Jakarta Timur',
        'Kota Bogor',
        'Kabupaten Bogor',
        'Kota Depok',
        'Kota Tangerang',
        'Kota Tangerang Selatan',
        'Kabupaten Tangerang',
        'Kota Bekasi',
        'Kabupaten Bekasi',
    ],
];
