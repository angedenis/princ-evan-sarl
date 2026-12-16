# Graphiques des Pathologies dans le Rapport d'État Client

## Vue d'ensemble

Ce document décrit l'implémentation des graphiques pour afficher les données des pathologies dans le rapport d'état client. Deux types de graphiques ont été ajoutés :

1. **Graphique des pathologies des assurés principaux** - Graphique en donut
2. **Graphique des pathologies des bénéficiaires** - Graphique en barres

## Fichiers modifiés

### 1. `resources/views/etat_client/rapport.blade.php`

- Ajout des conteneurs de graphiques après chaque tableau de pathologies
- Ajout du JavaScript pour créer et configurer les graphiques

### 2. `app/Http/Controllers/EtatClientController.php`

- Décommentage des appels aux méthodes de pathologies dans `recupererDonneesRapport()`

## Structure des données

### Pathologies des assurés principaux
```php
[
    {
        "libtypat": "Cardiovasculaire",
        "nombre_assures": 15,
        "nombre_pathologies": 23
    },
    // ... autres types de pathologies
]
```

### Pathologies des bénéficiaires
```php
[
    {
        "libfiliation": "Conjoint",
        "nombre_beneficiaires": 45,
        "nombre_pathologies": 67
    },
    // ... autres filiations
]
```

## Types de graphiques

### 1. Graphique des Assurés Principaux (Doughnut)
- **Type** : Doughnut (anneau)
- **Données** : Nombre de pathologies par type
- **Couleurs** : Palette de 10 couleurs distinctes
- **Légende** : Positionnée à droite
- **Tooltip** : Affiche le nombre et le pourcentage

### 2. Graphique des Bénéficiaires (Barres)
- **Type** : Barres verticales
- **Données** : Nombre de pathologies par filiation
- **Couleur** : Teinte de bleu-vert
- **Axes** : Titres explicites (Filiation / Nombre de pathologies)
- **Tooltip** : Affiche le nombre de pathologies

## Fonctionnalités des graphiques

### Responsive Design
- S'adaptent automatiquement à la taille de l'écran
- Maintiennent les proportions sur différents appareils

### Interactivité
- **Tooltips** : Informations détaillées au survol
- **Légendes** : Identification claire des données
- **Animations** : Transitions fluides lors du chargement

### Gestion des erreurs
- Vérification de l'existence des données
- Fallback en cas d'absence de données
- Logs d'erreur dans la console

## Test et validation

### Fichier de test
Un fichier `test_graphiques_pathologies.php` a été créé pour tester les graphiques avec des données fictives.

### Comment tester
1. Ouvrir le fichier de test dans un navigateur
2. Vérifier que les graphiques se chargent correctement
3. Tester l'interactivité (tooltips, légendes)
4. Vérifier la responsivité sur différentes tailles d'écran

## Dépendances

### JavaScript
- **Chart.js 4.4.3** : Bibliothèque de graphiques
- **jQuery 1.9.1** : Manipulation du DOM (optionnel)

### CSS
- Styles intégrés dans le template
- Classes utilitaires pour la mise en page

## Personnalisation

### Couleurs
Les couleurs peuvent être modifiées en changeant les tableaux `backgroundColor` et `borderColor` dans le JavaScript.

### Types de graphiques
- **Doughnut** : Idéal pour montrer les proportions
- **Barres** : Idéal pour comparer des valeurs
- **Autres types** : Chart.js supporte de nombreux types (ligne, radar, etc.)

### Options d'affichage
- Position de la légende
- Taille des polices
- Format des tooltips
- Titres des axes

## Maintenance

### Ajout de nouveaux graphiques
1. Créer le conteneur HTML avec un ID unique
2. Ajouter le JavaScript correspondant
3. Vérifier la disponibilité des données

### Mise à jour des données
Les graphiques se mettent à jour automatiquement avec les nouvelles données du contrôleur.

### Dépannage
- Vérifier la console du navigateur pour les erreurs JavaScript
- S'assurer que les données sont bien transmises depuis le contrôleur
- Vérifier que Chart.js est bien chargé

## Exemples d'utilisation

### Dans le rapport
Les graphiques s'affichent automatiquement après chaque tableau de pathologies, offrant une visualisation complémentaire aux données tabulaires.

### Export
Les graphiques peuvent être exportés en image via les fonctionnalités de Chart.js (si activées).

## Support

Pour toute question ou problème lié aux graphiques :
1. Vérifier la console du navigateur
2. Consulter la documentation Chart.js
3. Tester avec le fichier de test fourni
