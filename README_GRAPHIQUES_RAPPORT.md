# Graphiques dans les Rapports d'État Client

## Vue d'ensemble

Cette fonctionnalité permet de transformer les graphiques de l'aperçu en images SVG pour qu'ils puissent être inclus dans les rapports PDF. Les graphiques sont générés côté serveur et intégrés directement dans le PDF, garantissant une présentation cohérente et professionnelle.

## Fonctionnalités

### 1. Graphiques Supportés

- **Graphique en secteurs (Pie Chart)** : Pour les bénéficiaires par filiation et produit
- **Graphique en barres (Bar Chart)** : Pour les bénéficiaires ayant consommé et les consommations
- **Graphiques SVG** : Génération de graphiques vectoriels haute qualité

### 2. Types de Rapports

- **Rapport standard** : Sans graphiques (comme avant)
- **Rapport avec graphiques** : Inclut les graphiques HTML intégrés

## Architecture

Le système utilise une approche **serveur-côté** pour générer des graphiques HTML **identiques visuellement** aux graphiques Chart.js de l'aperçu :

### Services

#### `ChartImageService` (`app/Services/ChartImageService.php`)

Service principal pour la génération des graphiques :

```php
// Génération d'un graphique en secteurs
$pieChart = $chartService->generateSimpleHTMLChart($data, 'pie', 'Titre');

// Génération d'un graphique en barres
$barChart = $chartService->generateSimpleHTMLChart($data, 'bar', 'Titre');

// Préparation des données
$data = $chartService->prepareDataForSVG($rawData, 'field1', 'field2', 'valueField');
```

### Contrôleur

#### `EtatClientController`

Nouvelles méthodes ajoutées :

- `genererRapportAvecImages()` : Génère le rapport avec graphiques SVG
- `genererGraphiquesSVG()` : Génère les graphiques HTML pour le rapport

### Templates

#### `rapport_avec_images.blade.php`

Template spécialisé pour les rapports avec graphiques HTML intégrés.

## Utilisation

### 1. Interface Utilisateur

1. Accédez à la page "Rapport d'État Client"
2. Sélectionnez un client et une année
3. Cliquez sur "Voir l'aperçu"
4. Dans l'aperçu, vous verrez trois boutons :
   - **Imprimer** : Impression de l'aperçu
   - **Télécharger PDF** : Rapport standard sans graphiques
   - **PDF avec Graphiques** : Rapport avec graphiques HTML intégrés

### 2. Génération des Graphiques

Les graphiques sont générés automatiquement avec :

- **Couleurs harmonieuses** : Palette de couleurs cohérente
- **Légendes claires** : Étiquettes lisibles avec pourcentages
- **Formatage des valeurs** : Nombres formatés en français
- **Titres descriptifs** : Titres explicites pour chaque graphique
- **Compatibilité DomPDF** : Graphiques HTML optimisés pour la génération PDF
- **Style Chart.js** : Graphiques visuellement identiques à l'aperçu

### 3. Types de Graphiques

#### Graphique des Bénéficiaires (Pie Chart)
- Affiche la répartition des bénéficiaires par filiation et produit
- Couleurs distinctes pour chaque catégorie
- Pourcentages calculés automatiquement

#### Graphique des Bénéficiaires Ayant Consommé (Bar Chart)
- Affiche les 20 premiers résultats pour la lisibilité
- Barres colorées avec valeurs affichées
- Axes gradués et étiquettes rotées

#### Graphique des Consommations (Bar Chart)
- Montants formatés en FCFA
- Barres avec bordures et ombres
- Échelle adaptative selon les données

## Configuration

### Routes

```php
// Route pour le rapport avec graphiques
Route::post('etat-client/generer-avec-images', [
    App\Http\Controllers\EtatClientController::class, 
    'genererRapportAvecImages'
])->name('etat_client.generer_avec_images');
```

### Dépendances

Aucune dépendance externe requise. Les graphiques HTML sont générés nativement en PHP et sont optimisés pour DomPDF.

## Tests

### Fichier de Test

