<?php

namespace App\Http\Controllers;

use App\Services\Caisse;
use App\Services\ErreurFacturation;
use App\Services\RemboursementIndividuel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Page « Caisse » : entrées, sorties, journal du jour et fonds maladie des sociétés.
 * Les erreurs métier sont renvoyées en JSON (message + code HTTP), les écrans en HTML partiel.
 */
class CaisseController extends Controller
{
    private const VUES = 'ajax/_siege/service_comptabilite/encaissement/';

    private function service(): Caisse
    {
        return new Caisse();
    }

    private function utilisateur(): array
    {
        return (array) session()->get('userdata');
    }

    private function login(): string
    {
        return (string) ($this->utilisateur()['user_name'] ?? '');
    }

    private function erreur(ErreurFacturation $e)
    {
        return response()->json(['message' => $e->getMessage()], $e->statut());
    }

    private function date_valide(?string $date, string $defaut): string
    {
        return $date && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) && strtotime($date) ? $date : $defaut;
    }

    /** Page principale (appelée par dashboard::appelle_page, cas « encaissements »). */
    public function page(string $bandeau = 'Caisse', string $numero_operation = '')
    {
        $s = $this->service();
        $aujourdhui = date('Y-m-d');

        return view(self::VUES.'form_encaissement', [
            'bandeau'          => $bandeau,
            'operations'       => $s->operations(),
            'modes'            => $s->modes(),
            'branches'         => DB::table('branche')->orderBy('codbranche')->get(['codbranche', 'libranche']),
            'societes'         => $s->societes(),
            'banques'          => DB::table('banque')->orderBy('libbanq')->get(['codbanq', 'libbanq']),
            'solde'            => $s->solde(),
            'totaux'           => $s->totaux_jour($aujourdhui),
            'journal'          => $s->journal($aujourdhui),
            'date_journal'     => $aujourdhui,
            'login'            => $this->login(),
            'profil_caisse'    => Caisse::est_profil_caisse($this->utilisateur()['user_profil'] ?? ''),
            'numero_operation' => $numero_operation,
            'fonds_du'         => date('Y').'-01-01',
            'fonds_au'         => $aujourdhui,
        ]);
    }

    /** Bandeau de chiffres (solde, entrées, sorties) et journal d'une date. */
    public function journal(Request $req)
    {
        $s = $this->service();
        $date = $this->date_valide($req->input('date'), date('Y-m-d'));

        return response()->json([
            'html' => view(self::VUES.'_journal', [
                'journal'       => $s->journal($date),
                'totaux'        => $s->totaux_jour($date),
                'date_journal'  => $date,
                'login'         => $this->login(),
                'profil_caisse' => Caisse::est_profil_caisse($this->utilisateur()['user_profil'] ?? ''),
            ])->render(),
            'chiffres' => view(self::VUES.'_chiffres', [
                'solde'  => $s->solde(),
                'totaux' => $s->totaux_jour(date('Y-m-d')),
            ])->render(),
        ]);
    }

    public function enregistrer(Request $req)
    {
        if ((int) $req->input('codoper') === Caisse::OP_REMBOURSEMENT && $req->input('sens') === 'sortie') {
            return $this->payer_remboursement((string) $req->input('num_reglement'));
        }

        try {
            $r = $this->service()->enregistrer($req->all(), $this->login());
            return response()->json([
                'message'  => 'Opération enregistrée : '.number_format($r->montant, 0, ',', '.').' F CFA.'
                    .($r->facture_creee ? ' Facture '.$r->facture_creee.' créée.' : ''),
                'numenreg' => $r->numenreg,
                // Reçu uniquement pour le règlement prime société
                'recu_url' => \App\Services\Caisse::a_un_recu($r->codoper) ? url('impression_recu_caisse/'.$r->numenreg) : null,
            ]);
        } catch (ErreurFacturation $e) {
            return $this->erreur($e);
        }
    }

    /** Remboursement individuel : le montant vient du règlement choisi, qui est marqué payé avec la sortie de caisse. */
    private function payer_remboursement(string $numregle)
    {
        try {
            $r = (new RemboursementIndividuel())->payer($numregle, $this->utilisateur());
        } catch (ErreurFacturation $e) {
            return $this->erreur($e);
        }
        $this->envoyer_email_operations_caisse((int) $r->montant);

        return response()->json([
            'message'       => 'Remboursement payé : '.number_format($r->montant, 0, ',', '.').' F CFA. Le règlement '.$numregle.' est marqué payé.',
            'numenreg'      => $r->numenreg,
            'recu_url'      => null,
            'quittance_url' => url('imprime_quittance_reglement/'.$numregle),
        ]);
    }

    /** Règlements de remboursement individuel d'un assuré (sortie « Remboursement individuel »). */
    public function remboursements(Request $req)
    {
        try {
            return response()->json([
                'html' => view(self::VUES.'_remboursements', [
                    'r' => (new RemboursementIndividuel())->reglements_assure((string) $req->input('matricule')),
                ])->render(),
            ]);
        } catch (ErreurFacturation $e) {
            return $this->erreur($e);
        }
    }

    public function annuler(Request $req)
    {
        try {
            $r = $this->service()->annuler(
                (string) $req->input('numenreg'),
                (string) $req->input('motif'),
                $this->login(),
                (string) ($this->utilisateur()['user_profil'] ?? '')
            );
            return response()->json([
                'message' => 'Reçu annulé ('.number_format($r->montant, 0, ',', '.').' F CFA).',
            ]);
        } catch (ErreurFacturation $e) {
            return $this->erreur($e);
        }
    }

    /** Situation d'une société pendant la saisie : fonds maladie et factures non réglées. */
    public function societe(Request $req)
    {
        $s = $this->service();
        $societe = $s->societe(trim((string) $req->input('numcli')));
        if (!$societe) {
            return response()->json(['message' => 'Société introuvable.'], 404);
        }
        $factures = $s->factures_ouvertes($societe->numcli);

        return response()->json([
            'html'     => view(self::VUES.'_societe', ['fonds' => $s->fonds_societe($societe), 'factures' => $factures])->render(),
            'factures' => $factures,
        ]);
    }

    /** Onglet « Fonds maladie » : situation de chaque société sur la période. */
    public function fonds(Request $req)
    {
        $du = $this->date_valide($req->input('du'), date('Y').'-01-01');
        $au = $this->date_valide($req->input('au'), date('Y-m-d'));
        if ($du > $au) {
            return response()->json(['message' => 'La date de début doit précéder la date de fin.'], 422);
        }

        return response()->json([
            'html' => view(self::VUES.'_fonds', ['fonds' => $this->service()->fonds_societes($du, $au), 'du' => $du, 'au' => $au])->render(),
        ]);
    }

    /** Relevé mois par mois du fonds d'une société. */
    public function releve(Request $req)
    {
        try {
            $du = $this->date_valide($req->input('du'), date('Y').'-01-01');
            $au = $this->date_valide($req->input('au'), date('Y-m-d'));
            return response()->json([
                'html' => view(self::VUES.'_releve', ['r' => $this->service()->releve_fonds((int) $req->input('numcli'), $du, $au)])->render(),
            ]);
        } catch (ErreurFacturation $e) {
            return $this->erreur($e);
        }
    }

    /** Même e-mail que l'ancien remboursement individuel par la caisse : opérations de caisse de la journée. */
    private function envoyer_email_operations_caisse(int $montant): void
    {
        try {
            $operations = (new \App\Models\All_model())->les_operations_encaissement_de_la_journee(date('Y-m-d'));
            $lignes = '';
            $entrees = 0;
            $sorties = 0;
            foreach ($operations as $op) {
                $entree = $op->action == 'enc' ? (int) $op->mtpreleve : 0;
                $sortie = $op->action == 'sortie' ? (int) $op->mtpreleve : 0;
                $entrees += $entree;
                $sorties += $sortie;
                $lignes .= "<tr style='font-size: 10pt;'><td>".e($op->libel.' / '.$op->ndest)."</td>"
                    ."<td><span style='color: green;'><strong>".($entree ? '+'.number_format($entree, 0, ',', '.') : '')."</strong></span></td>"
                    ."<td><span style='color: red;'><strong>".($sortie ? '-'.number_format($sortie, 0, ',', '.') : '')."</strong></span></td></tr>";
            }

            $contenu = [
                'title' => '',
                'body'  => "<br><span style='font-size: 12pt;'><strong>REGLEMENT DE REMBOURSEMENT INDIVIDUEL : ".number_format($montant, 0, ',', '.')." F.CFA</strong>, le ".date_fr(date('Y-m-d'))." à ".date('H:i').".</span><br><br>
                    <span style='font-size: 12pt;'>Ci-dessous toutes les opérations de la journée :</span>
                    <table border='1' style='font-size: 12pt; width: 100%; border-collapse: collapse;'>
                        <tr style='background: #031a47; color: white;'><td>OPERATIONS</td><td>ENTREES (F.CFA)</td><td>SORTIES (F.CFA)</td></tr>
                        {$lignes}
                        <tr><td><strong>TOTAUX</strong></td><td style='color: green;'><strong>+".number_format($entrees, 0, ',', '.')."</strong></td><td style='color: red;'><strong>-".number_format($sorties, 0, ',', '.')."</strong></td></tr>
                        <tr style='background: #031a47; color: white;'><td>BILAN DES OPERATIONS</td><td colspan='2'><center>".number_format($entrees - $sorties, 0, ',', '.')." F.CFA</center></td></tr>
                    </table><br>-----<br>
                    <div style='color: #073460; font-size: 8pt;'>Cet e-mail est envoyé de manière automatique. Il n'est donc pas possible d'y répondre en retour.</div>",
            ];
            $_SESSION['objet'] = 'SOGEMAD : NOUVELLE OPERATION DE CAISSE';
            \Mail::to('lukdio@caresogemad.net')->send(new \App\Mail\ContactMail($contenu));
            \Mail::to('noreply@sogemadgestion.com')->send(new \App\Mail\ContactMail($contenu));
        } catch (\Throwable $e) {
            // Le paiement est enregistré : un échec d'envoi ne doit pas l'annuler
            Log::warning('Remboursement individuel : e-mail caisse non envoyé', ['message' => $e->getMessage()]);
        }
    }
}
