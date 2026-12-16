# Guide d'Analyse des Motifs de Retrait - SOGEMAD IA

## Vue d'ensemble

SOGEMAD IA dispose maintenant de capacités avancées pour analyser **intelligemment et globalement** les motifs de retrait des adhérents. Cela permet de :

✅ **Comprendre pourquoi les adhérents partent**
✅ **Détecter les signaux faibles avant le retrait**
✅ **Proposer des axes d'amélioration concrets**

---

## 📊 1. Analyse Globale des Motifs de Retrait

### Description
Analyse complète et catégorisée de tous les motifs de retrait enregistrés sur une période donnée.

### Interrogation via Chat IA

```
"Analyse les motifs de retrait des adhérents"
"Quels sont les motifs de retrait?"
"Pourquoi les adhérents se retirent-ils?"
"Motifs globaux de retrait"
```

### Utilisation Programmatique

```php
$service = app(SogemadAiService::class);
$result = $service->queryMotifsRetraitAnalyse('2025-01-01', '2025-12-31');
```

### Résultats Retournés

Le rapport inclut :

#### A. Catégorisation des motifs (rapport SOGEMAD IA)

| Catégorie | % Expected | Description |
|-----------|-----------|-------------|
| **Financiers** | 33% | Coûts, cotisations, contraintes budgétaires |
| **Prise en charge** | 24% | Couverture insuffisante, conditions restrictives |
| **Manque de valeur** | 16% | Services peu utiles ou peu pertinents |
| **Fraude** | 14% | Fraude confirmée ou suspectée |
| **Changements personnels** | 13% | Emploi, déménagement, retraite, etc. |

#### B. Analyse détaillée par catégorie

