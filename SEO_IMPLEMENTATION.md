# 📱 MÉTADONNÉES SEO DYNAMIQUES - IMPLÉMENTATION COMPLÈTE

## ✅ STATUT: COMPLÈTEMENT IMPLÉMENTÉ

---

## 🎯 OBJECTIF
Avoir des métadonnées dynamiques (titre, description, OG, Twitter) adaptées à chaque page et produit.

---

## 📋 FONCTIONNALITÉS IMPLÉMENTÉES

### 1️⃣ GESTION DU LOGO (Admin)
**Fichier:** `views/admin-settings.php`

✅ **Ajout d'un champ upload de logo**
- Accepte: JPG, PNG, WebP, SVG
- Sauvegardé en: `/uploads/branding/logo.{ext}`
- Stocké en BD: `settings.site_logo`
- Fallback par défaut: `/images/logo.png`

**Utilisation:**
- Logo utilisé comme image OG/Twitter par défaut sur toutes les pages
- Admin peut modifier le logo depuis `/tower-mediaforester/parametres`

---

### 2️⃣ MÉTADONNÉES DYNAMIQUES PAR PAGE

#### A. Pages Standards (Home, Collections, etc.)

**Fichier:** `index.php` (routes statiques)

✅ **Variables passées:**
- `title` - Titre de la page
- `meta_description` - Description 155-160 car.
- `meta_keywords` - Mots-clés SEO
- `canonical_url` - URL canonique
- `og_image` - Logo du site (fallback)
- `twitter_image` - Logo du site (fallback)
- `is_admin` - Flag pour noindex/nofollow

#### B. Pages Collection

**Fichier:** `index.php` (route `/collection/{slug}`)

✅ **Variables passées:**
- `title` - Catégorie | ANARA
- `meta_description` - "Découvrez notre collection de..."
- `og_title` - Titre OG dynamique
- `og_description` - Description OG
- `og_image` - **Première image du premier produit de la catégorie**
- `og_url` - URL canonique complète
- `og_type` - "website"
- Twitter Cards - Même que OG

#### C. Pages Détail Produit

**Fichier:** `index.php` (route `/detail-produit?slug=...&uid=...`)

✅ **Variables passées:**
- `title` - Nom du produit | ANARA
- `meta_description` - Premiers 160 car. de la description produit
- `meta_keywords` - "mode africaine, [nom produit]"
- `og_title` - Nom du produit | ANARA
- `og_description` - Premiers 160 car.
- `og_image` - **Première image du produit**
- `og_url` - URL canonique: `/detail-produit?slug=...&uid=...`
- `og_type` - "product"
- Twitter Cards - Même que OG

---

### 3️⃣ AFFICHAGE DYNAMIQUE (Header)

**Fichier:** `includes/header.php`

✅ **Balises modifiées:**
```html
<title><?= htmlspecialchars($title ?? '...') ?></title>
<meta name=description content="<?= htmlspecialchars($meta_description ?? '...') ?>">
<meta name=keywords content="<?= htmlspecialchars($meta_keywords ?? '...') ?>">

<!-- Open Graph -->
<meta property=og:title content="<?= htmlspecialchars($og_title ?? '') ?>">
<meta property=og:description content="<?= htmlspecialchars($og_description ?? '') ?>">
<meta property=og:image content="<?= htmlspecialchars($og_image ?? '') ?>">
<meta property=og:url content="<?= htmlspecialchars($og_url ?? '') ?>">
<meta property=og:type content="<?= htmlspecialchars($og_type ?? 'website') ?>">

<!-- Twitter Card -->
<meta name=twitter:card content="<?= htmlspecialchars($twitter_card ?? 'summary_large_image') ?>">
<meta name=twitter:title content="<?= htmlspecialchars($twitter_title ?? '') ?>">
<meta name=twitter:description content="<?= htmlspecialchars($twitter_description ?? '') ?>">
<meta name=twitter:image content="<?= htmlspecialchars($twitter_image ?? '') ?>">

<!-- Canonical -->
<?php if (!empty($canonical_url)): ?>
  <link rel=canonical href="<?= htmlspecialchars($canonical_url) ?>">
<?php endif; ?>

<!-- Admin noindex -->
<?php if (!empty($is_admin) && $is_admin): ?>
  <meta name=robots content="noindex, nofollow">
<?php endif; ?>
```

