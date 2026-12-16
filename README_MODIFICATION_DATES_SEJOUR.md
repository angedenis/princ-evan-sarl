# Documentation - Modification des dates de séjour

## 📋 Vue d'ensemble

Cette fonctionnalité permet aux utilisateurs autorisés (profils 1, 3, et 7) de modifier les dates de début et de fin de séjour (`debsej` et `finsej`) pour les prises en charge d'hospitalisation.

## ✨ Fonctionnalités

### 1. **Bouton de modification**
- Icône : 📅 (calendrier)
- Couleur : Bleu primaire
- Position : Avec les autres boutons d'action dans le tableau
- Visible uniquement pour les hospitalisations (numbon contenant "HOS" ou "SH")
- Accessible aux profils : 1 (Admin), 3 (Gestionnaire), 7 (Responsable)

### 2. **Modal de modification**
- Design moderne avec gradient bleu (#58b8e5 → #2f1c9c)
- Deux champs de date avec sélecteur de date HTML5
- Validation en temps réel
- Message d'information sur les contraintes

### 3. **Validations**

#### Validation côté client (JavaScript)
- ✅ Tous les champs doivent être remplis
- ✅ La date de fin doit être ≥ à la date de début
- ✅ Format de date : YYYY-MM-DD

#### Validation côté serveur (PHP)
- ✅ Vérification des paramètres requis
- ✅ Validation du format des dates avec Carbon
- ✅ Vérification de la cohérence des dates
- ✅ Vérification du type de dossier (hospitalisation uniquement)
- ✅ Gestion des erreurs avec messages explicites

## 🔧 Composants techniques

### Fichiers modifiés

1. **resultat_recherche_accordee.blade.php**
   - Ajout du bouton de modification avec condition d'affichage
   - Fonctions JavaScript :
     - `ouvrirModalModifierDates(numbon, debsej, finsej)` : Ouvre le modal et prérempli les dates
     - `enregistrer_modification_sejour()` : Valide et envoie les données au serveur
   - Modal HTML avec formulaire stylisé

2. **dashboard.php** (Contrôleur)
   - Méthode : `modifier_sejour_dates(Request $req)`
   - Validation complète des données
   - Mise à jour de la table `bon`
   - Traçabilité : enregistrement de la date et de l'utilisateur modifiant

3. **web.php** (Routes)
   - Route : `POST /modifier_sejour_dates`
   - Nom de la route : `modifier_sejour_dates`
   - Associée au contrôleur `dashboard@modifier_sejour_dates`

## 🎯 Utilisation

### Pour l'utilisateur

1. Dans le tableau de recherche des prises en charge accordées, repérer un dossier d'hospitalisation
2. Cliquer sur le bouton bleu avec l'icône calendrier 📅
3. Le modal s'ouvre avec les dates actuelles préremplies
4. Modifier les dates selon les besoins :
   - **Date de début de séjour** : Date d'entrée à l'hôpital
   - **Date de fin de séjour** : Date de sortie de l'hôpital
5. Cliquer sur "Enregistrer" (💾)
6. Un message de succès s'affiche et la page se recharge automatiquement

### Exemple de scénario

**Situation** : Un patient a été admis le 2024-01-10 et devait sortir le 2024-01-15, mais son séjour est prolongé jusqu'au 2024-01-20.

**Action** :
1. Ouvrir le modal de modification
2. Changer `finsej` de `2024-01-15` à `2024-01-20`
3. Enregistrer
4. ✅ Les dates sont mises à jour dans la base de données

## 🔒 Sécurité

### Contrôle d'accès
- **Profils autorisés** : 1, 3, 7
- **Types de dossiers** : HOS (Hospitalisation) et SH (Séjour Hospitalier) uniquement
- **Protection CSRF** : Token inclus dans toutes les requêtes AJAX

### Traçabilité
Chaque modification enregistre :
- `datemodif` : Date et heure de la modification (format: dateheure(3))
- `usermodif` : Nom de l'utilisateur ayant effectué la modification

## 📊 Données modifiées

### Table : `bon`

| Colonne | Type | Description |
|---------|------|-------------|
| `debsej` | DATE | Date de début du séjour (modifiable) |
| `finsej` | DATE | Date de fin du séjour (modifiable) |
| `datemodif` | DATETIME | Date de dernière modification |
| `usermodif` | VARCHAR | Utilisateur ayant modifié |

## 🎨 Design

### Couleurs utilisées
- **Header du modal** : Gradient bleu-violet (#58b8e5 → #2f1c9c)
- **Bouton primaire** : Bleu (#58b8e5)
- **Bouton secondaire** : Gris
- **Alerte info** : Bleu clair avec icône ℹ️

### Icônes (Tabler Icons)
- 📅 `ti-calendar` : Bouton de modification
- 💾 `ti-save` : Bouton d'enregistrement
- ℹ️ `ti-info-circle` : Information dans le modal

## 🐛 Gestion des erreurs

### Messages d'erreur possibles

1. **Champs manquants**
   - Message : "Veuillez remplir tous les champs."
   - Type : Warning (⚠️)

2. **Dates invalides**
   - Message : "La date de fin doit être ultérieure ou égale à la date de début."
   - Type : Erreur (❌)

3. **Format de date incorrect**
   - Message : "Format de date invalide. Utilisez YYYY-MM-DD."
   - Type : Erreur (❌)

4. **Type de dossier non supporté**
   - Message : "Ce type de dossier ne supporte pas la modification de dates de séjour."
   - Type : Erreur (❌)

5. **Erreur serveur**
   - Message : "Erreur lors de la modification: [détails de l'erreur]"
   - Type : Erreur (❌)
   - Log : Enregistré dans Laravel Log

### Messages de succès

✅ **Modification réussie**
- Message : "Les dates de séjour ont été modifiées avec succès."
- Type : Success
- Action : Rechargement automatique de la page

## 🔧 Maintenance

### Dépendances
- **Bootstrap 5** : Pour le système de modal
- **SweetAlert2** : Pour les messages de confirmation/erreur
- **jQuery** : Pour les requêtes AJAX
- **Tabler Icons** : Pour les icônes
- **Carbon** : Pour la manipulation des dates (PHP)

### Logs
Toutes les erreurs serveur sont enregistrées avec :
```php
\Log::error('Erreur modification dates séjour: ' . $e->getMessage());
```

## 📝 Améliorations futures possibles

1. ✨ Ajouter un historique des modifications de dates
2. 📧 Notification par email après modification
3. 📄 Export PDF de la preuve de modification
4. 🔔 Alertes si le séjour dépasse une durée maximale
5. 📊 Statistiques sur les modifications de séjour

## 💡 Notes techniques

### Format de date
- **Frontend** : Input HTML5 `type="date"` (YYYY-MM-DD)
- **Backend** : Carbon avec validation du format
- **Base de données** : DATE (YYYY-MM-DD)

### Rechargement de la page
Après une modification réussie, la page est rechargée avec :
```javascript
location.reload();
```

Cela permet de s'assurer que toutes les données affichées sont à jour.

---

**Dernière mise à jour** : 2024
**Développeur** : Système SOGEMAD
**Version** : 1.0
