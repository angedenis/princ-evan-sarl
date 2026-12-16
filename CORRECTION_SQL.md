# Correction de l'Erreur SQL

## Problèmes Identifiés et Corrigés

### Problème 1 : Colonne montremb inexistante
**Erreur** : `SQLSTATE[42S22]: Column not found: 1054 Unknown column 'r.montremb' in 'field`

**Cause** : Dans la méthode `get_consommations_par_produit_par_societe()`, la requête SQL tentait d'accéder à la colonne `r.montremb` dans la table `recepsin`, mais cette colonne n'existe pas.

### Problème 2 : Liaison incorrecte avec la table adherent
**Erreur** : `SQLSTATE[42S22]: Column not found: 1054 Unknown column 'a.numcli' in 'on clause`

**Cause** : La table `adherent` n'a pas de colonne `numcli` directement. Elle est liée au client via la table `police`.

## Solution Appliquée

### Avant (Code Incorrect)
```sql
SELECT
    p.libprod,
    COUNT(DISTINCT r.numrecep) as nombre_consommations,
    COUNT(DISTINCT a.matricule) as nombre_beneficiaires,
    SUM(r.montremb) as montant_total  -- ❌ ERREUR: r.montremb n'existe pas
FROM recepsin r
INNER JOIN client c ON r.numcli = c.numcli
INNER JOIN adherent a ON c.numcli = a.numcli  -- ❌ ERREUR: a.numcli n'existe pas
INNER JOIN produit p ON a.codprod = p.codprod
INNER JOIN reglement reg ON r.numregle = reg.numregle
-- ... reste de la requête
```

### Après (Code Corrigé)
```sql
SELECT
    p.libprod,
    COUNT(DISTINCT r.numrecep) as nombre_consommations,
    COUNT(DISTINCT a.matricule) as nombre_beneficiaires,
    SUM(d.montremb) as montant_total  -- ✅ CORRECT: d.montremb dans decompt
FROM recepsin r
INNER JOIN client c ON r.numcli = c.numcli
INNER JOIN police pol ON c.numcli = pol.numcli  -- ✅ CORRECT: Liaison via police
INNER JOIN adherent a ON pol.polrempl = a.polrempl  -- ✅ CORRECT: Liaison via polrempl
INNER JOIN produit p ON a.codprod = p.codprod
INNER JOIN reglement reg ON r.numregle = reg.numregle
INNER JOIN decompt d ON r.numrecep = d.numrecep  -- ✅ CORRECT: JOIN avec decompt
-- ... reste de la requête
```

## Changements Effectués

1. **Ajout du JOIN avec decompt** : `INNER JOIN decompt d ON r.numrecep = d.numrecep`
2. **Correction de la colonne montremb** : `SUM(d.montremb)` au lieu de `SUM(r.montremb)`
3. **Correction de la liaison adherent** : Ajout de `INNER JOIN police pol ON c.numcli = pol.numcli`
4. **Liaison correcte adherent** : `INNER JOIN adherent a ON pol.polrempl = a.polrempl`
5. **Alias de table** : Utilisation de `d.` pour référencer la table `decompt` et `pol` pour `police`

## Structure de la Base de Données

- **Table `recepsin`** : Contient les informations générales des réceptions
- **Table `decompt`** : Contient les détails des actes et les montants (`montremb`)
- **Table `police`** : Table de liaison entre client et adherent
- **Table `adherent`** : Contient les informations des bénéficiaires
- **Relations** : 
  - `recepsin.numrecep` ↔ `decompt.numrecep`
  - `client.numcli` ↔ `police.numcli`
  - `police.polrempl` ↔ `adherent.polrempl`

## Fichiers Modifiés

- `app/Models/All_model.php` : Correction de la méthode `get_consommations_par_produit_par_societe()`

## Tests de Validation

### 1. Test de la Requête SQL Corrigée
```bash
php test_sql_corrige.php
```

### 2. Test de l'Endpoint POST
```bash
php test_endpoint_post.php
```

### 3. Test avec cURL
```bash
curl -X POST "http://127.0.0.1:2900/recherche_stats" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "param=stats_beneficiaires&annee_stats=2024&client_stats=001"
```

## Vérification du Succès

L'endpoint POST `/recherche_stats` devrait maintenant retourner :

1. **Code HTTP 200** (succès)
2. **Tables des bénéficiaires par filiation** dans la réponse HTML
3. **Tables des consommations par produit** dans la réponse HTML
4. **Aucune erreur SQL** dans les logs

## Notes Importantes

- La colonne `montremb` dans `decompt` représente le montant remboursé par acte
- Les montants sont en F.CFA
- La requête filtre correctement par statut (valide, réglé, remise, archive)
- Les données sont groupées par produit d'assurance

## Prochaines Étapes

1. **Tester** la correction avec les fichiers de test
2. **Valider** que l'endpoint POST fonctionne correctement
3. **Vérifier** que toutes les nouvelles fonctionnalités sont opérationnelles
4. **Déployer** en production si les tests sont concluants

## Support

En cas de problème persistant :
- Vérifier les logs Laravel dans `storage/logs/laravel.log`
- S'assurer que la base de données contient des données
- Vérifier la configuration de la base de données
- Tester avec des données de test connues