---

## 📊 RÉSUMÉ PAR TYPE DE PAGE

| Page | Title | Meta Desc | OG Image | Canonical |
|------|-------|-----------|----------|-----------|
| **Home** | "ANARA \| Mode..." | Description générale | Logo | /  |
| **Collection** | "Abayas \| ANARA" | "Découvrez nos..." | 1ère image produit | /collection/slug |
| **Produit** | "Nom du produit \| ANARA" | 160 car. du produit | Image du produit | /detail-produit?slug=...&uid=... |
| **Cart** | "Votre Panier..." | Générique | Logo | /cart |
| **Checkout** | "Valider..." | Générique | Logo | /checkout |
| **Payment** | "Paiement..." | Générique | Logo | /payment |
| **Admin** | Titre + noindex | Générique | Logo | - |

---

## 🛠️ FICHIERS MODIFIÉS

### 1. `includes/header.php`
- Balises SEO: variables dynamiques
- Open Graph: dynamique
- Twitter Cards: dynamique
- Canonical: dynamique
- Admin noindex: dynamique

### 2. `index.php`
- Route `/collection/{slug}` → metas OG avec 1ère image
- Route `/detail-produit?slug=...` → metas dynamiques du produit
- Routes statiques → metas avec logo fallback
- Admin pages → noindex/nofollow

### 3. `views/admin-settings.php`
- Upload logo (JPG, PNG, WebP, SVG)
- Affichage logo actuel
- Sauvegarde en BD: `site_logo`

---

## 🎨 EXEMPLE DE RENDU

### Page produit "Abaya Dorée"
```html
<title>Abaya Dorée Élégante | ANARA</title>
<meta name=description content="Abaya dorée avec broderies fines pour vos occasions...">
<meta property=og:title content="Abaya Dorée Élégante | ANARA">
<meta property=og:description content="Abaya dorée avec broderies fines pour vos occasions...">
<meta property=og:image content="/uploads/products/abaya-dorée-123abc.jpg">
<meta property=og:url content="https://anara.com/detail-produit?slug=abaya-doree&uid=18">
<meta property=og:type content="product">
<meta name=twitter:card content="summary_large_image">
<meta name=twitter:title content="Abaya Dorée Élégante | ANARA">
<meta name=twitter:image content="/uploads/products/abaya-dorée-123abc.jpg">
<link rel=canonical href="https://anara.com/detail-produit?slug=abaya-doree&uid=18">
```

---

## 🔗 URLS CANONIQUES

**Format choisi:** `/detail-produit?slug=...&uid=...`

**Avantages:**
- `slug` = lisible pour humans & robots
- `uid` = unique ID pour éviter les doublons
- Compatible avec le système actuel
- Évite les conflicts si plusieurs produits ont même slug

---

## 📱 SEO IMPACT

✅ **Google comprend le contenu:**
- Chaque page a un titre unique
- Chaque page a une description unique
- Produits: image OG spécifique
- Collections: image OG spécifique

✅ **Réseaux sociaux:**
- OG + Twitter cards valides
- Images pertinentes (produit/catégorie)
- Textes accrocheurs

✅ **Admin pages:**
- noindex/nofollow → pas indexé
- Pas de contenu "dupliqué"

---

## 📝 NOTES TECHNIQUES

- All values escap htmlspecialchars() pour sécurité XSS
- Logo: fallback à `/images/logo.png` si pas en BD
- Meta description: 155-160 caractères (Google standard)
- Canonical: URLs complètes avec protocole HTTPS
- Twitter card: `summary_large_image` par défaut

---

**Implémentation:** 13 déc. 2025
**Status:** ✅ PRODUCTION READY
