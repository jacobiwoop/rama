# SEO – Plan de mise en œuvre et checklist

Ce fichier sert de source de vérité. Nous cocherons chaque étape une fois validée.

## 1) Métadonnées dynamiques par page
- [ ] Remplacer titres/meta statiques par des variables dans `includes/header.php`
  - [ ] `<title>` via `$title`
  - [ ] `<meta name="description">` via `$meta_description`
  - [ ] `<link rel="canonical">` via `$canonical_url`
- [ ] Open Graph / Twitter Cards dynamiques
  - [ ] `og:title`, `og:description`, `og:url`, `og:image`
  - [ ] `twitter:card`, `twitter:title`, `twitter:description`, `twitter:image`
- [ ] Détail produit: générer `$title/$meta_description/$canonical_url` spécifiques au produit

## 2) Données structurées (JSON-LD)
- [ ] `views/detail-produit.php`: Product + Offers
  - [ ] name, image (URL absolue), description, sku/brand si dispo
  - [ ] offers: price, currency (EUR), availability (InStock/PreOrder si sur commande)
- [ ] Fil d’Ariane (BreadcrumbList)
  - [ ] Fiche produit (Accueil > Collection > Produit)
  - [ ] Collection
- [ ] Organization/Website JSON-LD (global) – logo/nom/url/sameAs (réseaux)

## 3) Sitemap et robots.txt
- [ ] Route `/sitemap.xml` (dynamique)
  - [ ] Home `/`
  - [ ] Collections `/collection/{slug}`
  - [ ] Produits (par slug)
  - [ ] Pages statiques (contact, nouveautés, etc.)
- [ ] Route `/robots.txt`
  - [ ] `User-agent: *`
  - [ ] `Disallow: /tower-mediaforester`
  - [ ] `Sitemap: https://votredomaine/sitemap.xml`

## 4) Performance (Core Web Vitals)
- [ ] Images listes (home/collection)
  - [ ] `loading="lazy"`
  - [ ] `width/height` pour éviter CLS
  - [ ] Formats modernes (WebP/AVIF) si possible
- [ ] CSS/JS
  - [ ] Minification (ou regroupement minimal)
  - [ ] Critical CSS (facultatif)
- [ ] Cache serveurs
  - [ ] Gzip/Brotli
  - [ ] Cache-Control long pour assets

## 5) Accessibilité et sémantique
- [ ] 1 seul `<h1>` logique par page
- [ ] Hiérarchie de titres cohérente (H2/H3)
- [ ] `alt` pertinents pour les images produits/logo

## 6) Canonical / pagination / paramètres
- [ ] Canonical correct sur `/collection/{slug}?page=N`
- [ ] Éviter les paramètres inutiles dans les canoniques (ex: `mto=1`)
- [ ] (Option) URLs produit plus propres: `/produit/{slug}` + redirections 301

## 7) Suivi et qualité
- [ ] Rapport Lighthouse/Pagespeed (avant/après)
- [ ] Search Console: soumettre sitemap, corriger erreurs éventuelles

---

## Journal de validation
- Date: … | Étape(s) validée(s): … | Par: … | Notes: …

