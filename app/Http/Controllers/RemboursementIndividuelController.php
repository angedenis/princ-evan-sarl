<?php

namespace App\Http\Controllers;

use App\Services\ErreurFacturation;
use App\Services\RemboursementIndividuel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Page « Remboursement individuel » : dépôt mensuel de l'assuré, saisie des actes, suivi et paiement.
 * Les erreurs métier sont renvoyées en JSON (message + code HTTP) ; les écrans en HTML partiel.
 */
class RemboursementIndividuelController extends Controller
{
    private const VUES = 'ajax/_siege/service_sinistre/remboursement_individuel/';

    private function service(): RemboursementIndividuel
    {
        return new RemboursementIndividuel();
    }

    private function utilisateur(): array
    {
        return (array) session()->get('userdata');
    }

    private function erreur(ErreurFacturation $e)
    {
        return response()->json(['message' => $e->getMessage()], $e->statut());
    }

    /** Page principale (appelée par dashboard::appelle_page). */
    public function page(string $bandeau = 'Remboursement individuel')
    {
        $s = $this->service();
        $profil = (string) ($this->utilisateur()['user_profil'] ?? '');

        return view(self::VUES.'form', [
            'bandeau'    => $bandeau,
            'compteurs'  => $s->compteurs(),
            'periodes'   => $s->periodes_autorisees(),
            'statuts'    => RemboursementIndividuel::STATUTS,
            // La comptabilité arrive sur les dossiers à payer
            'onglet'     => $profil === RemboursementIndividuel::PROFIL_CAISSE ? 'suivi' : 'depot',
            'statut_defaut' => $profil === RemboursementIndividuel::PROFIL_CAISSE ? 'valide' : '',
        ]);
    }

    public function rechercher_assures(Request $req)
    {
        try {
            return response()->json(['assures' => $this->service()->rechercher_assures((string) $req->input('texte'))]);
        } catch (ErreurFacturation $e) {
            return $this->erreur($e);
        }
    }

    public function famille(Request $req)
    {
        try {
            $s = $this->service();
            return view(self::VUES.'_famille', [
                'f'        => $s->famille((string) $req->input('matricule')),
                'periodes' => $s->periodes_autorisees(),
                'medecins' => DB::table('medecin')->where('codpresta', '1')->orderBy('nomedecin')->get(['codmed', 'nomedecin']),
                'medecin_defaut' => DB::table('recepsin')->where('remboursement_individuel', 1)->where('codmed', '>', 0)->orderByDesc('datcrea')->value('codmed'),
            ]);
        } catch (ErreurFacturation $e) {
            return $this->erreur($e);
        }
    }

    public function ouvrir(Request $req)
    {
        try {
            $r = $this->service()->ouvrir_dossier(
                (string) $req->input('matricule'),
                (string) $req->input('periode'),
                (string) $req->input('date_depot'),
                (int) $req->input('codmed'),
                $req->boolean('complementaire'),
                (string) ($this->utilisateur()['user_name'] ?? '')
            );
            return response()->json([
                'numrecep' => $r->numrecep,
                'message'  => $r->repris ? 'Le dossier de ce mois existait déjà : il est repris.' : 'Dossier ouvert.',
            ]);
        } catch (ErreurFacturation $e) {
            return $this->erreur($e);
        }
    }

    public function dossier(Request $req)
    {
        try {
            return $this->vue_dossier($this->service()->dossier((string) $req->input('numrecep')));
        } catch (ErreurFacturation $e) {
            return $this->erreur($e);
        }
    }

    public function ajouter_acte(Request $req)
    {
        return $this->action(fn ($s) => $s->ajouter_bon((string) $req->input('numrecep'), $req->all(), (string) ($this->utilisateur()['user_name'] ?? '')));
    }

    public function supprimer_acte(Request $req)
    {
        return $this->action(fn ($s) => $s->supprimer_bon((string) $req->input('numrecep'), (int) $req->input('id')));
    }

    public function cloturer(Request $req)
    {
        return $this->action(fn ($s) => $s->cloturer((string) $req->input('numrecep')));
    }

    public function rouvrir(Request $req)
    {
        return $this->action(fn ($s) => $s->rouvrir((string) $req->input('numrecep')));
    }

    public function supprimer_dossier(Request $req)
    {
        try {
            $this->service()->supprimer_dossier((string) $req->input('numrecep'));
            return response()->json(['message' => 'Dossier supprimé.']);
        } catch (ErreurFacturation $e) {
            return $this->erreur($e);
        }
    }

    public function suivi(Request $req)
    {
        $s = $this->service();
        return view(self::VUES.'_suivi', [
            'dossiers'  => $s->liste($req->only(['statut', 'periode', 'texte']), (int) $req->input('page', 1)),
            'compteurs' => $s->compteurs($req->only(['periode', 'texte'])),
        ]);
    }

    /* ------------------------------------------------------------------ */

    private function action(callable $traitement)
    {
        try {
            return $this->vue_dossier($traitement($this->service()));
        } catch (ErreurFacturation $e) {
            return $this->erreur($e);
        }
    }

    private function vue_dossier(object $d)
    {
        $s = $this->service();
        $garanties = [];
        if ($d->modifiable && $d->famille) {
            // Une liste de garanties par produit (les membres d'une famille partagent souvent le même)
            foreach ($d->famille->membres->unique('codprod') as $m) {
                $garanties[$m->codprod] = $s->garanties($m->matricule)->map(fn ($g) => [
                    'c' => $g->codgaran, 'l' => $g->libgaran, 't' => $g->codtypgar, 'n' => $g->libtypgar, 'x' => (int) $g->tauxpol,
                ])->values();
            }
        }

        return view(self::VUES.'_dossier', [
            'd'           => $d,
            'garanties'   => $garanties,
            'motifs'      => $d->modifiable ? DB::table('motifs_rejet')->orderBy('libelle_motif')->get(['code_motif', 'libelle_motif']) : collect(),
            'affections'  => $d->modifiable ? DB::table('affection')->orderBy('libaff')->get(['codeaff', 'libaff']) : collect(),
            'peut_payer'  => RemboursementIndividuel::est_profil_caisse($this->utilisateur()['user_profil'] ?? ''),
            'medecin'     => $d->codmed ? DB::table('medecin')->where('codmed', $d->codmed)->value('nomedecin') : null,
        ]);
    }
}
