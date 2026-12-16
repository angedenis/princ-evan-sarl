<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\All_model;
use App\Models\User;
use App\Http\Controllers\Createurs;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Notification;
use GuzzleHttp\Client;
use PDF;
use Carbon\Carbon;


class login extends Controller
{
    public function connexion(Request $req)
    {
        $page_data['controleur'] = $req->segment(1);
        $page_data['bandeau'] = "Connexion";

        # RESTER CONNECTER
        if(isset($_COOKIE['rester_connecter_info']))
        {
            $userdata = json_decode($_COOKIE['rester_connecter_info'], true);
            $req->session()->put('userdata', $userdata);
            return redirect()->intended('/')->with('login_success', true);
        }

        # UTILISATEUR NON DECONNECTE
        if(session()->get('userdata'))
        {
            return redirect('/');
        }

        return view('connexion', $page_data);
    }

    public function se_connecter(Request $req)
    {
        $t0 = microtime(true);
        $all_model = new All_model();
        $login = trim($req->input('login') ?? '');
        $mdp = $req->input('mdp') ?? '';
        $se_souvenir_de_moi = $req->input('se_souvenir_de_moi') ?? "";

        $t1 = microtime(true);
        $verif = $login !== ''
            ? DB::table('user')
                ->select(
                    'user_id',
                    'user_username',
                    'user_password',
                    'user_first_name',
                    'user_last_name',
                    'user_email',
                    'user_profil_id',
                    'user_rights',
                    'user_photo',
                    'user_phone',
                    'user_codpresta',
                    'user_codeservice',
                    'user_codsite',
                    'user_firstime',
                    'user_acces',
                    'user_actif',
                    'agent_sogemad'
                )
                ->where('user_username', $login)
                ->first()
            : null;
        $t2 = microtime(true);

        if($verif && $login === $verif->user_username && Hash::check($mdp, $verif->user_password))
        {
            $tAuth = microtime(true);
            # VERIFICATION DE L'ACTIVATION DU COMPTE
            if($verif->user_actif != 0){
                return redirect('connexion')->with('erreur', 'Le compte est inactif.');
            }

            # INITIALISATION DE LA VARIABLE AGENT SOGEMAD
            $userdata['agent_sogemad_connecte'] = 'non';

            # VERIFIONS QUE LE PROFIL EST CLINIQUE
            if($verif->user_profil_id == 13)
            {
                $tClinique = microtime(true);
                $agent_sogemad = (int) ($verif->agent_sogemad ?? 0);

                if($agent_sogemad === 1)
                {
                    # VERIFIONS SI LE COMPTE EST DEJA CONNECTE (sur base du login uniquement)
                    $derniere_connexion = DB::table('session_utilisa')
                                            ->select('date', 'heure')
                                            ->where('login', $login)
                                            ->orderBy('date', 'desc')
                                            ->orderBy('heure', 'desc')
                                            ->first();

                    if($derniere_connexion)
                    {
                        $tSessionCheck = microtime(true);
                        $time1 = Carbon::createFromFormat('H:i:s', $derniere_connexion->heure);
                        $time2 = Carbon::createFromFormat('H:i:s', dateheure(5));

                        if ($time1->diffInMinutes($time2) < 1 && $derniere_connexion->date === date('Y-m-d'))
                        {
                            return redirect('connexion')->with('erreur', 'Ce compte est déjà connecté sur cet ordinateur ou sur un autre ordinateur.<br>Déconnectez-vous ou réessayez dans 10 minutes.');
                        }
                        Log::info('login.timing.session_check', [
                            'login' => $login,
                            'ms' => (int) ((microtime(true) - $tSessionCheck) * 1000)
                        ]);
                    }
                }

                # REMPLACE TOUTE SESSION EXISTANTE POUR CE LOGIN, PUIS INSERE UNE NOUVELLE LIGNE
                $donnees_session = [
                                        'login' => $login,
                                        'codpresta' => $verif->user_codpresta,
                                        'date' => date('Y-m-d'),
                                        'heure' => date('H:i:s')

                                    ];
                DB::table('session_utilisa')->updateOrInsert(['login' => $login], $donnees_session);

                # SI LE CENTRE A UN AGENT SOGEMAD
                if($agent_sogemad != 1)
                {
                    $agent_connecte = DB::table('session_utilisa')
                        ->join('user', 'session_utilisa.login', '=', 'user.user_username')
                        ->where('codpresta', $verif->user_codpresta)
                        ->where('agent_sogemad', 1)
                        ->limit(1)
                        ->exists();
                    if($agent_connecte)
                    {
                        $userdata['agent_sogemad_connecte'] = 'oui';
                    }else
                    {
                        $userdata['agent_sogemad_connecte'] = 'non';
                    }
                }
                Log::info('login.timing.clinique', [
                    'login' => $login,
                    'ms' => (int) ((microtime(true) - $tClinique) * 1000)
                ]);
            }

            # CREATION DES VARIABLES DE SESSION
            $userdata['user_id'] = $verif->user_id;
            $userdata['user_name'] = $verif->user_username;
            $userdata['user_first_name'] = $verif->user_first_name;
            $userdata['user_last_name'] = $verif->user_last_name;
            $userdata['user_email'] = $verif->user_email;
            $userdata['user_profil'] = $verif->user_profil_id;
            $userdata['user_rights'] = $verif->user_rights;
            $userdata['user_photo'] = $verif->user_photo;
            $userdata['user_phone'] = $verif->user_phone;
            $userdata['user_codpresta'] = $verif->user_codpresta;
            $userdata['user_codeservice'] = $verif->user_codeservice;
            $userdata['user_codsite'] = $verif->user_codsite;
            $userdata['user_firstime'] = $verif->user_firstime;
            $userdata['user_acces'] = $verif->user_acces;
            $userdata['agent_sogemad'] = (int) ($verif->agent_sogemad ?? 0);

            # VERIFICATION DE LA DISPONIBILITE DE CHEQUE
            $userdata['codpresta_cheq_dispo'] = Cache::remember(
                'cheq_dispo_' . $verif->user_codpresta,
                now()->addMinutes(5),
                function () use ($verif) {
                    return DB::table('cheq_presta_dispo')
                        ->where('codpresta', $verif->user_codpresta)
                        ->value('codpresta') ?? "";
                }
            );
            $tCheq = microtime(true);

            # LES INFORMATIONS DU PRESTATAIRE
            $presta_info = Cache::remember(
                'presta_info_' . $verif->user_codpresta,
                now()->addMinutes(5),
                function () use ($verif) {
                    return DB::table('presta')
                        ->select('nompresta', 'sans_bon', 'facture_email', 'qte_bon_a_approvisionner')
                        ->where('codpresta', $verif->user_codpresta)
                        ->first();
                }
            );
            $tPresta = microtime(true);
            $userdata['nompresta'] = $presta_info->nompresta ?? '';
            $userdata['sans_bon'] = $presta_info->sans_bon ?? '';
            $userdata['facture_email'] = $presta_info->facture_email ?? '';
            $userdata['qte_bon_a_approvisionner'] = $presta_info->qte_bon_a_approvisionner ?? '';

            # PROFIL
            if($verif->user_profil_id <= 10){$userdata['menu'] = "ESPACE SIEGE";}
            if($verif->user_profil_id == 14){$userdata['menu'] = "ESPACE CHU";}
            if($verif->user_profil_id == 12){$userdata['menu'] = "ESPACE PHARMACIE";}
            if($verif->user_profil_id == 13){$userdata['menu'] = "ESPACE CLINIQUE";}
            if($verif->user_profil_id == 16){$userdata['menu'] = "ESPACE OPTIQUE";}
            if($verif->user_profil_id == 17){$userdata['menu'] = "ESPACE DENTAIRE";}
            if($verif->user_profil_id == 18){$userdata['menu'] = "ESPACE SITE";}

            # MISE EN SESSION
            $req->session()->put('userdata', $userdata);

            # RESTER CONNECTER
            if($se_souvenir_de_moi == 'on')
            {
                $donnees = json_encode($userdata);
                # Créer un cookie nommé 'rester_connecter' avec une valeur 'oui', valable 24 heure
                setcookie('rester_connecter_info', $donnees, time() + 86400, '/');
            }

            Log::info('login.timing', [
                'login' => $login,
                'user_ms' => (int) (($t2 - $t1) * 1000),
                'auth_ms' => (int) (($tAuth - $t2) * 1000),
                'cheq_ms' => (int) (($tCheq - $tAuth) * 1000),
                'presta_ms' => (int) (($tPresta - $tCheq) * 1000),
                'total_ms' => (int) ((microtime(true) - $t0) * 1000)
            ]);

            return redirect()->intended('/')->with('login_success', true);
        }else
        {
            Log::info('login.timing.failed', [
                'login' => $login,
                'total_ms' => (int) ((microtime(true) - $t0) * 1000)
            ]);
            return redirect('connexion')->with('erreur', 'Identifiants incorrects.<br>Contactez votre administrateur pour plus d\'informations.');
        }
    }