Exécutez le fichier de test pour vérifier la génération :

```bash
php test_graphiques_rapport.php
```

Ce script :
- Teste la génération de chaque type de graphique
- Crée des fichiers SVG de test
- Génère un fichier HTML pour visualisation
- Affiche les résultats dans la console

### Fichiers de Sortie

- `test_pie_chart.svg` : Graphique en secteurs de test
- `test_bar_chart.svg` : Graphique en barres de test
- `test_consommation_chart.svg` : Graphique des consommations
- `test_graphiques.html` : Page de visualisation des tests

## Avantages

### 1. Qualité
- **Graphiques vectoriels** : Qualité parfaite à toutes les tailles
- **Cohérence visuelle** : Style uniforme dans tous les rapports
- **Professionnalisme** : Présentation soignée et moderne

### 2. Performance
- **Génération côté serveur** : Pas de dépendance JavaScript
- **Fichiers légers** : SVG optimisés pour le PDF
- **Rapidité** : Génération instantanée des graphiques

### 3. Fiabilité
- **Pas de timeout** : Génération synchrone
- **Gestion d'erreurs** : Fallback vers rapport standard
- **Compatibilité** : Fonctionne avec tous les navigateurs

## Maintenance

### Ajout de Nouveaux Graphiques

1. Ajoutez la méthode dans `ChartImageService`
2. Modifiez `genererGraphiquesSVG()` dans le contrôleur
3. Mettez à jour le template `rapport_avec_images.blade.php`

### Personnalisation des Couleurs

Modifiez les tableaux de couleurs dans `ChartImageService` :

```php
$colors = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'];
```

### Modification des Styles

Les styles SVG sont définis directement dans les méthodes de génération. Modifiez les attributs `fill`, `stroke`, `font-size`, etc.

## Dépannage

### Problèmes Courants

1. **Graphiques vides** : Vérifiez que les données ne sont pas vides
2. **Erreurs de génération** : Consultez les logs Laravel
3. **PDF corrompu** : Vérifiez la taille des graphiques SVG
4. **Erreur SweetAlert2** : Vérifiez que SweetAlert2 est chargé
5. **Données incorrectes** : Vérifiez la qualité des données dans la base

### Erreur "Swal is not defined"

Si vous rencontrez l'erreur `Uncaught ReferenceError: Swal is not defined` :

1. **Vérifiez l'inclusion** : SweetAlert2 est inclus via CDN dans la vue
2. **Testez manuellement** : Ouvrez `test_sweetalert.html` dans votre navigateur
3. **Fallback automatique** : Le code utilise `alert()` si SweetAlert2 n'est pas disponible
4. **Console** : Vérifiez la console du navigateur pour d'autres erreurs

### Problème de Données "Adherent(e) - S..."

Si vous voyez des données comme "Adherent(e) - S..." partout :

1. **Exécutez le diagnostic** : `php test_donnees_beneficiaires.php`
2. **Testez la requête** : `php test_requete_simple.php`
3. **Vérifiez la base** : Les champs `nomassure` et `prenoms` peuvent être vides
4. **Solution automatique** : Le code utilise maintenant "Bénéficiaire [matricule]" si le nom est vide

### Logs

Les erreurs sont loggées dans :
```
storage/logs/laravel.log
```

### Fallback

En cas d'erreur, le système génère automatiquement un rapport standard sans graphiques.

## Évolutions Futures

### Améliorations Possibles

1. **Plus de types de graphiques** : Ligne, zone, etc.
2. **Personnalisation avancée** : Thèmes de couleurs
3. **Interactivité** : Graphiques cliquables dans le PDF
4. **Export multiple** : Plusieurs formats d'export

### Optimisations

1. **Cache des graphiques** : Mise en cache des graphiques générés
2. **Compression SVG** : Optimisation de la taille des fichiers
3. **Génération asynchrone** : Génération en arrière-plan

## Support

Pour toute question ou problème :
1. Consultez les logs d'erreur
2. Exécutez le fichier de test
3. Vérifiez la configuration des routes
4. Contactez l'équipe de développement
