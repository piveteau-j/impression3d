<?php

return [
    'site' => [
        'name' => 'Vendée 3D - Impression 3D Chantonnay',
        'description' => 'Service d\'impression 3D professionnel en Vendée - Prototypage, pièces sur mesure, modélisation CAO',
        'url' => 'https://www.vendee3d.fr',
        'email' => 'contact@vendee3d.fr',
        'phone' => '02 51 40 87 54',
        'address' => 'Chantonnay',
        'postal_code' => '85110',
    ],

    'seo' => [
        'default_title_suffix' => ' - Impression 3D Vendée',
        'default_description' => 'Expert en impression 3D en Vendée. Prototypage rapide, pièces techniques, modélisation CAO. Devis gratuit sous 24h.',
        'keywords' => 'impression 3d, prototypage rapide, impression 3d vendée, fabrication additive, pièces 3d sur mesure, modélisation 3d',
    ],
    
    'paths' => [
        'data' => __DIR__ . '/../data',
        'templates' => __DIR__ . '/../templates',
        'public' => __DIR__ . '/../public',
        'assets' => __DIR__ . '/../assets',
    ],
    
    'generation' => [
        'csv_file' => 'villes.csv',
        'csv_delimiter' => ',',
        'csv_enclosure' => '"',
    ],
];
