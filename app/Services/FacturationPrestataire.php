<?php

namespace App\Services;

use App\Models\All_model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Facturation mensuelle des prestataires, appuyée sur facture_presta + facture_presta_bons.
 *
 * Principes :
 *  - Une seule description des types de facture (TYPES) au lieu de cinq blocs if copiés-collés.
 *  - Les bons à facturer sont relus en base au moment de la validation : plus de données gardées en session.
 *  - Un bon ne peut appartenir qu'à une facture (index unique source + numbon dans facture_presta_bons).
 *  - La validation est faite en une transaction, sous verrou : un double clic ne crée pas deux factures.
 *  - Le bordereau se réimprime à partir de l'id de la facture, à tout moment.
 *
 * Factures de l'ancien circuit : leurs bons ne sont pas dans facture_presta_bons. Les bons déjà
 * réceptionnés sont écartés parce qu'ils figurent dans decompt (voir All_model::filtre_bons_non_factures).
 * Une période qui a une ligne recepsin « historique » (typfact 4, sans id_facture) pour ce type :
 *  - cliniques, hôpitaux et cabinets dentaires (CENTRES) : fermée seulement tant que cette facture n'est pas réceptionnée
 *    (ses bons ne sont pas encore dans decompt) ; ensuite les bons retardataires du mois sont facturables ;
 *  - autres prestataires : fermée, comme avant (voir filtre_historique dans TYPES).
 */
class FacturationPrestataire
{
    /** Profils prestataires (user_profil_id) */
    public const PHARMACIE = '12';
    public const CLINIQUE  = '13';
    public const HOPITAL   = '14';
    public const OPTIQUE   = '16';
    public const DENTAIRE  = '17';

    /** Centres autorisés à facturer un bon retardataire d'un mois déjà facturé. */
    public const CENTRES = [self::CLINIQUE, self::HOPITAL, self::DENTAIRE];

    /**
     * Types de facture par profil.
     * Les morceaux SQL (prischar / pharmacie) sont écrits ici en dur : jamais de valeur venant du navigateur.
     * filtre_historique : colonnes recepsin qui identifiaient ce type dans l'ancien circuit
     * ([] = toute facture de la période ; null = pas de contrôle par période, cas de l'optique
     * qui marquait déjà chaque demande facturée dans codevaldemande).
     */
    private const TYPES = [
        'facturation_externe' => [
            'profils'           => [self::CLINIQUE, self::HOPITAL],
            'type_facture'      => 'actes_externes',
            'libelle'           => ' DES ACTES EXTERNES',
            'libelle_pdf'       => 'FACTURE DES ACTES EXTERNES',
            'type'              => 1,
            'complement'        => 0,
            'acte_interne'      => '',
            'requetes'          => ['consultation', ['prischar', ' AND natpch NOT IN (1, 2, 4) '], 'analyse_radio'],
            'filtre_historique' => ['type' => 1],
        ],
        'facturation_interne' => [
            'profils'           => [self::CLINIQUE, self::HOPITAL],
            'type_facture'      => 'actes_internes',
            'libelle'           => ' DES ACTES INTERNES',
            'libelle_pdf'       => 'FACTURE DES ACTES INTERNES',
            'type'              => 2,
            'complement'        => 0,
            'acte_interne'      => 'oui',
            'requetes'          => [['prischar', ' AND natpch IN (1, 2, 4) ']],
            'filtre_historique' => ['type' => 2],
        ],
        'bon_complementaires' => [
            'profils'           => [self::PHARMACIE],
            'type_facture'      => 'pharmacie_complementaire',
            'libelle'           => ' DES BONS COMPLEMENTAIRES',
            'libelle_pdf'       => 'FACTURE DES BONS COMPLEMENTAIRES',
            'type'              => 0,
            'complement'        => 1,
            'acte_interne'      => '',
            'requetes'          => [['pharmacie', ' AND complementaire = 1 ']],
            'filtre_historique' => ['complement' => 1],
        ],
        'bon_non_complementaires' => [
            'profils'           => [self::PHARMACIE],
            'type_facture'      => 'pharmacie_simple',
            'libelle'           => ' DES BONS SIMPLES',
            'libelle_pdf'       => 'FACTURE DES BONS NON COMPLEMENTAIRES',
            'type'              => 0,
            'complement'        => 0,
            'acte_interne'      => '',
            'requetes'          => [['pharmacie', ' AND complementaire = 0 ']],
            'filtre_historique' => ['complement' => 0],
        ],
        'optique' => [
            'profils'           => [self::OPTIQUE],
            'type_facture'      => 'optique',
            'libelle'           => '',
            'libelle_pdf'       => "FACTURE DES PRISES EN CHARGE D'OPTIQUE",
            'type'              => 0,
            'complement'        => 0,
            'acte_interne'      => '',
            'requetes'          => [['prischar', ' AND natpch = 3 ']],
            'filtre_historique' => null,
        ],
        'dentaire' => [
            'profils'           => [self::DENTAIRE],
            'type_facture'      => 'dentaire',
            'libelle'           => '',
            'libelle_pdf'       => 'FACTURE DES ACTES EXTERNES',
            'type'              => 0,
            'complement'        => 0,
            'acte_interne'      => '',
            'requetes'          => ['consultation', ['prischar', ' AND natpch = 8 ']],
            'filtre_historique' => [],
        ],
    ];

