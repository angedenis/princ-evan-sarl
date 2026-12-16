# Fonctionnalité : Nombre de bénéficiaires par filiation par produit

## Description
Cette fonctionnalité permet de générer un rapport statistique montrant le nombre de bénéficiaires (adhérents) groupés par filiation et par produit d'assurance.

## Structure de la base de données
La fonctionnalité utilise les tables suivantes :
- **`adherent`** : Contient les informations des bénéficiaires avec les champs `codefiliation` et `codprod`
- **`filiation`** : Contient les codes et libellés de filiation (`codefiliation`, `libfiliation`)
- **`produit`** : Contient les informations des produits (`codprod`, `libprod`)

## Méthodes disponibles

### 1. `get_nombre_beneficiaires_par_filiation_par_produit()`
Retourne le nombre de bénéficiaires par filiation par produit.

**Paramètres :** Aucun

**Retour :** Collection d'objets avec :
- `libfiliation` : Libellé de la filiation
- `libprod` : Libellé du produit
- `nombre_beneficiaires` : Nombre de bénéficiaires

**Exemple d'utilisation :**
```php
$all_model = new \App\Models\All_model();
$resultats = $all_model->get_nombre_beneficiaires_par_filiation_par_produit();
```

## Route d'accès
- **URL :** `/test_beneficiaires_filiation_produit`
- **Méthode :** GET
- **Contrôleur :** `dashboard@nombre_beneficiaires_par_filiation_par_produit`

## Requête SQL utilisée
```sql
SELECT 
    f.libfiliation,
    p.libprod,
    COUNT(a.matricule) as nombre_beneficiaires
FROM adherent a
INNER JOIN filiation f ON a.codefiliation = f.codefiliation
INNER JOIN produit p ON a.codprod = p.codprod
WHERE a.datret IS NULL 
AND a.carte = 0
GROUP BY f.codefiliation, f.libfiliation, p.codprod, p.libprod
ORDER BY f.libfiliation, p.libprod
```

## Filtres appliqués
- `a.datret IS NULL` : Seuls les adhérents actifs (sans date de retrait)
- `a.carte = 0` : Seuls les adhérents sans carte (en attente de carte)

## Exemple de résultat
```
Filiation          | Produit                    | Nombre de bénéficiaires
-------------------|----------------------------|------------------------
Assuré principal   | Produit Standard           | 150
Assuré principal   | Produit Premium            | 75
Conjoint           | Produit Standard           | 120
Conjoint           | Produit Premium            | 60
Enfant             | Produit Standard           | 200
Enfant             | Produit Premium            | 100
```

## Utilisation dans l'interface
Pour accéder à cette fonctionnalité via l'interface web :
1. Connectez-vous à l'application
2. Naviguez vers `/test_beneficiaires_filiation_produit`
3. Les résultats s'afficheront dans un tableau avec :
   - Vue détaillée par filiation et produit
   - Résumé par filiation
   - Résumé par produit

## Extensions possibles
Cette fonctionnalité peut être étendue pour inclure :
- Filtres par date d'adhésion
- Filtres par police d'assurance
- Filtres par client
- Export en PDF/Excel
- Graphiques de visualisation

## Dépannage
Si aucun résultat n'est affiché, vérifiez :
1. Que les tables `adherent`, `filiation` et `produit` contiennent des données
2. Que les jointures entre les tables fonctionnent correctement
3. Que les conditions WHERE ne sont pas trop restrictives
4. Que les permissions d'accès à la base de données sont correctes

## Fichiers modifiés
- `app/Models/All_model.php` : Ajout de la méthode de requête
- `app/Http/Controllers/dashboard.php` : Ajout de la méthode du contrôleur
- `routes/web.php` : Ajout de la route d'accès
- `resources/views/ajax/rapports_statistiques/nombre_beneficiaires_par_filiation_par_produit.blade.php` : Vue d'affichage
