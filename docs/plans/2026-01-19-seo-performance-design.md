# Design : Optimisation SEO & Performance - Vendée 3D

**Date :** 2026-01-19
**Objectif :** Améliorer Core Web Vitals, ajouter données structurées, optimiser le référencement local

---

## 1. Pipeline de Build

### Nouvelle structure de fichiers

```
impression-3d/
├── assets/
│   ├── css/
│   │   └── styles.css           ← Source Tailwind (@tailwind directives)
│   ├── fonts/
│   │   ├── playfair-display-400.woff2
│   │   ├── playfair-display-700.woff2
│   │   ├── lato-300.woff2
│   │   ├── lato-400.woff2
│   │   └── lato-700.woff2
│   └── images/
│       ├── [ville].jpg          ← Images hero par ville
│       ├── services/
│       │   ├── fdm.jpg
│       │   ├── resine.jpg
│       │   └── modelisation.jpg
│       ├── process-3d.png
│       └── og-default.jpg       ← Image par défaut réseaux sociaux
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   └── styles.min.css   ← CSS généré (~15KB)
│   │   ├── fonts/               ← Polices copiées
│   │   └── images/              ← Images copiées
│   ├── *.html                   ← Pages générées
│   └── sitemap.xml
├── tailwind.config.js           ← Nouveau
├── package.json                 ← Scripts mis à jour
└── generate.php
```

### Scripts npm

```json
{
  "scripts": {
    "build:css": "tailwindcss -i ./assets/css/styles.css -o ./public/assets/css/styles.min.css --minify",
    "build": "npm run build:css && php generate.php",
    "watch:css": "tailwindcss -i ./assets/css/styles.css -o ./public/assets/css/styles.min.css --watch",
    "dev": "concurrently \"npm run watch:css\" \"php -S localhost:8000 -t public\""
  }
}
```

### tailwind.config.js

```js
module.exports = {
  content: ['./templates/**/*.twig'],
  theme: {
    extend: {
      colors: {
        tech: { 50: '#F8FAFC', 600: '#2563EB', 950: '#020617' },
        gold: { 400: '#D4AF37', 500: '#B8860B' }
      },
      fontFamily: {
        serif: ['"Playfair Display"', 'serif'],
        sans: ['"Lato"', 'sans-serif']
      },
    }
  },
  plugins: []
}
```

---

## 2. Données Structurées (Schema.org)

### LocalBusiness (toutes les pages)

```json
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "@id": "https://www.vendee3d.fr/#business",
  "name": "Vendée 3D",
  "description": "Service d'impression 3D professionnel en Vendée",
  "url": "https://www.vendee3d.fr",
  "telephone": "02 51 40 87 54",
  "email": "contact@vendee3d.fr",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Chantonnay",
    "addressLocality": "Chantonnay",
    "postalCode": "85110",
    "addressRegion": "Vendée",
    "addressCountry": "FR"
  },
  "areaServed": [
    { "@type": "City", "name": "Chantonnay" },
    { "@type": "City", "name": "La Roche-sur-Yon" },
    { "@type": "City", "name": "Les Sables-d'Olonne" }
  ],
  "priceRange": "€€",
  "openingHoursSpecification": {
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
    "opens": "09:00",
    "closes": "18:00"
  }
}
```

### Service (par page ville)

```json
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "Impression 3D à {{ ville }}",
  "description": "{{ meta_description }}",
  "provider": { "@id": "https://www.vendee3d.fr/#business" },
  "areaServed": {
    "@type": "City",
    "name": "{{ ville }}",
    "postalCode": "{{ code_postal }}"
  },
  "serviceType": "3D Printing Service",
  "offers": {
    "@type": "Offer",
    "priceSpecification": {
      "@type": "PriceSpecification",
      "price": "15",
      "priceCurrency": "EUR",
      "minPrice": "15"
    }
  }
}
```

### FAQPage (par page ville)

```json
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "{{ faq_question_1 }}",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "{{ faq_reponse_1 }}"
      }
    },
    {
      "@type": "Question",
      "name": "{{ faq_question_2 }}",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "{{ faq_reponse_2 }}"
      }
    },
    {
      "@type": "Question",
      "name": "{{ faq_question_3 }}",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "{{ faq_reponse_3 }}"
      }
    }
  ]
}
```

---

## 3. Meta Tags

### Template `<head>` complet

```html
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary Meta -->
    <title>{{ page_title }}</title>
    <meta name="description" content="{{ meta_description }}">
    <link rel="canonical" href="{{ canonical_url }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ page_title }}">
    <meta property="og:description" content="{{ meta_description }}">
    <meta property="og:image" content="{{ site.url }}/assets/images/{{ image }}">
    <meta property="og:url" content="{{ canonical_url }}">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:site_name" content="Vendée 3D">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ page_title }}">
    <meta name="twitter:description" content="{{ meta_description }}">
    <meta name="twitter:image" content="{{ site.url }}/assets/images/{{ image }}">

    <!-- Geo Tags (SEO local) -->
    <meta name="geo.region" content="FR-85">
    <meta name="geo.placename" content="{{ ville }}">

    <!-- Preload critical assets -->
    <link rel="preload" href="assets/fonts/lato-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="assets/images/{{ image }}" as="image">

    <!-- CSS local -->
    <link rel="stylesheet" href="assets/css/styles.min.css">

    <!-- Structured Data -->
    <script type="application/ld+json">{{ schema_local_business|raw }}</script>
    <script type="application/ld+json">{{ schema_service|raw }}</script>
    <script type="application/ld+json">{{ schema_faq|raw }}</script>
</head>
```

