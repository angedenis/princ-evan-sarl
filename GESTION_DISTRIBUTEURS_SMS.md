# Gestion des Distributeurs SMS

## Vue d'ensemble
La fonctionnalité de gestion des distributeurs SMS permet de basculer facilement entre différents fournisseurs de services SMS configurés dans le système.

## Accès
Cliquez sur la carte "Distributeur SMS" dans le tableau de bord des paramètres divers pour ouvrir le modal de gestion.

## Fonctionnalités

### 1. Voir les distributeurs disponibles
Le modal affiche la liste de tous les distributeurs SMS disponibles avec :
- **Nom du distributeur** (libelle)
- **Statut** : Actif ou Inactif
- **Détails techniques** :
  - Login
  - ID Sender
  - URL de base de l'API

### 2. Basculer vers un autre distributeur
- Cliquez sur le bouton "Sélectionner" du distributeur souhaité
- Confirmez votre choix dans la boîte de dialogue
- Le système bascule tous les services SMS vers ce nouveau distributeur

## Distributeurs disponibles

1. **INFOBIP ( SOGEMAD-CA )** - Méthode 1
2. **MUNDIAL SMS** - Méthode 3
3. **DIAHORE ( SOGEMAD )** - Méthode 2
4. **INFORMATION** - Méthode 3
5. **SVAM** - Méthode 4
6. **MTARGET** - Méthode 5

## Backend - Architecture

### Routes API
```
GET  /distributeur-sms/list     - Récupérer la liste des distributeurs
POST /distributeur-sms/switch   - Basculer vers un distributeur
GET  /distributeur-sms/active   - Récupérer le distributeur actif
```

### Contrôleur
- **Fichier** : `app/Http/Controllers/DistributeurSmsController.php`
- **Méthodes** :
  - `list()` - Retourne tous les distributeurs avec leur statut
  - `switch(id)` - Bascule vers le distributeur spécifié
  - `getActive()` - Récupère le distributeur actif actuel

### Base de données
- **Table distributeurs** : `compte_sms`
  - `id` : Identifiant unique
  - `libelle` : Nom du distributeur
  - `idsender` : ID du sender pour l'API
  - `login` : Identifiant de connexion
  - `password` : Mot de passe
  - `base_url` : URL de base de l'API
  - `methode` : Méthode d'envoi

- **Table service** : `service_envoi_sms`
  - `id` : Identifiant du service
  - `nom_service` : Nom du service
  - `idcompte` : Référence au distributeur actif (compte_sms.id)

## Utilisation en JavaScript

### Ouverture du modal
```javascript
ouvrirModalDistributeurSMS();
```

### Chargement des distributeurs
```javascript
chargerDistributeursSMS();
```

### Basculement vers un distributeur
```javascript
basculerDistributeurSMS(id);
```

## Notes importantes

- Tous les services SMS du système utilisent le même distributeur
- Le changement de distributeur affecte tous les services
- Un audit est enregistré dans les logs du serveur
- L'interface confirme le changement avec une notification

## Historique de modification

- **12 janvier 2026** : Implémentation initiale
