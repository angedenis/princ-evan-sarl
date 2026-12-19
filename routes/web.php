<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailer;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\dashboard;
use App\Http\Controllers\login;
use App\Http\Controllers\pharmacie;
use App\Http\Controllers\verifications_universelle;
use App\Http\Controllers\soins_dentaires;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\PermissionsController;
use App\Http\Controllers\ConsultationsController;
use App\Http\Controllers\UpdateController;
use App\Http\Controllers\ImagerieBiologieController;
use App\Http\Controllers\FpdfController;
use App\Http\Controllers\RapportStatistiqueController;
use App\Http\Controllers\GestionCartesController;
use App\Http\Controllers\GestionCartesModerneController;
use App\Http\Controllers\GestionReglementsController;
use App\Http\Controllers\EtatsPDFController;
use App\Http\Controllers\AutoCompleteController;
use App\Http\Controllers\GestionStocksBonsController;
use App\Http\Controllers\SessionUtilisaController;
use App\Http\Controllers\PrestataireController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PharmacieGardeController;
use App\Http\Controllers\EmpruntDocumentController;
use App\Http\Controllers\PlafondPharmacieController;
use App\Http\Controllers\MedicamentController;
use APP\Http\Controller\PerformancePharmacieController;
use App\Http\Controllers\EtatControllerGPDF;
use App\Http\Controllers\ReseauController;
use App\Http\Controllers\FacturationMensuelleController;
use App\Http\Controllers\RemboursementIndividuelController;
use App\Http\Controllers\CaisseController;


// session_start();

//Utilisateur non connecté
Route::get('connexion', [login::class, 'connexion'])->middleware('throttle:5,1');
Route::post('se_connecter', [login::class, 'se_connecter'])->name('se_connecter');

// Changement de mot de passe obligatoire
Route::get('/changer-mot-de-passe', [login::class, 'changer_mot_de_passe'])->name('changer_mot_de_passe');
Route::post('/changer-mot-de-passe', [login::class, 'changer_mot_de_passe_action'])->name('changer_mot_de_passe_action');
Route::get('/refresh-csrf', function () {
    return response()->json(['csrf' => csrf_token()]);
});
Route::get('etat_bon_numerique_public/{numbon}/{token}', [FpdfController::class, 'impression_bon_consultation_public'])->name('etat_bon_numerique_public');
Route::get('impression_bon_biologie_imagerie_public/{radical}/{numero}/{token}', [ImagerieBiologieController::class, 'impression_bon_biologie_imagerie_public'])->name('impression_bon_biologie_imagerie_public');
Route::match(['get', 'post'], 'impression_prise_en_charge_public/{radical}/{numero}/{token}', [dashboard::class, 'imprimer_public'])->name('impression_prise_en_charge_public');



