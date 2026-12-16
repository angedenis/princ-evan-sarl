# Configuration Recommandée - Analyse des Motifs de Retrait

## 1. Configuration Laravel (config/sogemad.php)

```php
<?php

return [
    /**
     * Configuration de l'analyse des motifs de retrait
     */
    'retrait_analysis' => [
        
        // Dictionnaire des motifs et leurs catégories
        'categories' => [
            'financiers' => [
                'keywords' => [
                    'prix', 'coût', 'cotisation', 'cher', 'trop cher', 
                    'cotisations', 'augmentation', 'frais', 'financier', 
                    'argent', 'budget', 'moyens', 'manque de moyens', 
                    'contrainte financière', 'paiement', 'capacité'
                ],
                'expected_percentage' => 33,
                'priority' => 'high',
                'description' => 'Motifs liés aux coûts, cotisations ou contraintes budgétaires'
            ],
            'prise_en_charge' => [
                'keywords' => [
                    'remboursement', 'couverture', 'prise en charge', 'remboursé', 
                    'limite', 'exigence', 'condition', 'eligibilité', 'admissibilité', 
                    'franchise', 'plafond', 'refusé', 'refus', 'rejet',
                    'conditions trop strictes', 'insuffisant'
                ],
                'expected_percentage' => 24,
                'priority' => 'high',
                'description' => 'Motifs liés à la couverture et conditions de prise en charge'
            ],
            'manque_valeur' => [
                'keywords' => [
                    'valeur', 'util', 'service', 'qualité', 'satisfaction', 'déception', 
                    'insatisfait', 'peu', 'besoin', 'utile', 'inutile', 'pas utile',
                    'ne sert à rien', 'peu intéressé', 'pas intéressé', 'manque intérêt'
                ],
                'expected_percentage' => 16,
                'priority' => 'medium',
                'description' => 'Perception insuffisante de la valeur du service'
            ],
            'fraude' => [
                'keywords' => [
                    'fraude', 'doublon', 'doublon', 'suspicion', 'suspectée', 'confirmée', 
                    'irrégularité', 'irregularite', 'abus', 'mauvais usage', 'cumul',
                    'utilisation abusive', 'cumul de couvertures', 'falsification'
                ],
                'expected_percentage' => 14,
                'priority' => 'critical',
                'description' => 'Fraude confirmée ou suspectée'
            ],
            'changements_personnels' => [
                'keywords' => [
                    'changement', 'emploi', 'déménagement', 'demenagement', 'retraite', 
                    'mutation', 'voyage', 'expatriation', 'changement emploi', 'licenciement', 
                    'situation personnelle', 'décès', 'deces', 'mariage', 'congé',
                    'changement situation', 'fin contrat', 'contrat terminé'
                ],
                'expected_percentage' => 13,
                'priority' => 'medium',
                'description' => 'Changements dans la situation personnelle'
            ]
        ],

        // Seuils de signaux faibles (en jours/montants)
        'weak_signals' => [
            'consultation_threshold' => 3,           // < 3 consultations en 90j
            'days_threshold' => 5,                   // < 5 jours d'utilisation
            'inactivity_threshold' => 30,            // > 30 jours sans consultation
            'consumption_threshold' => 50000,        // < 50k FCFA de consommation
            'analysis_lookback_days' => 90           // Analyser les 90 jours avant retrait
        ],

        // Configuration des alertes
        'alerts' => [
            'variance_threshold' => 5,               // Alerte si variance > 5%
            'fraud_threshold' => 1,                  // Alerte si fraude > 1%
            'enabled' => true,
            'channels' => ['database', 'email']      // Où envoyer les alertes
        ],

        // Configuration des rapports
        'reports' => [
            'auto_generate' => false,                // Générer automatiquement chaque mois?
            'schedule' => '0 0 1 * *',              // Cron: 1er du mois à minuit
            'format' => 'pdf',                       // pdf, json, csv
            'recipients' => ['manager@sogemad.com'],
            'include_recommendations' => true,
            'include_examples' => true
        ],

        // Configuration de cache
        'cache' => [
            'enabled' => true,
            'ttl' => 3600,  // 1 heure
            'key_prefix' => 'sogemad_retraits'
        ],

        // Textes et descriptions personnalisables
        'labels' => [
            'financiers' => 'Motifs Financiers',
            'prise_en_charge' => 'Couverture Insuffisante',
            'manque_valeur' => 'Manque de Valeur Perçue',
            'fraude' => 'Fraude/Irrégularités',
            'changements_personnels' => 'Changements Personnels'
        ],

        // Recommandations par catégorie
        'recommendations' => [
            'financiers' => [
                'action' => 'Revoir la structure tarifaire',
                'actions_detail' => [
                    'Créer des plans de cotisation progressifs',
                    'Implémenter augmentation maximale 5% par an',
                    'Créer fonds d\'aide pour situations difficiles',
                    'Améliorer transparence des coûts'
                ],
                'impact' => 'Réduire les retraits pour raisons financières'
            ],
            'prise_en_charge' => [
                'action' => 'Élargir les conditions de prise en charge',
                'actions_detail' => [
                    'Augmenter plafonds de couverture',
                    'Réduire franchises pour services clés',
                    'Clarifier critères d\'admissibilité',
                    'Accélérer délais de traitement'
                ],
                'impact' => 'Améliorer la perception de la couverture'
            ],
            'manque_valeur' => [
                'action' => 'Améliorer communication sur les bénéfices',
                'actions_detail' => [
                    'Onboarding avec démonstration de valeur',
                    'Testimonials de clients satisfaits',
                    'Newsletter mensuelle sur les avantages',
                    'Program de découverte 3 premiers mois'
                ],
                'impact' => 'Augmenter la perception de valeur'
            ],
            'fraude' => [
                'action' => 'Audit immédiat et renforcement des contrôles',
                'actions_detail' => [
                    'Investigation complète des 23 cas',
                    'Détection automatique temps-réel pour doublons',
                    'Augmenter contrôles aléatoires à 2%',
                    'Renforcer communication légale'
                ],
                'impact' => 'Protéger l\'intégrité du système'
            ],
            'changements_personnels' => [
                'action' => 'Créer système de suspension temporaire',
                'actions_detail' => [
                    'Offrir suspension plutôt que retrait',
                    'Réadhésion facilitée sans nouveau dossier',
                    'Options de transition (congé parental)',
                    'Maintenir contact (newsletter, offres spéciales)'
                ],
                'impact' => 'Accompagner plutôt que de perdre'
            ]
        ]
    ],

    /**
     * Medicaments sensibles (optionnel, pour analyse de risque)
     */
    'sensitive_medicaments' => [
        'morphine', 'oxycodon', 'morphina', 'codéine', 
        'fentanyl', 'méthadone', 'tramadol'
    ],

    /**
     * Modes de notification
     */
    'notifications' => [
        'email' => true,
        'sms' => false,
        'slack' => false,
        'database' => true
    ]
];
```

