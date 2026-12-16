# ⚡ Quick Start - Cartes PDF Améliorées

## 🚀 5 minutes pour démarrer

### 1️⃣ Vérifier l'installation (1 min)

```bash
# Vérifier que les images existent
ls public/imagesogemad/LOGOCARTE.gif
ls public/imagesogemad/TAMPSIGN.gif

# Vérifier les droits
ls -la public/imagesogemad/
```

### 2️⃣ Tester une carte (2 min)

**URL de test** :
```
http://localhost:8000/impression_cartes/par_matricule/base/impression_recto/S0001/S0005/fin_contrat/1/vide/vide
```

**Résultat attendu** :
- PDF téléchargé
- Bordure bleu foncé visible
- Logo bien positionné
- Informations bien alignées

### 3️⃣ Tester un badge (1 min)

**URL de test** :
```
http://localhost:8000/impression_badges/sogemad/S00250005164301
```

**Résultat attendu** :
- Badge SOGEMAD généré
- Titre "CARTE PROFESSIONNELLE" en rouge
- Watermark "S" discret

### 4️⃣ Imprimer une carte (1 min)

1. Générer la carte (étape 2 ou 3)
2. Imprimer en PDF ou papier
3. Vérifier la qualité

---

## 🎯 Principales URL de test

### Cartes Clients

```
# Cartes base (recto)
/impression_cartes/par_matricule/base/impression_recto/S0001/S0010/fin_contrat/1/vide/vide

# Cartes complémentaires
/impression_cartes/par_famille/comp/impression_recto/1/10/fin_contrat/1/vide/vide

# Visualisation (avec watermark)
/impression_cartes/par_matricule/base/visualisation/S0001/S0001/fin_contrat/1/vide/vide

# Avec dates personnalisées
/impression_cartes/par_matricule/base/impression_recto/S0001/S0005/forcer_date/1/2025-01-15/2025-12-31

# Sans taux
/impression_cartes/par_matricule/base/impression_recto/S0001/S0005/fin_contrat/0/vide/vide
```

### Badges

```
# Badge SOGEMAD
/impression_badges/sogemad/S00250005164301

# Badge Commerciaux
/impression_badges/commerciaux/COM001

# Badge Médecin
/impression_badges/medecin/Dr. Jean Dupont

# Badge Stagiaire
/impression_badges/stagiaire/123
```

---

## 🛠️ Si ça ne marche pas

### ❌ "PDF vide" ou "PDF blanc"
```
→ Vérifier que les images existent :
  ls public/imagesogemad/
  
→ Vérifier config('app.url') dans .env
  APP_URL=http://localhost:8000
```

### ❌ "Logo manquant"
```
→ Vérifier chemin :
  public/imagesogemad/LOGOCARTE.gif
  
→ Vérifier droits :
  chmod 755 public/
```

### ❌ "Erreur 404"
```
→ Vérifier la route existe
→ Vérifier que le contrôleur est activé
→ Vérifier Laravel cache : php artisan cache:clear
```

### ❌ "Texte coupé ou mal aligné"
```
→ C'est normal pour les données longues
→ Le texte est limité automatiquement
→ Vérifier la qualité d'impression
```

---

## 📋 Checklist rapide

- [ ] Images présentes (LOGOCARTE.gif, TAMPSIGN.gif)
- [ ] Droits fichiers OK (755)
- [ ] APP_URL configurée
- [ ] Laravel cache vide
- [ ] Base de données remplie
- [ ] Route accessible
- [ ] PDF généré sans erreur

---

## 🎨 Aperçu du design

```
Carte améliorée :
┌─────────────────────────────────────┐
│ LOGO  [CONTACT] [TAUX] [PHOTO]      │
├─────────────────────────────────────┤
│ SOCIETE : Nom                       │
│ PRESTIGE 80%    Adhésion : DATE     │
│ MATRICULE : CODE                    │
│ ADHERENT : NOM                      │
│ BENEFICIAIRE : NOM (RED)            │
│ DATE NAISSANCE : DATE               │
│ VALIDITE : du ... au ...            │
│                    [SIGNATURE]      │
└─────────────────────────────────────┘

✨ Bordure bleu foncé
✨ En-tête professionnel
✨ Espacement harmonieux
```

---

## 📚 Documentation complète

Pour plus de détails, consulter :

1. **Améliorations** → `AMELIORATIONS_DESIGN_CARTES_PDF.md`
2. **Visuels** → `GUIDE_VISUEL_CARTES_PDF.md`
3. **Tests** → `GUIDE_TEST_IMPLEMENTATION_PDF.md`
4. **Code** → `RESUME_MODIFICATIONS.md`
5. **Navigation** → `INDEX_DESIGN_PDF.md`

---

## ✅ Prêt ?

1. Tester les URLs ci-dessus
2. Consulter la documentation si besoin
3. Imprimer pour vérifier la qualité
4. Reporter tout problème à l'équipe dev

**Bonne génération de cartes !** 🎉

---

**Quick Start** v1.0 | 14 janvier 2026
