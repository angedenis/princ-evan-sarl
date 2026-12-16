# Documentation Technique - Analyse des Motifs de Retrait

## Architecture et Intégration

### 1. Structure des Modifications

Fichier modifié: `app/Services/SogemadAiService.php`

**Nouveaux ajouts:**

1. **Détection d'intent** (lignes ~519-530):
   - Ajout de `motifs_retrait_analyse` dans les scores
   - Ajout de `signaux_faibles_retrait` dans les scores
   
2. **Switch case** (lignes ~148-152):
   ```php
   case 'motifs_retrait_analyse':
       $result = $this->handleMotifsRetraitAnalyse($text, $period, $resolved);
       break;
   case 'signaux_faibles_retrait':
       $result = $this->handleSignauxFaiblesRetrait($text, $period, $resolved);
       break;
   ```

3. **Handlers** (méthodes protégées, ~2220-2560):
   - `handleMotifsRetraitAnalyse()` - Analyse des motifs
   - `handleSignauxFaiblesRetrait()` - Détection des signaux faibles
   - `categorizeRetraitMotifs()` - Catégorisation intelligente
   - `analyzeWeakSignals()` - Analyse des signaux
   - `generateRetraitsRecommendations()` - Génération des recommandations

4. **Wrappers publics** (méthodes publiques, ~2771-2785):
   - `queryMotifsRetraitAnalyse(string, string): array`
   - `querySignauxFaiblesRetrait(?string, ?string): array`

---

## 2. Flux d'Exécution

### A. Via Chat IA (Natural Language)

```
User Input: "Analyse les motifs de retrait"
    ↓
handle() - détecte l'intent
    ↓
detectIntent() - score-based matching
    → Keywords: "motif", "retrait" = motifs_retrait_analyse
    ↓
Switch → case 'motifs_retrait_analyse'
    ↓
handleMotifsRetraitAnalyse()
    ├─ Requête SQL: SELECT motif_retrait, COUNT(*)
    ├─ Normalisation des résultats
    ├─ categorizeRetraitMotifs() - Intelligence IA
    ├─ formatResult() - Mise en forme
    └─ Retour du rapport
    ↓
attachPdfIfManyRows() - PDF si > 10 lignes
    ↓
Response JSON avec 'analysis', 'detailed_breakdown', 'rows'
```

### B. Via API Programmatique

```
Service::queryMotifsRetraitAnalyse('2025-01-01', '2025-12-31')
    ↓
Crée period array
    ↓
Appelle handleMotifsRetraitAnalyse()
    ↓
[Même flux que ci-dessus]
    ↓
Retour JSON complet
```

---

## 3. Requêtes SQL Utilisées

### 3.1 Analyse des Motifs de Retrait

```sql
SELECT 
    TRIM(motif_retrait) AS motif,
    COUNT(*) AS nombre_cas,
    COUNT(DISTINCT matricule) AS nb_adherents,
    MIN(datret) AS date_premier_retrait,
    MAX(datret) AS date_dernier_retrait
FROM adherent
WHERE 
    datret IS NOT NULL 
    AND datret != '0000-00-00' 
    AND datret != '' 
    AND DATE(datret) BETWEEN ? AND ?
    AND TRIM(COALESCE(motif_retrait, '')) != ''
GROUP BY TRIM(motif_retrait)
ORDER BY nombre_cas DESC
```

**Colonnes attendues:**
- `motif_retrait` (TEXT) - Motif de retrait libre
- `datret` (DATE) - Date du retrait
- `matricule` (VARCHAR) - Identifiant adhérent

### 3.2 Détection des Signaux Faibles

```sql
SELECT 
    a.matricule,
    a.nomassure,
    a.datret,
    COUNT(DISTINCT DATE(b.datebon)) AS jours_utilisation,
    COUNT(b.numbon) AS total_consultations,
    SUM(b.partsog) AS montant_total,
    AVG(b.partsog) AS montant_moyen,
    COUNT(DISTINCT b.codpresta) AS nb_prestataires,
    MAX(b.datebon) AS derniere_consultation,
    DATEDIFF(a.datret, MAX(b.datebon)) AS jours_avant_retrait,
    a.motif_retrait
FROM adherent a
LEFT JOIN bon b ON a.matricule = b.matricule 
    AND DATE(b.datebon) BETWEEN DATE_SUB(a.datret, INTERVAL ? DAY) AND a.datret
WHERE 
    a.datret IS NOT NULL 
    AND a.datret != '0000-00-00'
    AND DATE(a.datret) BETWEEN ? AND ?
GROUP BY a.matricule, a.nomassure, a.datret, a.motif_retrait
ORDER BY DATEDIFF(a.datret, MAX(b.datebon)) DESC, a.datret DESC
LIMIT 100
```

