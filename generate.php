<?php

require_once __DIR__ . '/vendor/autoload.php';

use ExtensionCils\Generator;

// Charger la configuration
$config = require __DIR__ . '/config/config.php';

// Affichage du header
echo "\n";
echo "========================================\n";
echo "  Générateur de Pages Extension de Cils\n";
echo "========================================\n";
echo "\n";

try {
    // Initialiser le générateur
    echo "Initialisation du générateur...\n";
    $generator = new Generator($config);
    
    // Lire le fichier CSV
    echo "Lecture du fichier CSV...\n";
    if (!$generator->readCSV()) {
        echo "\n❌ Erreur lors de la lecture du CSV:\n";
        foreach ($generator->getErrors() as $error) {
            echo "  - {$error}\n";
        }
        exit(1);
    }
    
    $citiesCount = $generator->getCitiesCount();
    echo "✓ {$citiesCount} ville(s) chargée(s)\n\n";
    
    // Afficher les villes
    echo "Villes détectées:\n";
    foreach ($generator->getCities() as $city) {
        echo "  - {$city['ville']} ({$city['code_postal']}, {$city['departement']})\n";
    }
    echo "\n";
    
    // Générer les pages
    echo "Génération des pages HTML...\n";
    $stats = $generator->generatePages();
    
    echo "\n";
    echo "========================================\n";
    echo "  Résultat de la génération\n";
    echo "========================================\n";
    echo "\n";
    echo "✓ Pages générées avec succès : {$stats['success']}\n";
    
    if ($stats['errors'] > 0) {
        echo "❌ Erreurs rencontrées : {$stats['errors']}\n";
        echo "\nDétail des erreurs:\n";
        foreach ($generator->getErrors() as $error) {
            echo "  - {$error}\n";
        }
    }
    
    echo "\nPages créées:\n";
    foreach ($stats['pages'] as $page) {
        echo "  - {$page}.html\n";
    }
    
    echo "\n✓ Sitemap généré : sitemap.xml\n";
    echo "\n";
    echo "========================================\n";
    echo "Les fichiers sont disponibles dans le dossier 'public/'\n";
    echo "========================================\n";
    echo "\n";
    
} catch (Exception $e) {
    echo "\n❌ Erreur fatale : " . $e->getMessage() . "\n";
    echo "Trace : " . $e->getTraceAsString() . "\n\n";
    exit(1);
}