---

## 2. Variables d'Environnement (.env)

```bash
# Analyse des motifs de retrait
SOGEMAD_RETRAIT_ANALYSIS_ENABLED=true
SOGEMAD_RETRAIT_AUTO_ALERTS=true
SOGEMAD_RETRAIT_VARIANCE_THRESHOLD=5
SOGEMAD_RETRAIT_LOOKBACK_DAYS=90
SOGEMAD_RETRAIT_CACHE_TTL=3600

# Rapports automatiques
SOGEMAD_RETRAIT_REPORT_AUTO=false
SOGEMAD_RETRAIT_REPORT_SCHEDULE="0 0 1 * *"
SOGEMAD_RETRAIT_REPORT_RECIPIENTS="manager@sogemad.com"

# Debug mode
SOGEMAD_RETRAIT_DEBUG=false
```

---

## 3. Index SQL Recommandés

```sql
-- Pour analyse des motifs
CREATE INDEX idx_adherent_datret ON adherent(datret);
CREATE INDEX idx_adherent_datret_motif ON adherent(datret, motif_retrait);
CREATE INDEX idx_adherent_retire ON adherent(retire, datret);

-- Pour signaux faibles
CREATE INDEX idx_bon_matricule_date ON bon(matricule, datebon);
CREATE INDEX idx_bon_date_montant ON bon(datebon, partsog);
CREATE INDEX idx_bon_matricule_codpresta ON bon(matricule, codpresta);

-- Composite pour performance
CREATE INDEX idx_bon_search ON bon(matricule, datebon, codpresta);
CREATE INDEX idx_adherent_search ON adherent(matricule, datret, motif_retrait);
```

