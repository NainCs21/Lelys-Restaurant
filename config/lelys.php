<?php

return [

    'name' => 'LELYS',

    'history' => 'LELYS nació con la idea de compartir en un ambiente acogedor. Hoy recibimos a nuestros clientes en dos localidades, Santa Lucía y Ojojona.',

    'locations' => [
        'santa-lucia' => [
            'name' => 'Santa Lucía',
            'whatsapp' => env('LELYS_WHATSAPP_SANTA_LUCIA'),
        ],
        'ojojona' => [
            'name' => 'Ojojona',
            'whatsapp' => env('LELYS_WHATSAPP_OJOJONA'),
        ],
    ],

];