    public function enregistrer_utilisateur(Request $req)
    {
        $all_model = new All_model();

        $type_compte_selectionnee = $req->input('type_compte_selectionnee') ?? "";
        $prestataire = $req->input('prestataire') ?? "";
        $login = $req->input('login') ?? "";
        $nom = $req->input('nom') ?? "";
        $prenoms = $req->input('prenoms') ?? "";
        $contact = $req->input('contact') ?? "";
        $profil = $req->input('profil') ?? "";
        $periode = "";
        $date_expiration = "";
        $etat = 0;

        # VERIFICATION DE L'EXISTANCE DU LOGIN
        $verification_login = $all_model->get_table_where('user', 'user_username', $login);
        if(count($verification_login) > 0)
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Le login que vous avez saisi existe déjà.<br>Vous pouvez néanmoins utiliser un autre login.">
            ';
            exit();
        }

        $donnees = array(
                        'user_username' => $login,
                        'user_password' => Hash::make('0000'),
                        'user_first_name' => $nom,
                        'user_last_name' => $prenoms,
                        'user_phone' => $contact,
                        'user_profil_id' => $profil,
                        'user_rights' => $type_compte_selectionnee,
                        'user_make_date' => time(),
                        'user_lang' => 'fr',
                        'user_actif' => $etat,
                        'user_codpresta' => $prestataire,
                        'user_firstime' => 0,
                        'user_periode' => $periode,
                        'user_datepasseconnexion' => $date_expiration,
                        'user_acces' => 1
                        );
        $all_model->add_ligne('user', $donnees);
    }

    public function modifier_mot_de_passe_par_defaut(Request $req)
    {
        $all_model = new All_model();

        $nouveau_mdp = $req->input('nouveau_mdp') ?? "";
        $donnees = array(
                        'user_password' => Hash::make($nouveau_mdp),
                        'user_firstime' => 1
                        );
        $all_model->update_ligne('user', $donnees, 'user_username', session()->get('userdata')['user_name']);
        $req->session()->put('userdata.user_firstime', 1);
    }

    public function reinitialiser_mdp(Request $req)
    {
        $all_model = new All_model();

        $login = $req->input('login') ?? "";
        $prestataire = $req->input('prestataire') ?? "";
        $mdp_defaut = '0000';

        $infos = $all_model->get_table_where('user', 'user_username', $login);

        if(count($infos) > 0)
        {
            if(($infos[0]->user_username == $login)&&($infos[0]->user_codpresta == $prestataire))
            {
                $donnees = [
                            'user_password' => Hash::make($mdp_defaut),
                            'user_firstime' => 0
                           ];
                $all_model->update_ligne('user', $donnees, 'user_username', $login);
            }else
            {
                echo '
                    <input type="hidden" id="status" value="erreur">
                    <input type="hidden" id="message" value="Les informations fournies sont incorrectes. Vérifiez le login ou le prestataire svp.">
                ';
                exit();
            }
        }else
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Le login saisi est incorrect.">
            ';
            exit();
        }
    }

    public function se_connecter_en_tant_que_prestataire(Request $req)
    {
        $all_model = new All_model();
        $codpresta = $req->input('codpresta') ?? "";
        $verification = $all_model->recupere_un_utilisateur_du_prestataire($codpresta);

        if(count($verification) === 0)
        {
            echo '
                <input type="hidden" id="status" value="erreur">
                <input type="hidden" id="message" value="Il semble que le prestataire que vous avez sélectionné ne soit pas informatisé ou ne possède pas de compte validé car aucun compte n\'a été trouvé pour lui.">
            ';
            exit();
        }

        # MISE A JOUR DES VARIABLES DE SESSION
        $userdata['user_id'] = @$verification[0]->user_id;
        $userdata['user_name'] = @$verification[0]->user_username;
        $userdata['user_first_name'] = @$verification[0]->user_first_name;
        $userdata['user_last_name'] = @$verification[0]->user_last_name;
        $userdata['user_email'] = @$verification[0]->user_email;
        $userdata['user_profil'] = @$verification[0]->user_profil_id;
        $userdata['user_rights'] = @$verification[0]->user_rights;
        $userdata['user_photo'] = @$verification[0]->user_photo;
        $userdata['user_phone'] = @$verification[0]->user_phone;
        $userdata['user_codpresta'] = @$verification[0]->user_codpresta;
        $userdata['user_codeservice'] = @$verification[0]->user_codeservice;
        $userdata['user_codsite'] = @$verification[0]->user_codsite;
        $userdata['user_firstime'] = @$verification[0]->user_firstime;
        $userdata['user_acces'] = @$verification[0]->user_acces;

        # VERIFICATION DE LA DISPONIBILITE DE CHEQUE
        $userdata['codpresta_cheq_dispo'] = $all_model->get_field_by_id('cheq_presta_dispo', 'codpresta', 'codpresta', @$verification[0]->user_codpresta);

        # LES INFORMATIONS DU PRESTATAIRE
        $presta_array = $all_model->get_table_where('presta','codpresta', @$verification[0]->user_codpresta);
        $userdata['nompresta'] = $presta_array[0]->nompresta;
        $userdata['sans_bon'] = $presta_array[0]->sans_bon;
        $userdata['facture_email'] = $presta_array[0]->facture_email;
        $userdata['qte_bon_a_approvisionner'] = $presta_array[0]->qte_bon_a_approvisionner;

        $userdata['agent_sogemad_connecte'] = 'non';

        # PROFIL
        if(@$verification[0]->user_profil_id <= 10){$userdata['menu'] = "ESPACE SIEGE";}
        if(@$verification[0]->user_profil_id == 14){$userdata['menu'] = "ESPACE CHU";}
        if(@$verification[0]->user_profil_id == 12){$userdata['menu'] = "ESPACE PHARMACIE";}
        if(@$verification[0]->user_profil_id == 13){$userdata['menu'] = "ESPACE CLINIQUE";}
        if(@$verification[0]->user_profil_id == 16){$userdata['menu'] = "ESPACE OPTIQUE";}
        if(@$verification[0]->user_profil_id == 17){$userdata['menu'] = "ESPACE DENTAIRE";}

        # MISE EN SESSION
        $req->session()->put('userdata', $userdata);

        echo '
                <div style="max-width:420px;margin:2.5rem auto 1.2rem auto;padding:1.3rem 1.2rem;background:#f8fafc;border-radius:16px;border:none;text-align:center;">
                    <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
                        <div class="spinner-border text-success" style="width:2.5rem;height:2.5rem;margin-bottom:1rem;" role="status">
                          <span class="visually-hidden">Chargement...</span>
                        </div>
                        <div style="font-size:1.18rem;font-weight:700;color:#56ab2f;letter-spacing:0.2px;margin-bottom:0.3rem;">Connexion établie</div>
                        <div style="font-size:1.05rem;color:#2d2d44;margin-bottom:0.2rem;">Vous êtes connecté en tant que <span style="color:#58b8e5;font-weight:600;">'.htmlspecialchars($userdata['nompresta']).'</span></div>
                        <div style="font-size:0.98rem;color:#5a5a7a;">Merci de patienter...</div>
                    </div>
                </div>
            ';
    }
        // Réinitialisation globale de tous les mots de passe utilisateurs
    public function reinitialiser_mdp_global(Request $req)
    {
        // Réinitialise tous les mots de passe à '0000' et remet le flag firstime à 0
        \DB::table('user')->update([
            'user_password' => \Hash::make('0000'),
            'user_firstime' => 0
        ]);
        return '<div class="alert alert-success" style="margin:1em 0;">Tous les mots de passe ont été réinitialisés à <b>0000</b>.</div>';
    }

    public function deconnexion(Request $req)
    {
        $all_model = new All_model();
        # SUPPRESSION DE LA SESSION COTE SERVEUR
        $all_model->delete_ligne('session_utilisa', 'login', session()->get('userdata')['user_name'] ?? '');

        # INVALIDATION DE LA SESSION LARAVEL
        $req->session()->invalidate();
        $req->session()->regenerateToken();

        # SUPPRESSION DES COOKIES (y compris 'rester_connecter_info')
        if (isset($_COOKIE) && is_array($_COOKIE)) {
            foreach ($_COOKIE as $cookieName => $cookieValue) {
                setcookie($cookieName, '', time() - 3600, '/');
            }
        }

        return redirect('/connexion')->with("success", "Vous êtes déconnecté avec succès, à bientôt !");
    }
}
