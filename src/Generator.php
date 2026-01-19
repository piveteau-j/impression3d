<?php

namespace Impression3D;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

/**
 * Générateur de pages statiques pour impression 3D
 */
class Generator
{
    private array $config;
    private Environment $twig;
    private array $cities = [];
    private array $errors = [];
    
    public function __construct(array $config)
    {
        $this->config = $config;
        $this->initializeTwig();
    }
    
    /**
     * Initialise le moteur de templates Twig
     */
    private function initializeTwig(): void
    {
        $loader = new FilesystemLoader($this->config['paths']['templates']);
        $this->twig = new Environment($loader, [
            'cache' => false,
            'autoescape' => 'html',
            'strict_variables' => true,
        ]);
    }
    
    /**
     * Lit et valide le fichier CSV des villes
     */
    public function readCSV(): bool
    {
        $csvPath = $this->config['paths']['data'] . '/' . $this->config['generation']['csv_file'];
        
        if (!file_exists($csvPath)) {
            $this->addError("Fichier CSV non trouvé : {$csvPath}");
            return false;
        }
        
        $handle = fopen($csvPath, 'r');
        if ($handle === false) {
            $this->addError("Impossible d'ouvrir le fichier CSV");
            return false;
        }
        
        // Lire l'en-tête
        $headers = fgetcsv($handle, 1000, $this->config['generation']['csv_delimiter']);
        if ($headers === false) {
            $this->addError("Impossible de lire l'en-tête du CSV");
            fclose($handle);
            return false;
        }
        
        // Lire les données
        $lineNumber = 1;
        while (($data = fgetcsv($handle, 10000, $this->config['generation']['csv_delimiter'])) !== false) {
            $lineNumber++;
            
            if (count($data) !== count($headers)) {
                $this->addError("Ligne {$lineNumber} : nombre de colonnes incorrect");
                continue;
            }
            
            $city = array_combine($headers, $data);
            
            if ($this->validateCity($city, $lineNumber)) {
                $this->cities[] = $city;
            }
        }
        
        fclose($handle);
        
        return count($this->cities) > 0;
    }
    
    /**
     * Valide les données d'une ville
     */
    private function validateCity(array $city, int $lineNumber): bool
    {
        $required = ['ville', 'slug', 'code_postal', 'departement'];
        
        foreach ($required as $field) {
            if (empty($city[$field])) {
                $this->addError("Ligne {$lineNumber} : champ '{$field}' manquant ou vide");
                return false;
            }
        }
        
        // Valider le slug (doit contenir uniquement lettres minuscules, chiffres et tirets)
        if (!preg_match('/^[a-z0-9-]+$/', $city['slug'])) {
            $this->addError("Ligne {$lineNumber} : slug invalide '{$city['slug']}'");
            return false;
        }
        
        // Valider le code postal
        if (!preg_match('/^\d{5}$/', $city['code_postal'])) {
            $this->addError("Ligne {$lineNumber} : code postal invalide '{$city['code_postal']}'");
            return false;
        }
        
        return true;
    }
    
    /**
     * Génère toutes les pages
     */
    public function generatePages(): array
    {
        $stats = [
            'success' => 0,
            'errors' => 0,
            'pages' => [],
        ];
        
        // Copier les assets (CSS, JS, images) vers le dossier public
        $this->copyAssets();

        foreach ($this->cities as $city) {
            if ($this->generateCityPage($city)) {
                $stats['success']++;
                $stats['pages'][] = $city['slug'];
            } else {
                $stats['errors']++;
            }
        }
        
        // Générer la page d'accueil
        if ($this->generateHomePage()) {
            $stats['success']++;
            $stats['pages'][] = 'index';
        } else {
            $stats['errors']++;
        }
        
        // Générer le sitemap
        $this->generateSitemap();
        
        return $stats;
    }
    
    /**
     * Copie les assets vers le dossier public
     */
    private function copyAssets(): void
    {
        $sourceDir = $this->config['paths']['assets'];
        $destDir = $this->config['paths']['public'] . '/assets';
        
        // Créer le dossier de destination s'il n'existe pas
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }
        
