<?php

return [
    [
        'text' => 'Tableau de bord',
        'url'  => '/',
        'icon' => 'fas fa-tachometer-alt',
        'allowedTo' => [], // Everyone can see the dashboard
    ],
    [
        'text' => 'Espace Membres',
        'icon' => 'fas fa-users',
        'allowedTo' => ['VIEW_MEMBRES'],
        'submenu' => [
            [
                'text' => 'Liste & Ajout',
                'url'  => '/membres',
                'icon' => 'fas fa-list-ul',
                'allowedTo' => ['VIEW_MEMBRES'],
            ],
            [
                'text' => 'Requêtes Membres',
                'url'  => '/membres-requetes',
                'icon' => 'fas fa-search',
                'allowedTo' => ['VIEW_MEMBRES_REQUETES'],
            ]
        ]
    ],
    [
        'text' => 'Espace Cycle',
        'icon' => 'fas fa-sync-alt',
        'allowedTo' => ['VIEW_CYCLES'],
        'submenu' => [
            [
                'text' => 'Liste & Ajout',
                'url'  => '/cycles',
                'icon' => 'fas fa-list-ul',
                'allowedTo' => ['VIEW_CYCLES'],
            ],
            [
                'text' => 'Requêtes Cycle',
                'url'  => '/cycles-requetes',
                'icon' => 'fas fa-search',
                'allowedTo' => ['VIEW_CYCLES_REQUETES'],
            ]
        ]
    ],
    [
        'text' => 'Espace Adhesions',
        'icon' => 'fas fa-hand-holding-usd',
        'allowedTo' => ['VIEW_ADHESIONS'],
        'submenu' => [
            [
                'text' => 'Liste & Ajout',
                'url'  => '/adhesions',
                'icon' => 'fas fa-list-ul',
                'allowedTo' => ['VIEW_ADHESIONS'],
            ],
            [
                'text' => 'Requêtes Adhesions',
                'url'  => '/adhesions-requetes',
                'icon' => 'fas fa-search',
                'allowedTo' => ['VIEW_ADHESIONS_REQUETES'],
            ]
        ]
    ],
    [
        'text' => 'Espace Séances',
        'icon' => 'fas fa-calendar-check',
        'allowedTo' => ['VIEW_SEANCES'],
        'submenu' => [
            [
                'text' => 'Liste & Ajout',
                'url'  => '/seances',
                'icon' => 'fas fa-list-ul',
                'allowedTo' => ['VIEW_SEANCES'],
            ],
            [
                'text' => 'Requêtes Séances',
                'url'  => '/seances-requetes',
                'icon' => 'fas fa-search',
                'allowedTo' => ['VIEW_SESSIONS_REQUETES'],
            ]
        ]
    ],
    [
        'text' => 'Espace Prog Collecteurs',
        'icon' => 'fas fa-user-tie',
        'allowedTo' => ['VIEW_COLLECTEURS'],
        'submenu' => [
            [
                'text' => 'Liste & Ajout',
                'url'  => '/prog-collecteurs',
                'icon' => 'fas fa-list-ul',
                'allowedTo' => ['VIEW_COLLECTEURS'],
            ],
            [
                'text' => 'Requêtes Collecteurs',
                'url'  => '/prog-collecteurs-requetes',
                'icon' => 'fas fa-search',
                'allowedTo' => ['VIEW_COLLECTEURS_REQUETES'],
            ]
        ]
    ],
    [
        'text' => 'Espace Collectes',
        'icon' => 'fas fa-donate',
        'allowedTo' => ['VIEW_COLLECTES'],
        'submenu' => [
            [
                'text' => 'Liste & Ajout',
                'url'  => '/collectes',
                'icon' => 'fas fa-list-ul',
                'allowedTo' => ['VIEW_COLLECTES'],
            ],
            [
                'text' => 'Requêtes Collectes',
                'url'  => '/collectes-requetes',
                'icon' => 'fas fa-search',
                'allowedTo' => ['VIEW_COLLECTES_REQUETES'],
            ]
        ]
    ],
    [
        'text' => 'Espace Restitutions',
        'icon' => 'fas fa-receipt',
        'allowedTo' => ['VIEW_RESTITUTIONS'],
        'submenu' => [
            [
                'text' => 'Liste & Ajout',
                'url'  => '/restitutions',
                'icon' => 'fas fa-list-ul',
                'allowedTo' => ['VIEW_RESTITUTIONS'],
            ],
            [
                'text' => 'Requêtes Restitutions',
                'url'  => '/restitutions-requetes',
                'icon' => 'fas fa-search',
                'allowedTo' => ['VIEW_RESTITUTIONS_REQUETES'],
            ]
        ]
    ],
    [
        'text' => 'Requeter avec l\'IA',
        'url'  => '/ai-requests',
        'icon' => 'fas fa-robot',
        'allowedTo' => ['DO_AI_REQUESTS'],
    ],
    [
        'text'    => 'Espace Paramètres',
        'icon'    => 'fas fa-cogs',
        'allowedTo' => ['VIEW_SETTINGS'], // A general permission for the settings menu
        'submenu' => [
            [
                'text' => 'Ministères',
                'url'  => '/types',
                'icon' => 'fas fa-sitemap',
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
                'text' => 'Structure',
                'url'  => '/structure/edit',
                'icon' => 'fas fa-building',
                'allowedTo' => ['EDIT_STRUCTURE'],
            ],
            [
                'text' => 'Journal des actions',
                'url'  => '/action-logs',
                'icon' => 'fas fa-clipboard-list',
                'allowedTo' => ['VIEW_ACTION_LOGS'],
            ],
        ],
    ],
];
