@php
$user = session()->get('userdata');

$excludeLogout =
    ($user['user_profil'] ?? null) == 7
    || ($user['codpresta'] ?? null) == 'S784P'
    || in_array(($user['user_username'] ?? null), ['POUANGOLO', 'PMOUANGOLO']);
@endphp

@if(!$excludeLogout)
<script>
let logoutTimer;

function resetLogoutTimer() {
    clearTimeout(logoutTimer);

    logoutTimer = setTimeout(function () {
        window.location.href = 'deconnexion';
    }, 18000000); // 15 minute
}

['mousemove', 'keydown', 'click', 'scroll', 'touchstart'].forEach(function(evt) {
    window.addEventListener(evt, resetLogoutTimer);
});

resetLogoutTimer();
</script>
@endif
@php
    $couleurHO = 'blue';
    $couleurCH = 'blue';
    $couleurMA = 'blue';
    $couleurSI = 'blue';
    $couleurRE = 'blue';
    $couleurMO = 'blue';
    $couleurSD = 'blue';
    $couleurANA = 'blue';
    $couleur_en_att = 'blue';
    $couleurDiv = 'blue';

    $suite_class_defaut = 'facebook';
    $suite_class_HO = 'facebook';
    $suite_class_CH = 'facebook';
    $suite_class_MA = 'facebook';
    $suite_class_SI = 'facebook';
    $suite_class_RE = 'facebook';
    $suite_class_MO = 'facebook';
    $suite_class_SD = 'facebook';
    $suite_class_ANA = 'facebook';

    if($nombre_hospit > 0)
    {
        $couleurHO = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_HO = 'youtube';
    }
    if($nombre_chirurg > 0)
    {
        $couleurCH = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_CH = 'youtube';
    }
    if($nombre_matern > 0)
    {
        $couleurMA = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_MA = 'youtube';
    }
    if($nombre_soin_infir > 0)
    {
        $couleurSI = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_SI = 'youtube';
    }
    if($nombre_reeduc > 0)
    {
        $couleurRE = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_RE = 'youtube';
    }
    if($nombre_mise_obs > 0)
    {
        $couleurMO = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_MO = 'youtube';
    }
    if($nombre_soins_dentaires > 0)
    {
        $couleurSD = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_SD = 'youtube';
    }
    if($nombre_examens > 0)
    {
        $couleurANA = 'red';
        $couleur_en_att = 'red';
        $couleurDiv = 'red';
        $suite_class_ANA = 'youtube';
    }

    if(($nombre_hospit == 0)&&($nombre_chirurg == 0)&&($nombre_matern == 0)&&($nombre_soin_infir == 0)&&($nombre_reeduc == 0)&&($nombre_mise_obs == 0)&&($nombre_soins_dentaires == 0)&&($nombre_examens == 0))
    {
        $couleurDiv = 'blue';
        $suite_class_defaut = 'facebook';
    }else
    {
        $couleurDiv = 'red';
        $suite_class_defaut = 'youtube';
    }

    if(session()->get('userdata')['sans_bon'] == '1')// sans_bon
    {
        $lien_consultation = "consultation_clinique_numerique";
    }else
    {
        $lien_consultation = "consultation_clinique";
    }
@endphp

<style>
    /* STYLE DE BASE DES RUBRIQUE */
    .rubriques_accueil {
        transition: transform 0.1s ease-in-out;
    }

    /* AJOUT D'UN EFFET ZOOM AU SURVOL DE LA SOURIS */
    .rubriques_accueil:hover
    {
        transform: scale(1.1);
    }

    /* DASHBOARD GRID - Design moderne harmonisé */
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2.2em;
        margin-top: 2em;
    }

    .dashboard-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(32, 72, 112, 0.13);
        padding: 2.1em 2.2em 1.7em 2.2em;
        transition: box-shadow 0.18s, transform 0.18s;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        min-height: 220px;
        position: relative;
        overflow: hidden;
    }

    .dashboard-card:hover {
        box-shadow: 0 16px 48px rgba(32, 72, 112, 0.18);
        transform: translateY(-2px) scale(1.01);
    }

    .dashboard-card-title {
        font-size: 1.25em;
        font-weight: 700;
        color: #204870;
        margin-bottom: 0.7em;
        display: flex;
        align-items: center;
        gap: 0.7em;
    }

    .dashboard-card-img {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        object-fit: cover;
        box-shadow: 0 2px 8px rgba(32, 72, 112, 0.10);
        margin-right: 0.7em;
    }

    .dashboard-card-content {
        font-size: 1.08em;
        color: #222;
        margin-bottom: 0.5em;
    }

    /* STYLES PROFESSIONNELS POUR QUICK CARDS */
    .quick-access-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2em;
        margin-top: 1em;
        padding: 0.5em;
    }

    .quick-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 22px rgba(32, 72, 112, 0.08);
        overflow: hidden;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        border: 1px solid rgba(32, 72, 112, 0.08);
    }

    .quick-card:hover {
        box-shadow: 0 14px 42px rgba(32, 72, 112, 0.16);
        transform: translateY(-6px) scale(1.02);
    }

    .quick-card-img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        transition: transform 0.5s, filter 0.3s;
        filter: brightness(0.93) saturate(1.1);
    }

    .quick-card:hover .quick-card-img {
        transform: scale(1.12);
        filter: brightness(1) saturate(1.18);
    }

    .quick-card-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 160px;
        background: linear-gradient(to bottom, rgba(0,0,0,0.05) 0%, rgba(32, 72, 112, 0.12) 100%);
        opacity: 0.6;
        transition: opacity 0.3s;
    }

    .quick-card:hover .quick-card-overlay {
        opacity: 0.4;
    }

    .quick-card-body {
        padding: 1.5em 1.8em;
        background: linear-gradient(to bottom, #fff 0%, #f9fafb 100%);
    }

    .quick-card-title {
        font-size: 1.15em;
        font-weight: 700;
        color: #204870;
        margin-bottom: 0.4em;
    }

    .quick-card-desc {
        font-size: 0.92em;
        color: #5a6c7d;
        line-height: 1.5;
    }

    .quick-card-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(12px);
        padding: 0.4em 1em;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.9em;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        display: flex;
        align-items: center;
        gap: 0.4em;
    }

    @media (max-width: 900px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
            gap: 1.5em;
        }
        .dashboard-card {
            min-height: 180px;
            padding: 1.5em;
        }
    }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<script src="https://www.gstatic.com/charts/loader.js"></script>
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">

<!--    <span style="width: 100%;" class="badge bg-youtube bg-glow">-->
<!--                        <span style="font-size: 16pt;">-->
<!--                            NOTE ADRESSEE AUX PARTENAIRES-->
<!--                        </span><hr>-->
<!--                        <span style="font-size: 15pt;">-->
<!--                            <marquee onmouseover="this.stop();" onmouseout="this.start();">-->
<!--                                CHERS PRESTATAIRES,-->

<!--LES BONS DATES DU 24/10/2025 ET DU 30/10/2025 QUI NE FIGURENT PAS SUR VOS BORDEREAUX SERONT PRIS EN COMPTE UNIQUEMENT SI VOUS DISPOSEZ DU BON NUMERIQUE IMPRIME DE L’ASSURE.-->