        // Copier récursivement
        $this->recursiveCopy($sourceDir, $destDir);
    }
    
    /**
     * Copie récursive d'un dossier
     */
    private function recursiveCopy(string $source, string $dest): void
    {
        if (!is_dir($source)) {
            return;
        }
        
        if (!is_dir($dest)) {
            mkdir($dest, 0755, true);
        }
        
        $dir = opendir($source);
        while (($file = readdir($dir)) !== false) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            
            $srcPath = $source . '/' . $file;
            $destPath = $dest . '/' . $file;
            
            if (is_dir($srcPath)) {
                $this->recursiveCopy($srcPath, $destPath);
            } else {
                copy($srcPath, $destPath);
            }
        }
        closedir($dir);
    }

    /**
     * Génère la page pour une ville
     */
    private function generateCityPage(array $city): bool
    {
        try {
            $isMainCity = strtolower($city['ville']) === 'chantonnay';
            $canonicalUrl = $this->config['site']['url'] . '/' . $city['slug'] . '.html';

            $data = array_merge($city, [
                'site' => $this->config['site'],
                'seo' => $this->config['seo'],
                'cities' => $this->cities,
                'is_main_city' => $isMainCity,
                'page_title' => "Impression 3D à {$city['ville']} ({$city['code_postal']}) | Vendée 3D",
                'meta_description' => $this->generateMetaDescription($city),
                'canonical_url' => $canonicalUrl,
                'assets_path' => 'assets/',
                'schema_local_business' => $this->generateSchemaLocalBusiness(),
                'schema_service' => $this->generateSchemaService($city),
                'schema_faq' => $this->generateSchemaFAQ($city),
            ]);

            $html = $this->twig->render('ville.twig', $data);

            $outputPath = $this->config['paths']['public'] . '/' . $city['slug'] . '.html';

            if (file_put_contents($outputPath, $html) === false) {
                $this->addError("Impossible d'écrire le fichier : {$outputPath}");
                return false;
            }

            return true;

        } catch (\Exception $e) {
            $this->addError("Erreur lors de la génération de {$city['ville']} : " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Génère la page d'accueil
     */
    private function generateHomePage(): bool
    {
        try {
            // Trouver Chantonnay comme ville principale
            $mainCity = null;
            foreach ($this->cities as $city) {
                if (strtolower($city['ville']) === 'chantonnay') {
                    $mainCity = $city;
                    break;
                }
            }

            if (!$mainCity) {
                // Si Chantonnay n'est pas dans le CSV, utiliser la première ville
                $mainCity = $this->cities[0] ?? null;
            }

            if (!$mainCity) {
                $this->addError("Aucune ville trouvée pour la page d'accueil");
                return false;
            }

            $data = [
                'site' => $this->config['site'],
                'seo' => $this->config['seo'],
                'main_city' => $mainCity,
                'cities' => $this->cities,
                'page_title' => "Impression 3D Vendée | Prototypage & Fabrication 3D à {$mainCity['ville']}",
                'meta_description' => $this->generateMetaDescription($mainCity),
                'canonical_url' => $this->config['site']['url'],
                'assets_path' => 'assets/',
                'schema_local_business' => $this->generateSchemaLocalBusiness(),
                'schema_service' => $this->generateSchemaService($mainCity),
                'schema_faq' => $this->generateSchemaFAQ($mainCity),
            ];

            $html = $this->twig->render('index.twig', $data);

            $outputPath = $this->config['paths']['public'] . '/index.html';

            if (file_put_contents($outputPath, $html) === false) {
                $this->addError("Impossible d'écrire le fichier : {$outputPath}");
                return false;
            }

            return true;

        } catch (\Exception $e) {
            $this->addError("Erreur lors de la génération de la page d'accueil : " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Génère le sitemap XML
     */
    private function generateSitemap(): bool
    {
        try {
            $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>');
            
            // Page d'accueil
            $url = $xml->addChild('url');
            $url->addChild('loc', $this->config['site']['url']);
            $url->addChild('changefreq', 'weekly');
            $url->addChild('priority', '1.0');
            
            // Pages des villes
            foreach ($this->cities as $city) {
                $url = $xml->addChild('url');
                $url->addChild('loc', $this->config['site']['url'] . '/' . $city['slug'] . '.html');
                $url->addChild('changefreq', 'monthly');
                $priority = strtolower($city['ville']) === 'chantonnay' ? '0.9' : '0.8';
                $url->addChild('priority', $priority);
            }
            
            $outputPath = $this->config['paths']['public'] . '/sitemap.xml';
            $xml->asXML($outputPath);
            
            return true;
            
        } catch (\Exception $e) {
            $this->addError("Erreur lors de la génération du sitemap : " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Génère une meta description personnalisée
     */
    private function generateMetaDescription(array $city): string
    {
        return "Service d'impression 3D à {$city['ville']} ({$city['code_postal']}, {$city['departement']}). " .
               "Prototypage rapide, pièces sur mesure, modélisation CAO. Devis gratuit sous 24h en Vendée.";
    }

    /**
     * Génère le JSON-LD LocalBusiness
     */
    private function generateSchemaLocalBusiness(): string
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => $this->config['site']['url'] . '/#business',
            'name' => 'Vendée 3D',
            'description' => $this->config['site']['description'],
            'url' => $this->config['site']['url'],
            'telephone' => $this->config['site']['phone'],
            'email' => $this->config['site']['email'],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $this->config['site']['address'],
                'postalCode' => $this->config['site']['postal_code'],
                'addressRegion' => 'Vendée',
                'addressCountry' => 'FR'
            ],
            'areaServed' => array_map(fn($city) => [
                '@type' => 'City',
                'name' => $city['ville']
            ], $this->cities),
            'priceRange' => '€€'
        ];

        return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * Génère le JSON-LD Service pour une ville
     */
    private function generateSchemaService(array $city): string
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => "Impression 3D à {$city['ville']}",
            'description' => $this->generateMetaDescription($city),
            'provider' => ['@id' => $this->config['site']['url'] . '/#business'],
            'areaServed' => [
                '@type' => 'City',
                'name' => $city['ville'],
                'postalCode' => $city['code_postal']
            ],
            'serviceType' => '3D Printing Service'
        ];

        return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * Génère le JSON-LD FAQPage pour une ville
     */
    private function generateSchemaFAQ(array $city): string
    {
        $questions = [];

        for ($i = 1; $i <= 3; $i++) {
            if (!empty($city["faq_question_{$i}"])) {
                $questions[] = [
                    '@type' => 'Question',
                    'name' => $city["faq_question_{$i}"],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $city["faq_reponse_{$i}"]
                    ]
                ];
            }
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $questions
        ];

        return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * Ajoute une erreur au log
     */
    private function addError(string $error): void
    {
        $this->errors[] = $error;
    }
    
    /**
     * Retourne les erreurs rencontrées
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
    
    /**
     * Retourne le nombre de villes chargées
     */
    public function getCitiesCount(): int
    {
        return count($this->cities);
    }
    
    /**
     * Retourne les villes chargées
     */
    public function getCities(): array
    {
        return $this->cities;
    }
}