**Colonnes attendues:**
- Table `adherent`: matricule, nomassure, datret, motif_retrait
- Table `bon`: datebon, numbon, codpresta, partsog, matricule (FK)

---

## 4. Structure de Réponse

### 4.1 Analyse des Motifs - Format Complet

```php
[
    'intent' => 'motifs_retrait_analyse',
    'human' => 'Analyse globale des motifs de retrait...',
    'rows' => [ /* motifs normalized */ ],
    'full_rows' => [ /* motifs complets */ ],
    'total_rows' => 45,
    'analysis' => [
        'summary' => 'financiers: 35% | prise_en_charge: 26%...',
        'detailed_breakdown' => [
            'financiers' => [
                'count' => 54,
                'percentage' => 35.0,
                'expected_percentage' => 33,
                'variance' => 2.0,
                'description' => 'Motifs liés aux coûts...',
                'motifs_examples' => [
                    ['motif' => 'Cotisation trop élevée', 'nombre_cas' => 28],
                    ...
                ]
            ],
            ...
        ],
        'uncategorized_count' => 11,
        'total_cases' => 156,
        'recommendations' => [
            [
                'category' => 'FINANCIER',
                'priority' => 'HAUTE',
                'action' => 'Revoir les tarifs...',
                'impact' => 'Réduire les retraits...'
            ],
            ...
        ]
    ],
    'detailed_breakdown' => [ /* cf. analysis.detailed_breakdown */ ],
    'reliable' => true,
    'has_more' => false,
    'pdf_url' => 'storage/sogemad_ai/...' // si > 10 rows
]
```

### 4.2 Signaux Faibles - Format Complet

```php
[
    'intent' => 'signaux_faibles_retrait',
    'human' => 'Détection des signaux faibles...',
    'rows' => [ /* adhérents avec signaux */ ],
    'full_rows' => [ /* complets */ ],
    'weak_signals' => [
        'key_findings' => 'des patterns de baisse d\'utilisation (42%)...',
        'signals' => [
            'sharp_drop_in_usage' => 65,
            'reduced_frequency' => 52,
            'last_consultation_far' => 91,
            'single_provider' => 39,
            'low_consumption' => 73
        ],
        'percentage_distribution' => [
            'sharp_drop_in_usage' => 41.7,
            'reduced_frequency' => 33.3,
            'last_consultation_far' => 58.3,
            'single_provider' => 25.0,
            'low_consumption' => 46.8
        ],
        'examples' => [
            'sharp_drop_in_usage' => [
                [
                    'matricule' => 'S1234567890123',
                    'consultations' => 1,
                    'jours_avant_retrait' => 15
                ],
                ...
            ],
            ...
        ],
        'action_items' => [
            'Implémenter un système d\'alerte pour les adhérents ayant < 3 consultations...',
            ...
        ]
    ],
    'reliable' => true
]
```

---

## 5. Catégorisation Automatique

### Dictionnaire des Catégories

```php
'financiers' => [
    'keywords' => ['prix', 'coût', 'cotisation', 'cher', ...],
    'percentage' => 33,
    'description' => '...'
],
'prise_en_charge' => [
    'keywords' => ['remboursement', 'couverture', 'prise en charge', ...],
    'percentage' => 24,
    'description' => '...'
],
'manque_valeur' => [
    'keywords' => ['valeur', 'util', 'service', 'qualité', ...],
    'percentage' => 16,
    'description' => '...'
],
'fraude' => [
    'keywords' => ['fraude', 'doublon', 'suspicion', ...],
    'percentage' => 14,
    'description' => '...'
],
'changements_personnels' => [
    'keywords' => ['changement', 'emploi', 'déménagement', ...],
    'percentage' => 13,
    'description' => '...'
]
```

### Algorithme de Matching