Pour chaque catégorie :
- **Count** : Nombre de cas détectés
- **Percentage** : Pourcentage réel observé
- **Expected** : Pourcentage attendu
- **Variance** : Écart à la normale (détection d'anomalies)
- **Exemples de motifs** : Top 3 motifs authentiques pour cette catégorie

#### C. Recommandations intelligentes

Basées sur les écarts détectés, le système propose :

```json
{
  "category": "FINANCIER",
  "priority": "HAUTE",
  "action": "Revoir les tarifs de cotisation - variance de +8% au-dessus de la normale",
  "impact": "Réduire les retraits pour raisons financières"
}
```

### Exemple de Réponse IA

```
Analyse globale des motifs de retrait des adhérents du 2025-01-01 au 2025-12-31.
Motifs identifiés: financiers: 35% | prise_en_charge: 22% | manque_valeur: 15% |
fraude: 12% | changements_personnels: 16%

🔴 ALERTE: Les motifs financiers sont 2% au-dessus de la normale
📊 ANALYSE:
  - 35% des retraits liés à des raisons financières (cotisations, prix)
  - 22% liés à des conditions de prise en charge
  - 16% changements personnels
  - 15% perception faible de la valeur
  - 12% fraude suspectée

💡 RECOMMANDATIONS:
  1. [HAUTE] Revoir les tarifs de cotisation (variance +2%)
  2. [HAUTE] Élargir les conditions de prise en charge
  3. [CRITIQUE] Audit des cas de fraude détectés
  4. [MOYENNE] Améliorer la communication sur les services
```

---

## 🔔 2. Détection des Signaux Faibles avant Retrait

### Description
Détecte les patterns comportementaux qui précèdent généralement un retrait (90 jours avant).

### Interrogation via Chat IA

```
"Détecte les signaux faibles avant retrait"
"Quels sont les signaux d'alerte avant que quelqu'un se retire?"
"Analyse prédictive des retraits"
"Signaux d'inactivité"
```

### Utilisation Programmatique

```php
$service = app(SogemadAiService::class);
$result = $service->querySignauxFaiblesRetrait('2024-10-01', '2025-01-10');
```

### Signaux Détectés

| Signal | Description | Métrique | Impact |
|--------|-------------|----------|--------|
| 🔻 **Baisse d'utilisation** | Moins de 3 consultations en 90j | Sharp drop | CRITIQUE |
| 📉 **Fréquence réduite** | Utilisation discontinue | Reduced frequency | HAUTE |
| ⏱️ **Inactivité prolongée** | Dernier service > 30j avant retrait | Days gap | HAUTE |
| 🏥 **Faible diversité** | Un seul prestataire | Single provider | MOYENNE |
| 💰 **Faible consommation** | Montant total < 50k | Low consumption | MOYENNE |

### Résultats Retournés

```json
{
  "key_findings": "des patterns de baisse d'utilisation (usage en déclin: 42%), une inactivité croissante (dernière consultation > 30j avant retrait: 58%) et peu de diversité dans les prestataires",
  "signals": {
    "sharp_drop_in_usage": 47,
    "reduced_frequency": 35,
    "last_consultation_far": 65,
    "single_provider": 28,
    "low_consumption": 52
  },
  "percentage_distribution": {
    "sharp_drop_in_usage": 42.3,
    "reduced_frequency": 31.5,
    "last_consultation_far": 58.6,
    "single_provider": 25.2,
    "low_consumption": 46.8
  },
  "examples": {
    "sharp_drop_in_usage": [
      {
        "matricule": "S1234567890123",
        "consultations": 1,
        "jours_avant_retrait": 15
      }
    ]
  },
  "action_items": [
    "Implémenter un système d'alerte pour les adhérents ayant < 3 consultations en 90 jours",
    "Renforcer la communication avec les adhérents inactifs depuis 30+ jours",
    "Analyser pourquoi certains adhérents utilisent un seul prestataire",
    "Proposer des incentives pour augmenter la diversité et la fréquence d'utilisation"
  ]
}
```

### Cas d'Usage Concrets

#### Cas 1: Adhérent à risque haut
```
Signaux présents: baisse d'utilisation + inactivité > 30j + 1 seul prestataire
→ ALERTE: Cet adhérent risque de se retirer dans les 30 jours
→ ACTION: Contact client + offre de réengagement
```

#### Cas 2: Pattern cyclique
```
Signaux: consommation basse mais régulière, 2-3 prestataires
→ PROFIL: Utilisateur stable malgré faible consommation
→ ACTION: Vérifier satisfaction, possible acquisition insuffisante
```

#### Cas 3: Changement brutal
```
Signaux: utilisation normale → inactivité subite (>30j)
→ ALERTE: Changement de situation probable (emploi, demenagement, etc)
→ ACTION: Investigation changements personnels

---

## 🎯 Axes d'Amélioration Proposés

### Pour chaque catégorie d'adhérents

#### 1. **Adhérents à risque financier** (33%)
```
Actions recommandées:
□ Revoir la structure tarifaire
□ Créer des plans de cotisation flexibles
□ Proposer des réductions pour adhésion long terme
□ Améliorer la transparence des coûts
```

#### 2. **Adhérents insatisfaits de la couverture** (24%)
```
Actions recommandées:
□ Auditer les conditions actuelles vs besoins réels
□ Élargir les franchises/limites de prise en charge
□ Clarifier les conditions d'admissibilité
□ Ajouter des options de couverture
```

#### 3. **Adhérents percevant peu de valeur** (16%)
```
Actions recommandées:
□ Communication ciblée sur les bénéfices
□ Testimonials d'autres adhérents
□ Démonstration de ROI personnalisé
□ Programme de fidélité
```

#### 4. **Cas de fraude suspectée** (14%)
```
Actions recommandées:
□ Investigation immédiate
□ Renforcement des contrôles
□ Communication avec les parties
□ Suspension préventive si nécessaire
```

#### 5. **Changements personnels** (13%)
```
Actions recommandées:
□ Système de notification des changements
□ Options de suspension temporaire
□ Accompagnement lors de transitions (chômage, retraite)
□ Possibilité de réadhésion facilitée
```

---

## 💻 Intégration Technique

### Dans le contrôleur
```php
namespace App\Http\Controllers;

use App\Services\SogemadAiService;

class RetraitAnalysisController extends Controller
{
    public function analyzeRetraits(SogemadAiService $service)
    {
        $result = $service->handle('Analyse les motifs de retrait des adhérents');
        return view('rapports.retraits', ['data' => $result]);
    }

    public function weakSignals(SogemadAiService $service)
    {
        $result = $service->handle('Détecte les signaux faibles avant retrait');
        return view('rapports.signaux-faibles', ['data' => $result]);
    }
}
```

### Dans une route API
```php
Route::get('/api/retraits/analyse', function (SogemadAiService $service) {
    return $service->queryMotifsRetraitAnalyse('2025-01-01', '2025-12-31');
});

Route::get('/api/retraits/signaux', function (SogemadAiService $service) {
    return $service->querySignauxFaiblesRetrait();
});
```

### Dans un job/commande artisan
```php
namespace App\Console\Commands;

use App\Services\SogemadAiService;

class AnalyzeRetraits extends Command
{
    public function handle(SogemadAiService $service)
    {
        $analysis = $service->queryMotifsRetraitAnalyse(date('Y-m-01'), date('Y-m-d'));

        // Envoyer rapport par email
        Mail::to(config('sogemad.manager_email'))
            ->send(new RetraitAnalysisReport($analysis));
    }
}
```

---

## 📈 Format des Données

### Table `adherent` - Colonnes utilisées

```sql
SELECT
    matricule,           -- Identifiant unique
    nomassure,          -- Nom de l'adhérent
    datret,             -- Date de retrait
    motif_retrait,      -- Texte libre du motif
    retired             -- Flag (0=actif, 1=retiré)
FROM adherent
WHERE datret IS NOT NULL AND datret != '0000-00-00'
```

### Table `bon` - Colonnes utilisées pour signaux faibles

```sql
SELECT
    matricule,           -- Lien adhérent
    datebon,            -- Date de consultation
    codpresta,          -- Prestataire visité
    partsog             -- Montant/description
FROM bon
```

---

## 🔒 Considérations Importantes

### Confidentialité
- Les données personnelles sont traitées conformément au RGPD
- Utiliser des matricules anonymisés dans les rapports publics
- Limiter l'accès aux rapports détaillés

### Fiabilité
- Les motifs doivent être renseignés correctement à la création du retrait
- Les signaux faibles basent sur l'historique de consommation
- Validation manuelle recommandée avant actions importantes

### Actions Recommandées
- Ne pas automatiser les retraits sans vérification
- Toujours contacter l'adhérent avant de conclure
- Documenter les actions prises suite aux analyses

---

## 📞 Support & Questions

Pour des questions sur ces analyses :
- Consulter la documentation SOGEMAD IA complète
- Contacter l'équipe d'analyse
- Créer des alertes personnalisées sur les rapports critiques

**Dernière mise à jour:** 10 janvier 2026
**Version:** 1.0
