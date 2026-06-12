# ZipySearch pour WooCommerce - Documentation

## Introduction

ZipySearch est un moteur de recherche intelligent qui remplace la recherche native de WooCommerce par une expérience de recherche ultra-rapide avec autocomplétion, filtres à facettes et analytics.

### Fonctionnalités principales

- **Recherche instantanée** - Temps de réponse inférieur à 50ms
- **Autocomplétion intelligente** - Suggestions en temps réel pendant la frappe
- **Tolérance aux fautes** - Trouve les produits même avec des erreurs de frappe
- **Filtres à facettes** - Filtrage par marque, catégorie, prix, couleur
- **Produits variables** - Chaque variation est indexée séparément
- **Analytics** - Tableau de bord pour analyser les recherches
- **Suivi des conversions** - Mesurez l'impact de la recherche sur vos ventes

---

## Prérequis

- WordPress 6.0 ou supérieur
- WooCommerce 8.0 ou supérieur
- PHP 7.4 ou supérieur
- Un compte ZipySearch (inscription sur https://search.zipybot.com)

---

## Installation

### Méthode 1 : Depuis le fichier ZIP

1. Téléchargez le fichier `zipysearch.zip`
2. Dans WordPress, allez dans **Extensions > Ajouter**
3. Cliquez sur **Téléverser une extension**
4. Sélectionnez le fichier ZIP et cliquez sur **Installer maintenant**
5. Activez l'extension

### Méthode 2 : Via FTP

1. Décompressez le fichier `zipysearch.zip`
2. Uploadez le dossier `zipysearch` dans `/wp-content/plugins/`
3. Dans WordPress, allez dans **Extensions**
4. Activez **ZipySearch**

---

## Configuration

### Étape 1 : Créer un compte ZipySearch

1. Rendez-vous sur https://search.zipybot.com
2. Créez un compte gratuit
3. Notez votre **Account ID** et votre **API Key** depuis le tableau de bord

### Étape 2 : Configurer le plugin

1. Dans WordPress, allez dans **WooCommerce > ZipySearch**
2. Entrez votre **ZipySearch Account ID**
3. Entrez votre **API Key**
4. Cliquez sur **Enregistrer les modifications**

Vos produits seront automatiquement exportés et indexés.

### Étape 3 : Vérifier l'intégration

1. Visitez votre boutique
2. Cliquez sur le champ de recherche
3. Tapez quelques lettres - l'autocomplétion ZipySearch devrait apparaître

---

## Paramètres du plugin

### Section "ZipySearch Account"

| Paramètre | Description |
|-----------|-------------|
| **Account ID** | Votre identifiant unique ZipySearch (ex: ma-boutique) |
| **API Key** | Clé API pour l'authentification |
| **Products Export URL** | URL sécurisée pour l'export de vos produits (générée automatiquement) |

### Section "Widget Settings"

| Paramètre | Description | Valeur par défaut |
|-----------|-------------|-------------------|
| **Enable Widget** | Active/désactive le widget de recherche | Activé |
| **Search Input CSS Selector** | Sélecteur CSS du champ de recherche de votre thème | `.search-field` |

### Section "Tracking Settings"

| Paramètre | Description | Valeur par défaut |
|-----------|-------------|-------------------|
| **Track Conversions** | Active le suivi des conversions sur la page de confirmation | Activé |

### Section "Advanced Settings"

| Paramètre | Description | Valeur par défaut |
|-----------|-------------|-------------------|
| **Debug Mode** | Affiche les logs dans la console du navigateur | Désactivé |

---

## Personnalisation du sélecteur CSS

Le plugin détecte automatiquement le champ de recherche via le sélecteur CSS configuré. Si votre thème utilise un sélecteur différent :

1. Inspectez le champ de recherche de votre thème (clic droit > Inspecter)
2. Identifiez la classe CSS ou l'ID du champ `<input>`
3. Mettez à jour le sélecteur dans **WooCommerce > ZipySearch > Search Input CSS Selector**

### Exemples de sélecteurs courants

| Thème | Sélecteur |
|-------|-----------|
| Storefront | `.search-field` |
| Astra | `.search-field` |
| OceanWP | `.search-form input[type="search"]` |
| Flavflavor | `#search-input` |
| Divi | `.et_pb_search input` |

---

## Export des produits

### Fonctionnement

Le plugin crée un endpoint REST API sécurisé qui exporte vos produits au format CSV :

```
https://votre-site.com/wp-json/zipysearch/v1/export?token=VOTRE_TOKEN
```

### Données exportées

| Champ | Description |
|-------|-------------|
| `title` | Nom du produit |
| `link` | URL du produit |
| `description` | Description courte |
| `id` | ID du produit (format: parent-variation pour les variations) |
| `price` | Prix régulier |
| `sale_price` | Prix soldé (si applicable) |
| `image link` | URL de l'image principale |
| `product type` | Catégories (format: Parent > Enfant) |
| `brand` | Marque (si disponible) |
| `color` | Couleur (si disponible) |
| `qt_vendu` | Nombre de ventes |
| `stocks` | Quantité en stock |
| `reference` | SKU du produit (UGS) |
| `barcode` | Code-barres GTIN/UPC/EAN/ISBN (si disponible) |

### Produits variables

Chaque variation est exportée comme un produit séparé avec :
- Son propre titre (Produit - Taille / Couleur)
- Son propre prix
- Son propre stock
- Son image spécifique (ou image du parent)

### Régénérer le token d'export

Si vous devez invalider l'URL d'export actuelle :

1. Allez dans **WooCommerce > ZipySearch**
2. Cliquez sur **Regenerate Token**
3. L'ancienne URL ne fonctionnera plus
4. La nouvelle URL sera automatiquement synchronisée

---

## Suivi des conversions

Le plugin suit automatiquement les conversions lorsqu'un client :
1. Effectue une recherche via ZipySearch
2. Clique sur un produit
3. Finalise son achat

Les données apparaissent dans votre tableau de bord ZipySearch sous **Analytics > Conversions**.

---

## Compatibilité

### HPOS (High-Performance Order Storage)

Le plugin est entièrement compatible avec HPOS, le nouveau système de stockage des commandes de WooCommerce.

### Blocs WooCommerce

Compatible avec les blocs Cart et Checkout de WooCommerce.

### Plugins multilingues

Fonctionne avec :
- WPML
- Polylang
- TranslatePress

### Plugins de marques

Détecte automatiquement les marques depuis :
- YITH WooCommerce Brands
- Perfect WooCommerce Brands
- Attribut personnalisé `pa_brand` ou `pa_marque`

---

## Dépannage

### Le widget ne s'affiche pas

1. Vérifiez que le widget est activé dans les paramètres
2. Vérifiez que l'Account ID est renseigné
3. Vérifiez le sélecteur CSS (inspectez votre champ de recherche)
4. Activez le mode Debug et consultez la console du navigateur

### Les produits ne sont pas indexés

1. Vérifiez que l'API Key est correcte
2. Testez l'URL d'export dans votre navigateur
3. Vérifiez que vos produits sont publiés (pas en brouillon)
4. Lancez un import manuel depuis le dashboard ZipySearch

### Erreur "WooCommerce required"

Le plugin nécessite WooCommerce. Installez et activez WooCommerce avant d'activer ZipySearch.

### Les variations n'apparaissent pas

Vérifiez que :
- Les variations sont "publiées" et non en brouillon
- Les variations ont un prix défini
- Le produit parent est publié

---

## Désinstallation

### Désinstallation simple

1. Allez dans **Extensions**
2. Désactivez **ZipySearch**
3. Supprimez **ZipySearch**

Les paramètres sont conservés pour faciliter une réinstallation.

### Suppression complète des données

Pour supprimer toutes les données du plugin, ajoutez cette ligne dans `wp-config.php` avant de désinstaller :

```php
define( 'ZIPYSEARCH_REMOVE_ALL_DATA', true );
```

---

## Support

- **Email** : support@zipybot.com
- **Dashboard** : https://search.zipybot.com
- **Documentation** : https://zipybot.com/docs/woocommerce

---

## Licence

Ce plugin est distribué sous licence **GPL-2.0-or-later**.

Vous êtes libre de :
- Utiliser le plugin à des fins commerciales
- Modifier le code source
- Distribuer le plugin

Voir le texte complet de la licence : https://www.gnu.org/licenses/gpl-2.0.html

---

## Changelog

### Version 1.0.1 (2026-06-12)

- Ajout des champs `reference` (SKU) et `barcode` (GTIN/UPC/EAN/ISBN) dans l'export CSV, avec repli sur le produit parent pour les variations

### Version 1.0.0 (2025-01-27)

- Version initiale
- Export des produits via REST API
- Widget de recherche avec autocomplétion
- Suivi des conversions
- Support des produits variables
- Compatibilité HPOS
- Compatibilité blocs WooCommerce
