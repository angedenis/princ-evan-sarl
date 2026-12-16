# 🎨 Guide des Cartes Modernes avec TCPDF

## 📋 Vue d'ensemble

Une nouvelle méthode `impression_cartes_moderne()` a été créée utilisant **TCPDF** pour générer des cartes d'assuré au design moderne, inspiré de l'image de référence.

## ✨ Nouvelles Fonctionnalités

### 🎯 Avantages de TCPDF vs FPDF

| Fonctionnalité | FPDF | TCPDF |
|----------------|------|-------|
| Images rondes | ❌ Non | ✅ Oui (avec masques) |
| Dégradés | ❌ Non | ✅ Oui |
| Transparence | ❌ Non | ✅ Oui |
| QR Codes | ❌ Externe | ✅ Intégré |
| HTML/CSS | ❌ Non | ✅ Oui |
| Unicode/UTF-8 | ⚠️ Limité | ✅ Complet |
| Courbes Bézier | ❌ Non | ✅ Oui |
| Formes arrondies | ⚠️ Basique | ✅ Avancé |

## 🎨 Design Moderne Implémenté

### Éléments visuels

1. **Arrière-plan** : Fond bleu clair professionnel (RGB 245, 248, 252)
2. **Bandeau supérieur** : "CARTE ASSURÉ" en bleu avec angle moderne
3. **Logo SOGEMAD** : En haut à gauche, bien visible
4. **Nom complet** : Typographie grande et professionnelle
5. **Informations structurées** : Avec labels gris et valeurs en gras
6. **Prestige en doré** : Couleur accent (RGB 243, 156, 18) pour le taux
7. **Photo encadrée** : Bordure bleue circulaire
8. **QR Code** : Généré automatiquement avec matricule
9. **Badge organisme** : Badge bleu arrondi avec nom client
10. **Ligne décorative** : Ligne dorée en bas de carte
11. **Mention légale** : "Carte personnelle - Non cessible" en bas

### Palette de couleurs moderne

```php
Bleu Principal:   RGB(41, 128, 185)  - Bandeau et bordures
Bleu Clair:       RGB(245, 248, 252) - Arrière-plan
Doré/Orange:      RGB(243, 156, 18)  - Prestige et accents
Rouge Accent:     RGB(231, 76, 60)   - Validité
Texte Principal:  RGB(52, 73, 94)    - Texte noir/gris foncé
Texte Secondaire: RGB(100, 100, 100) - Labels
```

## 🚀 Utilisation

### URL de test

Remplacez l'ancienne URL par la nouvelle :

```
# Ancienne méthode (FPDF)
/impression_cartes/par_matricule/base/visualisation/S000001/S000010/fin_contrat/1/vide/vide

# Nouvelle méthode moderne (TCPDF)
/impression_cartes_moderne/par_matricule/base/visualisation/S000001/S000010/fin_contrat/1/vide/vide
```

### Paramètres identiques

La nouvelle méthode accepte exactement les mêmes paramètres que l'ancienne :

1. **critere_affichage** : `par_matricule`, `par_police`, `par_produit`, `par_famille`, `par_carte`
2. **choix_type_de_carte** : `base`, `comp`
3. **choix_type_affichage** : `impression_recto`, `impression_verso`, `visualisation`
4. **option_debut** : Valeur de début (matricule, police, etc.)
5. **option_fin** : Valeur de fin (ou `vide`)
6. **critere_validite** : `fin_contrat`, `forcer_date`
7. **afficher_taux** : `0` ou `1`
8. **option_validite_debut** : Date début ou `vide`
9. **option_validite_fin** : Date fin ou `vide`

### Exemple dans une vue Blade

```php
<a href="{{ url('impression_cartes_moderne/par_matricule/base/visualisation/S000123/S000123/fin_contrat/1/vide/vide') }}" 
   class="btn btn-primary" target="_blank">
    <i class="fas fa-id-card"></i> Carte Moderne
</a>
```

## 📦 QR Code

### Données encodées

Le QR code contient :
```
SOGEMAD-[MATRICULE]-[NUMERO_CARTE]
```

Exemple : `SOGEMAD-S000123-12345`

### Scanner le QR code

Vous pouvez utiliser n'importe quelle application de scan QR pour :
- Vérifier l'authenticité de la carte
- Récupérer rapidement le matricule
- Tracer les impressions

## 🔧 Personnalisation