//Utilisateur connecté
Route::group(['middleware' => ['App\Http\Middleware\Verification_Login']],function ()
{
    Route::get('test_email', [dashboard::class, 'test_email']);
    # ACCUEIL ET DECONNEXION
    // Route dashboard avec données de performance pharmacie
    Route::get('/dashboard-perf', [\App\Http\Controllers\PerformancePharmacieController::class, 'index'])->name('dashboard.perf');
    // Ancienne route d'accueil (optionnel, peut être commentée si besoin)
    Route::get('/', [dashboard::class, 'accueil']);
    Route::get('deconnexion', [login::class, 'deconnexion']);
    Route::post('appelle_page', [dashboard::class, 'appelle_page']);
    Route::post('graphes_et_stats', [dashboard::class, 'graphes_et_stats']);
    Route::post('recherche_stats', [dashboard::class, 'recherche_stats']);
    Route::get('courrier/{document}', [dashboard::class, 'courrier']);

    # MISE À JOUR PHOTOS G4S
    Route::get('maj_photos_g4s_form', [dashboard::class, 'maj_photos_g4s_form'])->name('maj_photos_g4s_form');
    Route::get('maj_photos_g4s', [dashboard::class, 'maj_photos_g4s'])->name('maj_photos_g4s');
    # PHARMACIES DE GARDE
    Route::get('pharmacies-gardes/import', [PharmacieGardeController::class, 'form'])->name('pharmacies_gardes.form');
    Route::post('pharmacies-gardes/import', [PharmacieGardeController::class, 'import'])->name('pharmacies_gardes.import');
    Route::get('pharmacies-gardes', [PharmacieGardeController::class, 'index'])->name('pharmacies_gardes.index');
    // Communes JSON (pour selects dynamiques)
    Route::get('communes.json', function(){
        $communes = DB::table('commune')->select('idcommune','nomcommune')->orderBy('nomcommune')->get();
        return response()->json(['success'=>true,'communes'=>$communes]);
    })->name('communes.json');
    // Réinitialisation globale des mots de passe
    Route::post('reinitialiser_mdp_global', [App\Http\Controllers\login::class, 'reinitialiser_mdp_global']);

Route::post('/liste_prestataires_reseau', [ReseauController::class, 'listePrestatairesReseau'])->name('liste_prestataires_reseau');
Route::post('/enregistrer_reseau_dedie', [ReseauController::class, 'enregistrerReseauDedie'])->name('enregistrer_reseau_dedie');
Route::post('reseau_par_matricule', [ReseauController::class, 'reseau_par_matricule'])->name('reseau_par_matricule');

    # PHARMACIE
    Route::post('verification_bon_pharmacie', [pharmacie::class, 'verifier_bon']);
    Route::post('verification_bon_pharmacie_optimise', [pharmacie::class, 'verifier_bon_optimise']);
    Route::post('save_vente_pharmacie', [pharmacie::class, 'save_vente_pharmacie']);
        Route::get('impression_bon_servi_pharmacie/{numbon}', [pharmacie::class, 'impression_bon_servi_pharmacie'])->name('impression_bon_servi_pharmacie');
    Route::get('/recherche_medicament', [pharmacie::class, 'rechercheMedicament'])->name('recherche_medicament');
    Route::post('historique_bons_pharmacie', [pharmacie::class, 'historique_bons_pharmacie'])->name('historique_bons_pharmacie');


    Route::post('verification_bon_manuel', [pharmacie::class, 'verifier_bon_manuel']);
    Route::post('recherche_liste_medicaments', [pharmacie::class, 'recherche_liste_medicaments']);
    Route::post('recherche_infos_assure_confort', [pharmacie::class, 'recherche_infos_assure_confort']);
    Route::post('verification_bon_modification', [pharmacie::class, 'verifier_bon_modification']);
    Route::post('verification_bon_confort', [pharmacie::class, 'verification_bon_confort']);
        Route::post('details_bon_pharmacie', [pharmacie::class, 'details_bon_pharmacie']);
    // Autocomplete AJAX médicaments pour majoration
    Route::get('ajax/recherche-medicaments', function (\Illuminate\Http\Request $request) {
        $q = $request->input('q', '');
        $page = max(1, (int)$request->input('page', 1));
        $limit = 20;
        $query = \DB::table('pharmaprod')
            ->select('pr_code as id', 'pr_nom as libelle', 'pu')
            ->orderBy('pr_nom');
        if (mb_strlen($q) >= 2) {
            $query->where('pr_nom', 'like', '%' . $q . '%');
        } else {
            return response()->json(['items' => [], 'more' => false]);
        }
        $total = $query->count();
        $results = $query->forPage($page, $limit)->get();
        $items = [];
        foreach ($results as $med) {
            $items[] = [
                'id' => $med->id,
                'libelle' => $med->libelle,
                'pu' => $med->pu
            ];
        }
        return response()->json([
            'items' => $items,
            'more' => ($page * $limit) < $total
        ]);
    });

    Route::post('suppression_bon_pharmacie', [pharmacie::class, 'suppression_bon_pharmacie']);
    Route::post('restauration_bon_pharmacie', [pharmacie::class, 'restauration_bon_pharmacie']);
    Route::post('verifier_medicament', [pharmacie::class, 'verification_medicament'])->name('verifier_medicament');
    Route::post('verifier_seuil_pharmacie', [pharmacie::class, 'verifier_seuil_pharmacie']);

    # VERIFICATIONS & FONCTIONS UNIVERSELLES
    Route::post('verification_matricule', [verifications_universelle::class, 'verification_matricule']);
    Route::post('previsualiser_demande', [verifications_universelle::class, 'previsualiser_demande']);
    Route::post('traiter_demande', [verifications_universelle::class, 'traiter_demande']);
    Route::post('offcanvas_universel', [verifications_universelle::class, 'offcanvas_universel']);
    Route::post('supprime', [verifications_universelle::class, 'supprime']);
    Route::post('check_traitement_dentaire', [verifications_universelle::class, 'check_traitement_dentaire']);
    Route::post('envoyer_sms', [verifications_universelle::class, 'envoyer_sms']);
    Route::post('verification_droit_hospitalisation', [verifications_universelle::class, 'verification_droit_hospitalisation']);
    Route::post('verifie_droit_type_prise_en_charge', [verifications_universelle::class, 'verifie_droit_type_prise_en_charge']);
    Route::post('recherche_prescription', [dashboard::class, 'recherche_prescription']);
    Route::post('modification_prise_en_charge', [dashboard::class, 'modification_prise_en_charge']);

    Route::get('envoyerSms', [dashboard::class, 'envoyerSms']);
    // Route pour afficher les OP dont facture=1 (pour la modale de réimpression)
Route::get('facturation_mensuelle_op_non_imprimes', [App\Http\Controllers\FacturationMensuelleController::class, 'opFacture1']);
// // Autres routes existantes
// Route::get('autre_route', [App\Http\Controllers\AutreController::class, 'autreMethode']);
// Route::post('une_autre_route', [App\Http\Controllers\UneAutreController::class, 'uneAutreMethode']);
// Fin des routes
    # ENREGISTRER VERDICT
    Route::post('enregistre_verdict', [dashboard::class, 'enregistre_verdict']);

    # HISTORIQUE AVANT VALIDATION
    Route::post('modal_universel_historique', [dashboard::class, 'modal_universel_historique']);

    # TRAITEMENT DES DEMANDES
    Route::post('refuser_demande', [dashboard::class, 'refuser_demande']);
    Route::post('marquage_demande', [dashboard::class, 'marquage_demande']);
    Route::post('valider_demande_hospit_maternite_soins_dentaires', [dashboard::class, 'valider_demande_hospit_maternite_soins_dentaires']);
    Route::post('valider_demande_hospit_maternite_soins_dentaires_bureau_direct', [dashboard::class, 'valider_demande_hospit_maternite_soins_dentaires_bureau_direct']);
    Route::post('valider_demande_analyse_radio', [dashboard::class, 'valider_demande_analyse_radio']);
    Route::post('recherche_info_garantie', [dashboard::class, 'recherche_info_garantie']);
    Route::post('libere_demande_prischar', [dashboard::class, 'libere_demande_prischar']);
    Route::post('recherche_agence', [dashboard::class, 'recherche_agence']);
    Route::post('recherche_plafond', [dashboard::class, 'recherche_plafond']);

    # DENTAIRE
    Route::post('ajout_dent_temp', [dashboard::class, 'ajout_dent_temp']);
    Route::post('envoyer_demande_dentaire', [dashboard::class, 'envoyer_demande_dentaire']);

    # HOSPIT MATERNITE
    Route::post('envoyer_demande_hospit_maternite', [dashboard::class, 'envoyer_demande_hospit_maternite']);

    # AFFICHER DEMANDE EN ATTENTE
    Route::post('affiche_demandes_en_attente', [dashboard::class, 'affiche_demandes_en_attente']);

    # LES PERMISSIONS
    Route::post('save_permissions', [PermissionsController::class, 'store']);
    Route::post('edit_permissions', [PermissionsController::class, 'update']);

    # GESTION DES CONSULTATIONS CLINIQUE
    Route::post('verification_prestation', [ConsultationsController::class, 'verification_prestation']);
    Route::post('verification_bon', [ConsultationsController::class, 'verification_bon']);
    Route::post('save_bon_consultation', [ConsultationsController::class, 'save_bon_consultation']);
    Route::post('liste_medicaments', [ConsultationsController::class, 'liste_medicaments']);
    Route::post('verification_medicament', [ConsultationsController::class, 'verification_medicament'])->name('verification_medicament');
    Route::post('verification_bon_impression', [FpdfController::class, 'verification_bon_impression']);
    Route::get('generatePDF', [FpdfController::class, 'impression_bon_consultation']);
    Route::post('preparation_renouvellement', [ConsultationsController::class, 'preparation_renouvellement']);

    # IMPRESSION BON DE CONSULTATION
    Route::get('impression_bon_consultation/{numbon}', [FpdfController::class, 'impression_bon_consultation']);
    Route::get('etat_bon_numerique_public/{numbon}/{token}', [FpdfController::class, 'impression_bon_consultation_public'])->name('etat_bon_numerique_public');

    # ETAT BON NUMERIQUE (PDF)
    Route::get('etat_bon_numerique/{numbon}', [FpdfController::class, 'impression_bon_consultation'])->name('etat_bon_numerique');
    # ETAT BON NUMERIQUE PHARMACIE (SANS P)
    Route::get('etat_bon_numerique_sans_p/{numbon}', [FpdfController::class, 'impression_bon_consultation_sans_p'])->name('etat_bon_numerique_sans_p');
    # IMPRESSION DES PRISES EN CHARGE
    Route::post('verifier_code_validation', [dashboard::class, 'verifier_code_validation']);
    Route::get('imprimer/{numpch}', [dashboard::class, 'imprimer']);
    Route::get('imprimer/{radical}/{numero}', [dashboard::class, 'imprimer']);
    Route::get('code/{numpch}', [dashboard::class, 'code']);
    Route::get('code/{radical}/{numero}', [dashboard::class, 'code']);
    Route::get('impression/statistique', [dashboard::class, 'statistique']);
    # VISUALISATION
    Route::post('visualisation_tab', [dashboard::class, 'visualisation_tab']);
    Route::post('affiche_donnees_visualisation', [dashboard::class, 'affiche_donnees_visualisation']);
    Route::post('gestion_bons_analyse', [dashboard::class, 'gestion_bons_analyse']);
    Route::post('mise_a_jour_prelevement', [dashboard::class, 'mise_a_jour_prelevement']);
    Route::post('modifier_b_z_montant', [dashboard::class, 'modifier_b_z_montant']);
    Route::post('annule_prise_en_charge', [verifications_universelle::class, 'annule_prise_en_charge']);

    # INFORMATION SUR UN BON
    Route::post('rechercher_information_bon', [dashboard::class, 'rechercher_information_bon']);

    # TABLEAU DE BORD
    Route::post('affiche_donnees_tableau_bord', [dashboard::class, 'affiche_donnees_tableau_bord']);
    Route::post('supprime_bon_pharmacie', [pharmacie::class, 'suppression_bon_pharmacie']);

    # FACTURATION INTERNE
    Route::post('recherche_donnees_bon_a_facturer', [dashboard::class, 'recherche_donnees_bon_a_facturer']);
    Route::post('enregistrer_facturation_interne', [dashboard::class, 'enregistrer_facturation_interne']);

    # FACTURATION MENSUELLE
    Route::post('appelle_formulaire_facturation_mensuelle', [dashboard::class, 'appelle_formulaire_facturation_mensuelle']);
    Route::post('affiche_donnees_facturation_mensuelle', [dashboard::class, 'affiche_donnees_facturation_mensuelle']);
    Route::post('reporter_bon_facturation_mensuelle', [dashboard::class, 'reporter_bon_facturation_mensuelle']);
    Route::post('supprime_bon_facturation_mensuelle', [dashboard::class, 'supprime_bon_facturation_mensuelle']);
    Route::post('valider_imprimer_facturation_mensuelle', [dashboard::class, 'valider_imprimer_facturation_mensuelle']);
    Route::post('ajout_bon_facturation_mensuelle_optique', [dashboard::class, 'ajout_bon_facturation_mensuelle_optique']);
    Route::get('imprimer_bordereau', [dashboard::class, 'imprimer_bordereau']);
    Route::get('facturation/bordereau/pdf/{refact}', [dashboard::class, 'imprimer_bordereau']);
    // Réimpression par numrecep (sans dépendance à la session)
    Route::get('facturation/bordereau/pdf/numrecep/{numrecep}', [dashboard::class, 'imprimer_bordereau_par_numrecep']);
    // Réimpression d'une facture du nouveau circuit (facture_presta) par son id
    Route::get('facturation/bordereau/pdf/facture/{id_facture}', [dashboard::class, 'imprimer_bordereau_facture'])->whereNumber('id_facture');
    Route::get('imprimer_details_bordereau', [dashboard::class, 'imprimer_details_bordereau']);


    Route::post('/affiche_donnees_facturation_mensuelle', [dashboard::class, 'afficheDonneesFacturationMensuelle'])
        ->name('affiche_donnees_facturation_mensuelle');
    # PARAMETRAGES DIVERS
    // Exceptions remboursement pour médicaments
    Route::post('exceptions_rembourse_list', [dashboard::class, 'exceptions_rembourse_list']);
    Route::post('exceptions_rembourse_add', [dashboard::class, 'exceptions_rembourse_add']);
    Route::post('exceptions_rembourse_delete', [dashboard::class, 'exceptions_rembourse_delete']);
    Route::post('verification_existance_produit_pharmaceutique', [dashboard::class, 'verification_existance_produit_pharmaceutique']);
    Route::post('enregistrer_produit_pharmaceutique', [dashboard::class, 'enregistrer_produit_pharmaceutique']);
    Route::post('prix_produit_pharmaceutique', [dashboard::class, 'prix_produit_pharmaceutique']);
    Route::post('liste_medicaments_pharmaprod', [dashboard::class, 'liste_medicaments_pharmaprod']);
        Route::post('modifier_produit_pharmaceutique', [dashboard::class, 'modifier_produit_pharmaceutique'])->name('modifier_produit_pharmaceutique');
    Route::post('toggle_remboursement_medicament', [dashboard::class, 'toggle_remboursement_medicament']);
    Route::post('modifier_sejour_dates', [dashboard::class, 'modifier_sejour_dates'])->name('modifier_sejour_dates');
    Route::post('executer_suppression_bon', [dashboard::class, 'executer_suppression_bon']);
    Route::post('verifier_prise_lunettes', [dashboard::class, 'verifier_prise_lunettes']);
    Route::post('imprimer_code_validation_optique_par_matricule', [dashboard::class, 'imprimer_code_validation_optique_par_matricule']);
    Route::post('enregistrer_autorisation_bon', [dashboard::class, 'enregistrer_autorisation_bon']);
    Route::post('creer_prestataire', [dashboard::class, 'creer_prestataire']);
    Route::post('ajoute_medecin', [dashboard::class, 'ajoute_medecin']);
    Route::post('ajoute_medecin_duplique', [dashboard::class, 'ajoute_medecin_duplique']);
    Route::get('liste_medecins', [dashboard::class, 'liste_medecins']);
    Route::post('medecins_fichiers_upload', [dashboard::class, 'medecins_fichiers_upload']);
    Route::get('medecins_fichiers_liste', [dashboard::class, 'medecins_fichiers_liste']);
    Route::get('medecins_fichiers_telecharger/{id}', [dashboard::class, 'medecins_fichiers_telecharger']);
Route::post('liste_medecins_json', function(){
    $codpresta = request()->input('codpresta');
    $query = DB::table('medecin')
        ->leftJoin('presta','presta.codpresta','=','medecin.codpresta')
        ->select('medecin.*','presta.nompresta')
        ->orderBy('nomedecin');
    if($codpresta && $codpresta !== '0'){
        $query->where('medecin.codpresta', $codpresta);
    }
    $medecins = $query->get();
    return response()->json(['success'=>true,'medecins'=>$medecins]);
})->name('liste_medecins_json');
    Route::post('chargement_fichier_medecins', [dashboard::class, 'chargement_fichier_medecins']);
    Route::post('enregistrement_donnees_medecins', [dashboard::class, 'enregistrement_donnees_medecins']);
Route::post('get_medecin', function(){
    $codmed = request()->input('codmed');
    $medecin = DB::table('medecin')->leftJoin('presta','presta.codpresta','=','medecin.codpresta')
        ->select('medecin.*','presta.nompresta')->where('codmed',$codmed)->first();
    return response()->json(['success'=> (bool)$medecin, 'medecin'=>$medecin]);
})->name('get_medecin');
Route::post('modifier_medecin', [dashboard::class, 'modifier_medecin'])->name('modifier_medecin');
Route::post('supprimer_medecin', [dashboard::class, 'supprimer_medecin'])->name('supprimer_medecin');
    Route::post('autorise_plafond_en_pharmacie', [dashboard::class, 'autorise_plafond_en_pharmacie']);
    Route::post('supprime_facturation_mensuelle', [dashboard::class, 'supprime_facturation_mensuelle']);
    Route::post('recherche_prestataire_client_select', [dashboard::class, 'recherche_prestataire_client_select']);
    Route::post('recherche_produit_tarification', [dashboard::class, 'recherche_produit_tarification']);
    Route::post('recherche_des_garanties_du_type_de_garantie_selectionne', [dashboard::class, 'recherche_des_garanties_du_type_de_garantie_selectionne']);
    Route::post('enregistrer_les_tarifs', [dashboard::class, 'enregistrer_les_tarifs']);
    Route::post('affiche_la_tarification_base', [dashboard::class, 'affiche_la_tarification_base']);
    Route::post('modifier_tarif_base', [dashboard::class, 'modifier_tarif_base']);
    Route::post('edition_convention', [dashboard::class, 'edition_convention']);
    Route::post('recherche_les_produits', [dashboard::class, 'recherche_les_produits']);
    Route::post('enregistrer_reseau_dedie', [dashboard::class, 'enregistrer_reseau_dedie']);
    Route::post('recherche_les_pathologies', [dashboard::class, 'recherche_les_pathologies']);
    Route::post('enregistrer_liaison_medicament_pathologie', [dashboard::class, 'enregistrer_liaison_medicament_pathologie']);
    Route::post('recherche_produits_meme_niveau', [dashboard::class, 'recherche_produits_meme_niveau']);
    Route::post('enregistre_tarif_client', [dashboard::class, 'enregistre_tarif_client']);
    Route::get('affiche_tarif_prestataire/{codpresta}/{type_tarif}', [dashboard::class, 'affiche_tarif_prestataire']);
    Route::post('reseau_soins', [dashboard::class, 'reseau_soins']);
    Route::post('liste_prestataires_reseau', [dashboard::class, 'liste_prestataires_reseau'])->name('liste_prestataires_reseau');
    Route::get('etat/prestataires-reseau', [dashboard::class, 'etat_prestataires_reseau'])->name('etat.prestataires_reseau');
    Route::get('liste_des_agences_un_opticien/{codpresta}', [dashboard::class, 'liste_des_agences_un_opticien']);
    Route::get('liste_des_agences_tous_opticiens', [dashboard::class, 'liste_des_agences_tous_opticiens']);
    Route::post('rechercher_validation_sinistre_agent', [dashboard::class, 'rechercher_validation_sinistre_agent']);
    Route::post('rechercher_factures_deposes', [App\Http\Controllers\FacturesDeposeesController::class, 'rechercherFacturesDeposees']);
    Route::post('/factures-deposees/rechercher', [\App\Http\Controllers\FacturesDeposeesController::class, 'rechercherFacturesDeposees'])
    ->name('factures_deposees.rechercher');

Route::get('/factures_deposes/pdf', [\App\Http\Controllers\FacturesDeposeesController::class, 'exporterPdfFacturesDeposees'])
    ->name('factures_deposees.pdf');
    Route::get('/factures_deposes/toutes-lignes', [\App\Http\Controllers\FacturesDeposeesController::class, 'listerToutesLesLignesFacturesDeposees'])
    ->name('factures_deposees.toutes_lignes');

    # GESTION DES UTILISATEURS
    Route::post('enregistrer_utilisateur', [login::class, 'enregistrer_utilisateur']);
    Route::post('reinitialiser_mdp', [login::class, 'reinitialiser_mdp']);
    Route::post('modifier_mot_de_passe_par_defaut', [login::class, 'modifier_mot_de_passe_par_defaut']);
    Route::post('se_connecter_en_tant_que_prestataire', [login::class, 'se_connecter_en_tant_que_prestataire']);

    # RECEPTION FACTURES BOX
    Route::post('rechercher_factures_prestataire', [dashboard::class, 'rechercher_factures_prestataire']);
    Route::post('valider_depot_facture_box', [dashboard::class, 'valider_depot_facture_box']);
    # ANNULATION DES BONS
    Route::post('annulation_bon', [UpdateController::class, 'annulationBons']);
    Route::post('liste_bons_annules_prestataire', [UpdateController::class, 'listeBonsAnnulesPrestataire']);
    Route::post('restaurer_bon_annule', [UpdateController::class, 'restaurerBonAnnule']);

    # PRESCRIPTION EN LIGNE
    Route::post('verification_bon_prescription', [verifications_universelle::class, 'verificationBonPrescription']);
    Route::post('save_code_affection', [ConsultationsController::class, 'save_code_affection']);
    Route::post('renouvellement_medicament', [ConsultationsController::class, 'renouvellement_medicament']);

    # DEMANDE DE BIOLOGIE ET IMAGERIE EN LIGNE
    Route::post('recherche_facture_examen', [ImagerieBiologieController::class, 'recherche_facture_examen']);
    Route::post('recherche_liste_examen', [ImagerieBiologieController::class, 'recherche_liste_examen']);
    Route::post('save_demande_biologie_imagerie', [ImagerieBiologieController::class, 'save_demande_biologie_imagerie']);

    # DEMANDE DE BIOLOGIE ET IMAGERIE EN BUREAU DIRECT
    Route::post('recherche_reference_biologie', [ImagerieBiologieController::class, 'recherche_reference_biologie']);
    Route::post('save_demande_biologie_imagerie_bureau_direct', [ImagerieBiologieController::class, 'save_demande_biologie_imagerie_bureau_direct']);
    Route::get('impression_bon_biologie_imagerie/{numbon}', [ImagerieBiologieController::class, 'impression_bon_biologie_imagerie']);
    Route::get('impression_bon_biologie_imagerie/{radical}/{numero}', [ImagerieBiologieController::class, 'impression_bon_biologie_imagerie']);
    // Annulation facture optique : met facture à 0 dans codevaldemande
    Route::post('annuler_facture_optique', [dashboard::class, 'annulerFactureOptique']);
    # PhpMyAdmin
    Route::post('recherche_les_colonnes', [dashboard::class, 'recherche_les_colonnes']);
    Route::post('rechercher_valeur_dans_la_bd', [dashboard::class, 'rechercher_valeur_dans_la_bd']);

    # PLAFONDS ATTEINTS
    Route::post('affiche_plafonds_atteints', [dashboard::class, 'affiche_plafonds_atteints']);
        Route::post('purger_seuils_pharmacie_mois_precedent', [dashboard::class, 'purger_seuils_pharmacie_mois_precedent']);

    Route::get('visualisation_conso_pharmacie_plafond_atteint/{matricule}', [dashboard::class, 'visualisation_conso_pharmacie_plafond_atteint']);
    Route::post('traiter_autorisation_plafond_pharmacie', [dashboard::class, 'traiter_autorisation_plafond_pharmacie']);
    Route::post('valider_autorisation', [dashboard::class, 'valider_autorisation']);

    // Consommations par famille (acte) - groupé par numfam
    Route::post('etat-client/consommations-par-famille-acte', [App\Http\Controllers\EtatClientController::class, 'consommationsParFamilleActe'])->name('etat_client.consos_par_famille_acte');

    ############# SIEGE #############

    # PRODUCTION
    Route::post('liste_des_clients', [dashboard::class, 'liste_des_clients']);
    Route::post('enregistrer_client', [dashboard::class, 'enregistrer_client']);
    Route::post('tab_process_client', [dashboard::class, 'tab_process_client']);
    Route::post('enregistrer_police', [dashboard::class, 'enregistrer_police']);
    Route::post('enregistrer_produit', [dashboard::class, 'enregistrer_produit']);
    Route::post('affiche_les_produits_du_client', [dashboard::class, 'affiche_les_produits_du_client']);
    Route::post('parametrage_carte', [dashboard::class, 'parametrage_carte']);
    Route::post('enregistrer_garanties_produit', [dashboard::class, 'enregistrer_garanties_produit']);
    Route::post('creer_garantie', [dashboard::class, 'creer_garantie'])->name('creer_garantie');
    Route::post('verifier_code_garantie', [dashboard::class, 'verifier_code_garantie'])->name('verifier_code_garantie');
    Route::post('recharger_types_garantie', [dashboard::class, 'recharger_types_garantie'])->name('recharger_types_garantie');
    Route::post('get_codgaran_from_codtypgar', [dashboard::class, 'get_codgaran_from_codtypgar'])->name('get_codgaran_from_codtypgar');
    Route::post('get_garanties_list', [dashboard::class, 'get_garanties_list'])->name('get_garanties_list');
    // Garanties: liste, détail, modification
    Route::post('liste_garanties', [dashboard::class, 'liste_garanties'])->name('liste_garanties');
    Route::post('get_garantie', [dashboard::class, 'get_garantie'])->name('get_garantie');
    Route::post('modifier_garantie', [dashboard::class, 'modifier_garantie'])->name('modifier_garantie');
    // Création d'examen
    Route::post('creer_examen', [dashboard::class, 'creer_examen'])->name('creer_examen');

    // Plafonds pharmacies
    Route::get('plafonds_pharmacies', [dashboard::class, 'plafonds_pharmacies'])->name('plafonds_pharmacies');
    // Examens: liste, détail, modification
    Route::post('liste_examens', [dashboard::class, 'liste_examens'])->name('liste_examens');
    Route::post('get_examen', [dashboard::class, 'get_examen'])->name('get_examen');
    Route::post('modifier_examen', [dashboard::class, 'modifier_examen'])->name('modifier_examen');
    // Prestataires: liste, détail, modification
    Route::post('liste_prestataires', [dashboard::class, 'liste_prestataires'])->name('liste_prestataires');
    Route::post('get_prestataire', [dashboard::class, 'get_prestataire'])->name('get_prestataire');
    Route::get('get_prestataire/{codpresta?}', [dashboard::class, 'get_prestataire'])->name('get_prestataire_get');
    Route::post('modifier_prestataire', [dashboard::class, 'modifier_prestataire'])->name('modifier_prestataire');
    Route::post('gestion_avenant', [dashboard::class, 'gestion_avenant']);
    Route::post('enregistrer_avenant', [dashboard::class, 'enregistrer_avenant']);
    Route::post('enregistrer_adherent', [dashboard::class, 'enregistrer_adherent']);
    Route::post('upload_image', [dashboard::class, 'upload_image']);
        Route::post('upload_documents_beneficiaire', [dashboard::class, 'upload_documents_beneficiaire']);
    Route::post('upload_fiche_adhesion', [dashboard::class, 'upload_fiche_adhesion']);
    Route::post('upload_documents_creation_famille', [dashboard::class, 'upload_documents_creation_famille']);
        Route::post('upload_document_prise_en_charge', [dashboard::class, 'upload_document_prise_en_charge']);
    Route::post('check_document_prise_en_charge', [dashboard::class, 'check_document_prise_en_charge']);

    Route::post('recherche_assure', [dashboard::class, 'recherche_assure']);
    Route::post('affiche_toutes_informations_famille_assure', [dashboard::class, 'affiche_toutes_informations_famille_assure']);
    Route::post('affiche_toutes_informations_famille_assure_gestion_electronique', [dashboard::class, 'affiche_toutes_informations_famille_assure_gestion_electronique']);
    // Route::post('affiche_toutes_informations_famille_assure', [dashboard::class, 'affiche_toutes_informations_famille_assure']);
    Route::post('affiche_informations_beneficiaire', [dashboard::class, 'affiche_informations_beneficiaire']);
    Route::post('modifie_beneficiaire', [dashboard::class, 'modifie_beneficiaire']);
        Route::post('marquer_beneficiaire_a_editer', [dashboard::class, 'marquer_beneficiaire_a_editer']);
        Route::get('push/vapid-public-key', [\App\Http\Controllers\WebPushController::class, 'publicKey']);
        Route::post('push/subscribe', [\App\Http\Controllers\WebPushController::class, 'subscribe']);
        Route::delete('push/subscribe', [\App\Http\Controllers\WebPushController::class, 'unsubscribe']);
    Route::post('marquer_famille_a_editer', [dashboard::class, 'marquer_famille_a_editer']);
    Route::post('decocher_cartes_famille', [dashboard::class, 'decocher_cartes_famille']);

    Route::post('nouveau_beneficiaire', [dashboard::class, 'nouveau_beneficiaire']);
    Route::post('enregistrer_beneficiaire', [dashboard::class, 'enregistrer_beneficiaire']);
    Route::post('modifie_adherent_principal', [dashboard::class, 'modifie_adherent_principal']);
    Route::post('carte_egaree_generation_autre_matricule', [dashboard::class, 'carte_egaree_generation_autre_matricule']);
    Route::post('resiliation_suspension_famille', [dashboard::class, 'resiliation_suspension_famille']);
    Route::post('genere_famille_confort', [dashboard::class, 'genere_famille_confort']);
    Route::post('debute_process_facture_societe', [dashboard::class, 'debute_process_facture_societe']);
    Route::post('enregistre_surcotisation', [dashboard::class, 'enregistre_surcotisation']);
    Route::post('charge_donnees_validation_facture_societes_privees', [dashboard::class, 'charge_donnees_validation_facture_societes_privees']);
    Route::post('valider_facture_societe_privee', [dashboard::class, 'valider_facture_societe_privee']);
    Route::get('impression_facture_client_ancien/{num_facture1}/{num_facture2}/{num_facture3}', [dashboard::class, 'impression_facture_client_ancien']);
    Route::get('impression_details_facture_client_ancien/{num_facture1}/{num_facture2}/{num_facture3}', [dashboard::class, 'impression_details_facture_client_ancien']);
    Route::get('impression_facture_client/{num_facture1}/{num_facture2}', [dashboard::class, 'impression_facture_client']);
    Route::get('impression_details_facture_client/{num_facture1}/{num_facture2}', [dashboard::class, 'impression_details_facture_client']);
    Route::post('recherche_facture_societe', [dashboard::class, 'recherche_facture_societe']);
    Route::post('recherche_les_sous_societes_de_la_societe', [dashboard::class, 'recherche_les_sous_societes_de_la_societe']);
    Route::post('enregistre_sous_societe', [dashboard::class, 'enregistre_sous_societe']);
    Route::post('affecter_adherent_dans_sous_societe', [dashboard::class, 'affecter_adherent_dans_sous_societe']);
    Route::post('affecter_dans_la_sous_societe', [dashboard::class, 'affecter_dans_la_sous_societe']);
    Route::post('listing_sous_societes', [dashboard::class, 'listing_sous_societes']);
    Route::post('enregistre_facture_externe', [dashboard::class, 'enregistre_facture_externe']);
    Route::post('modifier_client', [dashboard::class, 'modifier_client']);
    Route::post('url_client_en_session', [dashboard::class, 'url_client_en_session']);
    Route::post('modifier_police', [dashboard::class, 'modifier_police']);
    Route::post('modifier_produit', [dashboard::class, 'modifier_produit']);
    Route::post('modifie_avenant', [dashboard::class, 'modifie_avenant']);
    Route::get('imprimer_avenant/{num_avenant}', [dashboard::class, 'imprimer_avenant']);
    Route::get('autocomplete_famille_assure', [dashboard::class, 'autocomplete_famille_assure']);
    Route::get('autocomplete_medicaments_delacres_beneficiaire', [dashboard::class, 'autocomplete_medicaments_delacres_beneficiaire']);
    Route::get('autocomplete_medicaments_exclusion', [dashboard::class, 'autocomplete_medicaments_exclusion']);
    Route::post('ajoute_medicament_declare', [dashboard::class, 'ajoute_medicament_declare']);
    Route::post('ajoute_medicaments_interdits', [dashboard::class, 'ajoute_medicaments_interdits']);
    Route::post('recherche_point_facture', [dashboard::class, 'recherche_point_facture']);
    Route::post('details_versements_facture', [dashboard::class, 'details_versements_facture']);
    Route::get('impression_donnees_details_versements_facture', [dashboard::class, 'impression_donnees_details_versements_facture']);
    Route::get('impression_donnees_point_factures_societes', [dashboard::class, 'impression_donnees_point_factures_societes']);
    Route::post('genere_beneficiaire_confort', [dashboard::class, 'genere_beneficiaire_confort']);
    Route::post('supprime_la_photo', [dashboard::class, 'supprime_la_photo']);
    Route::post('supprime_facture_societe_privee', [dashboard::class, 'supprime_facture_societe_privee']);
    Route::get('mise_a_jour_des_plafonds', [dashboard::class, 'mise_a_jour_des_plafonds']);
    Route::post('recherche_seuil', [dashboard::class, 'recherche_seuil']);
    Route::post('recherche_donnees_pathologie', [dashboard::class, 'recherche_donnees_pathologie']);
    Route::get('assures_pathologies_chroniques', [dashboard::class, 'assures_pathologies_chroniques']);

    # COMPTABILITE
    Route::post('ouvrir_la_caisse', [dashboard::class, 'ouvrir_la_caisse']);
    Route::post('cloturer_la_caisse', [dashboard::class, 'cloturer_la_caisse']);
    Route::get('autocomplete_assure', [dashboard::class, 'autocomplete_assure']);
    Route::post('recherche_facture_societe_societe_privee', [dashboard::class, 'recherche_facture_societe_societe_privee']);
    Route::post('recherche_compte_operation', [dashboard::class, 'recherche_compte_operation']);
    Route::post('ajoute_encaissement_temporaire', [dashboard::class, 'ajoute_encaissement_temporaire']);
    Route::post('supprime_ajout_temp_encaissement', [dashboard::class, 'supprime_ajout_temp_encaissement']);
    Route::post('enregistre_operation_caisse', [dashboard::class, 'enregistre_operation_caisse']);
    Route::post('rechercher_afficher_resultat_etat_comptabilite', [dashboard::class, 'rechercher_afficher_resultat_etat_comptabilite']);
    Route::get('impression_etat_comptable', [dashboard::class, 'impression_etat_comptable']);
    Route::get('impression_recu_caisse/{numenreg}', [dashboard::class, 'impression_recu_caisse']);
    Route::post('selectionne_client_du_commercial', [dashboard::class, 'selectionne_client_du_commercial']);
    Route::post('affiche_genere_fichier_prelevement', [dashboard::class, 'affiche_genere_fichier_prelevement']);
    Route::get('imprime_fichier_aller_prelevement', [dashboard::class, 'imprime_fichier_aller_prelevement']);
    Route::post('chargement_fichier_retour_prelevement', [dashboard::class, 'chargement_fichier_retour_prelevement']);
    Route::post('enregistrement_donnees_retour_prelevement', [dashboard::class, 'enregistrement_donnees_retour_prelevement']);
    Route::post('afficher_resultat_commissions', [dashboard::class, 'afficher_resultat_commissions']);
    Route::get('imprime_donnees_commissions', [dashboard::class, 'imprime_donnees_commissions']);
    Route::post('enregistrer_donnees_commissions', [dashboard::class, 'enregistrer_donnees_commissions']);
    Route::post('afficher_resultat_paiement_commissions', [dashboard::class, 'afficher_resultat_paiement_commissions']);
    Route::post('enregistrer_paiement_commissions', [dashboard::class, 'enregistrer_paiement_commissions']);
    Route::post('afficher_les_prelements_assure', [dashboard::class, 'afficher_les_prelements_assure']);
    Route::post('recherche_prelevement_date', [dashboard::class, 'recherche_prelevement_date']);
    Route::post('rechercher_encaissements_banque', [dashboard::class, 'rechercher_encaissements_banque']);
    Route::get('imprimer_encaissements_banque', [dashboard::class, 'imprimer_encaissements_banque']);
    Route::post('envoyer_sms_impaye_encaissement_banque', [dashboard::class, 'envoyer_sms_impaye_encaissement_banque']);
    Route::post('envoyer_sms_groupes_impayes_encaissements_banque', [dashboard::class, 'envoyer_sms_groupes_impayes_encaissements_banque']);
    Route::post('rechercher_retours_prelevements_solde', [dashboard::class, 'rechercher_retours_prelevements_solde']);
    Route::post('comparer_fichiers_retours_solde', [dashboard::class, 'comparer_fichiers_retours_solde']);
    Route::post('exporter_rapprochement_retours_solde', [dashboard::class, 'exporter_rapprochement_retours_solde']);
    Route::post('envoyer_sms_impaye_retours_solde', [dashboard::class, 'envoyer_sms_impaye_retours_solde']);
    Route::get('imprime_situation_prelevement/{type_etat}', [dashboard::class, 'imprime_situation_prelevement']);
    Route::get('etat_reglement_fonds_maladie_societe_privee', [dashboard::class, 'etat_reglement_fonds_maladie_societe_privee']);

    # ARCHIVAGE ELECTRONIQUE
    Route::post('verifie_archivage_electronique', [dashboard::class, 'verifie_archivage_electronique']);
    Route::post('upload_archivage', [dashboard::class, 'upload_archivage']);
    Route::post('supprime_fichier_facture_archivee', [dashboard::class, 'supprime_fichier_facture_archivee']);
    Route::post('enregistre_emprunt_document', [dashboard::class, 'enregistre_emprunt_document']);
    // Route::post('genere_numero_liasse', [dashboard::class, 'genere_numero_liasse']);
    Route::post('form_parametre_archivage', [dashboard::class, 'form_parametre_archivage']);
    Route::post('enregistre_parametre_archive', [dashboard::class, 'enregistre_parametre_archive']);
    Route::post('recherche_factures_a_archiver', [dashboard::class, 'recherche_factures_a_archiver']);
    Route::post('recherche_param_archive', [dashboard::class, 'recherche_param_archive']);
    Route::post('enregistrer_rangement', [dashboard::class, 'enregistrer_rangement']);
    Route::post('recherche_direct_num_cheque', [dashboard::class, 'recherche_direct_num_cheque']);

    # SINISTRES
    Route::post('affiche_recherche_factures_systeme', [dashboard::class, 'affiche_recherche_factures_systeme']);
    Route::post('traiter_reception_facture_systeme', [dashboard::class, 'traiter_reception_facture_systeme']);
    Route::post('signaler_pieces_manquantes_reception', [dashboard::class, 'signaler_pieces_manquantes_reception']);
    Route::post('commencer_saisie_factures_manuelles', [dashboard::class, 'commencer_saisie_factures_manuelles']);
    Route::post('ajouter_une_ligne_saisie_factures_manuelles', [dashboard::class, 'ajouter_une_ligne_saisie_factures_manuelles']);
    Route::post('traiter_reception_factures_manuelles', [dashboard::class, 'traiter_reception_factures_manuelles']);
    Route::post('liste_des_sinistres_du_prestataire', [dashboard::class, 'liste_des_sinistres_du_prestataire']);
    Route::post('recherche_matricule_saisi_de_bon', [dashboard::class, 'recherche_matricule_saisi_de_bon']);
    Route::post('afficher_liste_des_garanties', [dashboard::class, 'afficher_liste_des_garanties']);
    Route::post('enregistre_bon_manuel', [dashboard::class, 'enregistre_bon_manuel']);
    Route::post('fin_de_saisie_des_bons_du_sinistre', [dashboard::class, 'fin_de_saisie_des_bons_du_sinistre']);
    Route::get('imprimer_bordereau_reception/{numregle}', [dashboard::class, 'imprimer_bordereau_reception']);
    Route::post('ajoute_sinistre', [dashboard::class, 'ajoute_sinistre']);
    Route::post('valider_terminer_saisie', [dashboard::class, 'valider_terminer_saisie']);
    Route::post('recherche_factures_a_valider', [dashboard::class, 'recherche_factures_a_valider']);
    Route::get('imprime_bons_saisis_sur_le_sinistre/{numrecep}', [dashboard::class, 'imprime_bons_saisis_sur_le_sinistre']);
    Route::post('valider_la_facture', [dashboard::class, 'valider_la_facture']);
    Route::post('detachement_facture', [dashboard::class, 'detachement_facture']);
    Route::post('recherche_informations_quittance', [dashboard::class, 'recherche_informations_quittance']);
    Route::get('imprime_quittance_reglement/{numregle}', [dashboard::class, 'imprime_quittance_reglement']);
    Route::post('modification_sinistre', [dashboard::class, 'modification_sinistre']);
    Route::post('vide_code_affection', [dashboard::class, 'vide_code_affection']);
    Route::post('recherche_numbon_decompt', [dashboard::class, 'recherche_numbon_decompt']);
    Route::post('recherche_facture_existante', [dashboard::class, 'recherche_facture_existante']);
    Route::get('visuliser_resultat_recherche_facture/{numregle}', [dashboard::class, 'visuliser_resultat_recherche_facture']);
    Route::post('rechercher_facture', [dashboard::class, 'rechercher_facture']);
    Route::get('resultat_recherche_factures', [dashboard::class, 'resultat_recherche_factures']);
    Route::get('imprime_liste_totale_des_bons/{numregle}', [dashboard::class, 'imprime_liste_totale_des_bons']);
    Route::get('imprime_liste_des_bons_avec_exclusion/{numregle}', [dashboard::class, 'imprime_liste_des_bons_avec_exclusion']);
    Route::post('restreindre_produits_pharmacie', [dashboard::class, 'restreindre_produits_pharmacie']);
    Route::post('enregistrer_restriction_medicament', [dashboard::class, 'enregistrer_restriction_medicament']);
    Route::post('modifier_le_bon_decompt', [dashboard::class, 'modifier_le_bon_decompt']);
    Route::post('tarif_conventionnel', \App\Http\Controllers\TarifConventionnelController::class);
    Route::post('retirer_bon_sinistre', \App\Http\Controllers\RetraitBonSinistreController::class);
    Route::post('bons_saisis_sinistre', \App\Http\Controllers\SaisieBonsManuelsController::class);
    Route::post('modifier_le_bon_dans_decompt', [dashboard::class, 'modifier_le_bon_dans_decompt']);
    Route::post('annuler_validation_facture', [dashboard::class, 'annuler_validation_facture']);
    Route::post('rechercher_prestataire_localite', [dashboard::class, 'rechercher_prestataire_localite']);
    Route::post('ajoute_reglement_bordereau_paie', [dashboard::class, 'ajoute_reglement_bordereau_paie']);
    Route::post('form_bordereau_paie', [dashboard::class, 'form_bordereau_paie']);
    Route::post('recherche_donnees_bordereau_paie', [dashboard::class, 'recherche_donnees_bordereau_paie']);
    Route::get('etat_bordereau_paie', [dashboard::class, 'etat_bordereau_paie']);
    Route::post('form_recap_paie', [dashboard::class, 'form_recap_paie']);
    Route::post('recherche_donnees_details_bordereau_paie', [dashboard::class, 'recherche_donnees_details_bordereau_paie']);
    Route::get('etat_details_bordereau_paie', [dashboard::class, 'etat_details_bordereau_paie']);
    Route::post('transfert_donnees_bordereau_paie', [dashboard::class, 'transfert_donnees_bordereau_paie']);
    Route::post('transferer_donnees_bordereau_paie', [dashboard::class, 'transferer_donnees_bordereau_paie']);
    Route::post('supprime_donnees_bordereau_paie', [dashboard::class, 'supprime_donnees_bordereau_paie']);
    Route::post('supprimer_donnees_bordereau_paie', [dashboard::class, 'supprimer_donnees_bordereau_paie']);
    Route::post('affichage_du_sinistre', [dashboard::class, 'affichage_du_sinistre']);
    Route::post('mise_en_session_montant_depose', [dashboard::class, 'mise_en_session_montant_depose']);

    # REGLEMENT
    Route::post('recherche_factures_a_regler', [dashboard::class, 'recherche_factures_a_regler']);
    Route::post('ajoute_reglement_pour_paiement', [dashboard::class, 'ajoute_reglement_pour_paiement']);
    Route::post('valider_reglement', [dashboard::class, 'valider_reglement']);
    Route::get('imprimer_bordereau_reglement/{num_cheque}/{codbanq}', [dashboard::class, 'imprimer_bordereau_reglement']);
    Route::post('enregistrer_paiement_reglement', [dashboard::class, 'enregistrer_paiement_reglement']);

    # REMBOURSEMENT INDIVIDUEL (dépôt mensuel de l'assuré)
    Route::prefix('remboursement_individuel')->controller(RemboursementIndividuelController::class)->group(function () {
        Route::post('assures', 'rechercher_assures');
        Route::post('famille', 'famille');
        Route::post('ouvrir', 'ouvrir');
        Route::post('dossier', 'dossier');
        Route::post('acte/ajouter', 'ajouter_acte');
        Route::post('acte/supprimer', 'supprimer_acte');
        Route::post('cloturer', 'cloturer');
        Route::post('rouvrir', 'rouvrir');
        Route::post('supprimer', 'supprimer_dossier');
        Route::post('suivi', 'suivi');
    });
    # CAISSE (entrées, sorties, fonds maladie des sociétés ; plus d'ouverture ni de fermeture)
    Route::prefix('caisse')->controller(CaisseController::class)->group(function () {
        Route::post('journal', 'journal');
        Route::post('enregistrer', 'enregistrer');
        Route::post('annuler', 'annuler');
        Route::post('societe', 'societe');
        Route::post('remboursements', 'remboursements');
        Route::post('fonds', 'fonds');
        Route::post('releve', 'releve');
    });
    # BORDEREAU DE PAIE (règlements validés par période de consommation)
    Route::post('bordereau_paie/rechercher', [\App\Http\Controllers\BordereauPaieController::class, 'rechercher']);
    Route::get('bordereau_paie/imprimer', [\App\Http\Controllers\BordereauPaieController::class, 'imprimer']);
    Route::get('imprimer_bordereau_paiement/{lot}', [dashboard::class, 'imprimer_bordereau_paiement'])->where('lot', 'PAI-[0-9]{6}-[A-Z0-9]{6}');
    Route::post('recherche_informations_remise_cheque', [dashboard::class, 'recherche_informations_remise_cheque']);
    Route::post('effectuer_remise_cheque', [dashboard::class, 'effectuer_remise_cheque']);
    Route::post('rechercher_cheques_en_instance', [dashboard::class, 'rechercher_cheques_en_instance']);
    Route::post('alerter_le_prestataire_cheque_disponible', [dashboard::class, 'alerter_le_prestataire_cheque_disponible']);
    Route::post('prestataires_deja_alertes_cheque_disponible', [dashboard::class, 'prestataires_deja_alertes_cheque_disponible']);
    Route::post('recherche_informations_de_reedition_de_cheque', [dashboard::class, 'recherche_informations_de_reedition_de_cheque']);
    Route::post('enregistrer_reedition_cheque', [dashboard::class, 'enregistrer_reedition_cheque']);
    Route::post('afficher_la_liste_des_cheques_reedites', [dashboard::class, 'afficher_la_liste_des_cheques_reedites']);
    Route::post('ajouter_mandate', [dashboard::class, 'ajouter_mandate']);
    Route::post('affiche_mandates', [dashboard::class, 'affiche_mandates']);
    Route::post('afficher_resultat_cheque_global', [dashboard::class, 'afficher_resultat_cheque_global']);

    # RAPPORTS DIVERS & ETATS STATISTIQUES
    Route::post('rapport_statistique_tab', [RapportStatistiqueController::class, 'rapport_statistique_tab']);
    // Route::post('afficher_resultat_stats', [RapportStatistiqueController::class, 'afficher_resultat_stats']);
        Route::post('afficher_resultat_stats', [RapportStatistiqueController::class, 'afficher_resultat_stats'])->name('afficher_resultat_stats');
    Route::get('impression_etats_stats/{date_debut}/{date_fin}/{compagnie}/{prestataire}/{type_selectionnee}/{criteres_factures_reglees}', [RapportStatistiqueController::class, 'impression_etats_stats']);
    Route::post('afficher_liste_globale_assure', [EtatsPDFController::class, 'afficher_liste_globale_assure']);
    Route::get('impression_liste_globale_assure/{compagnie}/{client}/{population}', [EtatsPDFController::class, 'impression_liste_globale_assure']);
    Route::get('impression_etat_historique_conso_assure/{date_debut}/{date_fin}/{matricule}/{typeDePrestation}', [EtatsPDFController::class, 'impression_etat_historique_conso_assure']);
    Route::post('visu_etats_historique_conso', [EtatsPDFController::class, 'visu_etats_historique_conso']);
    Route::post('visu_etats_comite_scientifique', [EtatsPDFController::class, 'visu_etats_comite_scientifique']);
    Route::post('afficher_etats_statistiques', [EtatsPDFController::class, 'afficher_etats_statistiques']);
    Route::get('impression_etats_statistiques/{datedebut}/{datedefin}/{codcomp}/{client}/{critere_requette}/{matricule}/{numfam}/{presta}/{codgaran}/{codtypgar}/{codpat}', [EtatsPDFController::class, 'impression_etats_statistiques']);

    # GESTION DES CARTES
    Route::get('impression_cartes/{critere_affichage}/{choix_type_de_carte}/{choix_type_affichage}/{option1}/{option2}/{critere_validite}/{afficher_taux}/{option_validite_1}/{option_validite_2}', [GestionCartesController::class, 'impression_cartes']);


    # GESTION DES CARTES
    Route::get('impression_cartes/{critere_affichage}/{choix_type_de_carte}/{choix_type_affichage}/{option1}/{option2}/{critere_validite}/{afficher_taux}/{option_validite_1}/{option_validite_2}', [GestionCartesController::class, 'impression_cartes']);

    # NOUVELLE ROUTE - Impression moderne avec TCPDF
    Route::get('impression_cartes_moderne/{critere_affichage}/{choix_type_de_carte}/{choix_type_affichage}/{option1}/{option2}/{critere_validite}/{afficher_taux}/{option_validite_1}/{option_validite_2}', [GestionCartesModerneController::class, 'impression_cartes_moderne']);

    # VERSO moderne - Tableau des garanties
    Route::get('impression_cartes_moderne_verso/{critere_affichage}/{choix_type_de_carte}/{option1}/{option2}/{critere_validite}/{option_validite_1}/{option_validite_2}', [GestionCartesModerneController::class, 'impression_cartes_moderne_verso']);

    # NOUVELLE ROUTE - Impression moderne avec TCPDF
    Route::get('impression_cartes_moderne/{critere_affichage}/{choix_type_de_carte}/{choix_type_affichage}/{option1}/{option2}/{critere_validite}/{afficher_taux}/{option_validite_1}/{option_validite_2}', [GestionCartesModerneController::class, 'impression_cartes_moderne']);

    Route::post('visu_etat_cartes_editees', [EtatsPDFController::class, 'visu_etat_cartes_editees']);
    Route::get('impression_etat_cartes_editees/{date_debut}/{date_fin}', [EtatsPDFController::class, 'impression_etat_cartes_editees']);
    Route::post('visu_etat_detail_cartes_editees', [EtatsPDFController::class, 'visu_etat_detail_cartes_editees']);
    Route::get('impression_etat_detail_cartes_editees/{date_debut}/{date_fin}', [EtatsPDFController::class, 'impression_etat_detail_cartes_editees']);
    Route::post('afficher_cartes_a_remettre', [GestionCartesController::class, 'afficher_cartes_a_remettre']);
    Route::post('valider_remise_cartes', [GestionCartesController::class, 'valider_remise_cartes']);
    Route::post('afficher_bordereau_edition_cartes', [EtatsPDFController::class, 'afficher_bordereau_edition_cartes']);
    Route::get('impression_bordereau_edition_cartes/{option}/{valeur_debut}/{valeur_fin}', [EtatsPDFController::class, 'impression_bordereau_edition_cartes']);
        Route::get('bordereaux-a-editer', [GestionCartesController::class, 'getBordereauxAEditer']);

    Route::get('cartes-editees-du-jour', [GestionCartesController::class, 'getCartesEditeesDuJour']);
    # GESTION DES BADGES
    Route::get('impression_badges/{critere_affichage}/{valeur}', [GestionCartesController::class, 'impression_badges']);
    // Route::get('etat-cartes-adherents', [GestionCartesController::class, 'etatCartesAdherents']);

    # GESTION DES SESSIONS UTILISATEURS
    Route::get('/sessions', [SessionUtilisaController::class, 'index'])->name('sessions.index');
    Route::get('/sessions/create', [SessionUtilisaController::class, 'create'])->name('sessions.create');
    Route::post('/sessions', [SessionUtilisaController::class, 'store'])->name('sessions.store');
    Route::get('/sessions/{login}/{date}', [SessionUtilisaController::class, 'show'])->name('sessions.show');
    Route::get('/sessions/{login}/{date}/edit', [SessionUtilisaController::class, 'edit'])->name('sessions.edit');
    Route::put('/sessions/{login}/{date}', [SessionUtilisaController::class, 'update'])->name('sessions.update');
    Route::delete('/sessions/{login}/{date}', [SessionUtilisaController::class, 'destroy'])->name('sessions.destroy');
    Route::get('/sessions/search', [SessionUtilisaController::class, 'search'])->name('sessions.search');

    # GESTION DES CHEQUES
    Route::post('recherche_libelle_cheque', [GestionReglementsController::class, 'recherche_libelle_cheque']);
    Route::get('impression_cheques/{prestataire}/{banque}/{date_cheque}/{montant_cheque}', [GestionReglementsController::class, 'impression_cheques']);
    Route::post('recherche_factures', [GestionReglementsController::class, 'recherche_factures']);
    Route::post('recherche_detail_factures', [GestionReglementsController::class, 'recherche_detail_factures']);
    Route::post('recherche_detail_facture', [GestionReglementsController::class, 'recherche_detail_facture']);
    Route::post('save_reglement', [GestionReglementsController::class, 'save_reglement']);
    Route::get('impression_bordereau_reglement/{numcheque}/{codbanq}', [GestionReglementsController::class, 'impression_bordereau_reglement']);

    # GESTION DES BONS
    Route::post('afficher_infos_distribution', [GestionStocksBonsController::class, 'afficher_infos_distribution']);
    Route::post('save_distribution_bon', [GestionStocksBonsController::class, 'save_distribution_bon']);

    Route::get('impression_quittance_distribution_bon/{code_sortie}', [GestionStocksBonsController::class, 'impression_quittance_distribution_bon']);

    Route::post('save_commande_bons', [GestionStocksBonsController::class, 'save_commande_bons']);
    Route::post('liste_commande_bons', [GestionStocksBonsController::class, 'liste_commande_bons']);
    Route::get('impression_bon_de_commande/{codecmde}', [GestionStocksBonsController::class, 'impression_bon_de_commande']);
    Route::post('supprime_commande_bon', [GestionStocksBonsController::class, 'suppression_commande_bon']);
    Route::post('save_livraison_bons', [GestionStocksBonsController::class, 'save_livraison_bons']);
    Route::post('save_approvision_site', [GestionStocksBonsController::class, 'save_approvision_site']);

    Route::post('afficher_infos_visualisation_bon', [GestionStocksBonsController::class, 'afficher_infos_visualisation_bon']);
    Route::post('supprime_sortie_bon', [GestionStocksBonsController::class, 'suppression_sortie_bon']);

    # MAINTENANCE (Caches + Processlist)
    Route::post('/maintenance/run', [MaintenanceController::class, 'run'])->name('maintenance.run');

    # MAJ COFOS
    Route::get('maj_cofos', [dashboard::class, 'maj_cofos']);
    // Route::get('maj_zero_bon', [dashboard::class, 'maj_zero_bon']);

    # TEST BENEFICIAIRES PAR FILIATION PAR PRODUIT
    Route::get('test_beneficiaires_filiation_produit', [dashboard::class, 'nombre_beneficiaires_par_filiation_par_produit']);

    // Liste des adhérents et bénéficiaires d'un client (avec filiation)
Route::get('famille-adherents/{numcli}', [App\Http\Controllers\FamilleAdherentsController::class, 'listeAdherents']);

    // Prestataires: listing + API villes
    Route::get('villes.json', function(){
        $villes = DB::table('presta')
            ->select('ville')
            ->whereNotNull('ville')
            ->where('ville','!=','')
            ->distinct()
            ->orderBy('ville')
            ->pluck('ville');
        return response()->json(['success'=>true,'villes'=>$villes]);
    })->name('villes.json');
    Route::get('prestataires', [PrestataireController::class, 'index'])->name('prestataires.index');
    Route::post('prestataires', [PrestataireController::class, 'store'])->name('prestataires.store');

    // Information sur un bon
    Route::get('information-bon/{numero}', [dashboard::class, 'information_bon'])
        ->where('numero', '.*')
        ->name('information.bon');

    # ETAT CLIENT
    Route::get('etat-client', [App\Http\Controllers\EtatClientController::class, 'index'])->name('etat_client.index');
    Route::post('etat-client/generer', [App\Http\Controllers\EtatClientController::class, 'genererRapport'])->name('etat_client.generer');
    Route::post('etat-client/generer-avec-images', [App\Http\Controllers\EtatClientController::class, 'genererRapportAvecImages'])->name('etat_client.generer_avec_images');
Route::post('etat-client/generer-avec-images-png', [App\Http\Controllers\EtatClientController::class, 'genererRapportAvecImagesPNG'])->name('etat_client.generer_avec_images_png');
    Route::post('etat-client/apercu', [App\Http\Controllers\EtatClientController::class, 'apercu'])->name('etat_client.apercu');

    // Routes pour le rapport annuel
    Route::get('etat-client/clients', [App\Http\Controllers\EtatClientController::class, 'getClients'])->name('etat_client.clients');
    Route::get('etat-client/rapport-annuel', [App\Http\Controllers\EtatClientController::class, 'rapportAnnuel'])->name('etat_client.rapport_annuel');
   // Recherche de familles pour Select2 AJAX
    Route::post('etat-client/recherche-familles', [App\Http\Controllers\EtatClientController::class, 'rechercheFamilles'])->name('etat_client.recherche_familles');
    // (supprimé) doublon qui écrasait la route nommée 'modifier_medecin'

        // Chunked JSON endpoint to éviter le timeout en récupérant par lots
    Route::get('etat-client/chunk/beneficiaires-par-filiation-produit', [App\Http\Controllers\EtatClientController::class, 'chunkBeneficiairesParFiliationProduit'])->name('etat_client.chunk_bfp');

        // Consommations par famille/adherent/acte
    Route::post('etat-client/consommations-famille-adherent-acte', [App\Http\Controllers\EtatClientController::class, 'consommationsParFamilleAdherentActe'])->name('etat_client.consos_famille_adherent_acte');
    // Consommations quotidiennes temps réel (par famille et acte)
    Route::get('etat-client/consommations-quotidiennes', [App\Http\Controllers\EtatClientController::class, 'consommationsQuotidiennesParFamilleActe'])->name('etat_client.consos_quotidiennes');

    // (supprimé) doublon qui écrasait la route nommée 'modifier_medecin'
// Emprunt de document : modification (AJAX)
Route::get('/emprunt_document/modifier/{idemprunt}', [EmpruntDocumentController::class, 'edit']);
Route::post('/emprunt_document/modifier/{idemprunt}', [EmpruntDocumentController::class, 'update']);

Route::get('/plafond-pharmacie', [App\Http\Controllers\PlafondPharmacieController::class, 'index'])->name('plafond-pharmacie.index');
Route::get('/plafond-pharmacie/list', [App\Http\Controllers\PlafondPharmacieController::class, 'list'])->name('plafond-pharmacie.list');
Route::get('/plafond-pharmacie/prestataires', [App\Http\Controllers\PlafondPharmacieController::class, 'prestatairesPharmacie'])->name('plafond-pharmacie.prestataires');
Route::get('/plafond-pharmacie', [App\Http\Controllers\PlafondPharmacieController::class, 'index'])->name('plafond-pharmacie.index');
Route::post('/plafond-pharmacie/save', [App\Http\Controllers\PlafondPharmacieController::class, 'save'])->name('plafond-pharmacie.save');
Route::delete('/plafond-pharmacie/{id}', [App\Http\Controllers\PlafondPharmacieController::class, 'delete'])->name('plafond-pharmacie.delete');

// Routes pour la gestion des distributeurs SMS
Route::get('/distributeur-sms/list', [App\Http\Controllers\DistributeurSmsController::class, 'list'])->name('distributeur-sms.list');
Route::post('/distributeur-sms/switch', [App\Http\Controllers\DistributeurSmsController::class, 'switch'])->name('distributeur-sms.switch');
Route::get('/distributeur-sms/active', [App\Http\Controllers\DistributeurSmsController::class, 'getActive'])->name('distributeur-sms.active');

// Reseau de soins par matricule
Route::post('reseau_par_matricule', [ReseauController::class, 'reseau_par_matricule'])->name('reseau_par_matricule');

// Route pour l'assistant IA
Route::post('/ai-assistant/process-question', [App\Http\Controllers\AIAssistantController::class, 'processQuestion'])->name('ai.process.question');

// Routes pour la gestion des services SMS par service
Route::get('/admin/services-sms', function() {
    return view('admin.services_sms');
})->name('admin.services-sms');
Route::get('/service-sms/list', [App\Http\Controllers\ServiceSmsController::class, 'index'])->name('service-sms.list');
Route::get('/service-sms/{serviceNom}', [App\Http\Controllers\ServiceSmsController::class, 'show'])->name('service-sms.show');
Route::post('/service-sms/changer-distributeur', [App\Http\Controllers\ServiceSmsController::class, 'changerDistributeur'])->name('service-sms.changer');
Route::post('/service-sms/creer', [App\Http\Controllers\ServiceSmsController::class, 'store'])->name('service-sms.store');
Route::get('/service-sms/distributeurs/list', [App\Http\Controllers\ServiceSmsController::class, 'getDistributeurs'])->name('service-sms.distributeurs');
Route::post('/service-sms/vider-cache', [App\Http\Controllers\ServiceSmsController::class, 'viderCache'])->name('service-sms.vider-cache');
Route::post('/service-sms/test', [App\Http\Controllers\ServiceSmsController::class, 'testerEnvoi'])->name('service-sms.test');
Route::post('/service-sms/update-credentials', [App\Http\Controllers\ServiceSmsController::class, 'updateCredentials'])->name('service-sms.update-credentials');

//Rapport PDF annuel pour les clients
Route::get('rapportPDF', [App\Http\Controllers\EtatControllerGPDF::class, 'index']);

// Clients pub=1 et polices actives (suspendu=0)
    Route::get('clients_pub', [dashboard::class, 'liste_clients_pub']);
    Route::post('polices_actives', [dashboard::class, 'liste_polices_actives']);

    // Adhérents par police
    Route::post('adherents_par_police', [dashboard::class, 'adherents_par_police']);
    // Adhérents par commerciaux
    Route::post('adherents_par_commerciaux', [dashboard::class, 'adherents_par_commerciaux']);
    Route::post('export_adherents_commerciaux_excel', [dashboard::class, 'export_adherents_commerciaux_excel']);

Route::get('/medicaments/search', [App\Http\Controllers\MedicamentController::class, 'search'])->name('medicaments.search');
// Plafonds pharmacies
    Route::get('plafonds_pharmacies', [dashboard::class, 'plafonds_pharmacies'])->name('plafonds_pharmacies');

Route::post('/pharmacie/verifier-medicament-pathologie', [pharmacie::class, 'verifier_medicament_pathologie_ajax'])->name('pharmacie.verifier_medicament_pathologie');

});
// Route pour obtenir la liste des pathologies
Route::get('liste_pathologies', function() {
    $pathologies = DB::table('pathologie')
        ->select('codpat', 'libelle')
        ->orderBy('libelle')
        ->get();
    return response()->json(['success' => true, 'data' => $pathologies]);
});