    private All_model $all_model;

    public function __construct(?All_model $all_model = null)
    {
        $this->all_model = $all_model ?? new All_model();
    }

    /* ------------------------------------------------------------------ */
    /*  Contexte : quel prestataire, quel profil                          */
    /* ------------------------------------------------------------------ */

    /**
     * Prestataire facturé et son profil.
     * - Agent (user_codpresta = '1') : le prestataire choisi dans la requête.
     * - Prestataire connecté : toujours le sien (le codpresta envoyé par le navigateur est ignoré).
     */
    public function contexte(array $userdata, ?string $codpresta_demande): array
    {
        $codpresta_connecte = trim((string) ($userdata['user_codpresta'] ?? ''));
        $est_agent = $codpresta_connecte === '1';

        $codpresta = $est_agent ? trim((string) $codpresta_demande) : $codpresta_connecte;
        if ($codpresta === '') {
            throw new ErreurFacturation($est_agent ? 'Sélectionnez un prestataire.' : 'Session expirée, reconnectez-vous.', 422);
        }

        $presta = DB::table('presta')->where('codpresta', $codpresta)->first();
        if (!$presta) {
            throw new ErreurFacturation('Prestataire introuvable.', 404);
        }

        $profil = $est_agent ? $this->profil_du_prestataire($presta) : (string) ($userdata['user_profil'] ?? '');

        return [
            'est_agent'     => $est_agent,
            'codpresta'     => (string) $presta->codpresta,
            'nompresta'     => (string) ($presta->nompresta ?? ''),
            'facture_email' => (string) ($presta->facture_email ?? '0'),
            'profil'        => $profil,
        ];
    }

    private function profil_du_prestataire(object $presta): string
    {
        $profil = DB::table('user')
            ->where('user_codpresta', $presta->codpresta)
            ->whereIn('user_profil_id', [12, 13, 14, 16, 17])
            ->value('user_profil_id');

        if ($profil !== null) {
            return (string) $profil;
        }

        $codtypets = (int) ($presta->codtypets ?? 0);
        if (strtoupper(substr($presta->codpresta, -1)) === 'P' || $codtypets === 5) {
            return self::PHARMACIE;
        }

        return $codtypets === 2 ? self::HOPITAL : ($codtypets === 1 ? self::CLINIQUE : '0');
    }

    /**
     * Type de facture demandé, vérifié contre le profil.
     * Optique et dentaire n'ont qu'un type : on le déduit du profil (l'écran agent envoie « dentaire_optique »).
     */
    public function type(array $contexte, ?string $type_demande): array
    {
        $cle = trim((string) $type_demande);

        if ($contexte['profil'] === self::OPTIQUE)  { $cle = 'optique'; }
        if ($contexte['profil'] === self::DENTAIRE) { $cle = 'dentaire'; }

        $type = self::TYPES[$cle] ?? null;
        if ($type === null || !in_array($contexte['profil'], $type['profils'], true)) {
            throw new ErreurFacturation('Type de facturation non valable pour ce prestataire.', 422);
        }

        return ['cle' => $cle] + $type;
    }

    /**
     * Années proposées par le formulaire de facturation (règle inchangée) :
     * l'année en cours, ou l'année précédente en janvier ; l'optique a aussi l'année précédente.
     */
    public function annees_autorisees(?string $profil = null, ?\DateTimeInterface $aujourdhui = null): array
    {
        $aujourdhui = $aujourdhui ?? new \DateTimeImmutable();
        $annee = (int) $aujourdhui->format('Y');

        if ($aujourdhui->format('m') === '01') {
            return [(string) ($annee - 1)];
        }

        return $profil === self::OPTIQUE ? [(string) $annee, (string) ($annee - 1)] : [(string) $annee];
    }