### Modifier les couleurs

Dans `GestionCartesController.php`, méthode `impression_cartes_moderne()` :

```php
// Bandeau bleu
$pdf->SetFillColor(41, 128, 185); // Changer RGB ici

// Prestige doré
$pdf->SetTextColor(243, 156, 18); // Changer RGB ici

// Validité rouge
$pdf->SetTextColor(231, 76, 60); // Changer RGB ici
```

### Modifier les polices

```php
// Titre principal
$pdf->SetFont('helvetica', 'B', 11);

// Changer pour :
$pdf->SetFont('times', 'B', 11);      // Times New Roman
$pdf->SetFont('courier', 'B', 11);    // Courier
$pdf->SetFont('dejavusans', 'B', 11); // DejaVu Sans (Unicode)
```

### Ajouter des icônes

TCPDF supporte les symboles Unicode :

```php
$pdf->SetFont('dejavusans', '', 8);
$pdf->Cell(10, 4, '👤', 0, 0); // Icône personne
$pdf->Cell(10, 4, '📅', 0, 0); // Icône date
$pdf->Cell(10, 4, '⭐', 0, 0); // Icône étoile
```

## 🐛 Dépannage

### Erreur "Class TCPDF not found"

```bash
cd /path/to/project
composer require tecnickcom/tcpdf
php artisan config:clear
```

### QR Code ne s'affiche pas

Vérifiez que le dossier temp existe :

```bash
mkdir -p storage/app/temp
chmod 775 storage/app/temp
```

### Photo ne s'affiche pas

Vérifiez le chemin de la fonction `image_assure()` :

```php
$photo = image_assure($matricule);
if(!file_exists($photo)){
    $photo = public_path('images/default-avatar.png');
}
```

### Erreur mémoire

Dans `.env` :

```env
PHP_MEMORY_LIMIT=256M
```

Ou dans `php.ini` :

```ini
memory_limit = 256M
```

## 📊 Comparaison Performance

| Aspect | FPDF | TCPDF |
|--------|------|-------|
| Vitesse | ⚡⚡⚡ Rapide | ⚡⚡ Moyen |
| Qualité | ⭐⭐⭐ Bien | ⭐⭐⭐⭐⭐ Excellent |
| Fonctionnalités | ⭐⭐ Basique | ⭐⭐⭐⭐⭐ Avancé |
| Taille fichier | 📦 Petit | 📦📦 Moyen |

## 🎯 Prochaines Améliorations

### Court terme
- [ ] Images photos vraiment rondes (avec masque alpha)
- [ ] Dégradés sur le bandeau supérieur
- [ ] Icônes vectorielles devant chaque champ
- [ ] Code-barres en plus du QR code

### Moyen terme
- [ ] Arrière-plan avec vagues (comme l'image)
- [ ] Impression recto-verso automatique
- [ ] Export en batch (plusieurs cartes d'un coup)
- [ ] Template personnalisable par client

### Long terme
- [ ] API REST pour génération à distance
- [ ] Interface d'administration des designs
- [ ] Multi-langues (FR/EN)
- [ ] Signature électronique intégrée

## 📞 Support

Pour toute question ou amélioration :

1. Vérifiez ce guide
2. Consultez la documentation TCPDF : https://tcpdf.org/
3. Testez avec `/impression_cartes_moderne/.../visualisation/...`
4. Comparez avec l'ancienne version `/impression_cartes/...`

## 🔄 Migration

### Pour remplacer complètement l'ancienne méthode

Dans `routes/web.php`, remplacez :

```php
// Avant
Route::get('impression_cartes/{...}', [GestionCartesController::class, 'impression_cartes']);

// Après
Route::get('impression_cartes/{...}', [GestionCartesController::class, 'impression_cartes_moderne']);
```

⚠️ **Attention** : Testez bien en mode `visualisation` avant de passer en production !

## ✅ Checklist avant production

- [ ] Tester avec plusieurs matricules
- [ ] Vérifier toutes les polices/compagnies
- [ ] Valider l'impression physique (couleurs, taille)
- [ ] Tester le scan QR code
- [ ] Vérifier les performances (>100 cartes)
- [ ] Backup de l'ancienne méthode
- [ ] Formation des utilisateurs

---

**Version** : 1.0  
**Date** : 14 janvier 2026  
**Auteur** : GitHub Copilot + SOGEMAD Team
