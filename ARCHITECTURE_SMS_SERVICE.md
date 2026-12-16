# Architecture du Système SMS par Service

## 🏗️ Vue d'ensemble

```
┌─────────────────────────────────────────────────────────────────────┐
│                         APPLICATION SOGEMAD                          │
└─────────────────────────────────────────────────────────────────────┘
                                    │
                ┌───────────────────┼───────────────────┐
                ▼                   ▼                   ▼
    ┌──────────────────┐  ┌──────────────────┐  ┌──────────────────┐
    │   Prise en       │  │   Validation     │  │    Notification  │
    │   Charge         │  │                  │  │                  │
    └──────────────────┘  └──────────────────┘  └──────────────────┘
                │                   │                   │
                └───────────────────┼───────────────────┘
                                    ▼
                        ┌──────────────────────┐
                        │  envoyer_sms_par_    │
                        │      service()       │
                        │   (Helper Function)  │
                        └──────────────────────┘
                                    │
                                    ▼
                        ┌──────────────────────┐
                        │     SmsService       │
                        │   (Service Class)    │
                        └──────────────────────┘
                                    │
                ┌───────────────────┼───────────────────┐
                ▼                   ▼                   ▼
    ┌──────────────────┐  ┌──────────────────┐  ┌──────────────────┐
    │ ServiceEnvoiSm   │  │    CompteSm      │  │   Cache Layer    │
    │    (Model)       │  │    (Model)       │  │   (Laravel)      │
    └──────────────────┘  └──────────────────┘  └──────────────────┘
                │                   │
                ▼                   ▼
    ┌──────────────────────────────────────────────────────────────┐
    │                  BASE DE DONNÉES                              │
    │  ┌──────────────────────┐     ┌──────────────────────┐      │
    │  │ service_envoi_sms    │     │    compte_sms        │      │
    │  │ • id                 │     │ • id                 │      │
    │  │ • nom_service        │────▶│ • libelle            │      │
    │  │ • idcompte (FK)      │     │ • idsender           │      │
    │  └──────────────────────┘     │ • login              │      │
    │                                │ • password           │      │
    │                                │ • base_url           │      │
    │                                │ • methode            │      │
    │                                └──────────────────────┘      │
    └──────────────────────────────────────────────────────────────┘
                                    │
                ┌───────────────────┼───────────────────┐
                ▼                   ▼                   ▼
    ┌──────────────────┐  ┌──────────────────┐  ┌──────────────────┐
    │   INFOBIP API    │  │ MONDIAL_SMS API  │  │  Autre API SMS   │
    └──────────────────┘  └──────────────────┘  └──────────────────┘
```

## 🔄 Flux d'envoi de SMS

```
1. Application appelle:
   envoyer_sms_par_service('prise_en_charge', '0707696592', 'Message')
                                    │
                                    ▼
2. Helper résout le SmsService
   app(SmsService::class)->envoyerParService(...)
                                    │
                                    ▼
3. SmsService vérifie le cache
   Cache::get("sms_service_prise_en_charge")
                                    │
                        ┌───────────┴───────────┐
                        ▼                       ▼
                   Cache HIT              Cache MISS
                        │                       │
                        │                       ▼
                        │          Requête DB: service_envoi_sms
                        │          WHERE nom_service = 'prise_en_charge'
                        │                       │
                        └───────────┬───────────┘
                                    ▼
4. Récupération de l'idcompte (ex: 2)
                                    │
                                    ▼
5. Chargement du compte SMS depuis cache ou DB
   compte_sms WHERE id = 2
                                    │
                                    ▼
6. Extraction des paramètres API
   • username = compte->login
   • password = compte->password
   • sender = compte->idsender
   • base_url = compte->base_url
   • methode = compte->methode
                                    │
                                    ▼
7. Appel de executer_envoi(params)
                                    │
                        ┌───────────┴───────────┐
                        │                       │
                  methode = 1             methode = 3
                 (INFOBIP)              (MONDIAL_SMS)
                        │                       │
                        ▼                       ▼
            methode_info_bip()      methode_mondial_sms()
                        │                       │
                        └───────────┬───────────┘
                                    ▼
8. Envoi HTTP vers l'API SMS
                                    │
                                    ▼
9. Retour succès/échec + Log
```

## 🗂️ Structure des fichiers

```
sogemad/
│
├── app/
│   ├── Models/
│   │   ├── ServiceEnvoiSm.php      # Modèle Eloquent pour services SMS
│   │   └── CompteSm.php            # Modèle Eloquent pour comptes SMS
│   │
│   ├── Services/
│   │   └── SmsService.php          # Service principal de gestion SMS
│   │
│   ├── Http/Controllers/
│   │   ├── ServiceSmsController.php    # API REST pour services SMS
│   │   └── ExempleSmsController.php    # Exemples d'utilisation
│   │
│   └── Utils/
│       └── Helpers.php              # Helper envoyer_sms_par_service()
│
├── database/migrations/
│   └── 2026_01_20_000000_create_service_envoi_sms_table.php
│
├── resources/views/
│   └── admin/
│       └── services_sms.blade.php   # Interface de gestion
│
├── routes/
│   └── web.php                      # Routes API
│
├── tests/Feature/
│   └── SmsServiceTest.php           # Tests unitaires et d'intégration
│
├── SYSTEME_SMS_PAR_SERVICE.md       # Documentation complète
├── QUICKSTART_SMS_SERVICE.md        # Guide rapide
├── setup_sms_service.sh             # Script de configuration (Linux/Mac)
└── setup_sms_service.ps1            # Script de configuration (Windows)
```