---

## 4. Optimisation des Images

### Attributs requis sur toutes les images

```html
<img
  src="assets/images/{{ image }}"
  alt="Impression 3D {{ ville }} - {{ description_alt }}"
  width="800"
  height="600"
  loading="lazy"
  decoding="async"
>
```

### Images hero (sans lazy loading, préchargées)

```html
<link rel="preload" as="image" href="assets/images/{{ image }}">
<img
  src="assets/images/{{ image }}"
  alt="Impression 3D {{ ville }}"
  width="1200"
  height="800"
  fetchpriority="high"
>
```

### Remplacement des URLs Unsplash

| Ancienne URL | Nouvelle source |
|--------------|-----------------|
| `unsplash.com/photo-1581092160562...` | `assets/images/services/fdm.jpg` |
| `unsplash.com/photo-1633533412150...` | `assets/images/services/resine.jpg` |
| `unsplash.com/photo-1581091226825...` | `assets/images/services/modelisation.jpg` |

---

## 5. Optimisation des Polices

### Fichier CSS source (`assets/css/styles.css`)

```css
@tailwind base;
@tailwind components;
@tailwind utilities;

/* Polices auto-hébergées */
@font-face {
  font-family: 'Playfair Display';
  src: url('../fonts/playfair-display-400.woff2') format('woff2');
  font-weight: 400;
  font-style: normal;
  font-display: swap;
}

@font-face {
  font-family: 'Playfair Display';
  src: url('../fonts/playfair-display-700.woff2') format('woff2');
  font-weight: 700;
  font-style: normal;
  font-display: swap;
}

@font-face {
  font-family: 'Lato';
  src: url('../fonts/lato-300.woff2') format('woff2');
  font-weight: 300;
  font-style: normal;
  font-display: swap;
}

@font-face {
  font-family: 'Lato';
  src: url('../fonts/lato-400.woff2') format('woff2');
  font-weight: 400;
  font-style: normal;
  font-display: swap;
}

@font-face {
  font-family: 'Lato';
  src: url('../fonts/lato-700.woff2') format('woff2');
  font-weight: 700;
  font-style: normal;
  font-display: swap;
}

/* Animations personnalisées */
.reveal {
  opacity: 0;
  transform: translateY(30px);
  transition: all 0.8s ease-out;
}

.reveal.active {
  opacity: 1;
  transform: translateY(0);
}

.faq-answer {
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.4s ease-out, opacity 0.4s ease-out;
  opacity: 0;
}

.faq-item.active .faq-answer {
  max-height: 500px;
  opacity: 1;
  padding-top: 1rem;
}

.faq-item.active .faq-icon {
  transform: rotate(180deg);
}

.quiz-step {
  display: none;
}

.quiz-step.active {
  display: block;
  animation: fadeIn 0.5s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes marquee {
  0% { transform: translateX(0%); }
  100% { transform: translateX(-50%); }
}

.animate-marquee {
  animation: marquee 25s linear infinite;
}
```

---

## 6. Modifications du Générateur PHP

### Nouvelles méthodes dans `Generator.php`

```php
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

    return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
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

    return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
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

    return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
```

### Modification de `generateCityPage()`

```php
private function generateCityPage(array $city): bool
{
    try {
        $data = array_merge($city, [
            'site' => $this->config['site'],
            'seo' => $this->config['seo'],
            'cities' => $this->cities,
            'page_title' => "Impression 3D à {$city['ville']} ({$city['code_postal']}) | Vendée 3D",
            'meta_description' => $this->generateMetaDescription($city),
            'canonical_url' => $this->config['site']['url'] . '/' . $city['slug'] . '.html',
            'assets_path' => 'assets/',
            // Nouveaux champs pour les schemas
            'schema_local_business' => $this->generateSchemaLocalBusiness(),
            'schema_service' => $this->generateSchemaService($city),
            'schema_faq' => $this->generateSchemaFAQ($city),
        ]);

        // ... reste du code
    }
}
```

---

## 7. Checklist d'implémentation

- [ ] Créer `tailwind.config.js`
- [ ] Créer `assets/css/styles.css` avec directives Tailwind + @font-face
- [ ] Télécharger polices woff2 dans `assets/fonts/`
- [ ] Mettre à jour `package.json` avec scripts de build
- [ ] Ajouter méthodes Schema dans `Generator.php`
- [ ] Modifier `generateCityPage()` et `generateHomePage()`
- [ ] Mettre à jour `ville.twig` (supprimer CDN, ajouter meta tags, schemas)
- [ ] Mettre à jour `index.twig` (même traitement)
- [ ] Ajouter images locales pour les services
- [ ] Tester avec `npm run build`
- [ ] Valider schemas sur https://validator.schema.org/
- [ ] Tester Core Web Vitals avec Lighthouse

---

## 8. Gains attendus

| Métrique | Avant | Après estimé |
|----------|-------|--------------|
| CSS chargé | ~300KB | ~15KB |
| Requêtes externes | 3+ (CDN, fonts, images) | 0 |
| LCP | ~3-4s | <2.5s |
| CLS | Variable | ~0 |
| Rich snippets | Non | Oui (FAQ, LocalBusiness) |