1. Pour chaque motif texte reçu
2. Convertir en minuscules
3. Pour chaque catégorie (dans l'ordre)
4. Pour chaque keyword de la catégorie
5. Si keyword trouvé dans motif texte → catégoriser et stop
6. Si pas de match → uncategorized

### Calcul des Variances

```php
$variance = ($count / $total_cases) * 100 - $expected_percentage
```

- Variance positive = Plus que prévu (alarme)
- Variance négative = Moins que prévu (bon signe)

---

## 6. Détection des Signaux Faibles

### Signaux Implémentés

| Signal | Critère | Seuil | Code |
|--------|---------|-------|------|
| Baisse d'utilisation | Consultations en 90j avant retrait | < 3 | `sharp_drop_in_usage` |
| Fréquence réduite | Jours d'utilisation en 90j | < 5 | `reduced_frequency` |
| Inactivité prolongée | Jours entre dernière consult. et retrait | > 30j | `last_consultation_far` |
| Faible diversité | Nombre de prestataires distincts | ≤ 1 | `single_provider` |
| Consommation basse | Montant total consommé | < 50k | `low_consumption` |

### Logique d'Analyse

1. Récupérer tous les adhérents retirés + leurs 90j avant retrait
2. Pour chaque adhérent, calculer:
   - jours_utilisation = nombre de jours différents avec consultation
   - total_consultations = nombre de bons
   - montant_total = SUM(partsog)
   - montant_moyen = AVG(partsog)
   - nb_prestataires = COUNT(DISTINCT codpresta)
   - jours_avant_retrait = DATEDIFF(datret, dernière_consultation)
3. Pour chaque signaux, compter combien d'adhérents le déclenchen
4. Calculer pourcentages
5. Générer examples pour chaque signal

---

## 7. Recommandations Intelligentes

### Génération Automatique

```php
foreach ($breakdown as $category => $data) {
    $variance = $data['variance'];
    
    if ($category === 'financiers' && $variance > 5) {
        // Générer recommandation FINANCIER
    }
    
    if ($category === 'fraude' && $data['count'] > 0) {
        // Générer recommandation CRITICAL
    }
    
    // etc. pour chaque catégorie
}
```

### Priorités

- **CRITIQUE**: Fraude confirmée
- **HAUTE**: Variances > 5% sur financiers/couverture
- **MOYENNE**: Variances 2-5% ou basse diversité
- **BASSE**: Informations générales

---

## 8. Utilisation dans les Contrôleurs

### Exemple Contrôleur Laravel

```php
namespace App\Http\Controllers;

use App\Services\SogemadAiService;
use Illuminate\Http\Request;

class RetraitsAnalysisController extends Controller
{
    protected $sogemadAi;
    
    public function __construct(SogemadAiService $service)
    {
        $this->sogemadAi = $service;
    }
    
    /**
     * Tableau de bord - Analyse des motifs
     */
    public function dashboard()
    {
        $start = request('start', date('Y-m-01'));
        $end = request('end', date('Y-m-d'));
        
        $analysis = $this->sogemadAi->queryMotifsRetraitAnalyse($start, $end);
        $signals = $this->sogemadAi->querySignauxFaiblesRetrait($start, $end);
        
        return view('retraits.dashboard', [
            'analysis' => $analysis,
            'signals' => $signals,
            'period' => compact('start', 'end')
        ]);
    }
    
    /**
     * Rapport PDF - Export complet
     */
    public function exportPdf()
    {
        $result = $this->sogemadAi->generatePdfForMessage(
            'Analyse complète des motifs de retrait'
        );
        
        if ($result['pdf_url']) {
            return redirect($result['pdf_url']);
        }
        
        return back()->with('error', $result['error']);
    }
    
    /**
     * API - Données JSON
     */
    public function api(Request $request)
    {
        $type = $request->query('type', 'motifs'); // motifs | signaux
        $start = $request->query('start', date('Y-m-01'));
        $end = $request->query('end', date('Y-m-d'));
        
        if ($type === 'signaux') {
            $result = $this->sogemadAi->querySignauxFaiblesRetrait($start, $end);
        } else {
            $result = $this->sogemadAi->queryMotifsRetraitAnalyse($start, $end);
        }
        
        return response()->json($result);
    }
    
    /**
     * Chat IA - Messages naturels
     */
    public function chat(Request $request)
    {
        $message = $request->input('message');
        
        // Utiliser le système conversationnel
        $response = $this->sogemadAi->handle($message, auth()->user());
        
        return response()->json([
            'intent' => $response['intent'],
            'message' => $response['human'],
            'data' => $response['rows'],
            'analysis' => $response['analysis'] ?? null
        ]);
    }
}
```

### Routes

```php
// routes/web.php
Route::middleware('auth')->group(function () {
    Route::get('/retraits/dashboard', [RetraitsAnalysisController::class, 'dashboard']);
    Route::get('/retraits/export-pdf', [RetraitsAnalysisController::class, 'exportPdf']);
});

// routes/api.php
Route::middleware('api')->group(function () {
    Route::get('/retraits/analyse', [RetraitsAnalysisController::class, 'api']);
    Route::post('/chat', [RetraitsAnalysisController::class, 'chat']);
});
```

---

## 9. Tests Unitaires

### Tests à implémenter

```php
namespace Tests\Unit\Services;

use App\Services\SogemadAiService;
use Tests\TestCase;

class RetraitsAnalysisTest extends TestCase
{
    protected $service;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(SogemadAiService::class);
    }
    
    /** @test */
    public function it_detects_motifs_retrait_intent()
    {
        $result = $this->service->handle('Analyse les motifs de retrait');
        
        $this->assertEquals('motifs_retrait_analyse', $result['intent']);
        $this->assertArrayHasKey('analysis', $result);
    }
    
    /** @test */
    public function it_categorizes_retrait_motifs()
    {
        $motifs = [
            ['motif' => 'Cotisation trop cher', 'nombre_cas' => 10],
            ['motif' => 'Remboursement insuffisant', 'nombre_cas' => 5],
        ];
        
        $analysis = $this->service->categorizeRetraitMotifs($motifs);
        
        $this->assertArrayHasKey('financiers', $analysis['detailed_breakdown']);
        $this->assertArrayHasKey('prise_en_charge', $analysis['detailed_breakdown']);
    }
    
    /** @test */
    public function it_detects_weak_signals()
    {
        $data = [
            [
                'matricule' => 'TEST123',
                'jours_utilisation' => 2,
                'total_consultations' => 1,
                'jours_avant_retrait' => 45
            ]
        ];
        
        $signals = $this->service->analyzeWeakSignals($data);
        
        $this->assertGreater($signals['signals']['sharp_drop_in_usage'], 0);
        $this->assertGreater($signals['signals']['last_consultation_far'], 0);
    }
}
```

---

## 10. Performance et Optimisations

### Optimisations pour large scale

1. **Index SQL recommandés:**
   ```sql
   CREATE INDEX idx_adherent_datret ON adherent(datret, motif_retrait);
   CREATE INDEX idx_bon_matricule_date ON bon(matricule, datebon);
   CREATE INDEX idx_bon_codpresta ON bon(codpresta);
   ```

2. **Caching:**
   ```php
   // Cacher les résultats 1 heure
   $result = Cache::remember("motifs_retrait_{$start}_{$end}", 3600, function() {
       return $this->handleMotifsRetraitAnalyse('', $period, $resolved);
   });
   ```

3. **Pagination:**
   - Limit à 100 adhérents pour signaux faibles
   - Groupement des motifs similaires

4. **Queue Jobs:**
   ```php
   // Analyse lourde en arrière-plan
   dispatch(new AnalyzeRetraitsJob($period))->onQueue('analyses');
   ```

---

## 11. Versioning et Changelog

### Version 1.0 (10 janvier 2026)

**Features:**
- Analyse des motifs de retrait avec catégorisation
- Détection des signaux faibles (90 jours)
- Génération automatique de recommandations
- Support du chat IA
- Export PDF
- API REST

**Known Limitations:**
- Dépend de la qualité des motifs saisis manuellement
- Signaux basés sur 90 jours (configurable)
- Recommandations statiques (non ML)

**Future Enhancements:**
- ML-based categorization
- Real-time alerting
- Custom signal configurations
- Integration avec systèmes externes
- Prédiction temps-réel de risque

---

## Support et Dépannage

### Erreurs Courantes

1. **"Erreur lors du calcul: Table not found"**
   - Vérifier que tables `adherent` et `bon` existent
   - Vérifier les colonnes utilisées

2. **"Motifs non catégorisés > 30%"**
   - Motifs saisis trop libres (pas de standardisation)
   - Ajouter keywords au dictionnaire

3. **"Signaux faibles incohérents"**
   - Données `datebon` incomplètes dans `bon`
   - Vérifier la qualité des données

### Debug Mode

```php
// Dans .env
SOGEMAD_DEBUG=true

// Logs détaillés
Log::channel('sogemad')->info('Motifs analysis', [
    'total_cases' => $total,
    'categorized' => $categorized,
    'raw_sql' => $sql
]);
```

---

**Document Version:** 1.0
**Last Updated:** 10 janvier 2026
**Maintained By:** SOGEMAD Development Team