<!--NOUS VOUS PRIONS DONC DE JOINDRE LE BON IMPRIME (OU UNE COPIE DE L'ORDONNANCE MANUELLE) AINSI QUE LE REÇU DU TICKET DE CAISSE A VOTRE BORDEREAU MENSUEL AFIN QUE CES BONS SOIENT VALIDES.-->

<!--MERCI DE VOTRE COLLABORATION.-->

<!--                            </marquee>-->
<!--                        </span>-->
<!--                    </span>-->
                    <br><br>


    @if(session('login_success'))
    <div class="toast-container position-fixed center-0 end-0 p-3" style="z-index: 11000;">
        <div id="login-success-toast" class="toast login-welcome-toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="15000" style="width: 390px; max-width: calc(100vw - 32px); border: 0; border-radius: 16px; overflow: hidden; box-shadow: 0 18px 45px rgba(117, 29, 35, 0.24);">
            <div class="toast-header border-0" style="min-height: 62px; padding: 12px 16px; background: linear-gradient(118deg, #242831 0%, #3b292d 58%, #751d23 100%); color: #fff;">
                <div style="display: grid; width: 38px; height: 38px; margin-right: 10px; place-items: center; border-radius: 11px; background: #fff;">
                    <img src="{{config('app.url')}}public/logope.png" alt="Princ'Evan SARL" style="width: 32px; height: 32px; object-fit: contain;">
                </div>
                <strong class="me-auto" style="font-size: 0.95rem;">Connexion réussie</strong>
                <small style="margin-right: 8px; color: rgba(255, 255, 255, 0.72);">À l'instant</small>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Fermer"></button>
            </div>
            <div class="toast-body" style="display: flex; gap: 14px; align-items: flex-start; padding: 20px; background: #fff;">
                <div style="display: grid; width: 44px; height: 44px; flex: 0 0 44px; place-items: center; border-radius: 50%; background: #fff1f1; color: #d71920; font-size: 1.15rem;">
                    <i class="fa-solid fa-heart" aria-hidden="true"></i>
                </div>
                <div>
                    <p style="margin: 0 0 7px; color: #203d50; font-size: 1.05rem; font-weight: 800;">Nous sommes heureux de vous retrouver.</p>
                    <p style="margin: 0; color: #668093; font-size: 0.86rem; line-height: 1.55;">Vous êtes maintenant connecté à votre espace professionnel. Pour votre sécurité, une déconnexion automatique intervient après 5 minutes d’inactivité.</p>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toastEl = document.getElementById('login-success-toast');
            if (!toastEl) return;
            if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
                var toast = new bootstrap.Toast(toastEl, { autohide: true, delay: 15000 });
                toast.show();
            } else {
                toastEl.classList.add('show');
            }
        });
        window.addEventListener('load', function () {
            var toastEl = document.getElementById('login-success-toast');
            if (!toastEl) return;
            if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
                var toast = new bootstrap.Toast(toastEl, { autohide: true, delay: 15000 });
                toast.show();
            } else {
                toastEl.classList.add('show');
            }
        });
    </script>
    @endif

    @if(session()->get('userdata')['user_profil'] == 16)
    <span style="width: 100%;" class="badge bg-youtube bg-glow">
        <span style="font-size: 16pt;">
            NOTE RELATIVE AUX OPTICIENS
        </span><hr>
        <span style="font-size: 15pt;">
            <marquee onmouseover="this.stop();" onmouseout="this.start();">
                DESORMAIS LE MONTANT TOTAL MENSUEL DES PRISES EN CHARGE D'OPTIQUE EST PLAFONNE A 500.000 F.CFA POUR LES OPTICIENS.
                POUR PLUS D'INFORMATIONS VEUILLEZ CONTACTER A SOGEMAD.
            </marquee>
        </span>
    </span>
                        <br><br>

                    <!-- Notification pour les proforma -->
                    <!--<span style="width: 100%; background-color: #0056b3; color: white;" class="badge bg-glow">-->
                    <!--    <span style="font-size: 16pt; font-weight: bold;">-->
                    <!--        📧 INFORMATION - PROFORMA-->
                    <!--    </span><hr style="border-color: rgba(255,255,255,0.3);">-->
                    <!--    <span style="font-size: 15pt;">-->
                    <!--        <marquee onmouseover="this.stop();" onmouseout="this.start();">-->
                    <!--            LES PROFORMA DOIVENT ÊTRE ENVOYÉS À L'ADRESSE EMAIL : <strong>sogemad@sogemad.com</strong>-->
                    <!--        </marquee>-->
                    <!--    </span>-->
                    <!--</span>-->
                    <!--<br><br>-->
    @endif

    @if(session()->get('userdata')['user_profil'] == 12)
    <div style="display: flex; align-items: center; background: #ff0000; color: white; padding: 5px; border-radius: 5px; width: 100%;">
        <div style="color: black; padding: 5px 10px; font-weight: bold; font-size: 18px; position: relative; border-radius: 5px;">
            <a href="{{URL('courrier/deux_possibilites')}}" target="_blank">
                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" class="btn btn-sm btn-primary waves-effect waves-light">
                    <i class='menu-icon tf-icons ti ti-file'></i> AFFICHER LE COURRIER
                </button>
            </a>
        </div>
        <marquee style="flex: 1; font-size: 20px; padding-left: 10px;" onmouseover="this.stop();" onmouseout="this.start();">
            <strong>Dans le cadre de notre démarche de modernisation et d'amélioration de nos services, nous vous informons qu'à compter du 1er Avril 2025, vous aurez deux (2)
            possibilités de services...</strong>
        </marquee>
    </div>
    <br><br>
    @endif

    @if(session()->get('userdata')['codpresta_cheq_dispo'] == session()->get('userdata')['user_codpresta'])
    <span style="width: 100%; background-color:#a01c1e; color: white; width: 100%; font-weight:bold; font-size: 16pt;" class="badge bg-glow">
        <span style="font-size: 15pt;">
            <marquee onmouseover="this.stop();" onmouseout="this.start();">
                S'IL VOUS PLAIT, INFORMEZ LE RESPONSABLE QUE VOUS DEVEZ PASSER RECUPERER UN REGLEMENT A SOGEMAD, MERCI.
            </marquee>
        </span>
    </span><br><br>
    @endif
    <!-- Hour chart  -->

    <div class="row align-items-center" style="margin-bottom: 1em; background: white; padding: 1.5em 2em; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 100%; margin-left: 5px; overflow: hidden;">

        <div class="col-md-6 d-flex align-items-center" style="margin-bottom: 0;">
            <h3 style="font-size: 1.8em; font-weight: 700; color: #667eea; margin: 0;">
                ALGORWEB .::. V3.9
            </h3>
        </div>
        <div class="col-md-6 d-flex align-items-center justify-content-end flex-wrap" style="margin-bottom: 0; gap: 1em;">



        </div>
    </div>

    @if((session()->get('userdata')['user_profil'] == '1')||(session()->get('userdata')['user_profil'] == '3')||(session()->get('userdata')['user_profil'] == '7'))
                    {{-- <div style="border-bottom: 4px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                        <img onclick="graphes_et_stats();" style="border-radius:3px; width: 100%; height: 200px; cursor: pointer;" title="" class="card-img-top" src="{{config('app.url')}}public/thm/img/img_graph.jpeg" alt="" />
                    </div><br> --}}
                    <!-- Bouton pour afficher/masquer les graphiques -->
                    {{-- <div style="margin-bottom: 10px;">
                        <button id="toggleChartsBtn" type="button" class="btn btn-primary rounded-pill" style="box-shadow: 5px 5px 10px rgba(0,0,0,0.2);">Afficher les graphiques</button>
                    </div> --}}

                    <!-- Panneau des graphiques masqué au démarrage -->
                    <div id="chartsPanel" style="display: none;">
                        <div class="row" style="justify-content:center;align-items:stretch;">
                            <div class="col-md-6">
                                <div class="card mb-4 h-100">
                                    <div class="card-header" style="background:#0056b3;color:#fff;font-weight:bold;">Prises en charge effectuées aujourd'hui</div>
                                    <div class="card-body" style="background:#f8fafd;">
                                        <canvas id="chartPrisesEnChargeJour" onclick="graphes_et_stats();"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card mb-4 h-100">
                                    <div class="card-header" style="background:#b38f00;color:#fff;font-weight:bold;">Consultations et Pharmacies aujourd'hui</div>
                                    <div class="card-body" style="background:#f8fafd;">
                                        <canvas id="chartConsultPharmaJour" onclick="graphes_et_stats();"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="text-align: right; margin-top: 8px;">
                            <button id="closeChartsBtn" type="button" class="btn btn-outline-secondary">Fermer les graphiques</button>
                        </div>
                        <br>
                    </div>
                                                <style>
                                .demandes-attente-section {
                                    margin-bottom: 2em;
                                }
                                .demandes-attente-header {
                                    text-align: center;
                                    margin-bottom: 2em;
                                }
                                .demandes-attente-title {
                                    display: inline-block;
                                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                                    color: white;
                                    padding: 0.9em 2.5em;
                                    border-radius: 50px;
                                    font-size: 1.2em;
                                    font-weight: 700;
                                    box-shadow: 0 8px 24px rgba(102, 126, 234, 0.25);
                                    letter-spacing: 0.3px;
                                }
                                .demandes-grid {
                                    display: grid;
                                    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
                                    gap: 1.5em;
                                    padding: 1.5em;
                                    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                                    border-radius: 20px;
                                    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
                                }
                                .demande-card {
                                    background: white;
                                    border-radius: 16px;
                                    padding: 1.2em 1.5em;
                                    cursor: pointer;
                                    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                                    border: 2px solid transparent;
                                    position: relative;
                                    overflow: hidden;
                                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                                    display: flex;
                                    align-items: center;
                                    gap: 1em;
                                }
                                .demande-card::before {
                                    content: '';
                                    position: absolute;
                                    top: 0;
                                    left: 0;
                                    width: 100%;
                                    height: 4px;
                                    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
                                    transform: scaleX(0);
                                    transition: transform 0.3s ease;
                                }
                                .demande-card:hover::before {
                                    transform: scaleX(1);
                                }
                                .demande-card:hover {
                                    transform: translateY(-8px) scale(1.02);
                                    box-shadow: 0 12px 35px rgba(102, 126, 234, 0.2);
                                    border-color: rgba(102, 126, 234, 0.3);
                                }
                                .demande-card-facebook:hover {
                                    border-color: rgba(59, 89, 152, 0.3);
                                    box-shadow: 0 12px 35px rgba(59, 89, 152, 0.15);
                                }
                                .demande-card-youtube:hover {
                                    border-color: rgba(255, 0, 0, 0.3);
                                    box-shadow: 0 12px 35px rgba(255, 0, 0, 0.15);
                                }
                                .demande-icon-wrapper {
                                    width: 50px;
                                    height: 50px;
                                    border-radius: 12px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    flex-shrink: 0;
                                    background-color: #000080;
                                    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
                                    transition: all 0.3s ease;
                                }
                                .demande-card:hover .demande-icon-wrapper {
                                    transform: rotateY(360deg) scale(1.1);
                                }
                                .demande-icon {
                                    font-size: 1.5em;
                                    color: white;
                                }
                                .demande-content {
                                    flex: 1;
                                    display: flex;
                                    align-items: center;
                                    justify-content: space-between;
                                    gap: 1em;
                                }
                                .demande-title {
                                    font-size: 0.95em;
                                    font-weight: 700;
                                    color: #2d3748;
                                    margin: 0;
                                    text-align: left;
                                    line-height: 1.3;
                                }
                                .demande-badge {
                                    display: inline-block;
                                    background-color: #000080;
                                    color: white;
                                    padding: 0.4em 1em;
                                    border-radius: 50px;
                                    font-weight: 700;
                                    font-size: 0.95em;
                                    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.25);
                                    transition: all 0.3s ease;
                                    flex-shrink: 0;
                                    min-width: 40px;
                                    text-align: center;
                                }
                                .demande-card:hover .demande-badge {
                                    transform: scale(1.15);
                                    box-shadow: 0 6px 18px rgba(102, 126, 234, 0.35);
                                }
                                .demande-badge-facebook {
                                    background: linear-gradient(135deg, #3b5998 0%, #2d4373 100%);
                                }
                                .demande-badge-youtube {
                                    background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);
                                }
                                @media (max-width: 768px) {
                                    .demandes-grid {
                                        grid-template-columns: 1fr;
                                        gap: 1em;
                                        padding: 1em;
                                    }
                                    .demande-card {
                                        padding: 1.5em 1.2em;
                                    }
                                }
                            </style>

                            <div class="demandes-attente-section">
                                {{-- <div class="demandes-attente-header">
                                    <div class="demandes-attente-title">
                                        <i class="ti ti-bell-ringing me-2"></i>
                                        <strong>Demandes en attente</strong>
                                    </div>
                                </div> --}}

                                <div class="demandes-grid">
                                    <div class="demande-card demande-card-{{$suite_class_ANA}}" onclick="appelle_page('traiter_demandes');" role="button" tabindex="0">
                                        <div class="demande-icon-wrapper">
                                            <i class="ti ti-file-analytics demande-icon"></i>
                                        </div>
                                        <div class="demande-content">
                                            <div class="demande-title">Analyses et radios</div>
                                            <span class="demande-badge demande-badge-{{$suite_class_ANA}}">
                                                {{$nombre_examens > 0 ? $nombre_examens : 0}}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="demande-card demande-card-{{$suite_class_HO}}" onclick="appelle_page('traiter_demandes');" role="button" tabindex="0">
                                        <div class="demande-icon-wrapper">
                                            <i class="ti ti-building-hospital demande-icon"></i>
                                        </div>
                                        <div class="demande-content">
                                            <div class="demande-title">Hospitalisations</div>
                                            <span class="demande-badge demande-badge-{{$suite_class_HO}}">
                                                {{$nombre_hospit > 0 ? $nombre_hospit : 0}}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="demande-card demande-card-{{$suite_class_CH}}" onclick="appelle_page('traiter_demandes');" role="button" tabindex="0">
                                        <div class="demande-icon-wrapper">
                                            <i class="ti ti-medical-cross demande-icon"></i>
                                        </div>
                                        <div class="demande-content">
                                            <div class="demande-title">Chirurgies</div>
                                            <span class="demande-badge demande-badge-{{$suite_class_CH}}">
                                                {{$nombre_chirurg > 0 ? $nombre_chirurg : 0}}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="demande-card demande-card-{{$suite_class_MA}}" onclick="appelle_page('traiter_demandes');" role="button" tabindex="0">
                                        <div class="demande-icon-wrapper">
                                            <i class="ti ti-baby-carriage demande-icon"></i>
                                        </div>
                                        <div class="demande-content">
                                            <div class="demande-title">Maternités</div>
                                            <span class="demande-badge demande-badge-{{$suite_class_MA}}">
                                                {{$nombre_matern > 0 ? $nombre_matern : 0}}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="demande-card demande-card-{{$suite_class_SI}}" onclick="appelle_page('traiter_demandes');" role="button" tabindex="0">
                                        <div class="demande-icon-wrapper">
                                            <i class="ti ti-vaccine demande-icon"></i>
                                        </div>
                                        <div class="demande-content">
                                            <div class="demande-title">Soins infirmiers</div>
                                            <span class="demande-badge demande-badge-{{$suite_class_SI}}">
                                                {{$nombre_soin_infir > 0 ? $nombre_soin_infir : 0}}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="demande-card demande-card-{{$suite_class_SD}}" onclick="appelle_page('traiter_demandes');" role="button" tabindex="0">
                                        <div class="demande-icon-wrapper">
                                            <i class="ti ti-dental demande-icon"></i>
                                        </div>
                                        <div class="demande-content">
                                            <div class="demande-title">Soins dentaires</div>
                                            <span class="demande-badge demande-badge-{{$suite_class_SD}}">
                                                {{$nombre_soins_dentaires > 0 ? $nombre_soins_dentaires : 0}}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="demande-card demande-card-{{$suite_class_RE}}" onclick="appelle_page('traiter_demandes');" role="button" tabindex="0">
                                        <div class="demande-icon-wrapper">
                                            <i class="ti ti-physotherapist demande-icon"></i>
                                        </div>
                                        <div class="demande-content">
                                            <div class="demande-title">Rééducations</div>
                                            <span class="demande-badge demande-badge-{{$suite_class_RE}}">
                                                {{$nombre_reeduc > 0 ? $nombre_reeduc : 0}}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="demande-card demande-card-{{$suite_class_MO}}" onclick="appelle_page('traiter_demandes');" role="button" tabindex="0">
                                        <div class="demande-icon-wrapper">
                                            <i class="ti ti-stethoscope demande-icon"></i>
                                        </div>
                                        <div class="demande-content">
                                            <div class="demande-title">Mises en observation</div>
                                            <span class="demande-badge demande-badge-{{$suite_class_MO}}">
                                                {{$nombre_mise_obs > 0 ? $nombre_mise_obs : 0}}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <script>
                        // Toggle d'affichage pour le panneau des graphiques
                        document.addEventListener('DOMContentLoaded', function() {
                            var toggleBtn = document.getElementById('toggleChartsBtn');
                            var closeBtn = document.getElementById('closeChartsBtn');
                            var chartsPanel = document.getElementById('chartsPanel');

                            function showCharts() {
                                if(!chartsPanel) return;
                                chartsPanel.style.display = 'block';
                                if(toggleBtn) toggleBtn.style.display = 'none';
                                // Forcer un resize pour que Chart.js redimensionne correctement
                                setTimeout(function(){ window.dispatchEvent(new Event('resize')); }, 300);
                            }

                            function hideCharts() {
                                if(!chartsPanel) return;
                                chartsPanel.style.display = 'none';
                                if(toggleBtn) toggleBtn.style.display = 'inline-block';
                            }

                            if(toggleBtn) toggleBtn.addEventListener('click', showCharts);
                            if(closeBtn) closeBtn.addEventListener('click', hideCharts);
                        });
                    </script>
                    <style>
                        .card-action-item {
                            background: #fff;
                            border-radius: 14px;
                            box-shadow: 0 3px 18px rgba(32, 72, 112, 0.08);
                            overflow: hidden;
                            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                            cursor: pointer;
                            position: relative;
                            border: 1px solid rgba(88, 184, 229, 0.15);
                        }
                        .card-action-item:hover {
                            box-shadow: 0 12px 35px rgba(32, 72, 112, 0.15);
                            transform: translateY(-5px) scale(1.02);
                            border-color: rgba(88, 184, 229, 0.3);
                        }
                        .card-action-item img {
                            width: 100%;
                            height: 100px;
                            object-fit: cover;
                            transition: transform 0.4s, filter 0.3s;
                            filter: brightness(0.92) saturate(1.08);
                        }
                        .card-action-item:hover img {
                            transform: scale(1.1);
                            filter: brightness(1) saturate(1.15);
                        }
                        .card-action-item::after {
                            content: '';
                            position: absolute;
                            top: 0;
                            left: 0;
                            width: 100%;
                            height: 100%;
                            background: linear-gradient(to bottom, rgba(88, 184, 229, 0.05) 0%, rgba(32, 72, 112, 0.08) 100%);
                            opacity: 0;
                            transition: opacity 0.3s;
                        }
                        .card-action-item:hover::after {
                            opacity: 1;
                        }
                    </style>
                    <div style="border-bottom: 4px solid #000080; border-top: 4px solid #000080; border-left: 2px solid #000080; border-right: 2px solid #000080; overflow:auto; width:100%; border-radius:12px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                        <div style="margin-left: 5px; margin-right: 5px;" class="row mb-5">
                            <div class="mb-1"></div>
                            <div style="margin-bottom: 20px;">
                                <br>
                                <span class="badge rounded-pill bg-label-{{$suite_class_defaut}}" style="font-size: 13pt; padding: 0.8em 2em;">
                                    <center>
                                        <strong>Accès rapide <i class="bi bi-lightning-charge me-2"></i></strong>
                                    </center>
                                </span>
                            </div>
                            <style>
                                .quick-access-grid {
                                    display: grid;
                                    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                                    gap: 1.8em;
                                    margin-top: 1em;
                                }
                                .quick-card {
                                    background: #fff;
                                    border-radius: 18px;
                                    box-shadow: 0 4px 22px rgba(32, 72, 112, 0.08);
                                    overflow: hidden;
                                    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
                                    cursor: pointer;
                                    position: relative;
                                    border: 1px solid rgba(32, 72, 112, 0.08);
                                }
                                .quick-card:hover {
                                    box-shadow: 0 14px 42px rgba(32, 72, 112, 0.16);
                                    transform: translateY(-6px) scale(1.02);
                                }
                                .quick-card-img {
                                    width: 100%;
                                    height: 160px;
                                    object-fit: cover;
                                    transition: transform 0.5s, filter 0.3s;
                                    filter: brightness(0.93) saturate(1.1);
                                }
                                .quick-card:hover .quick-card-img {
                                    transform: scale(1.12);
                                    filter: brightness(1) saturate(1.18);
                                }
                                .quick-card-overlay {
                                    position: absolute;
                                    top: 0;
                                    left: 0;
                                    width: 100%;
                                    height: 160px;
                                    background: linear-gradient(to bottom, rgba(0,0,0,0.05) 0%, rgba(32, 72, 112, 0.12) 100%);
                                    opacity: 0.6;
                                    transition: opacity 0.3s;
                                }
                                .quick-card:hover .quick-card-overlay {
                                    opacity: 0.4;
                                }
                                .quick-card-body {
                                    padding: 1.5em 1.8em;
                                    background: linear-gradient(to bottom, #fff 0%, #f9fafb 100%);
                                }
                                .quick-card-title {
                                    font-size: 1.15em;
                                    font-weight: 700;
                                    color: #204870;
                                    margin-bottom: 0.4em;
                                }
                                .quick-card-desc {
                                    font-size: 0.92em;
                                    color: #5a6c7d;
                                    line-height: 1.5;
                                }
                                .quick-card-badge {
                                    position: absolute;
                                    top: 12px;
                                    right: 12px;
                                    background: rgba(255, 255, 255, 0.98);
                                    backdrop-filter: blur(12px);
                                    padding: 0.4em 1em;
                                    border-radius: 999px;
                                    font-weight: 700;
                                    font-size: 0.9em;
                                    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
                                    display: flex;
                                    align-items: center;
                                    gap: 0.4em;
                                }
                            </style>
                            <div class="quick-access-grid">
                                <div class="quick-card" onclick="appelle_page('traiter_demandes');">
                                    <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=1200&auto=format&fit=crop&q=80" alt="Traiter demandes" class="quick-card-img">
                                    <div class="quick-card-overlay"></div>
                                    <div class="quick-card-badge" style="color: #2196f3;">
                                        <i class="bi bi-files"></i> <span>Demandes</span>
                                    </div>
                                    <div class="quick-card-body">
                                        <h3 class="quick-card-title">Traiter les demandes</h3>
                                        <p class="quick-card-desc">Gérez toutes les demandes de prise en charge</p>
                                    </div>
                                </div>

                                <div class="quick-card" onclick="appelle_page('{{$lien_consultation}}');">
                                    <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=1200&auto=format&fit=crop&q=80" alt="Consultation" class="quick-card-img">
                                    <div class="quick-card-overlay"></div>
                                    <div class="quick-card-badge" style="color: #22c55e;">
                                        <i class="bi bi-heart-pulse"></i> <span>Clinique</span>
                                    </div>
                                    <div class="quick-card-body">
                                        <h3 class="quick-card-title">Consultation clinique</h3>
                                        <p class="quick-card-desc">Enregistrez les consultations médicales</p>
                                    </div>
                                </div>

                                <div class="quick-card" onclick="appelle_page('hospit_maternite_bureau_direct');">
                                    <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=1200&auto=format&fit=crop&q=80" alt="Hospitalisation" class="quick-card-img">
                                    <div class="quick-card-overlay"></div>
                                    <div class="quick-card-badge" style="color: #f59e0b;">
                                        <i class="bi bi-hospital"></i> <span>Bureau</span>
                                    </div>
                                    <div class="quick-card-body">
                                        <h3 class="quick-card-title">Hospit. en bureau direct</h3>
                                        <p class="quick-card-desc">Validez hospitalisation et maternité</p>
                                    </div>
                                </div>

                                <div class="quick-card" onclick="appelle_page('analyse_radio_bureau_direct');">
                                    <img src="https://images.unsplash.com/photo-1530497610245-94d3c16cda28?w=1200&auto=format&fit=crop&q=80" alt="Analyses" class="quick-card-img">
                                    <div class="quick-card-overlay"></div>
                                    <div class="quick-card-badge" style="color: #6366f1;">
                                        <i class="bi bi-file-medical"></i> <span>Radios</span>
                                    </div>
                                    <div class="quick-card-body">
                                        <h3 class="quick-card-title">Analyses & radios bureau direct</h3>
                                        <p class="quick-card-desc">Validez analyses et imagerie médicale</p>
                                    </div>
                                </div>

                                <div class="quick-card" onclick="appelle_page('visualisation');">
                                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1200&auto=format&fit=crop&q=80" alt="Visualisation" class="quick-card-img">
                                    <div class="quick-card-overlay"></div>
                                    <div class="quick-card-badge" style="color: #10b981;">
                                        <i class="bi bi-eye"></i> <span>Vue</span>
                                    </div>
                                    <div class="quick-card-body">
                                        <h3 class="quick-card-title">Visualisation demandes</h3>
                                        <p class="quick-card-desc">Vue d'ensemble des demandes traitées</p>
                                    </div>
                                </div>

                                <div class="quick-card" onclick="appelle_page('calculer_majoration');">
                                    <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=1200&auto=format&fit=crop&q=80" alt="Majoration" class="quick-card-img">
                                    <div class="quick-card-overlay"></div>
                                    <div class="quick-card-badge" style="color: #3b82f6;">
                                        <i class="bi bi-percent"></i> <span>Calcul</span>
                                    </div>
                                    <div class="quick-card-body">
                                        <h3 class="quick-card-title">Majoration</h3>
                                        <p class="quick-card-desc">Calculez les majorations selon taux</p>
                                    </div>
                                </div>

                                <div class="quick-card" onclick="appelle_page('supprimer_bon');">
                                    <img src="https://images.unsplash.com/photo-1586281380349-632531db7ed4?w=1200&auto=format&fit=crop&q=80" alt="Supprimer" class="quick-card-img">
                                    <div class="quick-card-overlay"></div>
                                    <div class="quick-card-badge" style="color: #ef4444;">
                                        <i class="bi bi-trash"></i> <span>Suppression</span>
                                    </div>
                                    <div class="quick-card-body">
                                        <h3 class="quick-card-title">Supprimer bon</h3>
                                        <p class="quick-card-desc">Annulez ou supprimez des bons édités</p>
                                    </div>
                                </div>

                                <div class="quick-card" onclick="appelle_page('ajouter_produit_pharmaceutique');">
                                    <img src="https://images.unsplash.com/photo-1585435557343-3b092031a831?w=1200&auto=format&fit=crop&q=80" alt="Médicament" class="quick-card-img">
                                    <div class="quick-card-overlay"></div>
                                    <div class="quick-card-badge" style="color: #8b5cf6;">
                                        <i class="bi bi-capsule"></i> <span>Pharma</span>
                                    </div>
                                    <div class="quick-card-body">
                                        <h3 class="quick-card-title">Ajouter médicament</h3>
                                        <p class="quick-card-desc">Ajoutez un produit pharmaceutique</p>
                                    </div>
                                </div>

                                <div class="quick-card" onclick="appelle_page('prix_produits_pharmaceutiques');">
                                    <img src="https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=1200&auto=format&fit=crop&q=80" alt="Prix médicament" class="quick-card-img">
                                    <div class="quick-card-overlay"></div>
                                    <div class="quick-card-badge" style="color: #14b8a6;">
                                        <i class="bi bi-tag"></i> <span>Prix</span>
                                    </div>
                                    <div class="quick-card-body">
                                        <h3 class="quick-card-title">Prix de médicament</h3>
                                        <p class="quick-card-desc">Recherchez le prix d'un médicament</p>
                                    </div>
                                </div>

                                <div class="quick-card" onclick="appelle_page('verification_optique');">
                                    <img src="https://images.unsplash.com/photo-1574258495973-f010dfbb5371?w=1200&auto=format&fit=crop&q=80" alt="Vérification optique" class="quick-card-img">
                                    <div class="quick-card-overlay"></div>
                                    <div class="quick-card-badge" style="color: #ec4899;">
                                        <i class="bi bi-eye-glasses"></i> <span>Optique</span>
                                    </div>
                                    <div class="quick-card-body">
                                        <h3 class="quick-card-title">Vérification optique</h3>
                                        <p class="quick-card-desc">Vérifiez les codes et prises en charge</p>
                                    </div>
                                </div>

                                <div class="quick-card" onclick="appelle_formulaire('creation_agence_optique');">
                                    <img src="https://images.unsplash.com/photo-1516714819001-8ee7a13b71d7?w=1200&auto=format&fit=crop&q=80" alt="Agence optique" class="quick-card-img">
                                    <div class="quick-card-overlay"></div>
                                    <div class="quick-card-badge" style="color: #f97316;">
                                        <i class="bi bi-shop"></i> <span>Agence</span>
                                    </div>
                                    <div class="quick-card-body">
                                        <h3 class="quick-card-title">Agence optique</h3>
                                        <p class="quick-card-desc">Créez une nouvelle agence optique</p>
                                    </div>
                                </div>

                                <div class="quick-card" onclick="appelle_page('parametrages_divers');">
                                    <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=1200&auto=format&fit=crop&q=80" alt="Paramétrages" class="quick-card-img">
                                    <div class="quick-card-overlay"></div>
                                    <div class="quick-card-badge" style="color: #6366f1;">
                                        <i class="bi bi-gear"></i> <span>Config</span>
                                    </div>
                                    <div class="quick-card-body">
                                        <h3 class="quick-card-title">Paramétrages divers</h3>
                                        <p class="quick-card-desc">Configurez les options avancées</p>
                                    </div>
                                </div>
                            </div>
                            <br><br>

                            <div class="mb-5"></div>

                        </div>
                    </div>
                    @endif
   <!-- Accueil pour les pharmaciens -->
    @if(session()->get('userdata')['user_profil'] == '12')
    <div style="border-bottom: 4px solid #000080; border-top: 4px solid #000080; border-left: 2px solid #000080; border-right: 2px solid #000080; overflow:auto; width:100%; border-radius:12px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
        <div style="margin-left: 5px; margin-right: 5px;">
            <div style="margin-bottom: 10px;"></div>
            <div style="margin-bottom: 20px;">
                <span class="badge rounded-pill bg-label-facebook" style="font-size: 13pt; padding: 0.8em 2em;">
                    <center>
                        <strong>ACCUEIL PHARMACIENS</strong> - Accès rapide <i class="bi bi-lightning-charge me-2"></i>
                    </center>
                </span>
            </div>

            <div class="quick-access-grid">
                <div class="quick-card" onclick="appelle_page('servir_bon')">
                    <img src="https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=1200&auto=format&fit=crop&q=80" alt="Servir un bon" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #22c55e;">
                        <i class="bi bi-prescription2"></i> <span>Bon</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Servir un bon</h3>
                        <p class="quick-card-desc">Enregistrer la délivrance d'un bon pharmaceutique</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('tableau_bord')">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&auto=format&fit=crop&q=80" alt="Tableau de bord" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #3b82f6;">
                        <i class="bi bi-bar-chart-fill"></i> <span>Tableau</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Tableau de bord</h3>
                        <p class="quick-card-desc">Visualiser les statistiques et indicateurs</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('facturation_mensuelle')">
                    <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=1200&auto=format&fit=crop&q=80" alt="Facturation mensuelle" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #f59e0b;">
                        <i class="bi bi-receipt"></i> <span>Facture</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Facturation mensuelle</h3>
                        <p class="quick-card-desc">Valider et imprimer le bordereau mensuel</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    <!-- Accueil pour les cliniques -->
    @if((session()->get('userdata')['user_profil'] == '13')||(session()->get('userdata')['user_profil'] == '14'))
    <div style="border-bottom: 4px solid #000080; border-top: 4px solid #000080; border-left: 2px solid #000080; border-right: 2px solid #000080; overflow:auto; width:100%; border-radius:12px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
        <div style="margin-left: 5px; margin-right: 5px;">
            <div style="margin-bottom: 10px;"></div>
            <div style="margin-bottom: 20px;">
                <span class="badge rounded-pill bg-label-facebook" style="font-size: 13pt; padding: 0.8em 2em;">
                    <center>
                        <strong>ACCUEIL CLINIQUES</strong> - Accès rapide <i class="bi bi-lightning-charge me-2"></i>
                    </center>
                </span>
            </div>

            <div class="quick-access-grid">
                @if(session()->get('userdata')['agent_sogemad_connecte'] == 'non')
                <div class="quick-card" onclick="appelle_page('{{$lien_consultation}}')">
                    <img src="https://images.unsplash.com/photo-1505751172876-fa1923c5c528?w=1200&auto=format&fit=crop&q=80" alt="Consultation" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #22c55e;">
                        <i class="bi bi-hospital"></i> <span>Consultation</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Consultation clinique</h3>
                        <p class="quick-card-desc">Enregistrer et imprimer un bon de consultation clinique</p>
                    </div>
                </div>
                @endif

                <div class="quick-card" onclick="appelle_page('hospit_maternite')">
                    <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=1200&auto=format&fit=crop&q=80" alt="Hospitalisation" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #f59e0b;">
                        <i class="bi bi-building"></i> <span>Hospit.</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Hospit. & Maternité</h3>
                        <p class="quick-card-desc">Prise en charge hospitalisation, maternité, chirurgie</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('analyse_radio')">
                    <img src="https://images.unsplash.com/photo-1530497610245-94d3c16cda28?w=1200&auto=format&fit=crop&q=80" alt="Analyse" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #6366f1;">
                        <i class="bi bi-file-medical"></i> <span>Analyse</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Analyse & Radio</h3>
                        <p class="quick-card-desc">Soumettre une prise en charge d'analyse et de radio</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('soins_dentaire')">
                    <img src="https://images.unsplash.com/photo-1606811841689-23dfddce3e95?w=1200&auto=format&fit=crop&q=80" alt="Soins dentaires" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #06b6d4;">
                        <i class="bi bi-heart-pulse"></i> <span>Dentaire</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Soins dentaires</h3>
                        <p class="quick-card-desc">Soumettre une prise en charge de soins dentaires</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('visualisation')">
                    <img src="https://images.unsplash.com/photo-1568667256549-094345857637?w=1200&auto=format&fit=crop&q=80" alt="Visualisation" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #8b5cf6;">
                        <i class="bi bi-eye"></i> <span>Visualisation</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Visualisation demandes</h3>
                        <p class="quick-card-desc">Visualiser et imprimer les prises en charges</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('tableau_bord')">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&auto=format&fit=crop&q=80" alt="Tableau de bord" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #3b82f6;">
                        <i class="bi bi-bar-chart-fill"></i> <span>Tableau</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Tableau de bord</h3>
                        <p class="quick-card-desc">Récapitulatif des bons édités sur une période</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('facturation_interne')">
                    <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=1200&auto=format&fit=crop&q=80" alt="Facturation interne" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #10b981;">
                        <i class="bi bi-calculator"></i> <span>Facture</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Facturation interne</h3>
                        <p class="quick-card-desc">Facturer les prises en charge accordées</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('facturation_mensuelle')">
                    <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=1200&auto=format&fit=crop&q=80" alt="Facturation mensuelle" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #f59e0b;">
                        <i class="bi bi-receipt"></i> <span>Mensuel</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Facturation mensuelle</h3>
                        <p class="quick-card-desc">Valider et imprimer le bordereau mensuel</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    <!-- Accueil pour les dentistes -->
    @if(session()->get('userdata')['user_profil'] == '17')
    <div style="border-bottom: 4px solid #000080; border-top: 4px solid #000080; border-left: 2px solid #000080; border-right: 2px solid #000080; overflow:auto; width:100%; border-radius:12px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
        <div style="margin-left: 5px; margin-right: 5px;">
            <div style="margin-bottom: 10px;"></div>
            <div style="margin-bottom: 20px;">
                <span class="badge rounded-pill bg-label-facebook" style="font-size: 13pt; padding: 0.8em 2em;">
                    <center>
                        <strong>ACCUEIL DENTISTES</strong> - Accès rapide <i class="bi bi-lightning-charge me-2"></i>
                    </center>
                </span>
            </div>

            <div class="quick-access-grid">
                <div class="quick-card" onclick="appelle_page('{{$lien_consultation}}')">
                    <img src="https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?w=1200&auto=format&fit=crop&q=80" alt="Consultation dentaire" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #22c55e;">
                        <i class="bi bi-tooth"></i> <span>Consultation</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Consultation dentaire</h3>
                        <p class="quick-card-desc">Enregistrer et imprimer un bon de consultation dentaire</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('soins_dentaire')">
                    <img src="https://images.unsplash.com/photo-1606811841689-23dfddce3e95?w=1200&auto=format&fit=crop&q=80" alt="Soins dentaires" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #06b6d4;">
                        <i class="bi bi-heart-pulse"></i> <span>Soins</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Soins dentaires</h3>
                        <p class="quick-card-desc">Soumettre une prise en charge de soins dentaires</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('visualisation')">
                    <img src="https://images.unsplash.com/photo-1568667256549-094345857637?w=1200&auto=format&fit=crop&q=80" alt="Visualisation" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #8b5cf6;">
                        <i class="bi bi-eye"></i> <span>Visualisation</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Visualisation demandes</h3>
                        <p class="quick-card-desc">Visualiser et imprimer les prises en charges</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('tableau_bord')">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&auto=format&fit=crop&q=80" alt="Tableau de bord" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #3b82f6;">
                        <i class="bi bi-bar-chart-fill"></i> <span>Tableau</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Tableau de bord</h3>
                        <p class="quick-card-desc">Récapitulatif des bons édités sur une période</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('facturation_mensuelle')">
                    <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=1200&auto=format&fit=crop&q=80" alt="Facturation mensuelle" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #f59e0b;">
                        <i class="bi bi-receipt"></i> <span>Facture</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Facturation mensuelle</h3>
                        <p class="quick-card-desc">Valider et imprimer le bordereau mensuel</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    <!-- Accueil pour les optiques -->
    @if(session()->get('userdata')['user_profil'] == '16')
    <div style="border-bottom: 4px solid #000080; border-top: 4px solid #000080; border-left: 2px solid #000080; border-right: 2px solid #000080; overflow:auto; width:100%; border-radius:12px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
        <div style="margin-left: 5px; margin-right: 5px;">
            <div style="margin-bottom: 10px;"></div>
            <div style="margin-bottom: 20px;">
                <span class="badge rounded-pill bg-label-facebook" style="font-size: 13pt; padding: 0.8em 2em;">
                    <center>
                        <strong>ACCUEIL OPTIQUES</strong> - Accès rapide <i class="bi bi-lightning-charge me-2"></i>
                    </center>
                </span>
            </div>

            <div class="quick-access-grid">
                <div class="quick-card" onclick="appelle_page('visualisation')">
                    <img src="https://images.unsplash.com/photo-1568667256549-094345857637?w=1200&auto=format&fit=crop&q=80" alt="Visualisation" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #8b5cf6;">
                        <i class="bi bi-eye"></i> <span>Visualisation</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Visualisation demandes</h3>
                        <p class="quick-card-desc">Visualiser et imprimer les prises en charges</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('tableau_bord')">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&auto=format&fit=crop&q=80" alt="Tableau de bord" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #3b82f6;">
                        <i class="bi bi-bar-chart-fill"></i> <span>Tableau</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Tableau de bord</h3>
                        <p class="quick-card-desc">Récapitulatif des bons édités sur une période</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('facturation_mensuelle')">
                    <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=1200&auto=format&fit=crop&q=80" alt="Facturation mensuelle" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #f59e0b;">
                        <i class="bi bi-receipt"></i> <span>Facture</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Facturation mensuelle</h3>
                        <p class="quick-card-desc">Valider et imprimer le bordereau mensuel</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- SIEGE -->
    <!-- REGLEMENT -->
    @if((session()->get('userdata')['user_profil'] == '5')||(session()->get('userdata')['user_profil'] == '7'))
    @if(session()->get('userdata')['user_profil'] == '7')<div class="mb-3"></div>@endif
    <div style="border-bottom: 4px solid #000080; border-top: 4px solid #000080; border-left: 2px solid #000080; border-right: 2px solid #000080; overflow:auto; width:100%; border-radius:12px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
        <div style="margin-left: 5px; margin-right: 5px;" class="row">
            <div style="margin-bottom: 10px;"></div>
            <div style="margin-bottom: 20px;">
                <span class="badge rounded-pill bg-label-facebook" style="font-size: 13pt; padding: 0.8em 2em;">
                    <center>
                        <strong>SERVICE REGLEMENT</strong> - Accès rapide <i class="bi bi-lightning-charge me-2"></i>
                    </center>
                </span>
            </div>
            <div class="quick-access-grid">
            <div class="quick-card" onclick="appelle_page('reglement_facture');">
                <img src="https://images.unsplash.com/photo-1633158829875-e5316a358c6f?w=1200&auto=format&fit=crop&q=80" alt="Règlement factures" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #2196f3;">
                    <i class="bi bi-cash-stack"></i> <span>Paiements</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Règlement factures</h3>
                    <p class="quick-card-desc">Effectuer les règlements des prestataires</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('remise_cheque');">
                <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=1200&auto=format&fit=crop&q=80" alt="Consultations & remises" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #22c55e;">
                    <i class="bi bi-bank"></i> <span>Remises</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Consultations & remises</h3>
                    <p class="quick-card-desc">Consulter et effectuer des remises de chèques</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('cheques_en_instance');">
                <img src="https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?w=1200&auto=format&fit=crop&q=80" alt="Disponibilité chèques" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #f59e0b;">
                    <i class="bi bi-credit-card"></i> <span>Chèques</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Disponibilité chèques</h3>
                    <p class="quick-card-desc">Vérifier chèques disponibles pour remise</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('rapports_et_statistiques');">
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&auto=format&fit=crop&q=80" alt="Rapports" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #6366f1;">
                    <i class="bi bi-file-bar-graph"></i> <span>Stats</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Rapports</h3>
                    <p class="quick-card-desc">Rapports et statistiques divers</p>
                </div>
            </div>
            </div>
        </div>
    </div>
    @endif

    <!-- PRODUCTION -->
    @if((session()->get('userdata')['user_profil'] == '2')||(session()->get('userdata')['user_profil'] == '7'))
    @if(session()->get('userdata')['user_profil'] == '7')<div class="mb-3"></div>@endif
    <div style="border-bottom: 4px solid #000080; border-top: 4px solid #000080; border-left: 2px solid #000080; border-right: 2px solid #000080; overflow:auto; width:100%; border-radius:12px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
        <div style="margin-left: 5px; margin-right: 5px;" class="row">
            <div style="margin-bottom: 10px;"></div>
            <div style="margin-bottom: 20px;">
                <span class="badge rounded-pill bg-label-facebook" style="font-size: 13pt; padding: 0.8em 2em;">
                    <center>
                        <strong>SERVICE PRODUCTION</strong> - Accès rapide <i class="bi bi-lightning-charge me-2"></i>
                    </center>
                </span>
            </div>
            <div class="quick-access-grid">
            <div class="quick-card" onclick="appelle_page('procedure_souscription');">
                <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=1200&auto=format&fit=crop&q=80" alt="Procédure souscription" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #2196f3;">
                    <i class="bi bi-files"></i> <span>Contrats</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Procédure souscription</h3>
                    <p class="quick-card-desc">Souscription des sociétés privées</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('remise_cartes');">
                <img src="https://images.unsplash.com/photo-1563013544-824ae1b704d3?w=1200&auto=format&fit=crop&q=80" alt="Remise de cartes" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #22c55e;">
                    <i class="bi bi-credit-card-2-front"></i> <span>Cartes</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Remise de cartes</h3>
                    <p class="quick-card-desc">Remise de cartes aux assurés</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('distribution_bon');">
                <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1200&auto=format&fit=crop&q=80" alt="Distribution bons" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #f59e0b;">
                    <i class="bi bi-ticket-perforated"></i> <span>Bons</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Distribution bons</h3>
                    <p class="quick-card-desc">Distribution des bons de prise en charge</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('gestion_familles');">
                <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=1200&auto=format&fit=crop&q=80" alt="Gestion familles" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #6366f1;">
                    <i class="bi bi-people"></i> <span>Familles</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Gestion familles</h3>
                    <p class="quick-card-desc">Gestion des dossiers familles</p>
                </div>
            </div>
            </div>
        </div>
        <!--<div id="resultats_cartes_jour"></div>-->
    </div>
    @endif

    <!-- COMPTABILITE -->
    @if((session()->get('userdata')['user_profil'] == '6')||(session()->get('userdata')['user_profil'] == '7'))
    @if(session()->get('userdata')['user_profil'] == '7')<div class="mb-3"></div>@endif
    <div style="border-bottom: 4px solid #000080; border-top: 4px solid #000080; border-left: 2px solid #000080; border-right: 2px solid #000080; overflow:auto; width:100%; border-radius:12px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
        <div style="margin-left: 5px; margin-right: 5px;" class="row">
            <div style="margin-bottom: 10px;"></div>
            <div style="margin-bottom: 20px;">
                <span class="badge rounded-pill bg-label-facebook" style="font-size: 13pt; padding: 0.8em 2em;">
                    <center>
                        <strong>SERVICE COMPTABILITE</strong> - Accès rapide <i class="bi bi-lightning-charge me-2"></i>
                    </center>
                </span>
            </div>
            <div class="quick-access-grid">
            <div class="quick-card" onclick="appelle_page('encaissements');">
                <img src="https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?w=1200&auto=format&fit=crop&q=80" alt="Encaissement" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #10b981;">
                    <i class="bi bi-cash-coin"></i> <span>Caisse</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Encaissement</h3>
                    <p class="quick-card-desc">Opérations d'entrées et sorties de caisse</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('paiement_commissions');">
                <img src="https://images.unsplash.com/photo-1633158829875-e5316a358c6f?w=1200&auto=format&fit=crop&q=80" alt="Paiement commissions" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #3b82f6;">
                    <i class="bi bi-wallet2"></i> <span>Commissions</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Paiement commissions</h3>
                    <p class="quick-card-desc">Payer les commissions aux intermédiaires</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('validation_commissions');">
                <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=1200&auto=format&fit=crop&q=80" alt="Validation commissions" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #8b5cf6;">
                    <i class="bi bi-check2-circle"></i> <span>Validation</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Validation commissions</h3>
                    <p class="quick-card-desc">Valider les commissions avant paiement</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('edition_etats_comptabilite');">
                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1200&auto=format&fit=crop&q=80" alt="Bilan caisse" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #f59e0b;">
                    <i class="bi bi-calculator"></i> <span>Bilan</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Bilan caisse</h3>
                    <p class="quick-card-desc">Point de caisse et impression des états</p>
                </div>
            </div>
            </div>
        </div>
    </div>
    @endif

    <!-- SINISTRE -->
    @if((session()->get('userdata')['user_profil'] == '4')||(session()->get('userdata')['user_profil'] == '7'))
    @if(session()->get('userdata')['user_profil'] == '7')<div class="mb-3"></div>@endif
    <div style="border-bottom: 4px solid #000080; border-top: 4px solid #000080; border-left: 2px solid #000080; border-right: 2px solid #000080; overflow:auto; width:100%; border-radius:12px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
        <div style="margin-left: 5px; margin-right: 5px;" class="row">
            <div style="margin-bottom: 10px;"></div>
            <div style="margin-bottom: 20px;">
                <span class="badge rounded-pill bg-label-facebook" style="font-size: 13pt; padding: 0.8em 2em;">
                    <center>
                        <strong>SERVICE SINISTRE</strong> - Accès rapide <i class="bi bi-lightning-charge me-2"></i>
                    </center>
                </span>
            </div>
            <div class="quick-access-grid">
            <div class="quick-card" onclick="appelle_page('saisie_des_bons');">
                <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1200&auto=format&fit=crop&q=80" alt="Saisie bons" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #2196f3;">
                    <i class="bi bi-pencil-square"></i> <span>Saisie</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Saisie bons</h3>
                    <p class="quick-card-desc">Saisir des bons de factures manuelles</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('validation_factures');">
                <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1200&auto=format&fit=crop&q=80" alt="Validation factures" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #22c55e;">
                    <i class="bi bi-check-circle"></i> <span>Validation</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Validation factures</h3>
                    <p class="quick-card-desc">Valider les factures saisies</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('edition_quittance');">
                <img src="https://images.unsplash.com/photo-1544654803-b69140b285a1?w=1200&auto=format&fit=crop&q=80" alt="Edition quittances" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #f59e0b;">
                    <i class="bi bi-receipt"></i> <span>Quittances</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Edition quittances</h3>
                    <p class="quick-card-desc">Editer les quittances de règlement</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('reception_factures_systeme');">
                <img src="https://images.unsplash.com/photo-1568667256549-094345857637?w=1200&auto=format&fit=crop&q=80" alt="Réception système" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #6366f1;">
                    <i class="bi bi-printer"></i> <span>Imprimées</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Réception système</h3>
                    <p class="quick-card-desc">Réception des factures imprimées</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('saisie_des_factures_manuelles');">
                <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=1200&auto=format&fit=crop&q=80" alt="Réception manuelle" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #10b981;">
                    <i class="bi bi-file-earmark-text"></i> <span>Manuelle</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Réception manuelle</h3>
                    <p class="quick-card-desc">Réception des factures manuelles</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('rechercher_factures');">
                <img src="https://images.unsplash.com/photo-1488998427799-e3362cec87c3?w=1200&auto=format&fit=crop&q=80" alt="Rechercher factures" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #3b82f6;">
                    <i class="bi bi-search"></i> <span>Recherche</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Rechercher factures</h3>
                    <p class="quick-card-desc">Rechercher et consulter des factures</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('reception_factures_box');">
                <img src="https://images.unsplash.com/photo-1553413077-190dd305871c?w=1200&auto=format&fit=crop&q=80" alt="Réception box" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #8b5cf6;">
                    <i class="bi bi-inbox"></i> <span>Box</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Réception box</h3>
                    <p class="quick-card-desc">Réception des factures via box</p>
                </div>
            </div>
            <div class="quick-card" onclick="appelle_page('rechercher_prestataires');">
                <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1200&auto=format&fit=crop&q=80" alt="Rechercher prestataires" class="quick-card-img">
                <div class="quick-card-overlay"></div>
                <div class="quick-card-badge" style="color: #ec4899;">
                    <i class="bi bi-hospital"></i> <span>Prestataires</span>
                </div>
                <div class="quick-card-body">
                    <h3 class="quick-card-title">Rechercher prestataires</h3>
                    <p class="quick-card-desc">Rechercher et consulter des prestataires</p>
                </div>
            </div>
            </div>
        </div>
    </div>
    @endif

    <!-- ARCHIVAGE -->
    @if((session()->get('userdata')['user_profil'] == '9')||(session()->get('userdata')['user_profil'] == '7'))
    @if(session()->get('userdata')['user_profil'] == '7')<div class="mb-3"></div>@endif
    <div style="border-bottom: 4px solid #000080; border-top: 4px solid #000080; border-left: 2px solid #000080; border-right: 2px solid #000080; overflow:auto; width:100%; border-radius:12px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
        <div style="margin-left: 5px; margin-right: 5px;" class="row">
            <div style="margin-bottom: 10px;"></div>
            <div style="margin-bottom: 20px;">
                <span class="badge rounded-pill bg-label-facebook" style="font-size: 13pt; padding: 0.8em 2em;">
                    <center>
                        <strong>ARCHIVAGE ELECTRONIQUE</strong> - Accès rapide <i class="bi bi-lightning-charge me-2"></i>
                    </center>
                </span>
            </div>
            <div class="quick-access-grid">
                <div class="quick-card" onclick="appelle_page('archiver_document');">
                    <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=1200&auto=format&fit=crop&q=80" alt="Archiver" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #3b82f6;">
                        <i class="bi bi-archive"></i> <span>Archivage</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Archiver un document</h3>
                        <p class="quick-card-desc">Numérisez et archivez vos documents</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('lot_rangement');">
                    <img src="https://images.unsplash.com/photo-1507925921958-8a62f3d1a50d?w=1200&auto=format&fit=crop&q=80" alt="Rangement" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #f59e0b;">
                        <i class="bi bi-inbox-fill"></i> <span>Salle</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Lot de rangement</h3>
                        <p class="quick-card-desc">Organisez les archives en salle</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('rechercher_assure');">
                    <img src="https://images.unsplash.com/photo-1568667256549-094345857637?w=1200&auto=format&fit=crop&q=80" alt="Recherche" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #06b6d4;">
                        <i class="bi bi-folder2-open"></i> <span>Recherche</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Rechercher dossier famille</h3>
                        <p class="quick-card-desc">Trouvez rapidement un dossier archivé</p>
                    </div>
                </div>

                <div class="quick-card" onclick="appelle_page('parametres_archivage');">
                    <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=1200&auto=format&fit=crop&q=80" alt="Paramètres" class="quick-card-img">
                    <div class="quick-card-overlay"></div>
                    <div class="quick-card-badge" style="color: #8b5cf6;">
                        <i class="bi bi-gear-fill"></i> <span>Config</span>
                    </div>
                    <div class="quick-card-body">
                        <h3 class="quick-card-title">Paramétrages</h3>
                        <p class="quick-card-desc">Configurez les paramètres d'archivage</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    <!-- Hour chart End  -->
</div>
<!-- / Content -->



<input type="hidden" id="action_graphes_et_stats" value="{{('graphes_et_stats')}}">
<input type="hidden" id="action_form_parametre_archivage" value="{{('form_parametre_archivage')}}">

<script>
    function graphes_et_stats()
    {
        $("#btn_declenche_modal_universel_historique")[0].click();
        $("#titre_modal_historique").html('<div style="border-radius: 5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); text-align: center;" class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> GRAPHES & STATISTIQUES </div>');
        $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_graphes_et_stats").val(),
            data: {},
            type: 'post',
            success: function(response) {
                $("#body_modal_historique").html(response);
            },
            statusCode: {
                404: function() {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                        showConfirmButton: true,
                        timer: 15000,
                    })
                    return;
                }
            },
            error: function(x, xs, xt) {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        });
    }
</script>
<script>
    function ouvrir_conso_chc()
    {
        $("#btn_declenche_modal_universel_historique")[0].click();
        $("#titre_modal_historique").html('<div style="border-radius: 5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); text-align: center;" class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-wallet ti-xs"></i> CONSOMMATION MENSUELLE C.H.C </div>');
        var contenu = ''+
            '<div style="margin-top: 10px;">'+
            '  <span style="font-weight: bold; font-size: 13pt;">Consommation mensuelle C.H.C</span><br>'+
            '  <button onclick="graphes_et_stats();" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn btn-primary waves-effect waves-light">'+
            '    <span style="font-weight: bold; font-size: 16pt;">{{ number_format($conso_mensuelle ?? 0, 0, '\\,', '\\.') }} FCFA</span>'+
            '  </button>'+
            '</div>';
        $("#body_modal_historique").html(contenu);
    }
</script>
