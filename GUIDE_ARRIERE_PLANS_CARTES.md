# 🎨 Guide des Arrière-Plans pour Cartes SOGEMAD

## 📋 Vue d'ensemble

Ce guide présente le système d'arrière-plans PNG pour les cartes d'assurance SOGEMAD modernes utilisant TCPDF.

## 🖼️ Arrière-Plans Disponibles

### 1️⃣ Base (Bleu Moderne)
- **Fichier** : `carte-background-base.png`
- **Usage** : Cartes de base
- **Couleur principale** : RGB(41, 128, 185) - Bleu moderne
- **Accent** : RGB(243, 156, 18) - Doré
- **Taille** : ~11 KB

### 2️⃣ Complémentaire (Violet)
- **Fichier** : `carte-background-comp.png`
- **Usage** : Cartes complémentaires
- **Couleur principale** : RGB(142, 68, 173) - Violet
- **Accent** : RGB(231, 76, 60) - Rouge
- **Taille** : ~11 KB

### 3️⃣ Premium (Or/Gris Foncé)
- **Fichier** : `carte-background-premium.png`
- **Usage** : Cartes premium (futur)
- **Couleur principale** : RGB(44, 62, 80) - Gris foncé
- **Accent** : RGB(241, 196, 15) - Or brillant
- **Taille** : ~11 KB

## ⚙️ Spécifications Techniques

```
Dimensions    : 1039 x 673 pixels
Résolution    : 300 DPI
Format        : PNG avec transparence alpha
Équivalent mm : 88 x 57 mm (format carte bancaire)
Compression   : Niveau 9 (optimal)
```

## 🎯 Éléments de Design

Chaque arrière-plan contient :

1. **Dégradé subtil** : Fond blanc vers légèrement teinté
2. **Vagues modernes** : Formes organiques en coin supérieur droit
3. **Vague transparente** : Superposition avec alpha pour profondeur
4. **Vague inférieure** : Élément décoratif en bas à gauche
5. **Cercles décoratifs** : 2 cercles avec transparence
6. **Ligne d'accent** : Ligne dorée/colorée en bas (4px)
7. **Points aléatoires** : 20 points décoratifs dispersés

## 🔧 Régénération des Arrière-Plans

Pour recréer les arrière-plans :

```bash
cd public/imagesogemad
php generate-all-backgrounds.php
```

**Résultat attendu** :
```
✅ Arrière-plan 'base' créé : carte-background-base.png (11.28 KB)
✅ Arrière-plan 'comp' créé : carte-background-comp.png (10.93 KB)
✅ Arrière-plan 'premium' créé : carte-background-premium.png (11.21 KB)
```

## 💻 Utilisation dans le Code

### Sélection Automatique

Le contrôleur `GestionCartesController` sélectionne automatiquement l'arrière-plan selon le type :

```php
// Sélection de l'arrière-plan selon le type de carte
$bgType = ($choix_type_de_carte == 'comp') ? 'comp' : 'base';
$background = public_path("imagesogemad/carte-background-{$bgType}.png");
```

### Intégration TCPDF

```php
// Chargement de l'arrière-plan
if(file_exists($background)){
    $pdf->Image($background, 0, 0, 88, 57, 'PNG', '', '', false, 300);
} else {
    // Fallback : fond uni
    $pdf->SetFillColor(245, 248, 252);
    $pdf->Rect(0, 0, 88, 57, 'F');
}
```

## 🎨 Personnalisation

Pour modifier les couleurs, éditez `generate-all-backgrounds.php` :

```php
case 'base':
    $couleurPrincipale = ['r' => 41, 'g' => 128, 'b' => 185];
    $couleurSecondaire = ['r' => 52, 'g' => 152, 'b' => 219];
    $accent = ['r' => 243, 'g' => 156, 'b' => 18];
    break;
```

## 🧪 Test des Cartes

### URL de Test (Base)
```
/impression_cartes_moderne/par_matricule/base/visualisation/S000001/S000001/fin_contrat/1/vide/vide
```

### URL de Test (Complémentaire)
```
/impression_cartes_moderne/par_matricule/comp/visualisation/S000001/S000001/fin_contrat/1/vide/vide
```

## ⚠️ Notes Techniques

### Avertissements PHP (Non-bloquants)
Le script génère des avertissements de dépréciation PHP 8.1+ :
```
PHP Deprecated: Implicit conversion from float to int loses precision
```

Ces avertissements sont **normaux** et n'affectent pas le résultat. Ils concernent les conversions automatiques de coordonnées.

### Performance
- Génération : ~0.1 seconde par arrière-plan
- Charge mémoire : ~2-3 MB par image
- Cache recommandé : Les PNG sont statiques, pas besoin de régénération fréquente

## 📁 Emplacement des Fichiers

```
public/imagesogemad/
├── carte-background-base.png       # Arrière-plan bleu (base)
├── carte-background-comp.png       # Arrière-plan violet (complémentaire)
├── carte-background-premium.png    # Arrière-plan or/gris (premium)
├── carte-background-moderne.png    # Premier prototype (obsolète)
└── generate-all-backgrounds.php    # Script de génération
```

## 🚀 Prochaines Étapes

1. ✅ Arrière-plans générés
2. ✅ Intégration dans le contrôleur
3. ⏳ Test avec données réelles
4. ⏳ Validation design avec utilisateurs
5. ⏳ Optimisation finale si nécessaire

## 🆘 Dépannage

### Arrière-plan ne s'affiche pas
```php
// Vérifier le chemin
$background = public_path("imagesogemad/carte-background-base.png");
if(!file_exists($background)){
    dd("Fichier introuvable: " . $background);
}
```

### Mauvaise couleur
- Vérifier `$choix_type_de_carte` : doit être 'base' ou 'comp'
- Vérifier la sélection du fichier dans le contrôleur

### Régénération nécessaire
```bash
cd public/imagesogemad
rm carte-background-*.png
php generate-all-backgrounds.php
```

---

**Date de création** : 14 janvier 2026  
**Version** : 1.0  
**Auteur** : GitHub Copilot avec TCPDF
