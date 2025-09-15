<?php

return [
    'menu' => [
        'title' => 'Main Navigation',
        'items' => [
            [
                'title' => 'Home',
                'icon' => 'pie-chart',
                'route' => 'dashboard',
                'submenu' => [],
            ],
        ],
    ],
    'management' => [
        'title' => 'Management',
        'items' => [
            [
                'title' => 'Products',
                'icon' => 'box',
                'route' => 'products',
                'submenu' => [],
            ],
            [
                'title' => 'Tickets',
                'icon' => 'clipboard',
                'route' => 'tickets',
                'submenu' => [],
            ],
        ],
    ],
];