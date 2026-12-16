<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SogemadAiService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SogemadAiController extends Controller
{
    /**
     * Receives a user message, passes to the SogemadAiService and returns results.
     */
    public function query(Request $request)
    {
        $request->validate([
            'message' => 'required_without:intent|string',
            'intent' => 'nullable|string',
            'offset' => 'nullable|integer|min:0',
            'limit' => 'nullable|integer|min:1',
            'system' => 'nullable|string',
            'history' => 'nullable|array',
            'history.*.role' => 'nullable|string|in:user,assistant',
            'history.*.content' => 'nullable|string'
        ]);

        $message = $request->input('message');
        $user = $request->user();
        $offset = (int)$request->input('offset', 0);
        $limit = (int)$request->input('limit', 10);
        $systemPrompt = $request->input('system');
        $history = $request->input('history', []);

        try {
            $service = new SogemadAiService();

            // If client provided an explicit intent (from previous response), call the specialized method
            $reqIntent = $request->input('intent');
            $summary = $request->input('summary', []);
            if ($reqIntent) {
                switch ($reqIntent) {
                    case 'too_many_consults':
                        $threshold = isset($summary['threshold']) ? (int)$summary['threshold'] : (int)$request->input('threshold', 3);
                        $days = isset($summary['days']) ? (int)$summary['days'] : (int)$request->input('days', 7);
                        $result = $service->queryAssuresConsultationsThreshold($threshold, $days);
                        break;
                    case 'repeated_medication':
                        $days = isset($summary['days']) ? (int)$summary['days'] : (int)$request->input('days', 30);
                        $min = isset($summary['min_repeats']) ? (int)$summary['min_repeats'] : (int)$request->input('min', 2);
                        $result = $service->queryAssuresRepeatedMedication($days, $min);
                        break;
                    case 'multi_prestataires_hours':
                        $hours = isset($summary['hours']) ? (int)$summary['hours'] : (int)$request->input('hours', 48);
                        $min = isset($summary['min']) ? (int)$summary['min'] : (int)$request->input('min', 3);
                        $result = $service->queryAssuresMultiplePrestatairesInHours($hours, $min);
                        break;
                    case 'multi_cliniques_week':
                        $min = isset($summary['min_clinics']) ? (int)$summary['min_clinics'] : (int)$request->input('min', 2);
                        $period = null;
                        if ($request->filled('start') && $request->filled('end')) {
                            $period = ['start' => $request->input('start'), 'end' => $request->input('end')];
                        } elseif (is_array($summary) && isset($summary['start']) && isset($summary['end'])) {
                            $period = ['start' => $summary['start'], 'end' => $summary['end']];
                        }
                        $result = $service->queryAssuresMultipleClinicsSameWeek($min, $period);
                        break;
                    case 'surconsommation_plafond':
                        $percent = isset($summary['percent']) ? (float)$summary['percent'] : (float)$request->input('percent', 80.0);
                        $period = null; if ($request->filled('start') && $request->filled('end')) $period = ['start'=>$request->input('start'),'end'=>$request->input('end')];
                        $result = $service->queryAssuresOverPlafond($percent, $period);
                        break;
                    default:
                        // fallback to generic handler
                        $result = $service->handle($message, $user);
                }
            } else {
                // default generic handler - passer le system prompt et l'historique si fournis
                // Note: le 3ème paramètre est $attachPdf (bool), donc on doit le spécifier
                $result = $service->handle($message, $user, true, $systemPrompt, $history);
            }

            // If client requested pagination, slice from full_rows (preferred) or from rows
            if ($offset > 0 || $limit > 0) {
                $full = [];
                if (isset($result['full_rows']) && is_array($result['full_rows'])) $full = $result['full_rows'];
                elseif (isset($result['rows']) && is_array($result['rows'])) $full = $result['rows'];

                $total = count($full);
                $slice = array_slice($full, $offset, $limit);

                $out = $result;
                $out['rows'] = $slice;
                // keep full_rows for client if needed
                $out['full_rows'] = $full;
                $out['total_rows'] = $total;
                $out['has_more'] = ($offset + count($slice)) < $total;

                return response()->json($out);
            }

            return response()->json($result);
        } catch (Throwable $e) {
            // Log the exception for server-side debugging
            Log::error('SogemadAiController query error: '.$e->getMessage(), ['exception' => $e]);

            // Return a JSON error response (no HTML)
            return response()->json([
                'error' => 'Erreur interne du serveur',
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }


    /**
     * Retourne les médicaments les plus prescrits sur une période donnée (mois courant par défaut)
     */
    public function medicamentsPlusPrescrits(Request $request)
    {
        $start = $request->input('start');
        $end = $request->input('end');
        $limit = (int)($request->input('limit', 20));
        if (!$start || !$end) {
            $today = new \DateTime();
            $start = $today->format('Y-m-01');
            $end = $today->format('Y-m-t');
        }
        try {
            $service = new \App\Services\SogemadAiService();
            $result = $service->queryMedicamentsPlusPrescrits($start, $end, $limit);
            return response()->json($result);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Erreur interne du serveur',
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Médicaments les plus vendus en pharmacie sur une période, avec filtrage par quantité minimale.
     * Body attendu : { start: 'YYYY-MM-DD', end: 'YYYY-MM-DD', limit?: int, min_qty?: int }
     */
    public function medicamentsPlusVendus(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date',
            'limit' => 'nullable|integer|min:1',
            'min_qty' => 'nullable|integer|min:0'
        ]);

        $start = $request->input('start');
        $end = $request->input('end');
        $limit = (int)$request->input('limit', 10);
        $minQty = (int)$request->input('min_qty', 0);

        try {
            $service = new \App\Services\SogemadAiService();
            $result = $service->queryMedicamentsPlusVendus($start, $end, $limit, $minQty);
            return response()->json($result);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Erreur interne du serveur',
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Export CSV combinant gros consommateurs et leurs médicaments associés (prix, quantité prescrite).
     * Body: { start: 'YYYY-MM-DD', end: 'YYYY-MM-DD', montant_min?: float, limit?: int, sans_pathologie?: bool }
     */
    public function exportGrosConsommateursPharmacie(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date',
            'montant_min' => 'nullable|numeric',
            'limit' => 'nullable|integer|min:1',
            'sans_pathologie' => 'nullable|boolean',
        ]);

        $start = $request->input('start');
        $end = $request->input('end');
        $montantMin = (float)$request->input('montant_min', 200000);
        $limit = (int)$request->input('limit', 100);
        $sansPatho = (bool)$request->input('sans_pathologie', false);

        try {
            $service = new SogemadAiService();
            $result = $sansPatho
                ? $service->queryGrosConsommateursPharmacieParMontantSansPathologie($start, $end, $montantMin, $limit)
                : $service->queryGrosConsommateursPharmacieParMontant($start, $end, $montantMin, $limit);

            $familles = $result['rows'] ?? [];
            $medocs = $result['medicaments'] ?? [];

            $filename = 'gros_consommateurs_' . $start . '_' . $end . '.csv';
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            return response()->streamDownload(function () use ($familles, $medocs) {
                $out = fopen('php://output', 'w');

                // Section familles
                fputcsv($out, ['Section', 'Matricule', 'Nom assuré', 'Client', 'Montant SOGEMAD', 'Numéro famille']);
                foreach ($familles as $row) {
                    fputcsv($out, [
                        'Famille',
                        $row['matricule'] ?? '',
                        $row['nomassure'] ?? '',
                        $row['nomcli'] ?? ($row['numcli'] ?? ''),
                        $row['MTSOGEMAD'] ?? '',
                        $row['numfam'] ?? '',
                    ]);
                }

                // Séparateur visuel
                fputcsv($out, []);

                // Section médicaments
                fputcsv($out, ['Section', 'Médicament', 'Prix unitaire (pu)', 'Quantité prescrite']);
                foreach ($medocs as $med) {
                    fputcsv($out, [
                        'Médicament',
                        $med['pr_nom'] ?? '',
                        $med['pu'] ?? '',
                        $med['qte'] ?? '',
                    ]);
                }

                fclose($out);
            }, $filename, $headers);
        } catch (Throwable $e) {
            Log::error('Export gros consommateurs pharmacie error: '.$e->getMessage(), ['exception' => $e]);
            return response()->json([
                'error' => 'Erreur interne du serveur',
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Médicaments les plus utilisés par assurés sur une période.
     * Body attendu : { start: 'YYYY-MM-DD', end: 'YYYY-MM-DD', limit?: int, matricule?: string, nomcli?: string }
     */
    public function medicamentsPlusUtilises(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date',
            'limit' => 'nullable|integer|min:1',
            'matricule' => 'nullable|string',
            'nomcli' => 'nullable|string'
        ]);

        $start = $request->input('start');
        $end = $request->input('end');
        $limit = (int)$request->input('limit', 20);
        $matricule = $request->input('matricule');
        $nomcli = $request->input('nomcli');

        try {
            $service = new \App\Services\SogemadAiService();
            $result = $service->queryMedicamentsPlusUtilises($start, $end, $limit, $matricule, $nomcli);
            return response()->json($result);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Erreur interne du serveur',
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Prestataires ayant prescrit LERIN par période.
     * Body attendu : { start: 'YYYY-MM-DD', end: 'YYYY-MM-DD', limit?: int }
     */
    public function prestatairesLerinParPeriode(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date',
            'limit' => 'nullable|integer|min:1'
        ]);

        $start = $request->input('start');
        $end = $request->input('end');
        $limit = (int)$request->input('limit', 50);

        try {
            $service = new \App\Services\SogemadAiService();
            $result = $service->queryPrestatairesLerinParPeriode($start, $end, $limit);
            return response()->json($result);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Erreur interne du serveur',
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Enfants ayant utilisé LERIN par prestataire par période.
     * Body attendu : { start: 'YYYY-MM-DD', end: 'YYYY-MM-DD', limit?: int }
     */
    public function enfantsLerinParPrestataire(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date',
            'limit' => 'nullable|integer|min:1'
        ]);

        $start = $request->input('start');
        $end = $request->input('end');
        $limit = (int)$request->input('limit', 100);

        try {
            $service = new \App\Services\SogemadAiService();
            $result = $service->queryEnfantsLerinParPrestataire($start, $end, $limit);
            return response()->json($result);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Erreur interne du serveur',
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Bons annulés par prestataires sur une période.
     * Body attendu : { start: 'YYYY-MM-DD', end: 'YYYY-MM-DD', limit?: int }
     */
    public function bonsAnnulesParPrestataire(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date',
            'limit' => 'nullable|integer|min:1'
        ]);

        $start = $request->input('start');
        $end = $request->input('end');
        $limit = (int)$request->input('limit', 100);

        try {
            $service = new \App\Services\SogemadAiService();
            $result = $service->queryBonsAnnulesParPrestataire($start, $end, $limit);
            return response()->json($result);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Erreur interne du serveur',
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * État de consommation par famille en pharmacie par période.
     */
    public function consoFamilleParPeriode(Request $request)
    {
        try {
            $validated = $request->validate([
                'start' => 'required|date',
                'end' => 'required|date',
                'limit' => 'nullable|integer|min:1',
            ]);

            $start = $validated['start'];
            $end = $validated['end'];
            $limit = $validated['limit'] ?? 100;

            $service = new SogemadAiService();
            $result = $service->queryConsoFamilleParPeriode($start, $end, $limit);

            return response()->json($result, 200, ['Content-Type' => 'application/json']);
        } catch (\Throwable $e) {
            return response()->json([
                'intent' => 'conso_famille_periode',
                'human' => 'Erreur lors du traitement de la requête.',
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * État de consommation par famille en consultation par société par période.
     */
    public function consoFamilleConsultation(Request $request)
    {
        try {
            $validated = $request->validate([
                'start' => 'required|date',
                'end' => 'required|date',
                'limit' => 'nullable|integer|min:1',
            ]);

            $start = $validated['start'];
            $end = $validated['end'];
            $limit = $validated['limit'] ?? 100;

            $service = new SogemadAiService();
            $result = $service->queryConsoFamilleConsultation($start, $end, $limit);

            return response()->json($result, 200, ['Content-Type' => 'application/json']);
        } catch (\Throwable $e) {
            return response()->json([
                'intent' => 'conso_famille_consultation',
                'human' => 'Erreur lors du traitement de la requête.',
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * État de consommation en prise en charge par famille par période.
     */
    public function consoPrisesCharge(Request $request)
    {
        try {
            $validated = $request->validate([
                'start' => 'required|date',
                'end' => 'required|date',
                'limit' => 'nullable|integer|min:1',
            ]);

            $start = $validated['start'];
            $end = $validated['end'];
            $limit = $validated['limit'] ?? 100;

            $service = new SogemadAiService();
            $result = $service->queryConsoPrisesCharge($start, $end, $limit);

            return response()->json($result, 200, ['Content-Type' => 'application/json']);
        } catch (\Throwable $e) {
            return response()->json([
                'intent' => 'conso_prises_charge',
                'human' => 'Erreur lors du traitement de la requête.',
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Gros consommateurs en pharmacie par montant minimum SANS pathologie déclarée.
     */
    public function grosConsommateursPharmacieParMontantSansPathologie(Request $request)
    {
        try {
            $validated = $request->validate([
                'start' => 'required|date',
                'end' => 'required|date',
                'montant_min' => 'nullable|numeric|min:0',
                'limit' => 'nullable|integer|min:1',
            ]);

            $start = $validated['start'];
            $end = $validated['end'];
            $montantMin = $validated['montant_min'] ?? 200000;
            $limit = $validated['limit'] ?? 100;

            $service = new SogemadAiService();
            $result = $service->queryGrosConsommateursPharmacieParMontantSansPathologie($start, $end, $montantMin, $limit);

            return response()->json($result, 200, ['Content-Type' => 'application/json']);
        } catch (\Throwable $e) {
            return response()->json([
                'intent' => 'gros_consommateurs_pharmacie_par_montant_sans_pathologie',
                'human' => 'Erreur lors du traitement de la requête.',
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Gros consommateurs en pharmacie par montant minimum.
     */
    public function grosConsommateursPharmacieParMontant(Request $request)
    {
        try {
            $validated = $request->validate([
                'start' => 'required|date',
                'end' => 'required|date',
                'montant_min' => 'nullable|numeric|min:0',
                'limit' => 'nullable|integer|min:1',
            ]);

            $start = $validated['start'];
            $end = $validated['end'];
            $montantMin = $validated['montant_min'] ?? 200000;
            $limit = $validated['limit'] ?? 100;

            $service = new SogemadAiService();
            $result = $service->queryGrosConsommateursPharmacieParMontant($start, $end, $montantMin, $limit);

            return response()->json($result, 200, ['Content-Type' => 'application/json']);
        } catch (\Throwable $e) {
            return response()->json([
                'intent' => 'gros_consommateurs_pharmacie_par_montant',
                'human' => 'Erreur lors du traitement de la requête.',
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Fréquence de prises de médicaments en pharmacie par assuré sur une période.
     */
    public function frequencePrisesMedicaments(Request $request)
    {
        try {
            $validated = $request->validate([
                'start' => 'required|date',
                'end' => 'required|date',
                'limit' => 'nullable|integer|min:1',
            ]);

            $start = $validated['start'];
            $end = $validated['end'];
            $limit = $validated['limit'] ?? 100;

            $service = new SogemadAiService();
            $result = $service->queryFrequencePrisesMedicaments($start, $end, $limit);

            return response()->json($result, 200, ['Content-Type' => 'application/json']);
        } catch (\Throwable $e) {
            return response()->json([
                'intent' => 'frequence_prises_medicaments',
                'human' => 'Erreur lors du traitement de la requête.',
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Enfants ayant effectué une consultation prénatale par période.
     */
    public function enfantsConsultationPrenatale(Request $request)
    {
        try {
            $validated = $request->validate([
                'start' => 'required|date',
                'end' => 'required|date',
                'limit' => 'nullable|integer|min:1',
            ]);

            $start = $validated['start'];
            $end = $validated['end'];
            $limit = $validated['limit'] ?? 100;

            $service = new SogemadAiService();
            $result = $service->queryEnfantsConsultationPrenatale($start, $end, $limit);

            return response()->json($result, 200, ['Content-Type' => 'application/json']);
        } catch (\Throwable $e) {
            return response()->json([
                'intent' => 'enfants_consultation_prenatale',
                'human' => 'Erreur lors du traitement de la requête.',
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Centres éditant les bons les nuits.
     */
    public function bonsNuit(Request $request)
    {
        try {
            $validated = $request->validate([
                'start' => 'required|date',
                'end' => 'required|date',
                'limit' => 'nullable|integer|min:1',
            ]);

            $start = $validated['start'];
            $end = $validated['end'];
            $limit = $validated['limit'] ?? 100;

            $service = new SogemadAiService();
            $result = $service->queryBonsNuit($start, $end, $limit);

            return response()->json($result, 200, ['Content-Type' => 'application/json']);
        } catch (\Throwable $e) {
            return response()->json([
                'intent' => 'bons_nuit',
                'human' => 'Erreur lors du traitement de la requête.',
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Debug endpoint: return column listings for 'reglement' and 'banque' tables.
     * Use this to discover real column names for adapting queries.
     */
    public function schema(Request $request)
    {
        try {
            $result = [];
            if (Schema::hasTable('reglement')) {
                $result['reglement'] = Schema::getColumnListing('reglement');
            } else {
                $result['reglement'] = null;
            }

            if (Schema::hasTable('banque')) {
                $result['banque'] = Schema::getColumnListing('banque');
            } else {
                $result['banque'] = null;
            }

            return response()->json(['ok' => true, 'schema' => $result]);
        } catch (Throwable $e) {
            Log::error('SogemadAiController schema error: '.$e->getMessage(), ['exception' => $e]);
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Simple endpoint to send an email (optionally with attachment).
     * Expected payload (multipart/form-data):
     * - to (email, optional, default: sogemad@sogemad.com)
     * - subject (string, required)
     * - message (string, required)
     * - attachment (file, optional)
     */
    public function sendEmail(Request $request)
    {
        $request->validate([
            'to' => 'nullable|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:10240', // 10 MB
        ]);

        $to = $request->input('to') ?: 'sogemad@sogemad.com';
        $subject = $request->input('subject');
        $body = $request->input('message');
        $attachment = $request->file('attachment');

        try {
            Mail::send([], [], function ($mail) use ($to, $subject, $body, $attachment) {
                $mail->to($to)
                    ->subject($subject)
                    ->setBody($body, 'text/plain');

                if ($attachment) {
                    $mail->attach(
                        $attachment->getRealPath(),
                        [
                            'as' => $attachment->getClientOriginalName(),
                            'mime' => $attachment->getMimeType(),
                        ]
                    );
                }
            });

            return response()->json([
                'ok' => true,
                'human' => 'Votre e-mail a été envoyé avec succès à '.$to.'.',
            ]);
        } catch (Throwable $e) {
            Log::error('SogemadAiController sendEmail error: '.$e->getMessage(), ['exception' => $e]);

            return response()->json([
                'ok' => false,
                'error' => 'Erreur lors de l\'envoi de l\'e-mail',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * PoC: return beneficiaries who visited multiple providers in a period.
     * Expected JSON body: { start: 'YYYY-MM-DD', end: 'YYYY-MM-DD' }
     */
    public function multiProviders(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date'
        ]);

        $service = new SogemadAiService();
        $res = $service->queryMultiProviders($request->input('start'), $request->input('end'));
        return response()->json($res);
    }

    /**
     * PoC: return top prestataires by bons between dates.
     * Body: { start, end, limit }
     */
    public function topPrestataires(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date',
            'limit' => 'nullable|integer'
        ]);

        $limit = (int)($request->input('limit') ?: 10);
        $service = new SogemadAiService();
        $res = $service->queryTopPrestataires($request->input('start'), $request->input('end'), $limit);
        return response()->json($res);
    }

    /**
     * PoC: adherent details
     */
    public function adherentDetails(Request $request, $matricule)
    {
        $service = new SogemadAiService();
        $res = $service->queryAdherentDetails($matricule, (int)$request->query('limit', 10));
        return response()->json($res);
    }

    public function consommationTrop(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date',
            'threshold' => 'nullable|integer'
        ]);

        $threshold = (int)($request->input('threshold') ?: 100000);
        $service = new SogemadAiService();
        $res = $service->queryConsommationTrop($request->input('start'), $request->input('end'), $threshold);
        return response()->json($res);
    }

    public function bonsAnnules(Request $request)
    {
        $request->validate(['start' => 'required|date','end' => 'required|date']);
        $service = new SogemadAiService();
        $res = $service->queryBonsAnnules($request->input('start'), $request->input('end'));
        return response()->json($res);
    }

    public function chequesParBanque(Request $request)
    {
        $request->validate(['start' => 'required|date','end' => 'required|date']);
        $service = new SogemadAiService();
        $res = $service->queryChequesByBank($request->input('start'), $request->input('end'));
        return response()->json($res);
    }

    public function siegeSessions(Request $request)
    {
        $request->validate(['start' => 'required|date','end' => 'required|date']);
        $service = new SogemadAiService();
        $res = $service->querySiegeSessions($request->input('start'), $request->input('end'));
        return response()->json($res);
    }

    /**
     * Consommation par actes (types d'actes) pour un prestataire donné
     */
    public function consommationParActesPrestataire(Request $request)
    {
        try {
            $validated = $request->validate([
                'start' => 'required|date',
                'end' => 'required|date',
                'codpresta' => 'required|string|max:10',
                'limit' => 'nullable|integer|min:1',
            ]);

            $start = $validated['start'];
            $end = $validated['end'];
            $codpresta = $validated['codpresta'];
            $limit = $validated['limit'] ?? 100;

            $service = new SogemadAiService();
            $result = $service->queryConsommationParActesPrestataire($start, $end, $codpresta, $limit);

            return response()->json($result, 200, ['Content-Type' => 'application/json']);
        } catch (\Throwable $e) {
            return response()->json([
                'intent' => 'consommation_par_actes_prestataire',
                'human' => 'Erreur lors du traitement de la requête.',
                'rows' => [],
                'reliable' => false,
                'message' => $e->getMessage(),
            ], 500, ['Content-Type' => 'application/json']);
        }
    }

    /**
     * Endpoint pour chargement progressif des données par streaming (SSE)
     * Utilise Server-Sent Events pour envoyer des mises à jour progressives
     */
    public function queryBatchStreaming(Request $request)
    {
        try {
            $validated = $request->validate([
                'intent' => 'required|string',
                'start' => 'nullable|date',
                'end' => 'nullable|date',
                'numcli' => 'nullable|integer',
                'codpresta' => 'nullable|string',
                'codprod' => 'nullable|string',
                'codefiliation' => 'nullable|integer',
                'percent' => 'nullable|numeric',
                'threshold' => 'nullable|integer',
                'days' => 'nullable|integer',
                'hours' => 'nullable|integer',
                'min' => 'nullable|integer',
                'limit' => 'nullable|integer',
            ]);

            $intent = $validated['intent'];
            $start = $validated['start'] ?? date('Y-m-01');
            $end = $validated['end'] ?? date('Y-m-d');
            $numcli = $validated['numcli'] ?? null;
            $codpresta = $validated['codpresta'] ?? null;
            $codprod = $validated['codprod'] ?? null;
            $codefiliation = $validated['codefiliation'] ?? null;

            // Configurer les headers pour Server-Sent Events
            header('Content-Type: text/event-stream');
            header('Cache-Control: no-cache');
            header('Connection: keep-alive');
            header('Access-Control-Allow-Origin: *');

            if (ob_get_level()) {
                ob_end_clean();
            }
            ob_implicit_flush(true);

            $service = new SogemadAiService();
            $sql = null;
            $params = [];
            $batchSize = 500;

            // Router universel pour tous les intents
            switch ($intent) {
                case 'consommation_par_actes_prestataire':
                    if (!$codpresta) throw new \Exception('codpresta required');
                    $sql = "
                        SELECT
                            LEFT(decompt.numbon, 3) AS type_acte,
                            SUM(decompt.montsoin) AS MONTANTSOIN,
                            SUM(decompt.montremb) AS MONTANTREMB,
                            COUNT(*) AS nb_actes
                        FROM decompt
                        WHERE DATE(decompt.datsoin) BETWEEN ? AND ?
                          AND decompt.codpresta = ?
                        GROUP BY LEFT(decompt.numbon, 3)
                        ORDER BY MONTANTSOIN DESC
                    ";
                    $params = [$start, $end, $codpresta];
                    break;

                case 'consommation_par_garantie_prestataire':
                    if (!$numcli || !$codpresta) throw new \Exception('numcli and codpresta required');
                    $sql = "
                        SELECT
                            adherent.nomassure,
                            adherent.numfam,
                            garantie.libgaran,
                            SUM(decompt.montremb) AS MONTCONSO
                        FROM police, adherent, decompt, garantie
                        WHERE police.numcli = ?
                          AND police.polrempl = adherent.polrempl
                          AND adherent.matricule = decompt.matricule
                          AND DATE(decompt.datsoin) BETWEEN ? AND ?
                          AND decompt.codpresta = ?
                          AND decompt.codgaran = garantie.codgaran
                          AND adherent.numembr = 1
                        GROUP BY adherent.numfam, adherent.nomassure, garantie.libgaran
                        ORDER BY MONTCONSO DESC
                    ";
                    $params = [$numcli, $start, $end, $codpresta];
                    break;

                case 'beneficiaires_filiation_produit':
                    if (!$numcli || !$codprod || $codefiliation === null) throw new \Exception('numcli, codprod and codefiliation required');
                    $sql = "
                        SELECT
                            COUNT(DISTINCT adherent.matricule) AS NOMBRE,
                            SUM(decompt.montremb) AS MTREMBOURSE,
                            SUM(decompt.montexcl) AS MTEXCLU
                        FROM police
                        INNER JOIN adherent ON police.polrempl = adherent.polrempl
                        INNER JOIN produit ON police.codprod = produit.codprod
                        LEFT JOIN decompt ON adherent.matricule = decompt.matricule AND DATE(decompt.datsoin) BETWEEN ? AND ?
                        WHERE police.numcli = ?
                          AND police.codprod = ?
                          AND produit.codefiliation = ?
                        GROUP BY police.codprod, produit.codefiliation
                    ";
                    $params = [$start, $end, $numcli, $codprod, $codefiliation];
                    break;

                case 'occurrences_pathologies_client':
                    if (!$numcli) throw new \Exception('numcli required');
                    $sql = "
                        SELECT
                            bon.typat,
                            typathologie.libtypat,
                            COUNT(*) AS occurrences,
                            SUM(decompt.montremb) AS montant_total
                        FROM bon
                        INNER JOIN adherent ON bon.matricule = adherent.matricule
                        INNER JOIN pathologie ON bon.typat = pathologie.typat
                        INNER JOIN typathologie ON pathologie.typat = typathologie.typat
                        INNER JOIN decompt ON bon.numbon = decompt.numbon
                        WHERE adherent.numcli = ?
                          AND adherent.numembr = 1
                          AND DATE(bon.datebon) BETWEEN ? AND ?
                        GROUP BY bon.typat, typathologie.libtypat
                        ORDER BY occurrences DESC
                    ";
                    $params = [$numcli, $start, $end];
                    break;

                case 'consommation_sans_pathologie_mensuelle':
                    $sql = "
                        SELECT
                            YEAR(bon.datebon) AS Annee,
                            MONTH(bon.datebon) AS Mois,
                            COUNT(DISTINCT bon.numbon) AS NB_BONS,
                            COUNT(DISTINCT adherent.matricule) AS NB_ASSURES,
                            SUM(decompt.montremb) AS MONTANT_REMB,
                            SUM(decompt.montsoin) AS MONTANT_SOIN
                        FROM bon
                        INNER JOIN adherent ON bon.matricule = adherent.matricule
                        LEFT JOIN pathologie ON adherent.matricule = pathologie.matricule
                        INNER JOIN decompt ON bon.numbon = decompt.numbon
                        INNER JOIN police ON adherent.polrempl = police.polrempl
                        WHERE pathologie.matricule IS NULL
                          AND DATE(bon.datebon) BETWEEN ? AND ?
                        GROUP BY YEAR(bon.datebon), MONTH(bon.datebon)
                        ORDER BY Annee, Mois
                    ";
                    $params = [$start, $end];
                    break;

                case 'frequence_prises_medicaments':
                    $sql = "
                        SELECT
                            adherent.nomassure,
                            adherent.matricule,
                            COUNT(DISTINCT bon.numbon) AS nombre_bons,
                            COUNT(DISTINCT detailmedics.pr_code) AS nombre_medicaments_differents,
                            SUM(detailmedics.qteserv) AS quantite_totale
                        FROM bon
                        INNER JOIN adherent ON bon.matricule = adherent.matricule
                        INNER JOIN detailmedics ON bon.numbon = detailmedics.numbon
                        WHERE DATE(bon.datebon) BETWEEN ? AND ?
                        GROUP BY adherent.matricule, adherent.nomassure
                        ORDER BY nombre_bons DESC
                    ";
                    $params = [$start, $end];
                    break;

                case 'gros_consommateurs_pharmacie':
                    $montantMin = $validated['threshold'] ?? 200000;
                    $sql = "
                        SELECT
                            adherent.matricule,
                            adherent.nomassure,
                            COUNT(DISTINCT bon.numbon) AS nombre_bons,
                            SUM(decompt.montremb) AS montant_total
                        FROM bon
                        INNER JOIN adherent ON bon.matricule = adherent.matricule
                        INNER JOIN decompt ON bon.numbon = decompt.numbon
                        WHERE DATE(bon.datebon) BETWEEN ? AND ?
                        GROUP BY adherent.matricule, adherent.nomassure
                        HAVING SUM(decompt.montremb) >= ?
                        ORDER BY montant_total DESC
                    ";
                    $params = [$start, $end, $montantMin];
                    break;

                default:
                    echo "data: " . json_encode([
                        'type' => 'error',
                        'message' => "Intent '$intent' non supporté pour le streaming.",
                    ]) . "\n\n";
                    return;
            }

            if (!$sql) {
                echo "data: " . json_encode([
                    'type' => 'error',
                    'message' => "Impossible de générer la requête SQL pour l'intent: $intent",
                ]) . "\n\n";
                return;
            }

            // Générer et envoyer les événements de streaming
            $generator = $service->queryStreamingBatches($sql, $params, $batchSize);

            foreach ($generator as $event) {
                echo "data: " . $event . "\n\n";
                flush();
            }

        } catch (\Throwable $e) {
            echo "data: " . json_encode([
                'type' => 'error',
                'message' => $e->getMessage(),
            ]) . "\n\n";
        }
    }
}