// Route pour associer les pathologies à un médicament
Route::post('associer_pathologies_medicament', function(\Illuminate\Http\Request $request) {
    $pr_code = $request->input('pr_code');
    $toAdd = $request->input('codpats_add', []);
    $toRemove = $request->input('codpats_remove', []);

    // Correction : forcer $toAdd et $toRemove en tableau
    if (!is_array($toAdd)) {
        $toAdd = $toAdd ? [$toAdd] : [];
    }
    if (!is_array($toRemove)) {
        $toRemove = $toRemove ? [$toRemove] : [];
    }

    // Ajout des nouvelles associations (évite les doublons)
    foreach($toAdd as $codpat) {
        $exists = DB::table('patho_soigne')
            ->where('pr_code', $pr_code)
            ->where('codpat', $codpat)
            ->exists();
        if(!$exists) {
            DB::table('patho_soigne')->insert([
                'pr_code' => $pr_code,
                'codpat' => $codpat
            ]);
        }
    }

    // Suppression des associations décochées
    if (!empty($toRemove)) {
        DB::table('patho_soigne')
            ->where('pr_code', $pr_code)
            ->whereIn('codpat', $toRemove)
            ->delete();
    }

    return response()->json(['success' => true]);
});

// // Route pour associer les pathologies à un médicament
// Route::post('associer_pathologies_medicament', function() {
//     $pr_code = request('pr_code');
//     $codpats = request('codpats', []);

//     // Supprimer les anciennes associations
//     DB::table('patho_soigne')->where('pr_code', $pr_code)->delete();

//     // Ajouter les nouvelles associations
//     foreach($codpats as $codpat) {
//         DB::table('patho_soigne')->insert([
//             'pr_code' => $pr_code,
//             'codpat' => $codpat
//         ]);
//     }

//     return response()->json(['success' => true]);
// });


// Route::get('/verifier-patho-chronique/{matricule}', [PharmacieController::class, 'verifierPathoChronique']);
