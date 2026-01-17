# 🔍 QUESTIONS AVANT IMPLÉMENTATION DES MÉTADONNÉES SEO

## Question 1: Images pour Open Graph et Twitter
**Pour les pages produit (detail-produit.php):**
- ✅ Utiliser l'image du produit dans og:image et twitter:image?

**Pour les pages collection (abayas, robes-pagne, ensembles):**
- Quelle image utiliser?
  - La première image du premier produit?
  - Une image par défaut pour cette catégorie?
  - Une image générique ANARA?

**Fallback (si pas d'image):**
- Utiliser un logo ou image par défaut?

---

## Question 2: Meta Description
**Longueur:**
- 155-160 caractères pour Google?
- Plus court?
- Plus long?

**Pour detail-produit:**
- Prendre les X premiers caractères de la description du produit?
- Ou créer une description courte spécifique?

---

## Question 3: Canonical URL
**URLs actuelles:**
- detail-produit.php → `/detail-produit?id=18`
- collection → `/collection/abayas`

**Voulez-vous:**
- Garder les URLs avec `?id=` ?
- Ou les rewriter en `/produit/slug-du-produit` ?
- Les collections sont déjà en `/abayas` → c'est bon?

---

## Question 4: Pages sans contenu unique
**Pages comme cart, checkout, payment:**
- Utiliser des métadonnées génériques?
- Ou spécifiques?

**Pages admin:**
- Ajouter `<meta name="robots" content="noindex, nofollow">`?

---

## Question 5: Structure à implémenter
**Confirmez-vous:**
1. ✅ Modifier `includes/header.php` → variables dynamiques
2. ✅ Modifier `index.php` → passer les variables à loadView()
3. ✅ Modifier chaque view (home.php, collection.php, detail-produit.php, etc.)

**C'est correct?**

---

## Répondez à ces questions pour que j'implémente correctement! 👉
