# 🧪 Guide de Test et Implémentation - Cartes PDF Améliorées

## 📋 Table des matières
1. [Préparation de l'environnement](#préparation)
2. [Tests à effectuer](#tests)
3. [Dépannage](#dépannage)
4. [Meilleures pratiques](#meilleures-pratiques)

---

## 🔧 Préparation de l'environnement {#préparation}

### Vérifications préalables

1. **Dépendances Laravel**
   ```bash
   # Vérifier que la dépendance FPDF est installée
   composer show | grep -i fpdf
   
   # Si absent, l'installer
   composer require codedge/fpdf
   ```

2. **Dossiers images**
   ```bash
   # Vérifier l'existence des logos
   ls public/imagesogemad/
   # Fichiers attendus:
   # - LOGOCARTE.gif
   # - LOGOFEDAS.png (optionnel)
   # - TAMPSIGN.gif
   ```

3. **Dossiers uploads (pour badges spéciaux)**
   ```bash
   ls public/uploads/imagesogemad/
   # Fichiers attendus:
   # - asmp.png
   # - signature_pyramide.png
   # - joboptique.png
   # - signature_job.png
   ```

4. **Droits d'accès**
   ```bash
   # Vérifier que le serveur peut écrire les fichiers PDF
   chmod 755 public/
   chmod 755 public/imagesogemad/
   ```

---

## 🧪 Tests à effectuer {#tests}

### Test 1 : Cartes Clients Base (Recto)

**Objectif** : Vérifier le rendu des cartes clients simples

```
URL : /impression_cartes/par_matricule/base/impression_recto/S0001/S0005/fin_contrat/1/vide/vide
```

**Points à vérifier** :
- ✅ Bordure bleu foncé visible
- ✅ Logo SOGEMAD bien positionné (26x10 mm)
- ✅ Ligne séparatrice graphique
- ✅ Informations (SOCIÉTÉ, PRESTIGE, MATRICULE, etc.) bien alignées
- ✅ Photo correctement positionnée à droite
- ✅ Signature/Cachet bien visible
- ✅ Espacement régulier entre les lignes
- ✅ Taux de pharmacie affichés correctement

**Valeurs attendues** :
```
SOCIETE : Nom de l'assurance
PRESTIGE 80%        Adhésion : 01/08/2025
MATRICULE : S00250005164301
ADHERENT : NOM ADHERENT
BENEFICIAIRE : NOM BENEFICIAIRE (en rouge)
DATE NAISSANCE : 28/01/2001
VALIDITE : du 01/01/2026 au Fin Contrat
```

---

### Test 2 : Cartes Clients Complémentaires

**Objectif** : Vérifier le rendu des cartes complémentaires

```
URL : /impression_cartes/par_famille/comp/impression_recto/1/5/fin_contrat/1/vide/vide
```

**Points à vérifier** :
- ✅ Bordure bleu foncé
- ✅ En-tête avec logo et contact
- ✅ Bande bleu foncé en bas
- ✅ Texte blanc sur fond bleu (contraste OK)
- ✅ Taux pharmacie complémentaire bien visible
- ✅ NO DE CARTE, NOM, PRÉNOMS bien formatés
- ✅ Photo bien centrée

**Valeurs attendues** :
```
NO DE CARTE : [Numéro]
NOM : [Nom du bénéficiaire]
PRENOMS : [Prénoms]
────────────────────────────────
PHARMACIE COMPLEMENTAIRE :     80%  (fond bleu)
```

---

### Test 3 : Badge SOGEMAD

**Objectif** : Vérifier le rendu des badges employés

```
URL : /impression_badges/sogemad/S00250005164301
```

**Points à vérifier** :
- ✅ Bordure présente
- ✅ En-tête avec logo
- ✅ Titre "CARTE PROFESSIONNELLE" en rouge
- ✅ Informations employé correctes :
  - NOM
  - PRENOMS
  - NATIONALITE : IVOIRIENNE
  - FONCTION
  - MATRICULE (en rouge)
  - DATE EMBAUCHE (en rouge)
- ✅ Photo bien positionnée à droite (26x30 mm)
- ✅ Signature et cachet
- ✅ Watermark "S" discret en arrière-plan

---

### Test 4 : Badge Commerciaux

**Objectif** : Vérifier le rendu des badges commerciaux

```
URL : /impression_badges/commerciaux/COM001
```

**Points à vérifier** :
- ✅ Titre en rouge (fonction)
- ✅ NOM du commercial
- ✅ REFERENCE (code commercial)
- ✅ DATE ENTREE
- ✅ Watermark "C"
- ✅ Structure similaire à badge SOGEMAD

---

### Test 5 : Badge Médecin

**Objectif** : Vérifier le rendu des badges médecins

```
URL : /impression_badges/medecin/Dr. Jean Dupont
```

**Points à vérifier** :
- ✅ Titre "CARTE PROFESSIONNELLE" en rouge
- ✅ Texte centré
- ✅ "MEDECIN SOGEMAD" en gros
- ✅ Nom du médecin affiché
- ✅ Watermark "M"
- ✅ Design simple et élégant

---

### Test 6 : Badge Stagiaire

**Objectif** : Vérifier le rendu des badges stagiaires

```
URL : /impression_badges/stagiaire/123
```

**Points à vérifier** :
- ✅ Titre "BADGE STAGIAIRE" en rouge
- ✅ "AGENT SOGEMAD" centré
- ✅ Numéro formaté : "00123" en gros rouge
- ✅ Watermark "S"
- ✅ Design simple

---

### Test 7 : Visualisation (Watermark)

**Objectif** : Vérifier l'affichage de la visualisation

```
URL : /impression_cartes/par_matricule/base/visualisation/S0001/S0001/fin_contrat/1/vide/vide
```

**Points à vérifier** :
- ✅ Watermark "VISUALISATION" bien visible
- ✅ Watermark en arrière-plan (gris clair)
- ✅ Texte lisible malgré le watermark
- ✅ Position au centre de la carte

---

### Test 8 : Options de dates personnalisées

**Objectif** : Vérifier les options de dates forcées

```
URL : /impression_cartes/par_matricule/base/impression_recto/S0001/S0005/forcer_date/1/2025-01-15/2025-12-31
```

**Points à vérifier** :
- ✅ Dates personnalisées affichées
- ✅ Format de date correct (JJ/MM/AAAA)
- ✅ Validité : du 15/01/2025 au 31/12/2025

---

### Test 9 : Options taux cachés

**Objectif** : Vérifier le masquage des taux

```
URL : /impression_cartes/par_famille/base/impression_recto/1/5/fin_contrat/0/vide/vide
```

**Points à vérifier** :
- ✅ Taux PHARMACIE non affichés
- ✅ Champs vides pour les pourcentages
- ✅ Ligne séparatrice correcte

---

## 🐛 Dépannage {#dépannage}

### Problème : Bordures non visibles

**Cause possible** : Rendu PDF ne supporte pas les bordures minces

**Solution** :
```php
// Vérifier dans drawCardBorder()
$pdf->SetDrawColor(0, 51, 102);
$pdf->SetLineWidth(0.5);  // Augmenter si nécessaire à 0.7 ou 1.0
```

---

### Problème : Logo mal positionné

**Cause possible** : Chemin d'accès au logo incorrect

**Solution** :
```php
// Vérifier le chemin
$logo_1 = config('app.url').'public/imagesogemad/LOGOCARTE.gif';

// Vérifier que le fichier existe
file_exists(public_path('imagesogemad/LOGOCARTE.gif'));

// Dimensionner correctement
$pdf->Image($logo_path, 1.5, 1.5, 26, 10);
// x: 1.5 mm, y: 1.5 mm, width: 26 mm, height: 10 mm
```

---

### Problème : Photo trop grande ou trop petite

**Cause possible** : Dimensions de photo incorrectes

**Solution** :
```php
// Pour cartes clients (23 x 22 mm)
$pdf->Image($photo, 62, 15, 23, 22);

// Pour badges (26 x 30 mm)
$pdf->Image($photo, 60, 18, 26, 30);
```

---

### Problème : Texte coupé ou débordant

**Cause possible** : Pas d'ajustement de la longueur du texte

**Solution** :
```php
// Utiliser substr() pour limiter la longueur
$nom_truncated = substr($nom, 0, 30);
$pdf->Cell(40, 3, $nom_truncated, 0, 1);

// Ou utiliser MultiCell pour le texte long
$pdf->MultiCell(40, 3, $prenoms, 0, 'L');
```

---

### Problème : Couleurs ne correspondent pas

**Cause possible** : Valeurs RGB incorrectes ou inversées

**Solution** :
```php
// Vérifier les couleurs
$pdf->SetTextColor(0, 51, 102);    // Bleu foncé
$pdf->SetTextColor(255, 0, 0);     // Rouge
$pdf->SetTextColor(0, 0, 0);       // Noir

// Ne pas utiliser SetTextColor(0,0,249) qui est un bleu pâle
```

---

### Problème : Watermark trop visible ou invisible

**Cause possible** : Valeurs de gris incorrectes

**Solution** :
```php
// Pour watermark discret, utiliser gris pâle
$pdf->SetTextColor(200, 200, 200);  // Correct
$pdf->SetFont('Arial', 'B', 80);
$pdf->Write(5, "S");
```

---

## ✅ Meilleures pratiques {#meilleures-pratiques}

### 1. **Validation des données**

Toujours vérifier les données avant génération :

```php
// Vérifier que les données existent
if (empty($donnees)) {
    // Afficher page "PAS DE DONNEES"
    // ou retourner erreur 404
}

// Vérifier la format des dates
if (!validateDate($date, 'Y-m-d')) {
    // Rejeter la date invalide
}

// Vérifier les matricules
if (substr($matricule, 0, 1) != 'S') {
    // Rejeter le matricule invalide
}
```

### 2. **Performance**

Optimiser la génération pour plusieurs cartes :

```php
// ✅ BON : Génération en boucle
foreach ($donnees as $donnee) {
    $pdf->AddPage();
    // Générer la carte
}
$pdf->Output();

// ❌ MAUVAIS : Créer un PDF par carte
foreach ($donnees as $donnee) {
    $pdf = new Fpdf(...);
    $pdf->Output('carte_' . $donnee->matricule . '.pdf');
}
```

### 3. **Gestion des erreurs**

Toujours gérer les exceptions :

```php
try {
    $photo = image_assure($matricule);
    if (!file_exists($photo)) {
        // Utiliser photo par défaut
        $photo = public_path('images/default_photo.jpg');
    }
} catch (Exception $e) {
    // Logger l'erreur
    Log::error('Erreur photo : ' . $e->getMessage());
    $photo = public_path('images/default_photo.jpg');
}
```

### 4. **Maintenance du code**

Utiliser les méthodes helper pour éviter la redondance :

```php
// ✅ BON : Utiliser helper
$this->drawCardBorder($pdf);
$this->addInfoLine($pdf, 2, 20, 'NOM', $nom);

// ❌ MAUVAIS : Répéter le code
$pdf->SetDrawColor(0, 51, 102);
$pdf->SetLineWidth(0.5);
$pdf->Rect(0.5, 0.5, 87, 56, 'D');
// ... répété 50 fois
```

### 5. **Tests automatisés**

Créer des tests pour les PDF :

```php
// tests/Feature/CartePdfTest.php
public function test_carte_recto_generation()
{
    $response = $this->get('/impression_cartes/par_matricule/base/impression_recto/S0001/S0001/fin_contrat/1/vide/vide');
    
    $this->assertEquals(200, $response->status());
    $this->assertEquals('application/pdf', $response->headers->get('content-type'));
}

public function test_badge_sogemad_generation()
{
    $response = $this->get('/impression_badges/sogemad/S0001');
    
    $this->assertEquals(200, $response->status());
    // Vérifier que le PDF n'est pas vide
    $this->assertGreaterThan(1000, strlen($response->getContent()));
}
```

### 6. **Logging**

Ajouter des logs pour le débogage :

```php
Log::info('Génération carte : ' . $matricule);
Log::debug('Photo trouvée : ' . $photo);
Log::error('Erreur lors de génération : ' . $error);
```

### 7. **Commentaires du code**

Documenter les sections importantes :

```php
// Section de génération de la bordure
// Utilise drawCardBorder() pour cohérence
$this->drawCardBorder($pdf);

// Positionnement des informations principales
// Respecte la hiérarchie : labels en noir, valeurs en rouge pour important
$startY = 15;
$lineHeight = 3.5;
```

---

## 📊 Checklist de déploiement

Avant de passer en production, vérifier :

- [ ] Tous les fichiers images existent
- [ ] Chemins vers les images sont corrects
- [ ] Base de données contient les données d'adhérents
- [ ] Fonction date_fr() existe et fonctionne
- [ ] Fonction image_assure() existe et fonctionne
- [ ] Fonction validateDate() existe et fonctionne
- [ ] Droits d'accès aux fichiers et dossiers
- [ ] Configuration de l'application (config('app.url'))
- [ ] Tests en local réussissent
- [ ] Pas de dépendances cassées (composer install)
- [ ] Cache cleared (php artisan cache:clear)
- [ ] Configuration recachée (php artisan config:cache)

---

## 🚀 Prochaines étapes

Une fois les tests réussis :

1. **Déplocaux** - Tester en environnement de production
2. **Monitoring** - Surveiller les erreurs de génération
3. **Feedback** - Collecter les retours utilisateurs
4. **Ajustements** - Affiner les espacements si nécessaire
5. **Badges pyramide/joboptique** - Appliquer les mêmes améliorations

---

**Version** : 1.0  
**Date** : 14 janvier 2026  
**Statut** : ✅ Guide complet
