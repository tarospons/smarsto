<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Operational Hours
    |--------------------------------------------------------------------------
    |
    | Opening and closing time of the canteen (24-hour format, WIB).
    |
    */

    'operational_hours' => [
        'open' => '07:30',
        'close' => '15:30',
    ],

    /*
    |--------------------------------------------------------------------------
    | Break Slots
    |--------------------------------------------------------------------------
    |
    | Pickup slots that Members can choose during checkout.
    |
    */

    'break_slots' => [
        'ISTIRAHAT_1' => [
            'label' => 'Istirahat Pertama',
            'start' => '10:00',
            'end' => '10:30',
        ],
        'ISTIRAHAT_2' => [
            'label' => 'Istirahat Kedua',
            'start' => '12:30',
            'end' => '13:15',
        ],
    ],

];
