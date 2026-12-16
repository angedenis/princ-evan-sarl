# Gestion des Bons d'Analyse

## Description

Cette fonctionnalité permet de gérer les bons d'analyse de la table `bondanalyse` et d'activer/désactiver le prélèvement pour chaque bon. Elle remplace l'ancienne page de rapport d'état client.

## Fonctionnalités

### 1. Affichage des Bons
- Liste paginée des bons d'analyse
- Informations affichées : numéro de bon, date, matricule, nom de l'assuré, affection, prestataire, montant, statut du prélèvement
- Tri par date décroissante et numéro de bon décroissant

### 2. Filtrage
- **Période** : Sélection de dates de début et fin
- **Statut prélèvement** : Filtre par bons avec prélèvement activé (1) ou désactivé (0)
- Boutons de filtrage et de réinitialisation

### 3. Gestion du Prélèvement
- Bouton "Activer" pour les bons sans prélèvement
- Bouton "Désactiver" pour les bons avec prélèvement actif
- Modal de confirmation avant modification
- Mise à jour immédiate en base de données

### 4. Pagination
- Navigation entre les pages
- Affichage du nombre total de bons
- Compteurs de début et fin d'affichage

## Structure Technique

### Fichiers Modifiés

1. **`resources/views/ajax/etat_client/form.blade.php`**
   - Vue principale avec interface utilisateur
   - Filtres, table et pagination
   - JavaScript pour la gestion des interactions

2. **`app/Http/Controllers/dashboard.php`**
   - Cas `gestion_bons_analyse` : récupération des bons avec filtres
   - Cas `mise_a_jour_prelevement` : mise à jour du statut de prélèvement

3. **`routes/api.php`**
   - Routes API pour la gestion des bons (optionnel, pour utilisation directe)

4. **`app/Http/Controllers/BonsAnalyseController.php`**
   - Contrôleur API dédié (optionnel, pour utilisation directe)

### Base de Données

La fonctionnalité utilise la table `bondanalyse` avec les champs suivants :
- `numbonanal` : Numéro du bon d'analyse
- `datebon` : Date du bon
- `matricule` : Matricule de l'assuré
- `libaffection` : Libellé de l'affection
- `prelevement` : Statut du prélèvement (0 ou 1)
- `montant_brut` : Montant brut du bon
- `codpresta` : Code du prestataire
- `annule` : Statut d'annulation (0 = actif)

### Jointures

- `adherent` : Pour récupérer le nom de l'assuré
- `presta` : Pour récupérer le nom du prestataire

## Utilisation

### 1. Accès à la Page
La page est accessible via le système de navigation existant en appelant :
```javascript
appelle_page('etat_client', '', 'oui')
```

### 2. Filtrage des Bons
1. Sélectionner une période (date début et fin)
2. Optionnellement filtrer par statut de prélèvement
3. Cliquer sur "Filtrer"

### 3. Modification du Prélèvement
1. Cliquer sur le bouton "Activer" ou "Désactiver" selon le bon
2. Confirmer l'action dans le modal
3. Le statut est mis à jour immédiatement

### 4. Navigation
- Utiliser la pagination pour naviguer entre les pages
- Les filtres s'appliquent à toutes les pages

## Sécurité

- Validation des données d'entrée
- Vérification de l'existence du bon avant modification
- Protection CSRF pour tous les formulaires
- Vérification que le bon n'est pas annulé

## Personnalisation

### Modification des Colonnes
Pour ajouter ou modifier les colonnes affichées :

1. Modifier la requête dans le contrôleur `dashboard.php`
2. Mettre à jour l'en-tête de la table dans la vue
3. Ajuster la fonction `afficherBons()` en JavaScript

### Ajout de Filtres
Pour ajouter de nouveaux filtres :

1. Ajouter les champs dans la section filtres de la vue
2. Modifier la requête dans le contrôleur
3. Mettre à jour la fonction `chargerBons()` en JavaScript

## Tests

Un fichier de test HTML est disponible : `test_bons_analyse.html`

Ce fichier permet de tester l'interface utilisateur avec des données fictives sans avoir besoin de la base de données Laravel.

## Dépannage

### Problèmes Courants

1. **Erreur de chargement des bons**
   - Vérifier que les dates sont valides
   - Contrôler les permissions d'accès à la base de données

2. **Erreur de mise à jour du prélèvement**
   - Vérifier que le bon existe et n'est pas annulé
   - Contrôler les permissions d'écriture en base

3. **Problème d'affichage**
   - Vérifier que Bootstrap et les icônes sont chargés
   - Contrôler la console JavaScript pour les erreurs

### Logs

Les erreurs sont loggées dans :
- Console JavaScript du navigateur
- Logs Laravel (`storage/logs/laravel.log`)

## Support

Pour toute question ou problème, consulter :
- Les logs d'erreur
- La documentation Laravel
- L'équipe de développement