    /** Période AAAA-MM vérifiée (pas de mois futur ; année limitée comme dans le formulaire si un profil est donné). */
    public function periode(?string $annee, ?string $mois, ?string $profil = null): string
    {
        $annee = trim((string) $annee);
        $mois = str_pad(trim((string) $mois), 2, '0', STR_PAD_LEFT);

        if (!preg_match('/^\d{4}$/', $annee) || !preg_match('/^(0[1-9]|1[0-2])$/', $mois)) {
            throw new ErreurFacturation('Choisissez un mois et une année valables.', 422);
        }

        $periode = $annee.'-'.$mois;
        if ($periode > date('Y-m')) {
            throw new ErreurFacturation('On ne peut pas facturer un mois à venir.', 422);
        }

        if ($profil !== null && !in_array($annee, $this->annees_autorisees($profil), true)) {
            throw new ErreurFacturation('La facturation n\'est pas ouverte pour l\'année '.$annee.'.', 422);
        }

        return $periode;
    }

    /** Période déjà au format AAAA-MM (envoyée par l'écran de validation). */
    public function periode_texte(?string $periode, ?string $profil = null): string
    {
        [$annee, $mois] = array_pad(explode('-', trim((string) $periode), 2), 2, '');

        return $this->periode($annee, $mois, $profil);
    }

    /* ------------------------------------------------------------------ */
    /*  Lecture                                                           */
    /* ------------------------------------------------------------------ */

    /**
     * Ligne recepsin de l'ancien circuit qui ferme déjà cette période pour ce type, ou null.
     * Voir filtre_historique dans TYPES.
     */
    public function facture_historique(array $contexte, array $type, string $periode): ?object
    {
        if ($type['filtre_historique'] === null) {
            return null;
        }

        return DB::table('recepsin')
            ->where('codpresta', $contexte['codpresta'])
            ->where('periodconso', $periode)
            ->where('typfact', 4)
            ->whereNull('id_facture')
            ->where($type['filtre_historique'])
            // Centres : une ancienne facture déjà réceptionnée ne ferme plus le mois (ses bons sont dans decompt)
            ->when(in_array($contexte['profil'], self::CENTRES, true), fn ($q) => $q->where(fn ($q) => $q->whereNull('traite')->orWhere('traite', '!=', 1)))
            ->orderBy('numrecep')
            ->first(['numrecep', 'refact', 'numregle', 'datfact', 'traite']);
    }

    /**
     * Bons pas encore facturés (les requêtes excluent ceux déjà présents dans facture_presta_bons).
     * Vide si la période a déjà été facturée dans l'ancien circuit.
     */
    public function bons_a_facturer(array $contexte, array $type, string $periode): Collection
    {
        if ($this->facture_historique($contexte, $type, $periode) !== null) {
            return collect();
        }

        $bons = collect();

        foreach ($type['requetes'] as $requete) {
            [$nom, $suite] = is_array($requete) ? $requete : [$requete, null];

            $resultat = match ($nom) {
                'consultation'  => $this->all_model->facture_bons_consultation($contexte['codpresta'], $periode, true),
                'prischar'      => $this->all_model->facture_prises_charge($contexte['codpresta'], $periode, $suite, $contexte['profil'], true),
                'analyse_radio' => $this->all_model->facture_pch_analyse_radio($contexte['codpresta'], $periode, true),
                'pharmacie'     => $this->all_model->facture_bons_pharmacie($contexte['codpresta'], $periode, $suite, true),
            };

            $bons = $bons->concat($resultat);
        }

        // Un même bon ne doit apparaître qu'une fois (sécurité si deux requêtes se recouvrent)
        return $bons
            ->unique(fn ($b) => $b->source.'|'.$b->numbon)
            ->sortBy([['numcli', 'asc'], ['datebon', 'asc']])
            ->values();
    }

    public function factures_deposees(array $contexte, array $type, string $periode): Collection
    {
        return collect($this->all_model->factures_deposees($contexte['codpresta'], $periode, $type['type_facture']));
    }

    /* ------------------------------------------------------------------ */
    /*  Validation                                                        */
    /* ------------------------------------------------------------------ */

