<?php

return [
    [
        'text' => 'Tableau de bord',
        'url'  => '/',
        'icon' => 'fas fa-tachometer-alt',
        'allowedTo' => [], // Everyone can see the dashboard
    ],
    [
        'text' => 'Membres',
        'url'  => '/membres',
        'icon' => 'fas fa-users',
        'allowedTo' => ['VIEW_MEMBRES'],
    ],

    [
        'text' => 'Cycles',
        'url'  => '/cycles',
        'icon' => 'fas fa-sync-alt',
        'allowedTo' => ['VIEW_CYCLES'],
    ],
    [
        'text' => 'Adhesions',
        'url'  => '/adhesions',
        'icon' => 'fas fa-user-plus',
        'allowedTo' => ['VIEW_ADHESIONS'],
    ],
    [
        'text' => 'Séances',
        'url'  => '/seances',
        'icon' => 'fas fa-calendar-alt',
        'allowedTo' => ['VIEW_SEANCES'],
    ],
    [
        'text' => 'Prog Collecteur',
        'url'  => '/collecteur-progs',
        'icon' => 'fas fa-calendar-check',
        'allowedTo' => ['VIEW_COLLECTEUR_PROGS'],
    ],
    [
        'text' => 'Collectes',
        'url'  => '/collectes',
        'icon' => 'fas fa-hand-holding-usd',
        'allowedTo' => ['VIEW_COLLECTES'],
    ],
    [
        'text' => 'Restitutions',
        'url'  => '/restitutions',
        'icon' => 'fas fa-undo',
        'allowedTo' => ['VIEW_RESTITUTIONS'],
    ],
    [
        'text'    => 'Paramètres',
        'icon'    => 'fas fa-cogs',
        'allowedTo' => ['VIEW_SETTINGS'], // A general permission for the settings menu
        'submenu' => [
            [
                'text' => 'Ministères',
                'url'  => '/types',
                'icon' => 'fas fa-tags',
                'allowedTo' => ['VIEW_TYPES'],
            ],
            [
                'text' => 'Collecteurs',
                'url'  => '/collecteurs',
                'icon' => 'fas fa-user-tie',
                'allowedTo' => ['VIEW_COLLECTEURS'],
            ],
            [
                'text' => 'Utilisateurs',
                'url'  => '/users',
                'icon' => 'fas fa-users-cog',
                'allowedTo' => ['VIEW_USERS'],
            ],
            [
                'text' => 'Rôles & Permissions',
                'url'  => '/roles',
                'icon' => 'fas fa-user-shield',
                'allowedTo' => ['VIEW_ROLES'],
            ],
            [
                'text' => 'Journal des actions',
                'url'  => '/action-logs',
                'icon' => 'fas fa-history',
                'allowedTo' => ['VIEW_ACTION_LOGS'],
            ],
        ],
    ],
];