---

## 4. Routes API Recommandées

```php
// routes/api.php

Route::middleware(['auth:api'])->prefix('retraits')->group(function () {
    
    // Analyse des motifs
    Route::get('/analyse', function (Request $request, SogemadAiService $service) {
        $start = $request->query('start', date('Y-m-01'));
        $end = $request->query('end', date('Y-m-d'));
        return $service->queryMotifsRetraitAnalyse($start, $end);
    })->name('retraits.analyse');
    
    // Signaux faibles
    Route::get('/signaux', function (Request $request, SogemadAiService $service) {
        $start = $request->query('start', date('Y-m-01', strtotime('-90 days')));
        $end = $request->query('end', date('Y-m-d'));
        return $service->querySignauxFaiblesRetrait($start, $end);
    })->name('retraits.signaux');
    
    // Export PDF
    Route::get('/export-pdf', function (Request $request, SogemadAiService $service) {
        $type = $request->query('type', 'motifs');
        $message = $type === 'signaux' ? 
            'Analyse complète des signaux faibles avant retrait' : 
            'Analyse complète des motifs de retrait';
        
        return $service->generatePdfForMessage($message);
    })->name('retraits.export-pdf');
});
```

---

## 5. Jobs pour Automatisation

```php
// app/Jobs/AnalyzeRetraitsDaily.php

namespace App\Jobs;

use App\Services\SogemadAiService;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class AnalyzeRetraitsDaily implements ShouldQueue
{
    use Queueable, SerializesModels, InteractsWithQueue;

    public function handle(SogemadAiService $service)
    {
        // Analyser retraits du jour
        $result = $service->queryMotifsRetraitAnalyse(date('Y-m-d'), date('Y-m-d'));
        
        // Vérifier alertes
        if ($this->hasAlerts($result)) {
            // Notifier
            Mail::to(config('sogemad.retrait_analysis.reports.recipients'))
                ->send(new DailyRetraitAlert($result));
        }
        
        // Cacher pour accès rapide
        Cache::put('last_retrait_analysis', $result, 3600);
    }
    
    private function hasAlerts($result): bool
    {
        foreach ($result['analysis']['detailed_breakdown'] as $cat => $info) {
            if (abs($info['variance']) > config('sogemad.retrait_analysis.alerts.variance_threshold')) {
                return true;
            }
        }
        return false;
    }
}
```

---

## 6. Events et Listeners

```php
// app/Events/AdherentRetired.php
namespace App\Events;

use App\Models\Adherent;

class AdherentRetired
{
    public function __construct(public Adherent $adherent)
    {
    }
}

// app/Listeners/UpdateRetraitAnalysis.php
namespace App\Listeners;

use App\Events\AdherentRetired;
use App\Services\SogemadAiService;

class UpdateRetraitAnalysis
{
    public function handle(AdherentRetired $event)
    {
        // Invalider cache
        Cache::forget('motifs_retrait_*');
        Cache::forget('signaux_faibles_*');
        
        // Vérifier si anomalie
        $service = app(SogemadAiService::class);
        // ... logique de détection
    }
}
```

---