    /**
     * Crée la facture, ses lignes recepsin (une par société) et rattache chaque bon.
     *
     * @param array|null $bons_vus   bons affichés à l'écran [{source, numbon}] ; null = facturer tous les bons restants
     * @param int|null   $montant_vu total affiché à l'écran (contrôle)
     * @return object    la facture créée (id, numero, montant, numeros_reglement, numrecep)
     */
    public function valider(array $contexte, array $type, string $periode, string $refact, ?array $bons_vus, ?int $montant_vu, string $utilisateur): object
    {
        $refact = trim($refact);
        if ($refact === '' || mb_strlen($refact) > 60) {
            throw new ErreurFacturation('Saisissez le numéro de votre facture (60 caractères au plus).', 422);
        }

        // Un seul enregistrement de facture à la fois : protège contre le double clic
        // et contre les numéros generer_code() tirés en même temps par deux prestataires.
        $verrou = Cache::lock('facturation_mensuelle_validation', 60);

        if (!$verrou->block(15)) {
            throw new ErreurFacturation('Une autre facture est en cours d\'enregistrement. Réessayez dans quelques secondes.', 423);
        }

        try {
            return DB::transaction(function () use ($contexte, $type, $periode, $refact, $bons_vus, $montant_vu, $utilisateur) {
                $historique = $this->facture_historique($contexte, $type, $periode);
                if ($historique !== null) {
                    throw new ErreurFacturation(
                        'Cette période a déjà été facturée (facture n° '.($historique->refact ?: $historique->numrecep).')'
                        .(in_array($contexte['profil'], self::CENTRES, true) ? ' et cette facture n\'a pas encore été réceptionnée par SOGEMAD. Les bons restants pourront être facturés après sa réception.' : '.'),
                        409
                    );
                }

                if (DB::table('facture_presta')->where('codpresta', $contexte['codpresta'])->where('refact', $refact)->exists()) {
                    throw new ErreurFacturation("Vous avez déjà déposé une facture n° {$refact}. Utilisez un autre numéro.", 409);
                }

                // Bons relus en base maintenant : un bon annulé ou déjà facturé entre-temps n'est pas repris
                $disponibles = $this->bons_a_facturer($contexte, $type, $periode)->keyBy(fn ($b) => $b->source.'|'.$b->numbon);

                if ($bons_vus !== null) {
                    $cles_vues = collect($bons_vus)
                        ->map(fn ($b) => trim((string) ($b['source'] ?? '')).'|'.trim((string) ($b['numbon'] ?? '')))
                        ->unique();
                    $manquants = $cles_vues->reject(fn ($cle) => $disponibles->has($cle));

                    if ($manquants->isNotEmpty()) {
                        throw new ErreurFacturation(
                            $manquants->count().' bon(s) affiché(s) ne sont plus facturables (annulés ou déjà facturés). Actualisez la liste avant de valider.',
                            409
                        );
                    }

                    $bons = $cles_vues->map(fn ($cle) => $disponibles[$cle])->values();
                } else {
                    $bons = $disponibles->values();
                }

                if ($bons->isEmpty()) {
                    throw new ErreurFacturation('Aucun bon à facturer pour cette période.', 422);
                }

                $sans_montant = $bons->filter(fn ($b) => (float) $b->montant <= 0);
                if ($sans_montant->isNotEmpty()) {
                    throw new ErreurFacturation(
                        $sans_montant->count().' bon(s) sans montant (ex. '.$sans_montant->first()->numbon.'). Renseignez leur montant ou détachez-les avant de valider.',
                        422
                    );
                }

                $montant = (int) round($bons->sum(fn ($b) => (float) $b->montant));
                if ($montant_vu !== null && $montant_vu !== $montant) {
                    throw new ErreurFacturation('Le total a changé depuis l\'affichage ('.number_format($montant, 0, ',', '.').' F.CFA). Actualisez la liste avant de valider.', 409);
                }

                $maintenant = now();
                $aujourdhui = $maintenant->format('Y-m-d');
                $canal = $contexte['est_agent'] ? 'saisie' : 'portail';
                $utilisateur = mb_substr($utilisateur, 0, 50);

                // 1. La facture
                $id_facture = DB::table('facture_presta')->insertGetId([
                    'codpresta'       => $contexte['codpresta'],
                    'refact'          => $refact,
                    'datfact'         => $aujourdhui,
                    'periodconso'     => $periode,
                    'type_facture'    => $type['type_facture'],
                    'canal'           => $canal,
                    'montant_reclame' => $montant,
                    'statut'          => 'depose',
                    'date_depot'      => $maintenant,
                    'cree_par'        => $utilisateur,
                    'created_at'      => $maintenant,
                    'updated_at'      => $maintenant,
                ]);

                // 2. Un règlement par compagnie (une seule s'il n'y a pas de codcomp), une ligne recepsin par société
                $numeros_reglement = [];
                $numrecep_par_societe = [];

                foreach ($bons->groupBy(fn ($b) => (string) ($b->codcomp ?? '')) as $bons_compagnie) {
                    $numregle = generer_code('reglement', 'numregle', 'CO');
                    DB::table('reglement')->insert([
                        'numregle'          => $numregle,
                        'datecrea'          => $aujourdhui,
                        'type_beneficiaire' => 'prestataire',
                        'id_beneficiaire'   => $contexte['codpresta'],
                        'statut'            => 'a_payer',
                        'cree_par'          => $utilisateur,
                    ]);
                    $numeros_reglement[] = $numregle;

                    foreach ($bons_compagnie->groupBy('numcli') as $numcli => $bons_societe) {
                        $montant_societe = (int) round($bons_societe->sum(fn ($b) => (float) $b->montant));
                        $numrecep = generer_code('recepsin', 'numrecep', 'SI');

                        DB::table('recepsin')->insert([
                            'numrecep'        => $numrecep,
                            'numregle'        => $numregle,
                            'id_facture'      => $id_facture,
                            'codpresta'       => $contexte['codpresta'],
                            'numcli'          => $numcli,
                            'refact'          => $refact,
                            'type'            => $type['type'],
                            'complement'      => $type['complement'],
                            'typfact'         => 4,
                            'type_facture'    => $type['type_facture'],
                            'canal'           => $canal,
                            'statut'          => 'depose',
                            'periodconso'     => $periode,
                            'annee'           => (int) substr($periode, 0, 4),   // année de la période, pas l'année en cours
                            'datcrea'         => $aujourdhui,
                            'datfact'         => $aujourdhui,
                            'montant_reclame' => $montant_societe,                // ne change plus ensuite
                            'montantsin'      => $montant_societe,
                            'montpaye'        => $montant_societe,
                            'montdepot'       => $montant_societe,
                            'created_at'      => $maintenant,
                            'updated_at'      => $maintenant,
                        ]);

                        $numrecep_par_societe[] = $numrecep;

                        // 3. Chaque bon rattaché à la facture et à sa ligne société.
                        //    L'index unique (source, numbon) refuse un bon déjà facturé, même en cas de course.
                        DB::table('facture_presta_bons')->insert($bons_societe->map(fn ($b) => [
                            'id_facture' => $id_facture,
                            'source'     => $b->source,
                            'numbon'     => (string) $b->numbon,
                            'numrecep'   => $numrecep,
                            'numcli'     => $numcli,
                            'matricule'  => $b->matricule ?? null,
                            'date_bon'   => substr((string) ($b->datebon ?? ''), 0, 10) ?: null,
                            'montant'    => (int) round((float) $b->montant),
                            'created_at' => $maintenant,
                        ])->values()->all());

                        // Optique : la demande est marquée facturée (comme avant)
                        if ($type['cle'] === 'optique') {
                            DB::table('codevaldemande')
                                ->whereIn('numdemande', $bons_societe->pluck('numbon')->all())
                                ->update(['facture' => 1, 'numregle' => $numregle]);
                        }
                    }
                }

                return (object) [
                    'id'                => $id_facture,
                    'numero'            => 'F-'.str_pad((string) $id_facture, 6, '0', STR_PAD_LEFT),
                    'refact'            => $refact,
                    'montant'           => $montant,
                    'nb_bons'           => $bons->count(),
                    'numeros_reglement' => $numeros_reglement,
                    'numrecep'          => $numrecep_par_societe,
                    'cree_par'          => $utilisateur,
                ];
            });
        } finally {
            $verrou->release();
        }
    }

    /** Données du bordereau, lues en base à partir de l'id de la facture (plus de session). */
    public function donnees_bordereau(int $id_facture, array $contexte): array
    {
        $facture = DB::table('facture_presta')->where('id', $id_facture)->first();

        // Un prestataire ne peut imprimer que ses propres factures
        if (!$facture || (!$contexte['est_agent'] && $facture->codpresta !== $contexte['codpresta'])) {
            throw new ErreurFacturation('Facture introuvable.', 404);
        }

        $type = collect(self::TYPES)->first(fn ($t) => $t['type_facture'] === $facture->type_facture);

        return [
            'titre'             => 'BORDEREAU RECAPITULATIF DES FACTURES',
            'facture'           => $facture,
            'periode_facture'   => $facture->periodconso,
            'libelle_type'      => $type['libelle_pdf'] ?? '',
            'refact'            => $facture->refact,
            'numeros_reglement' => DB::table('recepsin')->where('id_facture', $facture->id)->distinct()->orderBy('numregle')->pluck('numregle')->all(),
        ];
    }
}
