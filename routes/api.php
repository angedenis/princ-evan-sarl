<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BonsAnalyseController;
use App\Http\Controllers\SogemadAiController;
use App\Http\Controllers\FamilleSearchController;
use App\Http\Controllers\EtatControllerGPDF;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Routes pour la gestion des bons d'analyse
Route::post('/bons-analyse', [BonsAnalyseController::class, 'index']);
Route::post('/mise-a-jour-prelevement', [BonsAnalyseController::class, 'miseAJourPrelevement']);

// Route PoC pour l'assistant IA SOGEMAD
Route::post('/sogemad/query', [SogemadAiController::class, 'query']);

//Route pour rechercher le numfam
Route::get('/familles-search', FamilleSearchController::class)->name('api.familles.search');


// Upload de fichier medecins (CSV/Excel) + email utilisateur
Route::post('/sogemad/upload-medecins', [\App\Http\Controllers\UploadMedecinsController::class, 'upload']);
// Envoi d'e-mail (avec pièce jointe optionnelle)
Route::post('/sogemad/send-email', [SogemadAiController::class, 'sendEmail']);


// Endpoints supplémentaires utiles (PoC)
Route::post('/sogemad/multi_providers', [SogemadAiController::class, 'multiProviders']);
Route::post('/sogemad/top_prestataires', [SogemadAiController::class, 'topPrestataires']);
Route::get('/sogemad/adherent/{matricule}', [SogemadAiController::class, 'adherentDetails']);

Route::post('/sogemad/consommation_trop', [SogemadAiController::class, 'consommationTrop']);
Route::post('/sogemad/bons_annules', [SogemadAiController::class, 'bonsAnnules']);
Route::post('/sogemad/cheques_par_banque', [SogemadAiController::class, 'chequesParBanque']);
Route::post('/sogemad/siege_sessions', [SogemadAiController::class, 'siegeSessions']);

// Médicaments les plus prescrits ce mois-ci
Route::post('/sogemad/medicaments_plus_prescrits', [SogemadAiController::class, 'medicamentsPlusPrescrits']);
// Médicaments les plus vendus en pharmacie sur une période
Route::post('/sogemad/medicaments_plus_vendus', [SogemadAiController::class, 'medicamentsPlusVendus']);
// Médicaments les plus utilisés par assurés sur une période
Route::post('/sogemad/medicaments_plus_utilises', [SogemadAiController::class, 'medicamentsPlusUtilises']);
// Prestataires ayant prescrit LERIN par période
Route::post('/sogemad/prestataires_lerin_periode', [SogemadAiController::class, 'prestatairesLerinParPeriode']);
// Enfants ayant utilisé LERIN par prestataire par période
Route::post('/sogemad/enfants_lerin_prestataire', [SogemadAiController::class, 'enfantsLerinParPrestataire']);
// Bons annulés par prestataires sur une période
Route::post('/sogemad/bons_annules_prestataire', [SogemadAiController::class, 'bonsAnnulesParPrestataire']);
Route::post('/sogemad/conso_famille_periode', [SogemadAiController::class, 'consoFamilleParPeriode']);
Route::post('/sogemad/conso_famille_consultation', [SogemadAiController::class, 'consoFamilleConsultation']);
Route::post('/sogemad/conso_prises_charge', [SogemadAiController::class, 'consoPrisesCharge']);
Route::post('/sogemad/enfants_consultation_prenatale', [SogemadAiController::class, 'enfantsConsultationPrenatale']);
Route::post('/sogemad/bons_nuit', [SogemadAiController::class, 'bonsNuit']);
Route::post('/sogemad/frequence_prises_medicaments', [SogemadAiController::class, 'frequencePrisesMedicaments']);
Route::post('/sogemad/gros_consommateurs_pharmacie_par_montant', [SogemadAiController::class, 'grosConsommateursPharmacieParMontant']);
Route::post('/sogemad/gros_consommateurs_pharmacie_par_montant_sans_pathologie', [SogemadAiController::class, 'grosConsommateursPharmacieParMontantSansPathologie']);
Route::post('/sogemad/export_gros_consommateurs_pharmacie', [SogemadAiController::class, 'exportGrosConsommateursPharmacie']);
Route::post('/sogemad/consommation_par_actes_prestataire', [SogemadAiController::class, 'consommationParActesPrestataire']);
Route::post('/sogemad/query-batch-streaming', [SogemadAiController::class, 'queryBatchStreaming']);

// Export PDF à la demande (génère l'état complet côté serveur)
use App\Http\Controllers\SogemadAiExportController;
Route::post('/sogemad/export_pdf', [SogemadAiExportController::class, 'exportPdf']);

// Debug: return schema (columns) for tables used by the PoC service
Route::get('/sogemad/schema', [SogemadAiController::class, 'schema']);

// New endpoints for surconsommation & comportement anormal (Task 1 & 2)
use App\Http\Controllers\Api\SogemadAiController as ApiSogemadAiController;

Route::post('/sogemad/assures/over_plafond', [ApiSogemadAiController::class, 'assuresOverPlafond']);
Route::post('/sogemad/assures/consultations_threshold', [ApiSogemadAiController::class, 'assuresConsultationsThreshold']);
Route::post('/sogemad/assures/avg_per_bon_above_network', [ApiSogemadAiController::class, 'assuresAvgPerBonAboveNetwork']);

Route::post('/sogemad/abuse/multi_prestataires_hours', [ApiSogemadAiController::class, 'multiPrestatairesHours']);
Route::post('/sogemad/abuse/multi_clinics_week', [ApiSogemadAiController::class, 'multiClinicsWeek']);
Route::post('/sogemad/abuse/repeated_medication', [ApiSogemadAiController::class, 'repeatedMedication']);

// Rapport PDF annuel pour les clients - API fetch
Route::post('/rapportPDF', [EtatControllerGPDF::class, 'apiFetch']);