## 7. Middleware pour Contrôle d'Accès

```php
// app/Http/Middleware/RetraitsAuthorized.php

namespace App\Http\Middleware;

use Closure;

class RetraitsAuthorized
{
    public function handle($request, Closure $next)
    {
        // Vérifier que l'utilisateur a permission
        if (!auth()->user()?->can('view_retraits_analysis')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        return $next($request);
    }
}
```

---

## 8. Tests Unitaires (tests/Unit/RetraitsAnalysisTest.php)

```php
<?php

namespace Tests\Unit;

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
    }
    
    /** @test */
    public function it_categorizes_financial_motifs()
    {
        $motifs = [
            ['motif' => 'Cotisation trop cher', 'nombre_cas' => 10],
        ];
        $analysis = $this->service->categorizeRetraitMotifs($motifs);
        $this->assertGreater($analysis['detailed_breakdown']['financiers']['count'], 0);
    }
    
    /** @test */
    public function it_detects_weak_signals()
    {
        $data = [
            [
                'matricule' => 'TEST1',
                'total_consultations' => 1,
                'jours_avant_retrait' => 45,
                'nb_prestataires' => 1,
                'montant_total' => 30000
            ]
        ];
        $signals = $this->service->analyzeWeakSignals($data);
        $this->assertGreater($signals['signals']['sharp_drop_in_usage'], 0);
    }
}
```

---

## 9. Tableau de Bord (Blade Template)

```blade
<!-- resources/views/retraits/dashboard.blade.php -->

<div class="retraits-dashboard">
    <h1>Analyse des Motifs de Retrait</h1>
    
    <!-- Filtres -->
    <div class="filters">
        <input type="date" id="start-date" value="{{ $analysis['period']['start'] }}">
        <input type="date" id="end-date" value="{{ $analysis['period']['end'] }}">
        <button onclick="refreshAnalysis()">Actualiser</button>
    </div>
    
    <!-- Summary Cards -->
    <div class="cards">
        @foreach($analysis['analysis']['detailed_breakdown'] as $cat => $data)
            <div class="card {{ $data['variance'] > 5 ? 'alert' : '' }}">
                <h3>{{ ucfirst(str_replace('_', ' ', $cat)) }}</h3>
                <p class="percentage">{{ $data['percentage'] }}%</p>
                <p class="expected">Attendu: {{ $data['expected_percentage'] }}%</p>
                <p class="variance">
                    @if($data['variance'] > 0)
                        ⚠️ +{{ $data['variance'] }}%
                    @else
                        ✓ {{ $data['variance'] }}%
                    @endif
                </p>
            </div>
        @endforeach
    </div>
    
    <!-- Recommandations -->
    <div class="recommendations">
        <h2>Recommandations</h2>
        @foreach($analysis['analysis']['recommendations'] as $rec)
            <div class="rec-item priority-{{ strtolower($rec['priority']) }}">
                <h4>[{{ $rec['priority'] }}] {{ $rec['action'] }}</h4>
                <p>{{ $rec['impact'] }}</p>
            </div>
        @endforeach
    </div>
    
    <!-- PDF Export -->
    @if($analysis['pdf_url'])
        <a href="{{ $analysis['pdf_url'] }}" class="btn-pdf">
            📥 Télécharger Rapport PDF
        </a>
    @endif
</div>
```

---

## 10. Monitoring et Logs

```php
// config/logging.php - Ajouter channel

'sogemad_retraits' => [
    'driver' => 'single',
    'path' => storage_path('logs/sogemad-retraits.log'),
    'level' => env('LOG_LEVEL', 'debug'),
],

// Utilisation
Log::channel('sogemad_retraits')->info('Analyse des motifs', [
    'total_cases' => 156,
    'period' => '2025-01-01 to 2025-12-31',
    'analysis' => $analysis
]);
```

---

**Configuration complète et prête à l'emploi!**

Pour tout ajustement ou question, consulter la documentation technique.
