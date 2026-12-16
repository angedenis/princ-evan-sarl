# Nouvelles Fonctionnalités de Statistiques

## Vue d'ensemble

Ce projet a été enrichi avec de nouvelles fonctionnalités de statistiques permettant d'afficher :

1. **Le nombre de bénéficiaires par filiation et par produit**
2. **Les consommations par produit selon la société choisie** (nombre, nombre de bénéficiaires, montant)

## Fonctionnalités Ajoutées

### 1. Statistiques des Bénéficiaires par Filiation

- **Méthode** : `get_nombre_beneficiaires_par_filiation_par_produit()`
- **Localisation** : `app/Models/All_model.php` (ligne ~14181)
- **Fonctionnalité** : Compte le nombre de bénéficiaires actifs par type de filiation et par produit d'assurance

### 2. Statistiques des Consommations par Produit

- **Méthode** : `get_consommations_par_produit_par_societe()`
- **Localisation** : `app/Models/All_model.php` (ligne ~14200)
- **Fonctionnalité** : Récupère les statistiques de consommations par produit selon la société choisie
- **Paramètres** :
  - `$societe` : Code de la société (optionnel)
  - `$date_debut` : Date de début de la période (optionnel)
  - `$date_fin` : Date de fin de la période (optionnel)

### 3. Interface Utilisateur

- **Nouvel onglet** : "STATISTIQUES BÉNÉFICIAIRES & CONSOMMATIONS"
- **Localisation** : `resources/views/ajax/graphes_stats/form.blade.php`
- **Fonctionnalité** : Permet de sélectionner une année et une société pour afficher les statistiques

### 4. Affichage des Résultats

- **Vue modifiée** : `resources/views/ajax/graphes_stats/resultat_recherche_graphes.blade.php`
- **Nouvelles sections** :
  - Table des bénéficiaires par filiation et produit
  - Table des consommations par produit avec montants

## Utilisation

### Via l'Interface Web

1. Accédez à la section "Graphes et Statistiques"
2. Cliquez sur l'onglet "STATISTIQUES BÉNÉFICIAIRES & CONSOMMATIONS"
3. Sélectionnez l'année et la société souhaitées
4. Cliquez sur "Rechercher"

### Via le Code

```php
use App\Models\All_model;

$all_model = new All_model();

// Récupérer les bénéficiaires par filiation
$beneficiaires = $all_model->get_nombre_beneficiaires_par_filiation_par_produit();

// Récupérer les consommations par produit pour une société
$consommations = $all_model->get_consommations_par_produit_par_societe(
    '001',           // Code société
    '2024-01-01',    // Date début
    '2024-12-31'     // Date fin
);
```

## Structure des Données

### Bénéficiaires par Filiation

```php
[
    {
        "libfiliation": "Titulaire",
        "libprod": "Produit A",
        "nombre_beneficiaires": 150
    },
    // ...
]
```

### Consommations par Produit

```php
[
    {
        "libprod": "Produit A",
        "nombre_consommations": 1250,
        "nombre_beneficiaires": 150,
        "montant_total": 2500000
    },
    // ...
]
```

## Tests

Un fichier de test est disponible : `test_nouvelles_stats.php`

Pour l'exécuter :
```bash
php test_nouvelles_stats.php
```

## Intégration

Les nouvelles fonctionnalités sont intégrées dans :

- **Contrôleur** : `app/Http/Controllers/dashboard.php` (méthode `recherche_stats`)
- **Modèle** : `app/Models/All_model.php`
- **Vues** : `resources/views/ajax/graphes_stats/`

## Notes Techniques

- Les requêtes SQL utilisent des JOINs optimisés
- Les données sont filtrées par statut (valide, réglé, remise, archive)
- Les montants sont en F.CFA
- Les dates sont au format YYYY-MM-DD

## Maintenance

Pour ajouter de nouveaux types de statistiques :

1. Créer une nouvelle méthode dans `All_model.php`
2. Ajouter la logique dans le contrôleur `dashboard.php`
3. Modifier la vue `resultat_recherche_graphes.blade.php`
4. Tester avec le fichier de test

## Support

En cas de problème ou de question, vérifiez :
- La structure de la base de données
- Les permissions d'accès
- Les logs d'erreur
- La configuration de la base de données
