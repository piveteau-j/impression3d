<?php

return [
    'site' => [
        'name' => 'Extension de Cils Chantonnay',
        'description' => 'Spécialiste de l\'extension de cils en Vendée',
        'url' => 'https://www.extension-cils-chantonnay.fr',
        'email' => 'contact@extension-cils-chantonnay.fr',
        'phone' => '02 XX XX XX XX',
        'address' => 'Chantonnay',
        'postal_code' => '85110',
    ],
    
    'seo' => [
        'default_title_suffix' => ' - Extension de Cils Chantonnay',
        'default_description' => 'Spécialiste de l\'extension de cils. Pose professionnelle, produits de qualité, résultat naturel.',
        'keywords' => 'extension de cils, pose de cils, rehaussement de cils, volume russe',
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