## 🔐 Modèle de données

### Relation Eloquent

```
ServiceEnvoiSm ──────▶ CompteSm
   (belongsTo)           (hasMany)

Un service appartient à un compte
Un compte peut avoir plusieurs services
```

### Diagramme Entité-Relation

```
┌─────────────────────────┐          ┌─────────────────────────┐
│   service_envoi_sms     │          │      compte_sms         │
├─────────────────────────┤          ├─────────────────────────┤
│ • id (PK)               │          │ • id (PK)               │
│ • nom_service           │          │ • libelle               │
│ • idcompte (FK) ────────┼─────────▶│ • idsender              │
└─────────────────────────┘          │ • login                 │
                                     │ • password              │
                                     │ • base_url              │
                                     │ • methode               │
                                     └─────────────────────────┘
```

## 🚀 Cycle de vie d'une requête API

### GET /service-sms/list

```
1. Route: web.php
   └─▶ ServiceSmsController@index
            │
            ▼
2. Contrôleur appelle:
   $smsService->listerServicesEtDistributeurs()
            │
            ▼
3. Service exécute:
   ServiceEnvoiSm::with('compte')->get()
            │
            ▼
4. Eloquent charge:
   • Tous les services
   • Leurs comptes associés (eager loading)
            │
            ▼
5. Mapping des données:
   • service_id
   • service_nom
   • compte_id
   • compte_libelle
            │
            ▼
6. Retour JSON:
   {
     "success": true,
     "data": [...]
   }
```

### POST /service-sms/changer-distributeur

```
1. Route: web.php
   └─▶ ServiceSmsController@changerDistributeur
            │
            ▼
2. Validation des données:
   • service_nom (required)
   • id_compte (required, exists)
            │
            ▼
3. Appel du service:
   $smsService->changerDistributeurService(...)
            │
            ▼
4. Mise à jour en DB:
   UPDATE service_envoi_sms
   SET idcompte = X
   WHERE nom_service = 'Y'
            │
            ▼
5. Invalidation du cache:
   Cache::forget("sms_service_Y")
   Cache::forget("sms_compte_X")
            │
            ▼
6. Log de l'opération:
   "Distributeur changé pour service..."
            │
            ▼
7. Retour JSON:
   {
     "success": true,
     "message": "..."
   }
```

## 💾 Gestion du cache

```
┌────────────────────────────────────────────────────────┐
│                    CACHE STRATEGY                       │
└────────────────────────────────────────────────────────┘

Clé: "sms_service_{nom_service}"
Valeur: ServiceEnvoiSm Object
TTL: 3600 secondes (1 heure)

Clé: "sms_compte_{id_compte}"
Valeur: CompteSm Object
TTL: 3600 secondes (1 heure)

┌──────────────┐
│  1er appel   │ → Cache MISS → DB Query → Cache PUT
└──────────────┘
       │
┌──────────────┐
│  2e appel    │ → Cache HIT → Return from Cache
└──────────────┘
       │
┌──────────────┐
│ Changement   │ → Cache::forget() → Prochain: MISS
└──────────────┘
```

## 🔄 Scénario de basculement

```
SCENARIO: Changer le distributeur d'un service

Étape 1: État initial
┌────────────────────────────────────┐
│ Service: prise_en_charge           │
│ Compte: INFOBIP (id=1)             │
└────────────────────────────────────┘

Étape 2: Basculement
POST /service-sms/changer-distributeur
{
  "service_nom": "prise_en_charge",
  "id_compte": 2
}

Étape 3: Mise à jour
UPDATE service_envoi_sms
SET idcompte = 2
WHERE nom_service = 'prise_en_charge';

Étape 4: Cache invalidé
Cache::forget("sms_service_prise_en_charge")
Cache::forget("sms_compte_1")
Cache::forget("sms_compte_2")

Étape 5: État final
┌────────────────────────────────────┐
│ Service: prise_en_charge           │
│ Compte: MONDIAL_SMS (id=2)         │
└────────────────────────────────────┘

Prochain envoi SMS: Utilisera MONDIAL_SMS
```

## 📊 Matrice des responsabilités

| Composant | Responsabilité | Type |
|-----------|----------------|------|
| `envoyer_sms_par_service()` | Point d'entrée simple | Helper Function |
| `SmsService` | Logique métier | Service Class |
| `ServiceEnvoiSm` | Représentation service | Eloquent Model |
| `CompteSm` | Représentation compte | Eloquent Model |
| `ServiceSmsController` | API REST | Controller |
| `executer_envoi()` | Appel API SMS | Helper Function |
| Cache Laravel | Performance | System |
| Logs Laravel | Traçabilité | System |

---

**Version**: 1.0.0  
**Date**: 20 janvier 2026
