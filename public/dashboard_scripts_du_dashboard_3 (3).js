// // Déconnexion automatique après 5 minutes d'inactivité
// let logoutTimer;
// function resetLogoutTimer() {
//     clearTimeout(logoutTimer);
//     logoutTimer = setTimeout(function() {
//         window.location.href = '/deconnexion';
//     }, 300000); // 5 minutes
// }
// ['mousemove','keydown','click','scroll','touchstart'].forEach(function(evt) {
//     window.addEventListener(evt, resetLogoutTimer);
// });
// resetLogoutTimer();

// // Déconnexion à la fermeture ou au rechargement de la page
// window.addEventListener('beforeunload', function(e) {
//     navigator.sendBeacon('/deconnexion');
// });

// window.addEventListener('beforeunload', function (e)
// {
//     //Code a exécuter avant la fermeture
//     e.preventDefault();
//     $.ajax(
//         {
//             url: "/deconnexion"
//         }
//     )
// }
// )
    // window.addEventListener('unload', function() {
    //     if (navigator.sendBeacon) {
    //         navigator.sendBeacon('/logout');
    //     } else {
    //         var xhr = new XMLHttpRequest();
    //         xhr.open('POST', '/logout', false);
    //         xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    //         xhr.send();
    //     }
    // });

// Protection contre la redéclaration
if (typeof window.dashboardScriptsInitialized === 'undefined') {
    window.dashboardScriptsInitialized = true;

    // Namespace unique pour éviter les conflits
    window.DashboardApp = window.DashboardApp || {};

    window.DashboardApp.prescriptionPrintGuardActive = false;
    if (!window.DashboardApp.prescriptionPrintGuardInstalled) {
        window.DashboardApp.prescriptionPrintGuardInstalled = true;

        var prescriptionPrintStyle = document.createElement('style');
        prescriptionPrintStyle.textContent =
            '@media print {' +
                'body.prescription-print-refused > * { display: none !important; }' +
                'body.prescription-print-refused::after {' +
                    'content: "Impression refusée : la prescription vient d’être enregistrée.";' +
                    'display: block !important;' +
                    'position: fixed;' +
                    'inset: 0;' +
                    'padding: 40px;' +
                    'color: #073460;' +
                    'background: #fff;' +
                    'font: 18px Arial, sans-serif;' +
                    'text-align: center;' +
                '}' +
            '}';
        document.head.appendChild(prescriptionPrintStyle);

        window.addEventListener('keydown', function(event) {
            if (window.DashboardApp.prescriptionPrintGuardActive &&
                (event.ctrlKey || event.metaKey) &&
                String(event.key).toLowerCase() === 'p') {
                event.preventDefault();
                event.stopImmediatePropagation();
                window.alert("Impression refusée pendant l'affichage de la confirmation de prescription.");
            }
        }, true);

        window.addEventListener('beforeprint', function() {
            if (window.DashboardApp.prescriptionPrintGuardActive) {
                document.body.classList.add('prescription-print-refused');
            }
        });

        window.addEventListener('afterprint', function() {
            document.body.classList.remove('prescription-print-refused');
        });
    }

    const INACTIVITY_LIMIT = 1 * 60 * 1000; // 10 minutes

    // Utilisation d'une variable dans le namespace
    // if (typeof window.DashboardApp.inactivityTimeout === 'undefined') {
    //     window.DashboardApp.inactivityTimeout = null;
    // }

// function resetInactivityTimer() {
//     clearTimeout(window.DashboardApp.inactivityTimeout);
//     window.DashboardApp.inactivityTimeout = setTimeout(() => {
//         // Redirige vers la page de déconnexion ou login
//         $.ajax(
//                     {
//                         url: "/deconnexion"
//                     }
//                 ) // Adaptez l'URL si besoin
//     }, INACTIVITY_LIMIT);
// }

// Réinitialise le timer sur toute activité utilisateur
// ['mousemove', 'keydown', 'scroll', 'click'].forEach(evt =>
//     window.addEventListener(evt, resetInactivityTimer)
// );

// resetInactivityTimer();

/*INTEGRATION AJAX*/
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
/*FIN INTEGRATION AJAX*/

total_ajout = 0;

function openFullscreen()
{
    let elem = document.documentElement; // Sélectionne tout le document (ou un autre élément si nécessaire)

    if (elem.requestFullscreen) {
        elem.requestFullscreen();
    } else if (elem.mozRequestFullScreen) { // Pour Firefox
        elem.mozRequestFullScreen();
    } else if (elem.webkitRequestFullscreen) { // Pour Chrome, Safari et Opera
        elem.webkitRequestFullscreen();
    } else if (elem.msRequestFullscreen) { // Pour Internet Explorer/Edge
        elem.msRequestFullscreen();
    }
}

function closeFullscreen()
{
    if (document.exitFullscreen) {
        document.exitFullscreen();
    } else if (document.mozCancelFullScreen) { // Pour Firefox
        document.mozCancelFullScreen();
    } else if (document.webkitExitFullscreen) { // Pour Chrome, Safari et Opera
        document.webkitExitFullscreen();
    } else if (document.msExitFullscreen) { // Pour Internet Explorer/Edge
        document.msExitFullscreen();
    }
}

// VARIABLE GLOBALE DU TYPE DE BON A AFFICHER DANS TABLEAU DE BORD ET FACTURATION MENSUELLE / VALEUR PAR DEFAUT : optique
type_de_bon = 'optique';
type_de_facturation = 'dentaire_optique';

//////////////////////////////////////////////////
// LOADER LOGO
$("#loader_logo").hide();
function stopGlobalLoader(){
    try{
        $("#loader_logo").hide().removeClass("zoom-in");
        $("#affiche_les_pages").css('background-image', '');
        $("#affiche_les_pages .sk-wave, #affiche_les_pages .line-scale, #affiche_les_pages .loader").remove();
    }catch(e){ console.warn('stopGlobalLoader error', e); }
}
//////////////////////////////////////////////


function affiche_carte() {
    if ($('#geolocalisation').is(':checked')) {
        $("#btn_modal_large_carte")[0].click();
    }
}

if (typeof window.pageCache === 'undefined') {
    window.pageCache = {};
}

const PAGE_CACHE_TTL_MS = 2000; // expiration 2 secondes
const PAGE_CACHE_MAX = 20;

// =========================
// LOADER
// =========================
function showLoader() {
    $('#pageLoader').fadeIn(100);
}

function hideLoader() {
    $('#pageLoader').fadeOut(100);
}

// =========================
// CACHE READ
// =========================
function getPageCacheEntry(cacheKey) {
    const entry = window.pageCache[cacheKey];
    if (!entry) return null;

    if ((Date.now() - entry.ts) > PAGE_CACHE_TTL_MS) {
        delete window.pageCache[cacheKey];
        return null;
    }

    return entry;
}

// =========================
// CACHE WRITE
// =========================
function setPageCacheEntry(cacheKey, html) {
    window.pageCache[cacheKey] = {
        html: html,
        ts: Date.now()
    };

    const keys = Object.keys(window.pageCache);

    if (keys.length <= PAGE_CACHE_MAX) return;

    keys.sort(function(a, b) {
        return window.pageCache[a].ts - window.pageCache[b].ts;
    });

    for (let i = 0; i < keys.length - PAGE_CACHE_MAX; i++) {
        delete window.pageCache[keys[i]];
    }
}

// =========================
// LOAD PAGE AVEC CACHE + LOADER
// =========================
function loadPageWithCache(cacheKey, url, targetSelector) {

    const cached = getPageCacheEntry(cacheKey);

    // ⚡ Si cache → affichage instantané
    if (cached) {
        $(targetSelector).html(cached.html);
        return;
    }

    // ⏳ Sinon loader
    showLoader();
    const startTime = Date.now();

    $.get(url, function(html) {

        setPageCacheEntry(cacheKey, html);
        $(targetSelector).html(html);

    }).always(function() {

        // évite effet flash — loader min 300ms
        const elapsed = Date.now() - startTime;
        const delay = Math.max(0, 300 - elapsed);

        setTimeout(hideLoader, delay);
    });
}


function appelle_page(page, id, menu, background, title, id_renouvellement='') {

    console.log('🔍 [appelle_page] DEBUT - page:', page, 'id:', id, 'menu:', menu);

    if (menu == 'oui') {
        // ON FERME LE MENU SI CEST UN MOBILE OU UNE TABLETTE
        $(document).ready(function() {
            if ($(window).width() < 768) {
                // UN MOBILE : ON FERME LE MENU
                $("#ferme_menu_mobile")[0].click();
            } else if ($(window).width() >= 768 && $(window).width() <= 1024) {
                // UNE TABLETTE EN MODE PORTRAIT : ON FERME LE MENU
                $("#ferme_menu_mobile")[0].click();
            } else {
                // UN ORDINATEUR OU UNE TABLETTE EN MODE PAYSAGE : ON NE FAIT RIEN
            }
        });
    }

    // ON AFFICHE LE MODAL DE CHAMGEMENT DE MOT DE PASSE PAR DEFAUT SI LE CHANGEMENT N EST PAS ENCORE FAIT
    if ($("#user_firstime").val() != 1) {
        console.log('⚠️ [appelle_page] Changement de mot de passe requis');
        $("#btn_lance_modal_changement_mdp")[0].click();
        return;
    }

    // LOADING PLACEHOLDER
    $("#loader_logo").show().addClass("zoom-in");
    var base = $("#url_de_base").val() || '/';
    if (base.slice(-1) !== '/') { base = base + '/'; }
    var url_image_de_fond = base + "public/thm/img/loader_placeholder.gif";
    try { console.log('[loader bg]', url_image_de_fond); } catch(e) {}
    $("#affiche_les_pages").css('background-image', 'url(' + url_image_de_fond + ')');
    $("#affiche_les_pages").css('opacity', 1);
    $("#affiche_les_pages").html('');
    // URL par défaut et trace
    var url = $("#action_appelle_page").val();
    try{ console.log('✓ appelle_page ->', page); }catch(e){}

    // URL par défaut pour éviter l'absence d'appel si un case manque
    var url = $("#action_appelle_page").val();

    switch (page) {
        case 'accueil':
            //TITRE DE LA PAGE
            $(document).prop("title", "Princ'Evan - Accueil");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/accueil.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_accueil").addClass("active");
            break;
        case 'pharmacie_garde':
            // TITRE DE LA PAGE
            $(document).prop("title", "Import Pharmacies de garde (paramétrages divers)");
            // IMAGE DE FOND
            $("body").css('opacity', 1);
            // LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            // ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'servir_bon':
            //TITRE DE LA PAGE
            $(document).prop("title", "Servir un bon");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/pharmacie.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_servir_bon").addClass("active");
            break;
        case 'soins_dentaire':
            //TITRE DE LA PAGE
            $(document).prop("title", "Demande de soins dentaires");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/soins_dentaire.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_soins_dentaire").addClass("active");
            break;
        case 'consultation_clinique':
            //TITRE DE LA PAGE
            $(document).prop("title", "Editer un bon de consultation");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/consultation.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_consultation_clinique").addClass("active");
            break;
        case 'consultation_clinique_numerique':
            //TITRE DE LA PAGE
            $(document).prop("title", "Editer un bon de consultation");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/consultation.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_consultation_clinique_numerique").addClass("active");
            break;
        case 'hospit_maternite':
            //TITRE DE LA PAGE
            $(document).prop("title", "Hospitalisation & maternité");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/hospitalisation.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_hospit_maternite").addClass("active");
            break;
        case 'analyse_radio':
            //TITRE DE LA PAGE
            $(document).prop("title", "Analyse & radio");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/biologie.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_analyse_radio").addClass("active");
            break;
        case 'traiter_demandes':
            //TITRE DE LA PAGE
            $(document).prop("title", "Traiter les demandes de prise en charge en attente");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/valider_prise_charge.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_traiter_demandes").addClass("active");
            break;
        case 'visualisation':
            //TITRE DE LA PAGE
            $(document).prop("title", "Visualisation des prises en charge");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/visualisation.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_visualisation").addClass("active");
            break;
        case 'facture_proforma':
            //TITRE DE LA PAGE
            $(document).prop("title", "Soumettre facture proforma");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_facture_proforma").addClass("active");
            console.log('facture proforma');
        break;
        case 'information_bon':
            console.log('📋 [appelle_page] CASE information_bon');
            //TITRE DE LA PAGE
            $(document).prop("title", "Information sur un bon");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            console.log('📋 [appelle_page] URL:', url);
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_information_bon").addClass("active");
            console.log('📋 [appelle_page] Menu activé');
            break;
        case 'tableau_bord':
            //TITRE DE LA PAGE
            $(document).prop("title", "Tableau de bord");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_tableau_bord").addClass("active");
            break;
        case 'facturation_mensuelle':
            //TITRE DE LA PAGE
            $(document).prop("title", "Facturation mensuelle");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/facturation_mensuelle.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_facturation_mensuelle").addClass("active");
            break;

        case 'facturation_prestataire':
            //TITRE DE LA PAGE
            $(document).prop("title", "Facturation prestataire");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/facturation_mensuelle.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_bordereau_prestataire").addClass("active");
            break;
        case 'facturation_interne':
            //TITRE DE LA PAGE
            $(document).prop("title", "Facturation mensuelle");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/facturation_interne.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_facturation_interne").addClass("active");
            break;
        case 'annuler_bon':
            //TITRE DE LA PAGE
            $(document).prop("title", "Annuler un bon");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/annuler_bon.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_annuler_bon").addClass("active");
            break;
        case 'annulation_facture_optique':
            //TITRE DE LA PAGE
            $(document).prop("title", "Annuler une prise en charge optique");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/annuler_bon.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'imprimer_bon':
            //TITRE DE LA PAGE
            $(document).prop("title", "Imprimer un bon");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/imprimer_bon.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_imprimer_bon").addClass("active");
            break;
        case 'code_affection':
            //TITRE DE LA PAGE
            $(document).prop("title", "Renseigner les codes d'affection d'un bon");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/code_affection.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_code_affection").addClass("active");
            break;
        case 'permissions':
            //TITRE DE LA PAGE
            $(document).prop("title", "Gestion des permissions");
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_permissions").addClass("active");
            break;
        case 'details_dentaires':
            //TITRE DE LA PAGE
            $(document).prop("title", "Détails de la demande de soins dentaires");
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_traiter_demandes").addClass("active");
            break;
        case 'hospit_maternite_bureau_direct':
            //TITRE DE LA PAGE
            $(document).prop("title", "Hospitalisation - Maternité en bureau direct");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/hospit_bd.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_hospit_maternite_bureau_direct").addClass("active");
            break;
        case 'parametrages_divers':
            //TITRE DE LA PAGE
            $(document).prop("title", "Faire un paramétrage divers ou donner une quelconque autorisation");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'autoriser_medicament_page':
            //TITRE DE LA PAGE
            $(document).prop("title", "Autoriser médicament non remboursé");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
                    case 'pharmacies_garde_form':
            // TITRE DE LA PAGE
            $(document).prop("title", "Pharmacies de garde (ancienne page)");
            // IMAGE DE FOND
            $("body").css('opacity', 1);
            // LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            // ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'adherents_commerciaux_page':
            //TITRE DE LA PAGE
            $(document).prop("title", "Adhérents par Commerciaux");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'plafonds_pharmacies_page':
            //TITRE DE LA PAGE
            $(document).prop("title", "Gestion des plafonds pharmacies");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'adherents_police_page':
            //TITRE DE LA PAGE
            $(document).prop("title", "Adhérents par Police");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'distributeur_sms_page':
            //TITRE DE LA PAGE
            $(document).prop("title", "Gestion des Distributeurs SMS");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'modifier_bon':
            //TITRE DE LA PAGE
            $(document).prop("title", "Modifier un bon");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/pharmacie.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_modifier_bon").addClass("active");
            break;
        case 'ajouter_produit_pharmaceutique':
            //TITRE DE LA PAGE
            $(document).prop("title", "Ajouter un produit pharmaceutique");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'certificat_expiration':
            //TITRE DE LA PAGE
            $(document).prop("title", "Certificat expiré");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'autoriser_remboursement_medicament':
            //TITRE DE LA PAGE
            $(document).prop("title", "Autoriser médicament non remboursé");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'rattrapage_bon':
            //TITRE DE LA PAGE
            $(document).prop("title", "Rattraper un bon");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/pharmacie.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_rattraper_bon").addClass("active");
            break;
        case 'prix_produits_pharmaceutiques':
            //TITRE DE LA PAGE
            $(document).prop("title", "Rechercher le prix d'un produit pharmaceutique");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'supprimer_bon_pharmacie':
            //TITRE DE LA PAGE
            $(document).prop("title", "Supprimer un bon en pharmacie");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/pharmacie.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_supprimer_bon").addClass("active");
            break;
        case 'decoupage_photos':
            //TITRE DE LA PAGE
            $(document).prop("title", "Découper plusieurs photos");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/pharmacie.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_decoupage_photos").addClass("active");
            break;
        case 'supprimer_bon':
            //TITRE DE LA PAGE
            $(document).prop("title", "Supprimer un bon quelconque ou renvoyer une prise en charge en attente");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'restauration_bon':
            //TITRE DE LA PAGE
            $(document).prop("title", "Restaurer un bon annule");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'modification_prise_en_charge':
            //TITRE DE LA PAGE
            $(document).prop("title", "Modifier une prise en charge");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'voir_bon_supprime_pharmacie':
            //TITRE DE LA PAGE
            $(document).prop("title", "Voir les bons en pharmacie");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/pharmacie.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_voir_bons_supprimes").addClass("active");
            break;
        case 'calculer_majoration':
            //TITRE DE LA PAGE
            $(document).prop("title", "Supprimer un bon quelconque ou renvoyer une prise en charge en attente");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'creer_utilisateurs':
            //TITRE DE LA PAGE
            $(document).prop("title", "Créer et gérer les utilisateurs");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'enregistrer_tarif_prestataire':
            //TITRE DE LA PAGE
            $(document).prop("title", "Enregistrer les tarifs d'un prestataire");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'rechercher_prestataire':
            //TITRE DE LA PAGE
            $(document).prop("title", "Rechercher des prestataires dans une localité");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_rechercher_prestataire").addClass("active");
            break;
        case 'edition_de_convetion':
            //TITRE DE LA PAGE
            $(document).prop("title", "Créer une nouvelle convention prestataire");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'archive_de_convetion':
            //TITRE DE LA PAGE
            $(document).prop("title", "Archiver une convention prestataire");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_archive_convention").addClass("active");
            break;
        case 'reseau_dedie':
            //TITRE DE LA PAGE
            $(document).prop("title", "Paramétrer un réseau dédié ou un réseau non dédié");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'liaison_medicament_pathologie':
            //TITRE DE LA PAGE
            $(document).prop("title", "Lier un médicament à une pathologie");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'ajouter_medecin':
            //TITRE DE LA PAGE
            $(document).prop("title", "Ajouter un médecin");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'ajouter_medecin_duplique':
            //TITRE DE LA PAGE
            $(document).prop("title", "Ajouter un médecin (Page dupliquée)");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
         case 'ajouter_medecin_clinique':
            //TITRE DE LA PAGE
            $(document).prop("title", "Ajouter un médecin");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'importer_medecins':
            //TITRE DE LA PAGE
            $(document).prop("title", "Importer des médecins");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
            case 'liste_medecins':
                //TITRE DE LA PAGE
                $(document).prop("title", "Importer des médecins");
                //IMAGE DE FOND
                $("body").css('opacity', 1);
                // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
                // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
                //LIEN D'APPEL DE LA PAGE CONCERNEE
                var url = $("#action_appelle_page").val();
                //ACTIVATION DU MENU CONCERNE
                $(".menu-item").removeClass("active");
                $("#menu_parametrages_divers").addClass("active");
                break;
        case 'annule_facturation_mensuelle':
            //TITRE DE LA PAGE
            $(document).prop("title", "Annulation de facturation mensuelle");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'autoriser_plafond_pharmacie':
            //TITRE DE LA PAGE
            $(document).prop("title", "Autoriser +30.000 F en pharmacie");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'plafonds_pharmacies':
            //TITRE DE LA PAGE
            $(document).prop("title", "Plafonds pharmacies");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'plafond_pharmacie':
            //TITRE DE LA PAGE
            $(document).prop("title", "Plafonds pharmacies");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'reinitiliser_mdp':
            //TITRE DE LA PAGE
            $(document).prop("title", "Réinitialisation du mot de passe");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'ajouter_montants_radios':
            //TITRE DE LA PAGE
            $(document).prop("title", "Ajouter des montants de radios");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'autoriser_des_bons':
            //TITRE DE LA PAGE
            $(document).prop("title", "Autoriser des bons");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'creer_prestataire':
            //TITRE DE LA PAGE
            $(document).prop("title", "Créer un prestataire");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'reception_factures_box':
            //TITRE DE LA PAGE
            $(document).prop("title", "Réceptionner les factures au rez-de-chaussée");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/facturation_interne.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_reception_factures_box").addClass("active");
            break;
        case 'verification_optique':
            //TITRE DE LA PAGE
            $(document).prop("title", "Vérification optique");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/parametrage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'valider_visite_patient':
            //TITRE DE LA PAGE
            $(document).prop("title", "Valider une visite d'un patient hospitalisé");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/visite.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'procedure_souscription':
            //TITRE DE LA PAGE
            $(document).prop("title", "Procédure de souscription");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/contrat_assurance1.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_procedure_souscription").addClass("active");
            break;
        case 'gestion_familles':
            //TITRE DE LA PAGE
            $(document).prop("title", "Gestion des familles");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/famille.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_gestion_familles").addClass("active");
            break;
        case 'gestion_electronique_familles':
            //TITRE DE LA PAGE
            $(document).prop("title", "Gestion électronique des documents");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/famille.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_gestion_familles").addClass("active");
            break;
        case 'form_creation_nouvelle_famille':
            //TITRE DE LA PAGE
            $(document).prop("title", "Créer une nouvelle famille");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/famille.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_gestion_familles").addClass("active");
            break;
        case 'rechercher_assure':
            //TITRE DE LA PAGE
            $(document).prop("title", "Rechercher un assuré");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/recherche_assure.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_rechercher_assure").addClass("active");
            break;
        case 'collage_photo':
            //TITRE DE LA PAGE
            $(document).prop("title", "Coller ou remplacer la photo d'un assuré");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/recherche_assure.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_collage_photo").addClass("active");
            break;
        case 'facture_societe_privee':
            //TITRE DE LA PAGE
            $(document).prop("title", "Etablir la facture d'une société privée");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/factures_societe.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_facture_societe_privee").addClass("active");
            break;
        case 'recherche_facture':
            //TITRE DE LA PAGE
            $(document).prop("title", "Rechercher une facture");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/factures_societe.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_recherche_facture").addClass("active");
            break;
        case 'liste_sous_societes':
            //TITRE DE LA PAGE
            $(document).prop("title", "Gérer les sous-sociétés");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/factures_societe.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_liste_sous_societes").addClass("active");
            break;
        case 'encaissements':
            //TITRE DE LA PAGE
            $(document).prop("title", "Effectuer une opération de caisse");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/comptabilite_encaissement.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_encaissements").addClass("active");
            break;
        case 'edition_etats_comptabilite':
            //TITRE DE LA PAGE
            $(document).prop("title", "Editer des états de la comptabilité");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/comptabilite_encaissement.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_edition_etats_comptabilite").addClass("active");
            break;
        case 'archiver_document':
            //TITRE DE LA PAGE
            $(document).prop("title", "Gestion de l'archivage électronique");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/archivage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_archiver_document").addClass("active");
            break;
        case 'emprunter_document':
            //TITRE DE LA PAGE
            $(document).prop("title", "Emprunter un document");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/archivage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_emprunter_document").addClass("active");
            break;
        case 'lot_rangement':
            //TITRE DE LA PAGE
            $(document).prop("title", "Lot de rangement");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/archivage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_lot_rangement").addClass("active");
            break;
        case 'afficher_liste_emprunts_documents':
            //TITRE DE LA PAGE
            $(document).prop("title", "Afficher la liste des documents empruntés");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/archivage.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_emprunter_document").addClass("active");
            break;
        case 'validation_commissions':
            //TITRE DE LA PAGE
            $(document).prop("title", "Gestion des commissions");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/commissions.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_validation_commissions").addClass("active");
            break;
        case 'paiement_commissions':
            //TITRE DE LA PAGE
            $(document).prop("title", "Paiement des commissions");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/commissions.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_paiement_commissions").addClass("active");
            break;
        case 'reglement_facture':
            //TITRE DE LA PAGE
            $(document).prop("title", "Règlement factures");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/reglement.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_reglement_facture").addClass("active");
            break;
        case 'remise_cheque':
            //TITRE DE LA PAGE
            $(document).prop("title", "Règlement factures");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/reglement.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_remise_cheque").addClass("active");
            break;
        case 'cheques_en_instance':
            //TITRE DE LA PAGE
            $(document).prop("title", "Règlement factures");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/reglement.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_cheques_en_instance").addClass("active");
            break;
        case 'alerter_prestataire_cheque_disponible':
            //TITRE DE LA PAGE
            $(document).prop("title", "Règlement factures");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/reglement.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_alerter_prestataire_cheque_disponible").addClass("active");
            break;
        case 'procuration':
            //TITRE DE LA PAGE
            $(document).prop("title", "Gestion des procurations");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/reglement.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_procuration").addClass("active");
            break;
        case 'points_global_des_cheques':
            //TITRE DE LA PAGE
            $(document).prop("title", "Point global des chèques");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/reglement.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_points_global_des_cheques").addClass("active");
            break;
        case 'reception_factures_systeme':
            //TITRE DE LA PAGE
            $(document).prop("title", "Réception des factures systèmes");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/sinistre.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_reception_factures_systeme").addClass("active");
            break;
        case 'saisie_des_factures_manuelles':
            //TITRE DE LA PAGE
            $(document).prop("title", "Réception et saisie des factures manuelles");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/sinistre.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_saisie_des_factures_manuelles").addClass("active");
            break;
        case 'saisie_des_bons':
            //TITRE DE LA PAGE
            $(document).prop("title", "Saisie et modification des bons");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/sinistre.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_saisie_des_bons").addClass("active");
            break;
        case 'cheques_reedites':
            //TITRE DE LA PAGE
            $(document).prop("title", "Rechercher un chèque qui a été réédité ou rééditer un chèque");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/reglement.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_cheques_reedites").addClass("active");
            break;
        case 'validation_factures':
            //TITRE DE LA PAGE
            $(document).prop("title", "Validation ou modification des factures déjà saisies");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/sinistre.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_validation_factures").addClass("active");
            break;
        case 'annuler_validation_facture':
            //TITRE DE LA PAGE
            $(document).prop("title", "Annuler des factures déjà validées");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/sinistre.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_annuler_validation_facture").addClass("active");
            break;
        case 'rechercher_assure':
            //TITRE DE LA PAGE
            $(document).prop("title", "Rechercher un assuré");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/sinistre.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_rechercher_assure").addClass("active");
            break;
        case 'edition_quittance':
            //TITRE DE LA PAGE
            $(document).prop("title", "Edition de quittance pour règlement");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/sinistre.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_edition_quittance").addClass("active");
            break;
        case 'bordereau_de_paie':
            //TITRE DE LA PAGE
            $(document).prop("title", "Imprimer le bordeareau de paie");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/sinistre.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_bordereau_de_paie").addClass("active");
            break;
        case 'analyse_radio_bureau_direct':
            //TITRE DE LA PAGE
            $(document).prop("title", "Analyse - Radio en bureau direct");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/biologie.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_analyse_radio_bureau_direct").addClass("active");
            break;
        case 'rapports_et_statistiques':
            //TITRE DE LA PAGE
            $(document).prop("title", "Rapports - Statistiques");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_rapports_et_statistiques").addClass("active");
            break;
        case 'edition_cartes':
            //TITRE DE LA PAGE
            $(document).prop("title", "Impression des cartes d'assurance");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_edition_cartes").addClass("active");
            break;
        case 'edition_cheque':
            //TITRE DE LA PAGE
            $(document).prop("title", "Impression de chèque");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_edition_cheque").addClass("active");
            break;
        case 'reglement_factures':
            //TITRE DE LA PAGE
            $(document).prop("title", "Règlement des factures");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_reglement_factures").addClass("active");
            break;
        case 'roles':
            //TITRE DE LA PAGE
            $(document).prop("title", "Gestion des rôles");
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_roles").addClass("active");
            break;
        case 'edition_badges':
            //TITRE DE LA PAGE
            $(document).prop("title", "Impression des badges");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_edition_badges").addClass("active");
            break;
        case 'remise_cartes':
            //TITRE DE LA PAGE
            $(document).prop("title", "Remise de cartes");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_remise_cartes").addClass("active");
            break;
        case 'etat_cartes_editees':
            //TITRE DE LA PAGE
            $(document).prop("title", "Etat des cartes éditées");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_etat_cartes_editees").addClass("active");
            break;
        case 'detail_cartes_editees':
            //TITRE DE LA PAGE
            $(document).prop("title", "Etat du detail des cartes éditées");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_detail_cartes_editees").addClass("active");
            break;
        case 'cartes_editees_du_jour':
            //TITRE DE LA PAGE
            $(document).prop("title", "Cartes éditées du jour");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_cartes_editees_du_jour").addClass("active");
            break;
        case 'distribution_bon':
            //TITRE DE LA PAGE
            $(document).prop("title", "Distribution des bons");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            //var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            //$("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_distribution_bons").addClass("active");
            break;
        case 'connexion_prestataire':
            //TITRE DE LA PAGE
            $(document).prop("title", "Se connecter en tant qu'un prestataire");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");

            $("#menu_connexion_prestataire").addClass("active");
            break;
        case 'php_my_admin':
            //TITRE DE LA PAGE
            $(document).prop("title", "Rechercher une valeur dans la base de données");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_php_my_admin").addClass("active");
            break;
        case 'aller_prelevement':
            //TITRE DE LA PAGE
            $(document).prop("title", "Fichier aller prélèvement");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_aller_prelevement").addClass("active");
            break;
        case 'retour_prelevement':
            //TITRE DE LA PAGE
            $(document).prop("title", "Fichier retour prélèvement");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_retour_prelevement").addClass("active");
            break;
        case 'retours_prelevements_solde':
            //TITRE DE LA PAGE
            $(document).prop("title", "Retours prélèvements à la solde");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_retours_prelevements_solde").addClass("active");
            break;

        case 'commande_bons':
            //TITRE DE LA PAGE
            $(document).prop("title", "Commande des bons");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_commande_bons").addClass("active");
            break;
        case 'rechercher_factures':
            //TITRE DE LA PAGE
            $(document).prop("title", "Rechercher une facture déposée par un prestataire");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_rechercher_factures").addClass("active");

            break;
        case 'situation_prelevements':
            //TITRE DE LA PAGE
            $(document).prop("title", "Voir la situation de prélèvement d'un assuré");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_situation_prelevements").addClass("active");
            break;
        case 'livraison_bons':
            //TITRE DE LA PAGE
            $(document).prop("title", "Livraison des bons");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_livraison_bons").addClass("active");
            break;
        case 'approvisionner_site':
            //TITRE DE LA PAGE
            $(document).prop("title", "Approvisioner un site de distribution");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_approvisionner_site").addClass("active");
            break;
        case 'bordereau_edition_cartes':
            //TITRE DE LA PAGE
            $(document).prop("title", "Bordereau Edition Des Cartes");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_bordereau_edition_cartes").addClass("active");
            break;
        case 'point_factures_societes_privees':
            //TITRE DE LA PAGE
            $(document).prop("title", "Faire le point des factures des sociétés privées");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_point_factures_societes_privees").addClass("active");
            break;
        case 'visualiser_stocks':
            //TITRE DE LA PAGE
            $(document).prop("title", "Visualiser les stocks de bon");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_visualiser_stocks").addClass("active");
            break;
        case 'historique_consommation_assure':
                //TITRE DE LA PAGE
                $(document).prop("title", "Historique de consommation des assurés");
                //IMAGE DE FOND
                $("body").css('opacity', 1);
                // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
                // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
                //LIEN D'APPEL DE LA PAGE CONCERNEE
                var url = $("#action_appelle_page").val();
                //ACTIVATION DU MENU CONCERNE
                $(".menu-item").removeClass("active");
                $("#menu_historique_conso_assure").addClass("active");
            break;
        case 'visualisation_sortie':
                //TITRE DE LA PAGE
                $(document).prop("title", "Visualisation des sorties de bons");
                //IMAGE DE FOND
                $("body").css('opacity', 1);
                // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
                // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
                //LIEN D'APPEL DE LA PAGE CONCERNEE
                var url = $("#action_appelle_page").val();
                //ACTIVATION DU MENU CONCERNE
                $(".menu-item").removeClass("active");
                $("#menu_visualisation_sortie").addClass("active");
            break;
        case 'liste_globale_assure':
                //TITRE DE LA PAGE
            $(document).prop("title", "Liste - Globale");
                //IMAGE DE FOND
            $("body").css('opacity', 1);
                // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
                // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
                //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
                //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_liste_globale_assure").addClass("active");
            break;
        case 'etats_statistiques':
                //TITRE DE LA PAGE
            $(document).prop("title", "Liste - Globale");
                //IMAGE DE FOND
            $("body").css('opacity', 1);
                // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
                // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
                //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
                //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_etats_statistiques").addClass("active");
            break;
        case 'edition_reseau_soins':
            //TITRE DE LA PAGE
            $(document).prop("title", "Edition de réseau de soins");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'parametres_archivage':
            //TITRE DE LA PAGE
            $(document).prop("title", "Pramétrages de l'archivage");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/reglement.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametres_archivage").addClass("active");
            break;
        case 'seuil_stock':
            //TITRE DE LA PAGE
            $(document).prop("title", "Vérifier un stock par seuil");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_seuil_stock").addClass("active");
            break;
        case 'assures_pathologie':
            //TITRE DE LA PAGE
            $(document).prop("title", "Tirer l'état des assurés ayant une pathologie chronique.");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_assures_pathologie").addClass("active");
            break;
        case 'videos_tutoriels':
            //TITRE DE LA PAGE
            $(document).prop("title", "Vidéos de tutoriels");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            break;
        case 'lance_video':
            //TITRE DE LA PAGE
            $(document).prop("title", "Vidéos de tutoriels");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            break;
        case 'verifier_prescription':
            //TITRE DE LA PAGE
            $(document).prop("title", "Vérifier les médicaments prescrits sur un bon de consultation");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            $(".menu-item").removeClass("active");
            $("#menu_verifier_prescription").addClass("active");
            var url = $("#action_appelle_page").val();
            break;
        case 'ordonnances_a_renouveller':
            //TITRE DE LA PAGE
            $(document).prop("title", "Ordonnances à renouveller");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            $("#menu_parametrages_divers").addClass("active");
            break;
        case 'details_renouvellement_prescriptions':
            $(document).prop("title", "Ordonnances à renouveller");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            $("#menu_parametrages_divers").addClass("active");
            console.log('denis');
            break;
        case 'afficher_tarif_prestataire':
            //TITRE DE LA PAGE
            $(document).prop("title", "Afficher les tarifs des prestataires ou des clients");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_afficher_tarif_prestataire").addClass("active");
            break;
        case 'sessions_utilisateurs':
            //TITRE DE LA PAGE
            $(document).prop("title", "Afficher les sessions des utilisateurs");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_parametrages_divers").addClass("active");
            break;
            case 'carte_imprime':
                $(document).prop("title", "Cartes à imprimer");
                $("body").css('opacity', 1);
                var url = $("#action_appelle_page").val();
                $(".menu-item").removeClass("active");
                $("#menu_parametrages_divers").addClass("active");
            break;
            case 'ajouter_medecin':
                //TITRE DE LA PAGE
                $(document).prop("title", "Afficher les medecins");
                //IMAGE DE FOND
                $("body").css('opacity', 1);
                // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
                // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
                //LIEN D'APPEL DE LA PAGE CONCERNEE
                var url = $("#action_appelle_page").val();
                //ACTIVATION DU MENU CONCERNE
                $(".menu-item").removeClass("active");
                $("#menu_parametrages_divers").addClass("active");
            break;
            case 'etat_cartes_adherents':
                //TITRE DE LA PAGE
                $(document).prop("title", "Etat des cartes adhérents");
                //IMAGE DE FOND
                $("body").css('opacity', 1);
                // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
                // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
                //LIEN D'APPEL DE LA PAGE CONCERNEE
                var url = $("#action_appelle_page").val();
                //ACTIVATION DU MENU CONCERNE
                $(".menu-item").removeClass("active");
                $("#menu_etat_cartes_adherents").addClass("active");
            break;
        case 'ajouter_medecin_clinique':
                //TITRE DE LA PAGE
                $(document).prop("title", "Afficher les medecins");
                //IMAGE DE FOND
                $("body").css('opacity', 1);
                // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
                // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
                //LIEN D'APPEL DE LA PAGE CONCERNEE
                var url = $("#action_appelle_page").val();
                //ACTIVATION DU MENU CONCERNE
                $(".menu-item").removeClass("active");
                $("#menu_parametrages_divers").addClass("active");
                break;
        case 'user_validation_sinistre':
            //TITRE DE LA PAGE
            $(document).prop("title", "Voir les validations effectuées par les agents du sinistre");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_user_validation_sinistre").addClass("active");
            break;
            case 'liste_medecins':
            $(document).prop("title", "Liste des médecins");
            $("body").css('opacity', 1);
                var url = $("#action_appelle_page").val();
                $(".menu-item").removeClass("active");
                $("#menu_parametrages_divers").addClass("active");
            break;
        case 'etat_client':
            //TITRE DE LA PAGE
            $(document).prop("title", "Rapport d'État Client");
            //IMAGE DE FOND
            $("body").css('opacity', 1);
            // var url_image_de_fond = $("#dossier_application").val() + '/public1thm/img/bg/tableau_bord.jpg';
            // $("body").css('background-image', 'url(' + url_image_de_fond + ')');
            //LIEN D'APPEL DE LA PAGE CONCERNEE
            var url = $("#action_appelle_page").val();
            //ACTIVATION DU MENU CONCERNE
            $(".menu-item").removeClass("active");
            $("#menu_etat_client").addClass("active");
            break;

        default:
            url = "";
            $('html, body').animate({ scrollTop: '0px' }, 250);
            $("#affiche_les_pages").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
            return;
            break;

    }

    // $("#affiche_les_pages").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var cacheKey = page + '_' + id + '_' + background;
    var cacheEntry = getPageCacheEntry(cacheKey);
    if (cacheEntry) {
        $("#affiche_les_pages").html(cacheEntry.html);
        stopGlobalLoader();
        $('html, body').animate({ scrollTop: '0px' }, 150);
        return;
    }
    // $.ajax({
    //     url: url,
    //     data: { 'page': page, "id": id, "background": background },
    //     type: 'post',
    //     success: function(response) {
    //         window.pageCache[cacheKey] = response; // mise en cache
    //         $("#affiche_les_pages").html(response);
    //         $("#affiche_les_pages").css('background-image', '');
    //         // $("#loader_logo").hide();
    //         $('html, body').animate({ scrollTop: '0px' }, 150);
    //         return;
    //     },
    //     statusCode: {
    //         404: function() {
    //             alert('Page introuvable.');
    //             return;
    //         }
    //     },
    // Sécurise l'URL avant l'appel AJAX
    if (!url || typeof url !== 'string' || url.length === 0) {
        console.log('⚠️ [appelle_page] URL vide, récupération depuis input');
        url = $("#action_appelle_page").val();
    }
    console.log('✓ [appelle_page] URL finale:', url);
    console.log('✓ [appelle_page] Données POST: page=', page, 'id=', id, 'background=', background);

    if (window.DashboardApp.activePageRequest && window.DashboardApp.activePageRequest.readyState !== 4) {
        window.DashboardApp.activePageRequest.abort();
    }

    window.DashboardApp.activePageRequest = $.ajax({
        url: url,
        data: { 'page': page, "id": id, "background": background, 'id_renouvellement' : id_renouvellement},
        type: 'post',
        success: function(response) {
            console.log('✅ [appelle_page] Succès AJAX - réponse reçue, longueur:', response.length);
            try {
                setPageCacheEntry(cacheKey, response);
                $("#affiche_les_pages").html(response);
                $("#affiche_les_pages").css('background-image', '');
                console.log('✅ [appelle_page] Page injectée dans le DOM');
            } catch (e) {
                console.error('❌ [appelle_page] Erreur injection HTML', e);
            } finally {
                stopGlobalLoader();
            }
            $('html, body').animate({ scrollTop: '0px' }, 150);

            // if (page == 'traiter_demandes') {
            //     rafraichissement('traiter_demandes', 'oui', 5);
            //     return;
            // } else {
            //     rafraichissement('traiter_demandes', 'non', 0);
            //     return;
            // }

            return;
        },
        statusCode: {
            404: function() {
                console.error('❌ [appelle_page] Erreur 404 - Page introuvable');
                stopGlobalLoader();
                alert('Page introuvable.');
                return;
            }
        },

        error: function(x, xs, xt) {
            console.error('❌ [appelle_page] Erreur AJAX', 'status:', x.status, 'statusText:', x.statusText, 'error:', xt);
            stopGlobalLoader();
            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 1500,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Vous avez perdu votre session. Déconnexion en cours...</font>'
            });

            setTimeout(function() {
                // Fonction à exécuter après 4 secondes
                location.href = "";
            }, 5000);
            return;
        }
    });
}

function recherche_reference_biologie() {
    var codprestataire = $("#prestataire_accueil").val();
    var typeTarifAssure = $("#typeTarifAssure").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    if (codprestataire.replace(/\s+/g, '') == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez choisir le centre d\'accueil.</font>'
        });
        return;
    }

    $("#div_recherche").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_recherche_reference_biologie").val();
    $.ajax({
        url: url,
        data: { 'codprestataire': codprestataire, 'typeTarifAssure': typeTarifAssure },
        type: 'post',
        dataType: 'json',
        success: function(response) {
            $('#div_recherche').html(response);
            if (response.status == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + response.message + '</font>'
                });

                return;
            } else {
                $("#valeur_psang").val(response.valeur_psang);
                $("#prelevement").val(response.valeur_psang);
                $("#codePresta").val(response.codePresta);
                $("#differencePrelevement").val(response.differencePrelevement);
                return;
            }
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

function saveDemandeBiologieImagerieBureauDirect() {
    var renseignement_clinique = $('#renseignement_clinique').val();
    var medecin = $('#medecin').val();
    var specialite_medecin = $('#specialite_medecin').val();
    var matricule = $('#matricule').val();
    var choix = $('#choix').val();
    var montant_total = $('#montant_total').val();
    var part_assurance = $('#part_assurance').val();
    var ticket_moderateur = $('#ticket_moderateur').val();
    var montant_prelevement = $('#montant_prelevement').val();
    var valeur_b = $('#valeur_b').val();
    var valeur_z = $('#valeur_z').val();
    var valeur_psang = $('#valeur_psang').val();
    var codePresta = $('#codePresta').val();
    var typeExamen = $('#typeExamen').val();
    var montantPsangApplique = $('#valeur_psang').val();
    var difference_montant_psang = $('#difference_montant_psang').val();
    var prestataire_accueil = $('#prestataire_accueil').val();
    var compagnie = $('#compagnie').val();

    if ((choix.replace(/\s+/g, '') == 'save_imagerie')) {
        montantPsangApplique = 0;
        difference_montant_psang = 0;
    }

    var montantPsangSouscrit = Number(montantPsangApplique) - Number(difference_montant_psang);


    // Créez un objet pour stocker les valeurs du tableau (Numeros des examens sélectionnés ainsi que les montants)
    var examensEtMontants = {};

    // Récuperer le nombre de ligne que comporte le tableau
    var tableBiologieLength = $("#biologie_info_table tbody tr").length;
    // Faire une boucle pour récupérer l'examen, son montant et la différence de montant de chaque ligne du tableau
    for (x = 0; x < tableBiologieLength; x++) {
        var tr = $("#biologie_info_table tbody tr")[x];
        var count = $(tr).attr('id');
        count = count.substring(4);
        var familleExamen = $('#familleExamen_' + count).val();
        switch (familleExamen) {
            case 'B':
                var montantApplique = valeur_b;
                break;
            case 'Z':
                var montantApplique = valeur_z;
                break;
            case 'Y':
                var montantApplique = Number($("#amount_" + count).val());
                break;

            default:
                break;
        }
        if (($("#biologie_" + count).val() != '')) {
            var montantAppliqueCot = Number($("#cotation_" + count).val()) !=0 ? Number($("#cotation_" + count).val()) * montantApplique : montantApplique;
            var montantSouscrit = montantAppliqueCot - Number($("#difference_montant_" + count).val());
            examensEtMontants[x] = $("#biologie_" + count).val() + '|' + montantApplique + '|' + montantSouscrit;
        }
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })
    var matriculeAffiche = String($('#matricule_info_display').data('matricule') || '').replace(/\s+/g, '').toUpperCase();
    var matriculeDemande = String(matricule || '').replace(/\s+/g, '').toUpperCase();

    if ((matriculeAffiche != '') && (matriculeDemande != matriculeAffiche)) {
        $('html, body').animate({ scrollTop: $('#matricule_info_display').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Le matricule de la demande ne correspond pas au matricule affiché. Veuillez relancer la recherche avant d\'enregistrer.</font>'
        })
        return;
    }



    if ((prestataire_accueil.replace(/\s+/g, '') == '')) {
        $('#contact_patient').focus();
        $('html, body').animate({ scrollTop: $('#prestataire_accueil').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Le centre d\'accueil n\'a pas été choisi.</font>'
        })
        return;
    }


    if (renseignement_clinique.replace(/\s+/g, '') == '') {
        $('#renseignement_clinique').focus();
        $('html, body').animate({ scrollTop: $('#renseignement_clinique').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le renseignement clinique svp.</font>'
        })
        return;
    }

    if (medecin.replace(/\s+/g, '') == '') {
        $('#medecin').focus();
        $('html, body').animate({ scrollTop: $('#medecin').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom & prénoms du médecin svp.</font>'
        })
        return;
    }

    if (specialite_medecin.replace(/\s+/g, '') == '') {
        $('#specialite_medecin').focus();
        $('html, body').animate({ scrollTop: $('#specialite_medecin').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la spécialité du médecin svp.</font>'
        })
        return;
    }

    var url = $("#action_save_demande_biologie_imagerie_bureau_direct").val();
    $('#zone_save').hide();

    Toast.fire({
        icon: 'info',
        title: '<font style="font-size: 10pt; color: #073460">Enregistrement en cours...</font>'
    })

    console.log(`${montantApplique}|${montantSouscrit}`)
    return ;
    $.ajax({
        url: url,
        data: {
            'renseignement_clinique': renseignement_clinique,
            'medecin': medecin,
            'specialite_medecin': specialite_medecin,
            'matricule': matricule,
            'choix': choix,
            'montant_total': montant_total,
            'part_assurance': part_assurance,
            'ticket_moderateur': ticket_moderateur,
            'montant_prelevement': montant_prelevement,
            'valeur_b': valeur_b,
            'valeur_z': valeur_z,
            'valeur_psang': valeur_psang,
            'codePresta': codePresta,
            'typeExamen': typeExamen,
            'numExamen': examensEtMontants,
            'montantPsangApplique': montantPsangApplique,
            'montantPsangSouscrit': montantPsangSouscrit,
            'prestataire_accueil': prestataire_accueil,
            'compagnie': compagnie,
        },
        type: 'post',
        success: function(response) {
            $("#div_retour_envoi").html(response);
            $('#boutons').show();

            if ($("#status").val() == 'erreur') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'center-center',
                    showConfirmButton: true,
                    timer: 15000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                })

                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            } else {

                $('html, body').animate({ scrollTop: '0px' }, 250);

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });

                $('#section_save').hide('slow');

                var numero_bon = $("#numbonanal").val();

                var tableauNumbon = numero_bon.split("/");
                var radical = tableauNumbon[0];
                var numero = tableauNumbon[1];

                var redirection = $("#action_impression_bon_biologie_imagerie").val();
                window.open(redirection + '/' + radical + '/' + numero, "_blank");

                appelle_page('analyse_radio_bureau_direct');

                $('#matricule').val('');

                return;

            }


        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function affiche_zone_critere(status) {

    var url = $("#action_rapport_statistique_tab").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#point_facture").html("");
    $("#accordees").html("");
    $("#suivi_consommation").html("");
    $("#pathologie_chronique_client").html("");
    $("#detail_consommation_famille").html("");
    $.ajax({
        url: url,
        data: { 'status': status },
        type: 'post',
        success: function(response) {
            $("#div_retour").html('');
            $("#" + status).html(response);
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

function afficher_resultat_stats(status) {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    var date_debut = $("#date_debut").val();
    var date_fin = $("#date_fin").val();
    var prestaConnecte = $("#prestaConnecte").val();
    var imprime = $("#imprime").val();

    switch (status) {
        case 'point_facture':

            var compagnie = $("#compagnie").val();
            var prestataire = $("#prestataire").val();

            var point_facture = $('.point_facture');
            var type_selectionnee = "";
            point_facture.each(function() {
                if ($(this).is(':checked')) {
                    type_selectionnee = $(this).val();
                }
            });

            if (type_selectionnee.replace(/\s+/g, '') == '') {
                $('.point_facture').focus();
                $('html, body').animate({ scrollTop: $('.point_facture').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Cochez le type de point que vous souhaitez afficher.</font>'
                })
                return;
            }

            switch (type_selectionnee) {
                case 'factures_reglees':
                    var criteres_factures_reglees = "";
                    $('.criteres_factures_reglees').each(function() {
                        if ($(this).is(':checked')) {
                            criteres_factures_reglees = $(this).val();
                        }
                    });

                    if (criteres_factures_reglees.replace(/\s+/g, '') == '') {
                        $('.criteres_factures_reglees').focus();
                        $('html, body').animate({ scrollTop: $('.criteres_factures_reglees').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Cochez le critère complémentaire lié au point des factures réglées.</font>'
                        })
                        return;
                    }

                    if ((prestaConnecte == 1) && (prestataire.replace(/\s+/g, '') == '')) {
                        $('#prestataire').focus();
                        $('html, body').animate({ scrollTop: $('.criteres_factures_reglees').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le nom du prestataire.</font>'
                        })
                        return;
                    }

                    break;
                case 'factures_non_reglees':
                    var criteres_factures_non_reglees = "";
                    $('.criteres_factures_non_reglees').each(function() {
                        if ($(this).is(':checked')) {
                            criteres_factures_non_reglees = $(this).val();
                        }
                    });

                    if (criteres_factures_non_reglees.replace(/\s+/g, '') == '') {
                        $('.criteres_factures_non_reglees').focus();
                        $('html, body').animate({ scrollTop: $('.criteres_factures_non_reglees').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Cochez le critère complémentaire lié au point des factures non réglées.</font>'
                        })
                        return;
                    }

                    if ((prestaConnecte == 1) && (prestataire.replace(/\s+/g, '') == '')) {
                        $('#prestataire').focus();
                        $('html, body').animate({ scrollTop: $('.criteres_factures_reglees').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le nom du prestataire.</font>'
                        })
                        return;
                    }

                    break;
                case 'factures_payees':
                    var criteres_factures_payees = "";
                    $('.criteres_factures_payees').each(function() {
                        if ($(this).is(':checked')) {
                            criteres_factures_payees = $(this).val();
                        }
                    });

                    if (criteres_factures_payees.replace(/\s+/g, '') == '') {
                        $('.criteres_factures_payees').focus();
                        $('html, body').animate({ scrollTop: $('.criteres_factures_payees').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Cochez le critère complémentaire lié au point des factures payées.</font>'
                        })
                        return;
                    }

                    if ((prestaConnecte == 1) && (criteres_factures_payees.replace(/\s+/g, '') != 'par_prestataire') && (prestataire.replace(/\s+/g, '') == '')) {
                        $('#prestataire').focus();
                        $('html, body').animate({ scrollTop: $('.criteres_factures_payees').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le nom du prestataire.</font>'
                        })
                        return;
                    }

                    break;
                case 'cheques':
                    var numero_cheque = $('#numero_cheque').val();
                    var banque = $('#banque').val();

                    /*if (numero_cheque == '') {
                        $('#numero_cheque').focus();
                        $('html, body').animate({ scrollTop: $('#numero_cheque').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro du chèque.</font>'
                        })
                        return;
                    }*/

                    if (banque == '') {
                        $('#banque').focus();
                        $('html, body').animate({ scrollTop: $('#banque').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner la banque.</font>'
                        })
                        return;
                    }

                    /*if ((prestaConnecte == 1) && (prestataire.replace(/\s+/g, '') == '')) {
                        $('#prestataire').focus();
                        $('html, body').animate({ scrollTop: $('.criteres_factures_reglees').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le nom du prestataire.</font>'
                        })
                        return;
                    }*/

                    break;
                case 'factures_recues':
                    var criteres_factures_recues = "";
                    $('.criteres_factures_recues').each(function() {
                        if ($(this).is(':checked')) {
                            criteres_factures_recues = $(this).val();
                        } else {

                        }
                    });

                    if (criteres_factures_recues.replace(/\s+/g, '') == '') {
                        $('.criteres_factures_recues').focus();
                        $('html, body').animate({ scrollTop: $('.criteres_factures_recues').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Cochez le critère complémentaire lié au point des factures reçues.</font>'
                        })
                        return;
                    }

                    break;

                default:
                    break;
            }

            if ((date_debut.replace(/\s+/g, '') == '') || (date_fin.replace(/\s+/g, '') == '') || (compagnie.replace(/\s+/g, '') == '')) {
                $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de début, la date de fin et la compagnie.</font>'
                })
                return;
            }

            if ((date_debut > date_fin)) {
                $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">La date de début ne doit pas être supérieur à la date de fin.</font>'
                })
                return;
            }

            var titre_modal = "ETATS STATISTIQUES (POINT DES FACTURES)";

            var data = { 'date_debut': date_debut, 'date_fin': date_fin, 'type_selectionnee': type_selectionnee, 'status': status, 'compagnie': compagnie, 'prestataire': prestataire, 'prestaConnecte': prestaConnecte, 'criteres_factures_reglees': criteres_factures_reglees, 'criteres_factures_non_reglees': criteres_factures_non_reglees, 'criteres_factures_payees': criteres_factures_payees, 'numero_cheque': numero_cheque, 'banque': banque, 'criteres_factures_recues': criteres_factures_recues, 'imprime': imprime };

            break;

        case 'suivi_consommation':

            var typePrestataire = $("#typePrestataire").val();
            var client = $("#client").val();
            var grouperParClient = $("#grouperParClient").val();

            if (date_debut.replace(/\s+/g, '') == '') {
                $('#date_debut').focus();
                $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de début.</font>'
                })
                return;
            }

            if (date_fin.replace(/\s+/g, '') == '') {
                $('#date_fin').focus();
                $('html, body').animate({ scrollTop: $('#date_fin').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de fin.</font>'
                })
                return;
            }

            if ((date_debut > date_fin)) {
                $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">La date de début ne doit pas être supérieur à la date de fin.</font>'
                })
                return;
            }

            if (typePrestataire.replace(/\s+/g, '') == '') {
                $('#typePrestataire').focus();
                $('html, body').animate({ scrollTop: $('#typePrestataire').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez faire le choix du type de prestataire.</font>'
                })
                return;
            }

            if ((grouperParClient.replace(/\s+/g, '') != 0) && (grouperParClient.replace(/\s+/g, '') != 1)) {
                $('#grouperParClient').focus();
                $('html, body').animate({ scrollTop: $('#grouperParClient').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez revoir le paramétrage concernant le fait de grouper le résultat par client ou pas.</font>'
                })
                return;
            }

            if ((grouperParClient.replace(/\s+/g, '') == 0) && (client.replace(/\s+/g, '') == '')) {
                $('#grouperParClient').focus();
                $('html, body').animate({ scrollTop: $('#grouperParClient').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez faire le choix du client.</font>'
                })
                return;
            }

            var titre_modal = "ETATS STATISTIQUES (SUIVI DES CONSOMMATIONS DES CLIENTS)";

            var data = { 'date_debut': date_debut, 'date_fin': date_fin, 'typePrestataire': typePrestataire, 'status': status, 'client': client, 'grouperParClient': grouperParClient, 'prestaConnecte': prestaConnecte, 'imprime': imprime };

            break;
        case 'pathologie_chronique_client':

            var client = $("#client").val();

            if (client.replace(/\s+/g, '') == '') {
                $('#client').focus();
                $('html, body').animate({ scrollTop: $('#client').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez faire le choix du client SVP.</font>'
                })
                return;
            }

            var titre_modal = "ETATS STATISTIQUES (PATHOLOGIES CHRONIQUES DES ASSURES/CLIENT)";

            var data = { 'client': client, 'status': status };

            break;

        case 'detail_consommation_famille':

            var typePrestataire = $("#typePrestataire").val();
            var matricule = $("#matricule").val();

            if (date_debut.replace(/\s+/g, '') == '') {
                $('#date_debut').focus();
                $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de début.</font>'
                })
                return;
            }

            if (date_fin.replace(/\s+/g, '') == '') {
                $('#date_fin').focus();
                $('html, body').animate({ scrollTop: $('#date_fin').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de fin.</font>'
                })
                return;
            }

            if ((date_debut > date_fin)) {
                $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">La date de début ne doit pas être supérieur à la date de fin.</font>'
                })
                return;
            }

            if (matricule.replace(/\s+/g, '') == '') {
                $('#matricule').focus();
                $('html, body').animate({ scrollTop: $('#matricule').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule.</font>'
                })
                return;
            }

            if (typePrestataire.replace(/\s+/g, '') == '') {
                $('#typePrestataire').focus();
                $('html, body').animate({ scrollTop: $('#typePrestataire').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez faire le choix du type de prestataire.</font>'
                })
                return;
            }

            var titre_modal = "ETATS STATISTIQUES (DETAIL DE CONSOMMATION FAMILLE)";

            var data = { 'date_debut': date_debut, 'date_fin': date_fin, 'typePrestataire': typePrestataire, 'status': status, 'matricule': matricule };

            break;

        case 'consommation_client':

            var prestataire = $("#prestataire").val();
            var client = $("#client").val();

            if (date_debut.replace(/\s+/g, '') == '') {
                $('#date_debut').focus();
                $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de début.</font>'
                })
                return;
            }

            if (date_fin.replace(/\s+/g, '') == '') {
                $('#date_fin').focus();
                $('html, body').animate({ scrollTop: $('#date_fin').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de fin.</font>'
                })
                return;
            }

            if ((date_debut > date_fin)) {
                $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">La date de début ne doit pas être supérieur à la date de fin.</font>'
                })
                return;
            }

            if (client.replace(/\s+/g, '') == '') {
                $('#client').focus();
                $('html, body').animate({ scrollTop: $('#client').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le client recherché.</font>'
                })
                return;
            }

            if (prestataire.replace(/\s+/g, '') == '') {
                $('#typePrestataire').focus();
                $('html, body').animate({ scrollTop: $('#typePrestataire').position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez faire le choix du prestataire.</font>'
                })
                return;
            }

            var titre_modal = "ETATS STATISTIQUES (CONSOMMATION DES ASSURES D\'UN CLIENT EN PHARMACIE)";

            var data = { 'date_debut': date_debut, 'date_fin': date_fin, 'client': client, 'status': status, 'prestataire': prestataire };

            break;
        default:


            break;
    }

    $("#titre_modal_historique").html('<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> ' + titre_modal + '</div>');
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#btn_declenche_modal_universel_historique")[0].click();

    if ((prestataire == '') || (typeof prestataire === 'undefined')) {
        prestataire = prestaConnecte;
    }


    $(".btn_afficher").hide(250);
    var url = $("#action_afficher_resultat_stats").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: data,
        type: 'post',
        success: function(response) {


            switch (type_selectionnee) {
                case 'factures_reglees':
                    var redirection = $("#action_impression_etats_stats").val();
                    window.open(redirection + '/' + date_debut + '/' + date_fin + '/' + compagnie + '/' + prestataire + '/' + type_selectionnee + '/' + criteres_factures_reglees, "_blank");

                    break;
                case 'factures_non_reglees':
                    var redirection = $("#action_impression_etats_stats").val();
                    window.open(redirection + '/' + date_debut + '/' + date_fin + '/' + compagnie + '/' + prestataire + '/' + type_selectionnee + '/' + criteres_factures_non_reglees, "_blank");

                    break;
                case 'factures_payees':
                    var redirection = $("#action_impression_etats_stats").val();
                    window.open(redirection + '/' + date_debut + '/' + date_fin + '/' + compagnie + '/' + prestataire + '/' + type_selectionnee + '/' + criteres_factures_payees, "_blank");

                    break;
                    /*case 'cheques':
                        var redirection = $("#action_impression_etats_stats").val();
                        window.open(redirection+ '/' + date_debut+ '/' + date_fin+ '/' + compagnie+ '/' + prestataire+ '/' + type_selectionnee+ '/' + criteres_factures_recues+ '/' +numero_cheque+ '/' +banque, "_blank");

                        break;*/
                case 'factures_recues':

                    var redirection = $("#action_impression_etats_stats").val();
                    window.open(redirection + '/' + date_debut + '/' + date_fin + '/' + compagnie + '/' + prestataire + '/' + type_selectionnee + '/' + criteres_factures_recues, "_blank");

                    break;

                default:
                    break;
            }


            //$("#div_retour").html(response);
            $("#imprime").val(1);
            $(".btn_afficher").show(250);
            $("#div_retour").html('');
            $("#body_modal_historique").html(response);
            $("#span_bouton_valider_demande_hospit_matern").show();
            $("#btn_ferme_offcanvas")[0].click();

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

function imprimer_cartes(type_carte) {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    switch (type_carte) {
        case 'carte_assurance':

            var choix = $('.choix');
            var critere_affichage = "";
            choix.each(function() {
                if ($(this).is(':checked')) {
                    critere_affichage = $(this).val();
                }
            });

            var criteres_complementaire = $('.criteres_complementaire');
            var critere_validite = "";
            criteres_complementaire.each(function() {
                if ($(this).is(':checked')) {
                    critere_validite = $(this).val();
                }
            });

            var type_affichage = $('.type_affichage');
            var choix_type_affichage = "";
            type_affichage.each(function() {
                if ($(this).is(':checked')) {
                    choix_type_affichage = $(this).val();
                }
            });

            var type_de_carte = $('.type_de_carte');
            var choix_type_de_carte = "";
            type_de_carte.each(function() {
                if ($(this).is(':checked')) {
                    choix_type_de_carte = $(this).val();
                }
            });

            var date_debut_contrat = $('#date_debut_contrat').val();
            var date_fin_contrat = $('#date_fin_contrat').val();
            var matricule_debut = $('#matricule_debut').val();
            var matricule_fin = $('#matricule_fin').val();
            var police = $('#police').val();
            var produit = $('#produit').val();
            var famille_debut = $('#famille_debut').val();
            var famille_fin = $('#famille_fin').val();
            var carte_debut = $('#carte_debut').val();
            var carte_fin = $('#carte_fin').val();
            var afficher_taux = $('#afficher_taux').is(':checked') ? 0 : 1;


            switch (critere_affichage) {
                case 'par_matricule':
                    if (matricule_debut.replace(/\s+/g, '') == '') {
                        $('#matricule_debut').focus();
                        $('html, body').animate({ scrollTop: $('#matricule_debut').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule de début.</font>'
                        })
                        return;
                    }

                    if (matricule_fin.replace(/\s+/g, '') == '') {
                        $('#matricule_fin').focus();
                        $('html, body').animate({ scrollTop: $('#matricule_fin').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule de fin.</font>'
                        })
                        return;
                    }

                    var option = [matricule_debut + '/' + matricule_fin];

                    break;
                case 'par_police':
                    if (police.replace(/\s+/g, '') == '') {
                        $('#police').focus();
                        $('html, body').animate({ scrollTop: $('#police').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la police.</font>'
                        })
                        return;
                    }
                    var option = [police + '/vide'];
                    break;
                case 'par_produit':
                    if (produit.replace(/\s+/g, '') == '') {
                        $('#matricule_fin').focus();
                        $('html, body').animate({ scrollTop: $('#produit').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le code du produit.</font>'
                        })
                        return;
                    }

                    var option = [produit + '/vide'];

                    break;
                case 'par_famille':
                    if (famille_debut.replace(/\s+/g, '') == '') {
                        $('#famille_debut').focus();
                        $('html, body').animate({ scrollTop: $('#famille_debut').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de famille de début.</font>'
                        })
                        return;
                    }

                    if (famille_fin.replace(/\s+/g, '') == '') {
                        $('#matricule_fin').focus();
                        $('html, body').animate({ scrollTop: $('#famille_fin').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de famille de fin.</font>'
                        })
                        return;
                    }

                    var option = [famille_debut + '/' + famille_fin];

                    break;
                case 'par_carte':
                    if (carte_debut.replace(/\s+/g, '') == '') {
                        $('#carte_debut').focus();
                        $('html, body').animate({ scrollTop: $('#carte_debut').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de carte de début.</font>'
                        })
                        return;
                    }

                    if (carte_fin.replace(/\s+/g, '') == '') {
                        $('#carte_fin').focus();
                        $('html, body').animate({ scrollTop: $('#carte_fin').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de carte de fin.</font>'
                        })
                        return;
                    }

                    var option = [carte_debut + '/' + carte_fin];

                    break;
                default:
                    break;
            }

            var option_validite = ['vide/vide'];

            if (critere_validite == 'forcer_date') {
                if (date_debut_contrat.replace(/\s+/g, '') == '') {
                    $('#date_debut_contrat').focus();
                    $('html, body').animate({ scrollTop: $('#date_debut_contrat').position().top }, 500);
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de début pour la validité des cartes à imprimer.</font>'
                    })
                    return;
                }

                if (date_fin_contrat.replace(/\s+/g, '') == '') {
                    $('#date_fin_contrat').focus();
                    $('html, body').animate({ scrollTop: $('#date_fin_contrat').position().top }, 500);
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de fin pour la validité des cartes à imprimer.</font>'
                    })
                    return;
                }

                if (date_debut_contrat > date_fin_contrat) {
                    $('#date_fin_contrat').focus();
                    $('html, body').animate({ scrollTop: $('#date_fin_contrat').position().top }, 500);
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">La date de début du contrat ne doit pas être supérieur à la date fin.</font>'
                    })
                    return;
                }

                var option_validite = [date_debut_contrat + '/' + date_fin_contrat];
            }


            var redirection = $("#action_impression_cartes").val();

            window.open(redirection + '/' + critere_affichage + '/' + choix_type_de_carte + '/' + choix_type_affichage + '/' + option + '/' + critere_validite + '/' + afficher_taux + '/' + option_validite, "_blank");

            $("#div_retour").html('');

            break;
        case 'badge':

            var choix = $('.choix');
            var critere_affichage = "";
            choix.each(function() {
                if ($(this).is(':checked')) {
                    critere_affichage = $(this).val();
                }
            });

            var matricule = $('#matricule').val();
            var code_commercial = $('#code_commercial').val();
            var nom_medecin = $('#nom_medecin').val();
            var numero_badge = $('#numero_badge').val();

            switch (critere_affichage) {
                case 'sogemad':
                    if (matricule.replace(/\s+/g, '') == '') {
                        $('#matricule').focus();
                        $('html, body').animate({ scrollTop: $('#matricule').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule.</font>'
                        })
                        return;
                    }

                    var valeur = $('#matricule').val();

                    break;
                case 'commerciaux':
                    if (code_commercial.replace(/\s+/g, '') == '') {
                        $('#code_commercial').focus();
                        $('html, body').animate({ scrollTop: $('#code_commercial').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le code du commercial.</font>'
                        })
                        return;
                    }

                    var valeur = $('#code_commercial').val();
                    break;
                case 'medecin':
                    if (nom_medecin.replace(/\s+/g, '') == '') {
                        $('#nom_medecin').focus();
                        $('html, body').animate({ scrollTop: $('#nom_medecin').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le nom et les prénoms du médecin.</font>'
                        })
                        return;
                    }
                    var valeur = $('#nom_medecin').val();
                    break;
                case 'stagiaire':
                    if (numero_badge.replace(/\s+/g, '') == '') {
                        $('#numero_badge').focus();
                        $('html, body').animate({ scrollTop: $('#numero_badge').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de badge.</font>'
                        })
                        return;
                    }
                    var valeur = $('#numero_badge').val();

                    break;
                case 'pyramide':
                    if (matricule.replace(/\s+/g, '') == '') {
                        $('#matricule').focus();
                        $('html, body').animate({ scrollTop: $('#matricule').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule.</font>'
                        })
                        return;
                    }
                    var valeur = $('#matricule').val();

                    break;
                case 'joboptique':
                    if (matricule.replace(/\s+/g, '') == '') {
                        $('#matricule').focus();
                        $('html, body').animate({ scrollTop: $('#matricule').position().top }, 500);
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule.</font>'
                        })
                        return;
                    }
                    var valeur = $('#matricule').val();
                    break;
                default:
                    break;
            }

            var redirection = $("#action_impression_badges").val();

                                    var url_impression;
            if (choix_type_affichage === 'impression_verso') {
                // Route dédiée verso : sans choix_type_affichage ni afficher_taux
                // On remplace le nom de la route de base pour construire l'URL verso
                var base_verso = redirection.replace('impression_cartes_moderne', 'impression_cartes_moderne_verso');
                url_impression = base_verso + '/' + critere_affichage + '/' + choix_type_de_carte + '/' + option + '/' + critere_validite + '/' + option_validite;
            } else {
                url_impression = redirection + '/' + critere_affichage + '/' + choix_type_de_carte + '/' + choix_type_affichage + '/' + option + '/' + critere_validite + '/' + afficher_taux + '/' + option_validite;
            }

            window.open(url_impression, "_blank");

            $("#div_retour").html('');

            break;
        default:
            break;
    }
}

function search_libcheq() {

    var codpresta = $('#prestataire').val();
    var action = $("#action_recherche_libelle_cheque").val();

    if (codpresta) {
        $.ajax({
            type: 'POST',
            url: action,
            data: { 'codpresta': codpresta },
            dataType: "JSON",
            success: function(response) {
                $('#libcheq').val(response.libcheq);
            },
            error: function() { alert("Erreur Serveur"); }
        });
    }
}

function imprimer_cheques() {

    var prestataire = $('#prestataire').val();
    var banque = $('#banque').val();
    var date_cheque = $('#date_cheque').val();
    var montant_cheque = $('#montant_cheque').val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ((prestataire.replace(/\s+/g, '') == '0')) {
        $('#prestataire').focus();
        $('html, body').animate({ scrollTop: $('#prestataire').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le prestataire pour lequel vous voulez imprimer le chèque.</font>'
        })
        return;
    }

    if (banque.replace(/\s+/g, '') == '0') {
        $('#banque').focus();
        $('html, body').animate({ scrollTop: $('#banque').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner la banque.</font>'
        })
        return;
    }

    if (date_cheque.replace(/\s+/g, '') == '') {
        $('#date_cheque').focus();
        $('html, body').animate({ scrollTop: $('#date_cheque').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date du chèque.</font>'
        })
        return;
    }

    if (montant_cheque.replace(/\s+/g, '') == '') {
        $('#montant_cheque').focus();
        $('html, body').animate({ scrollTop: $('#montant_cheque').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le montant du chèque.</font>'
        })
        return;
    }

    var url = $("#action_impression_cheques").val();

    window.open(url + '/' + prestataire + '/' + banque + '/' + date_cheque + '/' + montant_cheque, "_blank");

    $("#div_retour").html('');


}

function afficher_factures() {
    var prestataire = $("#prestataire").val();
    var compagnie = $("#compagnie").val();
    var mois = $("#mois").val();
    var annee = $("#annee").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ((prestataire.replace(/\s+/g, '') == '')) {
        $('#prestataire').focus();
        $('html, body').animate({ scrollTop: $('#prestataire').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le prestataire.</font>'
        })
        return;
    }


    $("#retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    var url = $("#action_recherche_factures").val();

    $.ajax({
        url: url,
        data: { 'prestataire': prestataire, 'compagnie': compagnie, 'mois': mois, 'annee': annee },
        type: 'post',
        success: function(response) {
            $("#retour").html(response);

            if ($("#status").val() == 'erreur') {

                Toast.fire({
                    icon: 'info',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);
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

function save_reglement() {

    var codpresta = $("#prestataire").val();
    var codbanq = $("#codbanq").val();
    var cni = $("#cni").val();
    var choix = $("#choix").val();
    var mtcheq = $("#mtcheq").val();
    var numcheq = $("#numcheq").val();
    var relicat = $("#relicat").val();
    var montdepototal = $("#montdepototal").val() * 1;
    var montsointotal = $("#montsointotal").val() * 1;
    var datecheque = $("#datecheque").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ((codpresta.replace(/\s+/g, '') == '')) {
        $('#prestataire').focus();
        $('html, body').animate({ scrollTop: $('#prestataire').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez choisir un prestataire valide.</font>'
        })
        return;
    }

    if ((choix.replace(/\s+/g, '') == '')) {
        $('#prestataire').focus();
        $('html, body').animate({ scrollTop: $('#prestataire').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez cocher les différentes factures à regler.</font>'
        })
        return;
    }

    if ((codbanq.replace(/\s+/g, '') == '')) {
        $('#codbanq').focus();
        $('html, body').animate({ scrollTop: $('#codbanq').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez choisir la banque pour l\'enregistrement.</font>'
        })
        return;
    }

    if ((numcheq.replace(/\s+/g, '') == '')) {
        $('#numcheq').focus();
        $('html, body').animate({ scrollTop: $('#numcheq').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro du chèque.</font>'
        })
        return;
    }

    if ((mtcheq.replace(/\s+/g, '') == '') || ((mtcheq.replace(/\s+/g, '') == 0))) {
        $('#mtcheq').focus();
        $('html, body').animate({ scrollTop: $('#mtcheq').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Montant du règlement invalide, veuillez revérifier.</font>'
        })
        return;
    }

    if ((relicat.replace(/\s+/g, '') != '') && ((relicat.replace(/\s+/g, '') > 0))) {
        $('#relicat').focus();
        $('html, body').animate({ scrollTop: $('#relicat').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Vous ne pouvez pas modifier le montant du règlement car cela engendre un reliquat.</font>'
        })
        return;
    }

    if ((cni.replace(/\s+/g, '') == '')) {
        $('#cni').focus();
        $('html, body').animate({ scrollTop: $('#cni').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez choisir un madataire.</font>'
        })
        return;
    }

    $("#retour_save").show();
    $("#retour_save").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    var url = $("#action_save_reglement").val();
    $.ajax({
        url: url,
        data: {
            'choix': choix,
            'codpresta': codpresta,
            'codbanq': codbanq,
            'cni': cni,
            'mtcheq': mtcheq,
            'numcheq': numcheq
        },
        type: 'post',
        success: function(response) {

            $("#retour_save").html(response);

            $("#retour_save").hide();

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);

            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
            });

            $('#retour_save').hide('slow');

            //$('#section_print').show('slow');

            appelle_page('reglement_factures');

            var numero_cheque = $("#numero_cheque").val();

            var redirection_cheque = $("#action_impression_cheques").val();

            var redirection_bordereau = $("#action_impression_bordereau_reglement").val();

            window.open(redirection_bordereau + '/' + numero_cheque + '/' + codbanq, "_blank");

            window.open(redirection_cheque + '/' + codpresta + '/' + codbanq + '/' + datecheque + '/' + mtcheq, "_blank");

            return;
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}


function modal_universel(parametre, ID) {
    switch (parametre) {
        case 'details_intervention':
            $("#titre_modal").html('<img style="width: 40px; border-radius: 10x;" src="public/thm/img_proximiti/proximiti_icones_dashboard/icones/icone_gestion_locative-1.png" alt="" /> <strong>Détails de l\'intervention</strong>');
            $("#body_modal").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);" class="loader"><div class="line-scale"><div></div><div></div><div></div><div></div><div></div></div></div>');
            var url = $("#action_charge_modal").val();
            var body_modal = "body_modal";
            break;
        default:
            url = "";
            $("#page_a_charger").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);" class="loader"><div class="line-scale"><div></div><div></div><div></div><div></div><div></div></div></div>');
            return;
    }

    $.ajax({
        url: url,
        data: { 'parametre': parametre, 'ID': ID },
        type: 'post',
        success: function(response) {
            $("#" + body_modal).html(response);
            return;
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function offcanvas_universel(parametre, table, champ_bd, numbon, matricule, nomassure,codpat) {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (parametre == 'rechercher_sinistre') {
        champ_bd = $("#numero_sinistre_recherche").val();
        if (champ_bd.replace(/\s+/g, '') == '') {
            $('#numero_sinistre_recherche').focus();
            $('html, body').animate({ scrollTop: $('#numero_sinistre_recherche').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro du sinistre que vous recherchez svp.</font>'
            })
            return;
        }
        $("#a_offcanvas_recherche_sinistre")[0].click();
    }

    if (parametre == 'rechercher_facture_existante') {
        var table = $("#prestataire").val();
    }

    if (parametre == 'stock_bon_assure_presta') {
        if ($("#distribution_prestataire").is(':checked'))
        {
            var table = 'prestataire';
            var champ_bd = $("#codePrestataire").val();
            if(champ_bd == '')
            {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez un prestataire svp.</font>'
                })
                return;
            }
        }

        if ($("#distribution_assure").is(':checked'))
        {
            var table = 'assure';
            var champ_bd = $("#matricule").val();
            if(champ_bd == '')
            {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez un matricule svp.</font>'
                })
                return;
            }
        }
    }

    $("#offcanvas_universel").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_offcanvas_universel").val();

    $.ajax({
        url: url,
        data: { 'parametre': parametre, 'table': table, 'champ_bd': champ_bd, 'numbon': numbon, 'matricule': matricule, 'nomassure': nomassure, 'codpat': codpat},
        type: 'post',
        success: function(response) {
            $("#offcanvas_universel").html(response);

            if (parametre == 'rechercher_sinistre') {
                $("#montrer_les_details_du_sinitre_recherche")[0].click();
                $("#btn_ferme_offcanvas")[0].click();
            }
            return;
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function verification_bon_pharmacie() {
    var numbon = $("#numbon").val();
    var rattrapageDeBon = $("#rattrapageDeBon").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ($.trim(numbon) == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro du bon svp.</font>'
        })
        $("#numbon").focus();
        return;
    }
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    if ($.trim(rattrapageDeBon) == 'oui') {

        var date_caisse = $("#date_caisse").val();

        if ($.trim(date_caisse) == '') {

            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date du ticket de caisse (date à laquelle vous avez servir les produits du bon) svp.</font>'
            })
            $("#numbon").focus();
            return;
        }
    } else {
        var date_caisse = '';
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    var url = $("#action_verification_bon_pharmacie").val();
    $("#boutons").hide();

    $.ajax({
        url: url,
        data: {
            'numbon': numbon,
            'rattrapageDeBon': rattrapageDeBon,
            'date_caisse': date_caisse
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);

            if ($("#status").val() == 'erreur') {

                if ($("#blocage").val() == 'oui') {

                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    });

                    $("#boutons").show();
                    return;
                }

                Toast.fire({
                    icon: 'info',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });
            }

            $("#codeTypeBon").val($("#typeBon").val());

            if ($("#bon_manuel").val() == 'oui') {
                if ($("#typeBon").val() == 5) {
                    $("#matriculeSaisi").prop("placeholder", "Saisir le numéro de la carte confort");
                }
                $('#div_matricule').show();
                $('#div_codpresta').hide();
                $('#boutons_2').show();
                $("#matricule").focus();
                $("#numbon").prop("disabled", true);
                $("#boutons").hide();
                return;
            }

            if ($("#bon_manuel_presta").val() == 'oui') {
                $('#div_matricule').show();
                $('#div_codpresta').show();
                $('#boutons_2').show();
                $("#matricule").focus();
                $("#numbon").prop("disabled", true);
                $("#boutons").hide();
                return;
            }

            if ($("#bon_manuel_site").val() == 'oui') {
                $('#div_matricule').show();
                $('#boutons_2').show();
                $("#matricule").focus();
                $("#numbon").prop("disabled", true);
                $("#boutons").hide();
                return;
            }


            $("#boutons").show();
            $('html, body').animate({ scrollTop: '0px' }, 250);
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

function verification_matricule(menu) {
    var matricule = $("#matricule").val();
    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (matricule.replace(/\s+/g, '') == '')
    {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le matricule de l\'assuré svp.</font>'
        })
        $("#matricule").focus();
        return;
    }

    var url = $("#action_verification_matricule").val();
    $("#boutons").hide();
    $("#div_retour").html('');

    var $btnVerifier = $("#btn_verifier_matricule");
    $btnVerifier.addClass('is-loading').prop('disabled', true);

    $.ajax({
        url: url,
        data: {
            'matricule': matricule,
            'menu': menu
        },
        type: 'post',
        success: function(response) {
            $("#boutons").show();
            $("#div_retour").html(response);

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
            }

            $("#jour").attr("checked", "checked");
            (function forceScroll(attempt) {
                var $retour = $("#div_retour");
                if ($retour.length && $retour.is(':visible')) {
                    if ($retour[0] && typeof $retour[0].scrollIntoView === 'function') {
                        $retour[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
                    } else if ($retour.offset()) {
                        $('html, body').animate({ scrollTop: $retour.offset().top - 20 }, 300);
                    }
                }
                if (attempt < 10) {
                    setTimeout(function() { forceScroll(attempt + 1); }, 150);
                }
            })(0);
        },
        complete: function() {
            $btnVerifier.removeClass('is-loading').prop('disabled', false);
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

// function traiter_demande(type_demande, num_demande) {

//     $("#affiche_les_pages").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
//     var url = $("#action_traiter_demande").val();
//     $(document).prop("title", "Page de traitement de la prise en charge " + num_demande);

//     $.ajax({
//         url: url,
//         data: {
//             'type_demande': type_demande,
//             'num_demande': num_demande
//         },
//         type: 'post',
//         success: function(response) {
//             $("#affiche_les_pages").html(response);
//             $('html, body').animate({ scrollTop: '0px' }, 250);
//             return;
//         },
//         statusCode: {
//             404: function() {
//                 alert('Erreur serveur.');
//                 return;
//             }
//         },
//         error: function(x, xs, xt) {
//             alert('Erreur serveur, veuillez recharger la page svp.');
//             return;
//         }
//     });
// }

function traiter_demande(type_demande, num_demande, deleted_items) {

    $("#affiche_les_pages").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_traiter_demande").val();
    $(document).prop("title", "Page de traitement de la prise en charge " + num_demande);

    var dataToSend = {
        'type_demande': type_demande,
        'num_demande': num_demande
    };
    if(typeof deleted_items !== 'undefined' && deleted_items !== null && deleted_items !== ''){
        dataToSend.deleted_items = deleted_items;
    }

    $.ajax({
        url: url,
        data: dataToSend,
        type: 'post',
        success: function(response) {
                try {
                    var tmp = document.createElement('div');
                    tmp.innerHTML = response;
                    var scripts = tmp.querySelectorAll('script');
                    scripts.forEach(function(s){
                        var txt = (s.textContent || s.innerText || '').toString();
                        if(/document\.getElementById\(\s*['\"]\s*['\"]\s*\)|getElementById\(\s*['\"]\s*['\"]\s*\)/.test(txt)){
                            s.parentNode.removeChild(s);
                        }
                    });
                    $("#affiche_les_pages").html(tmp.innerHTML);

                    // Re-execute remaining inline and external scripts so handlers/functions are registered
                    var scriptsToExec = tmp.querySelectorAll('script');
                    scriptsToExec.forEach(function(s){
                        try{
                            var newScript = document.createElement('script');
                            if(s.src){
                                newScript.src = s.src;
                                newScript.async = false;
                                document.body.appendChild(newScript);
                            } else {
                                newScript.text = s.textContent || s.innerText || '';
                                document.body.appendChild(newScript);
                                // remove immediately to avoid clutter
                                document.body.removeChild(newScript);
                            }
                        }catch(er){ console.warn('Erreur execution script:', er); }
                    });
                    // Si le client a un total mis à jour (après suppressions), appliquer à la page de traitement
                    try{
                        var clientTotal = localStorage.getItem('dentaire_montant_total');
                        if(clientTotal !== null && document.querySelector('#montant_soin')){
                            var asInt = parseInt(String(clientTotal).replace(/[^0-9\-]/g,'')) || 0;
                            if(asInt > 0){
                                var el = document.querySelector('#montant_soin');
                                el.value = asInt;
                                // déclencher input/change si nécessaire
                                var ev = new Event('input', { bubbles: true }); el.dispatchEvent(ev);
                                localStorage.removeItem('dentaire_montant_total');
                                console.log('Applied clientTotal to #montant_soin:', asInt);
                            } else {
                                // évite d'écraser le montant serveur par 0
                                localStorage.removeItem('dentaire_montant_total');
                                console.log('Skipped applying clientTotal=0 to #montant_soin');
                            }
                        }
                    }catch(e){ console.warn('Erreur applying clientTotal:', e); }
                } catch(e) {
                    // fallback to original behavior on unexpected errors
                    $("#affiche_les_pages").html(response);
                }
            $('html, body').animate({ scrollTop: '0px' }, 250);
            return;
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function selectionner_dent(dent) {
    dent_selectionnee = dent;

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    var contact_assure = $('#contact_assure').val();
    var nom_medecin = $('#nom_medecin').val();

    if ((contact_assure == '') || (isNaN(contact_assure)) || (contact_assure.length != 10)) {
        $('#contact_assure').focus();
        $('html, body').animate({ scrollTop: $('#contact_assure').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le contact à 10 chiffres de l\'assuré svp.</font>'
        })
        return;
    }

    if (nom_medecin == '') {
        $('#nom_medecin').focus();
        $('html, body').animate({ scrollTop: $('#nom_medecin').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom et prénoms du médécin svp.</font>'
        })
        return;
    }

    $('#dent_selectionnee').html(dent);
    $("#btn_modal_traitement")[0].click();
}

function ajoute_dent_temp() {
    var traitement = $('#traitement').val();
    var matricule = $('#matricule').val();
    var table_de_tarification = $('#table_de_tarification').val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (traitement == 'defaut') {
        $('#erreur_traitement').html('<br><div class="alert alert-danger" role="alert">Sélectionnez un traitement svp.</div><br>');
        return;
    }

    $('#erreur_traitement').html('');
    $("#div_traitement").hide();
    $('#btn_ferme_modal').hide();
    $("#div_loader").html('<br><br><div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_ajout_dent_temp").val();

    $.ajax({
        url: url,
        data: {
            'traitement': traitement,
            'matricule': matricule,
            'dent_selectionnee': dent_selectionnee,
            'table_de_tarification': table_de_tarification,
        },
        type: 'post',
        success: function(response) {
            $("#div_tableau_affichage").html(response);
            $('#btn_ferme_modal').show();
            $("#div_traitement").show();
            $("#div_loader").html('');
            $("#btn_ferme_modal")[0].click();
            $('html, body').animate({ scrollTop: $('#sous_div_tableau_traitement').position().top }, 500);

            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Dent et traitement ajoutés avec succès</font>'
            })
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

function supprime_la_ligne(table, id, valeur_id, page_retour) {

    if (table == 'client') {
        $("#btn_ferme_modal_historique")[0].click();
        var message = "Voulez-vous vraiment supprimer ce client ? Cette action supprimera le client, la police, les produits et les assurés, si aucun assuré appartenant à ce client n'a effectué un soin.";
    } else if (table == 'garantieproduit') {
        var message = "Cette action supprimera toutes les garanties déjà enregistrées. Voulez-vous vraiment supprimer les garanties de ce produit ?";
    } else {
        var message = "Voulez-vous vraiment supprimer cette ligne ?";
    }

    Swal.fire({
        title: 'Confirmation',
        text: message,
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui',
        cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

            var url = $('#action_supprime').val();

            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Suppression en cours...</font>'
            })

            $.ajax({
                url: url,
                data: { 'table': table, 'id': id, 'valeur_id': valeur_id },
                type: 'post',
                success: function(response) {

                    $("#div_tableau_affichage").html(response);

                    if ($("#status").val() == 'erreur') {
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                        })
                        return;
                    }

                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Suppression effectuée avec succès.</font>'
                    })

                    if (page_retour == 'creation_produit') {
                        $("#tab_produits")[0].click();
                    }

                    if (page_retour == 'facture_client') {
                        debute_process_facture_societe();
                    }

                    if (page_retour == 'sous_client') {
                        recherche_les_sous_societes_de_la_societe();
                    }

                    if (page_retour == 'listing_sous_societe') {
                        listing_sous_societes();
                    }

                    if (page_retour == 'liste_emprunt_document') {
                        appelle_page('afficher_liste_emprunts_documents', '', 'non');
                    }

                    if (page_retour == 'alerter_prestataire_cheque_disponible') {
                        prestataires_deja_alertes_cheque_disponible();
                    }

                    if (page_retour == 'modal_liste_client') {
                        $("#btn_liste_client")[0].click();
                    }

                    if (page_retour == 'gestion_avenant') {
                        $("#a_recharge_tab_avenant")[0].click();
                    }

                    if (page_retour == 'sessions_utilisateurs') {
                        appelle_page('sessions_utilisateurs', '', 'non');
                    }

                    if (page_retour == 'liste_medecin') {
                        appelle_page('liste_medecin', '', 'non');
                    }

                    if (page_retour == 'refresh_verif_produit') {
                        try{
                            const medicament = $("#medicament").val() || '';
                            if(medicament.trim() !== ''){
                                $('#div_retour').html('<div class="card" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; overflow:auto; width:100%; border-radius:5px; background: white; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);"><div class="card-body"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div><div style="margin-top:8px;">Actualisation...</div></center></div></div>');
                                if(typeof verification_existance_produit_pharmaceutique === 'function'){
                                    verification_existance_produit_pharmaceutique();
                                }
                            }
                        }catch(e){ console.error('refresh_verif_produit error', e); }
                    }

                    return;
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
        } else {
            if (page_retour == 'modal_liste_client') {
                $("#btn_liste_client")[0].click();
            }
        }
    })
}

function supprime_bon_pharmacie(numbon) {

    Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment supprimer le bon N° " + numbon + " ? ",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui',
        cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

            var url = $('#action_supprime_bon_pharmacie').val();

            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Suppression en cours...</font>'
            })

            $.ajax({
                url: url,
                data: { 'numbon': numbon },
                type: 'post',
                success: function(response) {

                    $("#div_tableau_affichage").html(response);
                    recherche_affiche_donnees_tableau_bord();
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Suppression effectuée avec succès.</font>'
                    })
                    return;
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
    })
}

function annule_prise_en_charge(num_prise_en_charge) {
    var motif_annule = $('#motif_annule').val();
    var url = $('#action_annule_prise_en_charge').val();
    $('#action_supprime').html('<br><br><br><br><br><center>Annulation en cours...</center>');
    $.ajax({
        url: url,
        data: { 'num_prise_en_charge': num_prise_en_charge, 'motif_annule': motif_annule, },
        type: 'post',
        success: function(response) {
            $("#btn_ferme_offcanvas")[0].click();
            $("#btn_affiche_visualisation")[0].click();

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Annulation effectuée avec succès.</font>'
            })
            return;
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

function envoyer_demande_dentaire() {
    var contact_assure = $('#contact_assure').val();
    var nom_medecin = $('#nom_medecin').val();
    var matricule = $('#matricule_verif').val();
    var total_ajout = $('#total_ajout').val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ((contact_assure.replace(/\s+/g, '') == '') || (isNaN(contact_assure)) || (contact_assure.length != 10)) {
        $('#contact_assure').focus();
        $('html, body').animate({ scrollTop: $('#contact_assure').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le contact à 10 chiffres de l\'assuré svp.</font>'
        })
        return;
    }

    if (nom_medecin.replace(/\s+/g, '') == '') {
        $('#nom_medecin').focus();
        $('html, body').animate({ scrollTop: $('#nom_medecin').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom et prénoms du médécin svp.</font>'
        })
        return;
    }

    var url = $("#action_envoyer_demande_dentaire").val();
    $('#boutons').hide();
    $('#boutons_envoi_demande_dentaire').hide();

    Toast.fire({
        icon: 'info',
        title: '<font style="font-size: 10pt; color: #073460">Envoi en cours...</font>'
    })

    $.ajax({
        url: url,
        data: {
            'contact_assure': contact_assure,
            'matricule': matricule,
            'nom_medecin': nom_medecin,
            'total_ajout': total_ajout,
        },
        type: 'post',
        success: function(response) {
            $("#div_tableau_affichage").html(response);
            $('#boutons').show();
            $('#boutons_envoi_demande_dentaire').show();

            if ($("#status").val() == 'erreur') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'center-center',
                    showConfirmButton: true,
                    timer: 15000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                })
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            $('#matricule').val('');

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">La demande a été envoyée à PRINC\'EVAN. Elle sera bientôt traitée.</font>'
            })
            $("#div_retour_demande_envoyee").html('<div class="alert alert-success d-flex align-items-center" role="alert"><span class="alert-icon text-success me-2"><i class="ti ti-check ti-xs"></i></span>' + response + '</div>');
            $('html, body').animate({ scrollTop: '0px' }, 250);
            return;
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

function enregistre_verdict() {
    var observation_verdict = "";
    var motif_refus_direct = "";
    var table = $('#table').val();
    var champ_bd = $('#champ_bd').val();
    var numbon = $('#numbon').val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (verdict == '1') {
        if (observation_predefinie == 'oui') {
            var observation_verdict = $('#observation_verdict').val();
        }
        if (observation_predefinie == 'non') {
            var observation_verdict = $('#autre_a_preciser').val();
            if (observation_verdict == "") {
                $('#erreur_autre_obs').html('<div class="alert alert-danger" role="alert"><font style="font-size: 9pt;">Saisir une observation svp.</font></div>');
                return;
            } else {
                $('#erreur_autre_obs').html('');
            }
        }
    }

    if (verdict == '3') {
        motif_refus_direct = $('#motif_refus_direct').val();
        if (motif_refus_direct.replace(/\s+/g, '') == '') {
            $('#erreur_motif_refus_direct').html('<div class="alert alert-danger" role="alert"><font style="font-size: 9pt;">Saisir le motif du refus svp.</font></div>');
            $("#motif_refus_direct").focus();
            return;
        } else {
            $('#erreur_motif_refus_direct').html('');
        }
    }

    var url = $("#action_enregistre_verdict").val();
    $('#div_body_offcanvas').html('<br><br><br><br><br><br><br><center><strong>Enregistrement en cours...<strong></center>');
    $("#btn_ferme_offcanvas").hide();

    $.ajax({
        url: url,
        data: {
            'verdict': verdict,
            'observation_verdict': observation_verdict,
            'motif_refus_direct': motif_refus_direct,
            'table': table,
            'champ_bd': champ_bd,
            'numbon': numbon
        },
        type: 'post',
        success: function(response) {

            $("#btn_ferme_offcanvas")[0].click();

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-right',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le verdict a été enregistré avec succès.</font>'
            })

            appelle_page('traiter_demandes');
            return;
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

function affiche_demandes_en_attente(type) {
    if (type == 'hospit_maternite') {
        $("#legende_tabulation").html('<i class="tf-icons ti ti-stethoscope ti-xs me-1"></i>Prises en charge des hospitalisations, maternités, soins infirmiers, rééducations, chirurgies, et de mise en observation.');
    }
    if (type == 'analyses_radios') {
        $("#legende_tabulation").html('<i class="tf-icons ti ti-flask ti-xs me-1"></i>Traitement des prises en charge des analyses & radios');
    }
    if (type == 'soins_dentaires') {
        $("#legende_tabulation").html('<i class="tf-icons ti ti-plus ti-xs me-1"></i>Traitement des prises en charge des soins dentaires');
    }
    if (type == 'optique') {
        $("#legende_tabulation").html('<i class="tf-icons ti ti-eye ti-xs me-1"></i>Traitement des prises en charge d\'optique');
    }

    var url = $("#action_affiche_demandes_en_attente").val();
    $("#" + type).html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $.ajax({
        url: url,
        data: { 'type': type },
        type: 'post',
        success: function(response) {
            $("#" + type).html(response);
            if (typeof initDemandesInfiniteScroll === 'function') {
                initDemandesInfiniteScroll(type);
            }
            $('html, body').animate({ scrollTop: '0px' }, 250);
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

function initDemandesInfiniteScroll(type) {
    var $container = $("[data-demandes-type='" + type + "']");
    var $tbody = $("#demandes-body-" + type);

    if (!$container.length || !$tbody.length) {
        return;
    }

    if ($container.data('infinite-bound') === true) {
        return;
    }

    $container.data('infinite-bound', true);

    $container.on('scroll', function() {
        var threshold = 120;
        var scrollTop = $container.scrollTop();
        var scrollHeight = $container.prop('scrollHeight');
        var clientHeight = $container.innerHeight();

        if (scrollTop + clientHeight >= scrollHeight - threshold) {
            loadDemandesPage(type);
        }
    });

    var scrollHeight = $container.prop('scrollHeight');
    var clientHeight = $container.innerHeight();
    if (scrollHeight <= clientHeight + 1) {
        loadDemandesPage(type);
    }
}

function loadDemandesPage(type) {
    var $tbody = $("#demandes-body-" + type);
    if (!$tbody.length) {
        return;
    }

    var hasMore = String($tbody.data('has-more')) === '1';
    if (!hasMore) {
        return;
    }

    if ($tbody.data('loading') === true) {
        return;
    }

    var offset = parseInt($tbody.data('offset') || 0, 10);
    var limit = parseInt($tbody.data('limit') || 20, 10);
    var url = $("#action_affiche_demandes_en_attente").val();
    var $loader = $("#demandes-loader-" + type);

    $tbody.data('loading', true);
    if ($loader.length) {
        $loader.show();
    }

    $.ajax({
        url: url,
        type: 'post',
        dataType: 'json',
        data: {
            type: type,
            offset: offset,
            limit: limit,
            partial: 1
        },
        success: function(response) {
            if (response && response.html !== undefined) {
                $tbody.append(response.html);
                $tbody.data('offset', response.next_offset || (offset + limit));
                $tbody.data('has-more', response.has_more ? 1 : 0);
            } else {
                $tbody.data('has-more', 0);
            }
        },
        complete: function() {
            $tbody.data('loading', false);
            if ($loader.length) {
                $loader.hide();
            }
        },
        error: function() {
            $tbody.data('loading', false);
            if ($loader.length) {
                $loader.hide();
            }
        }
    });
}

var interval_en_cours = 'non';

function rafraichissement(parametre, actualise, temps) {
    if (parametre == "traiter_demandes") {
        commence_decompte();
        var compteur = temps;
        var interval = null;

        function fin() {

            if (actualise == "non") {
                alert()
                clearInterval(interval);
                $('#span_rafraichissement').html('');
                return;
            }

            $('#span_rafraichissement').html('&nbsp; Rafraichissement... &nbsp;');
            compteur = temps;
            appelle_page('traiter_demandes');
        }

        function bip() {
            compteur--;
            if (compteur == 0) {
                if (actualise == "non") {
                    alert()
                    clearInterval(interval);
                    $('#span_rafraichissement').html('');
                    return;
                }
                fin();
            } else {

                if (actualise == "non") {
                    alert()
                    clearInterval(interval);
                    $('#span_rafraichissement').html('');
                    return;
                }
                $('#span_rafraichissement').html('&nbsp; Rafraichissement dans ' + compteur + ' s &nbsp;');
            }
        }

        function commence_decompte() {
            if (interval_en_cours == 'non') {
                if (actualise == "non") {
                    clearInterval(interval);
                    $('#span_rafraichissement').html('');
                    return;
                }
                interval_en_cours = 'oui';
                interval = setInterval(bip, 1000);
            }
        }
    }
}

function verifier_historique(type_historique, matricule) {
    var date_debut = $("#date_debut").val();
    var date_fin = $("#date_fin").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (date_debut == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date de début pour vérifier l\'historique.</font>'
        })
        $("#date_debut").focus();
        return;
    }

    if (date_fin == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date de fin pour vérifier l\'historique.</font>'
        })
        $("#date_fin").focus();
        return;
    }

    if (date_fin < date_debut) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La date de fin doit être supérieur à la date de début.</font>'
        })
        $("#date_fin").focus();
        return;
    }

    if (type_historique == 'dentaire') { var titre_modal = "HISTORIQUE DES DEMANDES DE SOINS DENTAIRES VALIDEES"; }
    if (type_historique == 'hospit_maternite') { var titre_modal = "HISTORIQUE DES DEMANDES D'HOSPITALISATION - MATERNITE"; }
    if (type_historique == 'hospit_maternite_bureau_direct') { var titre_modal = "HISTORIQUE HOSPITALISATION - MATERNITE - SOINS DENTAIRES - CHIRURGIE ..."; }
    if (type_historique == 'analyse_radio') { var titre_modal = "HISTORIQUE DES DEMANDES D'ANALYSE ET RADIO"; }

    $("#titre_modal_historique").html('<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> ' + titre_modal + '</div>');
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#btn_declenche_modal_universel_historique")[0].click();

    var url = $("#action_modal_universel_historique").val();
    $.ajax({
        url: url,
        data: {
            'type_historique': type_historique,
            'matricule': matricule,
            'date_debut': date_debut,
            'date_fin': date_fin
        },
        type: 'post',
        success: function(response) {
            $("#body_modal_historique").html(response);
            $("#span_bouton_valider_demande_hospit_matern").show();
            $("#btn_ferme_offcanvas")[0].click();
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

function refuser_demande() {

    var motif_refus = $("#motif_refus").val();
    var num_demande = $("#num_demande").val();
    var contact_patient = $("#contact_patient").val();
    var type_prise_en_charge = $("#type_prise_en_charge").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (motif_refus.replace(/\s+/g, '') == '') {
        $('#erreur_motif_refus').html('<br><div class="alert alert-danger" role="alert">Saisissez le motif du refus svp.</div><br>');
        return;
    } else {
        $('#erreur_motif_refus').html('');
    }

    $("#body_modal_motif_refus").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $("#btn_ferme_modal_motif_refus0").hide();
    var url = $("#action_refuser_demande").val();

    Toast.fire({
        icon: 'info',
        title: '<font style="font-size: 10pt; color: #073460">Enregistrement en cours. Veuillez patienter svp...</font>'
    })

    $.ajax({
        url: url,
        data: {
            'motif_refus': motif_refus,
            'num_demande': num_demande,
            'contact_patient': contact_patient,
            'type_prise_en_charge': type_prise_en_charge
        },
        type: 'post',
        success: function(response) {

            // Fermer le modal de refus (compatibilité Bootstrap 5)
            if (typeof bootstrap !== 'undefined') {
                var modal = bootstrap.Modal.getInstance(document.getElementById('modal_motif_refus'));
                if(modal) modal.hide();
            } else {
                // Fallback jQuery (Bootstrap 4)
                $('#modal_motif_refus').modal('hide');
            }
            $("#btn_ferme_modal_motif_refus")[0].click();
            $("#div_envoi_sms_demande_traitee").html(response);
            $('html, body').animate({ scrollTop: '0px' }, 250);

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">La demande a été traitée avec succès.</font>'
            })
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

function enregistre_marquage() {

    var obs_marquage = $("#obs_marquage").val();
    var num_demande = $("#num_demande").val();
    var type_prise_en_charge = $("#type_prise_en_charge").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    $("#body_modal_marquage").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $("#btn_ferme_modal_marquage0").hide();
    var url = $("#action_marquage_demande").val();
    $.ajax({
        url: url,
        data: {
            'obs_marquage': obs_marquage,
            'num_demande': num_demande,
            'type_prise_en_charge': type_prise_en_charge
        },
        type: 'post',
        success: function(response) {
            $("#btn_ferme_modal_marquage")[0].click();
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le marquage a été effectué avec succès.</font>'
            })
            appelle_page('traiter_demandes');
            $('html, body').animate({ scrollTop: '0px' }, 250);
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

function envoi_sms(type, parametre) {
    var contact_patient = $("#contact_patient").val();
    var sms = $("#sms").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ((contact_patient.replace(/\s+/g, '') == '') || (isNaN(contact_patient)) || (contact_patient.length != 14)) {
        $('#contact_patient').focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le contact au format international svp.</font>'
        })
        return
    }

    if (sms.replace(/\s+/g, '') == '') {
        $('#sms').focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le message à envoyer au patient svp.</font>'
        })
        return
    }

    if (parametre == 'offcanvas') {
        $("#div_retour_envoi_code").html('<center><br><br><br><br><br>Envoi en cours...</center>');
    } else {
        $("#div_envoi_sms_demande_traitee").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    }

    $("#btn_ferme_modal_motif_refus0").hide();
    var url = $("#action_envoyer_sms").val();
    $.ajax({
        url: url,
        data: {
            'sms': sms,
            'contact_patient': contact_patient,
            'type': type
        },
        type: 'post',
        success: function(response) {
            // Le backend renvoie success=false quand l'envoi échoue côté opérateur.
            if (response && response.success === false) {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' +
                        (response.message || "Le message n'a pas pu être envoyé. Changez d'opérateur ou basculez sur un autre service.") +
                        '</font>'
                });
                return;
            }

            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le message a été envoyé avec succès.</font>'
            })
            if (parametre == 'offcanvas') {
                $("#btn_ferme_offcanvas")[0].click();
            } else {
                appelle_page('traiter_demandes');
                $('html, body').animate({ scrollTop: '0px' }, 250);
            }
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
            const messageErreur = (x && x.responseJSON && x.responseJSON.message)
                ? x.responseJSON.message
                : "Le message n'a pas pu être envoyé. Changez d'opérateur ou basculez sur un autre service.";

            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>' + messageErreur + '</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function valider_demande_analyse_radio() {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    // VARIABLE PAR DEFAUT
    var examens_valides = $("#examens_valides").val();
    var taux = $("#taux").val();
    var type_prise_en_charge = $("#type_prise_en_charge").val();
    var num_demande = $("#num_demande").val();
    var contact_patient = $("#contact_patient").val();
    var matricule = $("#matricule").val();
    var codcomp = $("#codcomp").val();
    var codpresta = $("#codpresta").val();
    var medecin = $("#medecin").val();
    var specialitemed = $("#specialitemed").val();
    var renseigclini = $("#renseigclini").val();
    var exiger_tarif = $("#exiger_tarif").val();
    var montant_psang_souscrit = $("#montant_psang_souscrit").val();
    var montant_psang_applique = $("#montant_psang_applique").val();

    if (examens_valides == '') {
        $('html, body').animate({ scrollTop: $('#examens_valides').position().top }, 250);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Vous devez obligatoirement sélectionner des examens  valider svp.</font>'
        })
        return
    }

    if (exiger_tarif == 'oui') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Certains tarifs ne sont pas renseignés. Veuillez les renseigner avant de valider la prise en charge svp.</font>'
        })
        return
    }
    $("#div_boutons").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_valider_demande_analyse_radio").val();


    Toast.fire({
        icon: 'info',
        title: '<font style="font-size: 10pt; color: #073460">Validation en cours. Veuillez patienter svp...</font>'
    })

    $.ajax({
        url: url,
        data: {
            'examens_valides': examens_valides,
            'taux': taux,
            'type_prise_en_charge': type_prise_en_charge,
            'num_demande': num_demande,
            'contact_patient': contact_patient,
            'matricule': matricule,
            'codcomp': codcomp,
            'codpresta': codpresta,
            'medecin': medecin,
            'specialitemed': specialitemed,
            'montant_psang_souscrit': montant_psang_souscrit,
            'montant_psang_applique': montant_psang_applique,
            'renseigclini': renseigclini
        },
        type: 'post',
        success: function(response) {
            $("#div_envoi_sms_demande_traitee").html(response);

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);

            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">La demande a été validée avec succès.</font>'
            })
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

function valider_demande_hospit_maternite_soins_dentaires() {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    // VARIABLE PAR DEFAUT
    var codgaran = $("#codgaran").val();
    var type_prise_en_charge = $("#type_prise_en_charge").val();
    var num_demande = $("#num_demande").val();
    var contact_patient = $("#contact_patient").val();
    var natpch = $("#natpch").val();
    var typepch = $("#typepch").val();
    var taux = $("#taux").val();
    var matricule = $("#matricule").val();
    var codcomp = $("#codcomp").val();
    var codpresta = $("#codpresta").val();

    //INITIALISATION DES AUTRES VARIABLES
    var montant_chambre = "";
    var montant_ami = "";
    var nombre_jour = "";
    var debut_sejour = "";
    var fin_sejour = "";
    var date_prolongation = "";
    var motif_hospitalisation = "";
    var observation = "";
    var montant_soin = "";
    var montant_rembourse = "";
    var ticket_moderateur = "";

    if ((codgaran == 'HOS') || (codgaran == 'MEO')) {
        var montant_chambre = $("#montant_chambre").val();
        var montant_ami = $("#montant_ami").val();
        var nombre_jour = $("#nombre_jour").val();
        var debut_sejour = $("#debut_sejour").val();
        var fin_sejour = $("#fin_sejour").val();
        var date_prolongation = $("#date_prolongation").val();
        var motif_hospitalisation = $("#motif_hospitalisation").val();
        var observation = $("#observation").val();

        if ((montant_chambre.replace(/\s+/g, '') == '') || (montant_chambre == '0') || (isNaN(montant_chambre))) {
            $('#montant_chambre').focus();
            $('html, body').animate({ scrollTop: $('#montant_chambre').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le montant de la chambre svp (Le montant doit être une valeur numérique et doit être différent de 0).</font>'
            })
            return
        }

        if ((montant_ami.replace(/\s+/g, '') == '') || (isNaN(montant_ami))) {
            $('#montant_ami').focus();
            $('html, body').animate({ scrollTop: $('#montant_ami').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le montant de l\'AMI svp (Le montant doit être une valeur numérique et doit être différent de 0).</font>'
            })
            return
        }

        if ((nombre_jour.replace(/\s+/g, '') == '') || (nombre_jour == '0') || (isNaN(nombre_jour))) {
            $('#nombre_jour').focus();
            $('html, body').animate({ scrollTop: $('#nombre_jour').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le nombre de jour svp.</font>'
            })
            return
        }

        if (debut_sejour == '') {
            $('#debut_sejour').focus();
            $('html, body').animate({ scrollTop: $('#debut_sejour').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de début de séjour.</font>'
            })
            return
        }

        if (fin_sejour == '') {
            $('#fin_sejour').focus();
            $('html, body').animate({ scrollTop: $('#fin_sejour').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de fin de séjour.</font>'
            })
            return
        }

        if (motif_hospitalisation.replace(/\s+/g, '') == '') {
            $('#motif_hospitalisation').focus();
            $('html, body').animate({ scrollTop: $('#motif_hospitalisation').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le motif de l\'hospitalisation.</font>'
            })
            return
        }

    }

    if (codgaran == 'REED') {
        var nombre_jour = $("#nombre_seance").val();
        var montant_chambre = $("#prix_seance").val();
        var montant_soin = $("#montant_soin").val();
        var montant_rembourse = $("#montant_rembourse").val();
        var ticket_moderateur = $("#ticket_moderateur").val();
        var motif_hospitalisation = $("#motif_hospitalisation").val();
        var observation = $("#observation").val();

        if ((nombre_jour.replace(/\s+/g, '') == '') || (nombre_jour == '0') || (isNaN(nombre_jour))) {
            $('#nombre_seance').focus();
            $('html, body').animate({ scrollTop: $('#nombre_seance').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le nombre de séances svp.</font>'
            })
            return
        }

        if ((montant_chambre.replace(/\s+/g, '') == '') || (montant_chambre == '0') || (isNaN(montant_chambre))) {
            $('#prix_seance').focus();
            $('html, body').animate({ scrollTop: $('#prix_seance').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le prix de séances svp.</font>'
            })
            return
        }

        if ((ticket_moderateur.replace(/\s+/g, '') == '') || (isNaN(ticket_moderateur))) {
            $('html, body').animate({ scrollTop: $('#ticket_moderateur').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez les montant svp.</font>'
            })
            return
        }

        if (motif_hospitalisation.replace(/\s+/g, '') == '') {
            $('#motif_hospitalisation').focus();
            $('html, body').animate({ scrollTop: $('#motif_hospitalisation').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le motif de la rééducation svp.</font>'
            })
            return
        }

    }

    if ((codgaran == 'DENT') || ((codgaran == 'CHIR')) || ((codgaran == 'MAT'))) {
        var montant_soin = $("#montant_soin").val();
        var montant_rembourse = $("#montant_rembourse").val();
        var ticket_moderateur = $("#ticket_moderateur").val();

        if ((ticket_moderateur.replace(/\s+/g, '') == '') || (isNaN(ticket_moderateur))) {
            $('html, body').animate({ scrollTop: $('#ticket_moderateur').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez les montant svp.</font>'
            })
            return
        }
    }

    if ((codgaran == 'MAT') || (codgaran == 'CHIR')) {
        var motif_hospitalisation = $("#motif_hospitalisation").val();
        var observation = $("#observation").val();
        var nombre_jour = $("#nombre_jour").val();
        var debut_sejour = $("#debut_sejour").val();
        var fin_sejour = $("#fin_sejour").val();

        if (motif_hospitalisation.replace(/\s+/g, '') == '') {
            $('#motif_hospitalisation').focus();
            $('html, body').animate({ scrollTop: $('#motif_hospitalisation').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le motif svp.</font>'
            })
            return
        }

    }

    if (codgaran == 'SOI') {
        var motif_hospitalisation = $("#motif_hospitalisation").val();
        var observation = $("#observation").val();

        if (motif_hospitalisation.replace(/\s+/g, '') == '') {
            $('#motif_hospitalisation').focus();
            $('html, body').animate({ scrollTop: $('#motif_hospitalisation').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le motif svp.</font>'
            })
            return
        }

    }

    if(motif_hospitalisation != 'undefined')
    {
        var motif_hospitalisation = $("#motif_hospitalisation").val();
    }

    if(observation != 'undefined')
    {
        var observation = $("#observation").val();
    }

    $("#div_envoi_sms_demande_traitee").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_valider_demande_hospit_maternite_soins_dentaires").val();

    Toast.fire({
        icon: 'info',
        title: '<font style="font-size: 10pt; color: #073460">Validation en cours. Veuillez patienter svp...</font>'
    })

    $.ajax({
        url: url,
        data: {
            'codgaran': codgaran,
            'type_prise_en_charge': type_prise_en_charge,
            'num_demande': num_demande,
            'contact_patient': contact_patient,
            'natpch': natpch,
            'typepch': typepch,
            'taux': taux,
            'matricule': matricule,
            'codcomp': codcomp,
            'codpresta': codpresta,
            'nombre_jour': nombre_jour,
            'montant_chambre': montant_chambre,
            'montant_ami': montant_ami,
            'debut_sejour': debut_sejour,
            'fin_sejour': fin_sejour,
            'date_prolongation': date_prolongation,
            'motif_hospitalisation': motif_hospitalisation,
            'observation': observation,
            'montant_soin': montant_soin,
            'montant_rembourse': montant_rembourse,
            'ticket_moderateur': ticket_moderateur
        },
        type: 'post',
        success: function(response) {
            $("#div_envoi_sms_demande_traitee").html(response);

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);

            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">La demande a été validée avec succès.</font>'
            })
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

function valider_demande_hospit_maternite_soins_dentaires_bureau_direct() {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    // VARIABLE PAR DEFAUT
    var contact_patient = $("#contact_patient").val();
    var taux = $("#taux").val();
    var matricule = $("#matricule").val();
    var codcomp = $("#codcomp").val();
    var codpresta = $("#codpresta").val();
    var sexe = $('#sexe').val();

    if ((contact_patient.replace(/\s+/g, '') == '') || (isNaN(contact_patient)) || (contact_patient.length != 10)) {
        $('#contact_patient').focus();
        $('html, body').animate({ scrollTop: $('#contact_patient').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le contact à 10 chiffres du patient svp.</font>'
        })
        return
    }

    if ((codpresta.replace(/\s+/g, '') == '') || (codpresta.replace(/\s+/g, '') == '0')) {
        $('#codpresta').focus();
        $('html, body').animate({ scrollTop: $('#codpresta').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le prestataire svp.</font>'
        })
        return
    }

    // NATURE DE LA PRISE EN CHARGE
    var nature_prise_en_charge = $('.nature_prise_en_charge');
    var nature_prise_en_charge_selectionnee = '';
    nature_prise_en_charge.each(function() {
        if ($(this).is(':checked')) {
            nature_prise_en_charge_selectionnee = $(this).val();
        }
    });

    if (nature_prise_en_charge_selectionnee.replace(/\s+/g, '') == '') {
        $('.nature_prise_en_charge').focus();
        $('html, body').animate({ scrollTop: $('.nature_prise_en_charge').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la nature de la prise en charge svp.</font>'
        })
        return;
    }

    //INITIALISATION DES AUTRES VARIABLES
    var montant_chambre = "";
    var montant_ami = "";
    var nombre_jour = "";
    var debut_sejour = "";
    var fin_sejour = "";
    var date_prolongation = "";
    var motif_hospitalisation = "";
    var observation = "";
    var montant_soin = "";
    var montant_rembourse = "";
    var ticket_moderateur = "";
    var type_prise_en_charge_selectionnee = '';
    var agence = "";

    if ((nature_prise_en_charge_selectionnee == 'hospitalisation|HO|1') || (nature_prise_en_charge_selectionnee == 'mise_en_observation|MO|5')) {
        var montant_chambre = $("#montant_chambre").val();
        var montant_ami = $("#montant_ami").val();
        var nombre_jour = $("#nombre_jour").val();
        var debut_sejour = $("#debut_sejour").val();
        var fin_sejour = $("#fin_sejour").val();
        var date_prolongation = $("#date_prolongation").val();
        var motif_hospitalisation = $("#motif_hospitalisation").val();
        var observation = $("#observation").val();

        // TYPE DE LA PRISE EN CHARGE
        var type_prise_en_charge = $('.type_prise_en_charge');
        var type_prise_en_charge_selectionnee = '';
        type_prise_en_charge.each(function() {
            if ($(this).is(':checked')) {
                type_prise_en_charge_selectionnee = $(this).val();
            }
        });

        if (type_prise_en_charge_selectionnee.replace(/\s+/g, '') == '') {
            $('.type_prise_en_charge').focus();
            $('html, body').animate({ scrollTop: $('.type_prise_en_charge').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le type de la prise en charge svp.</font>'
            })
            return;
        }

        if ((nombre_jour.replace(/\s+/g, '') == '') || (nombre_jour == '0') || (isNaN(nombre_jour))) {
            $('#nombre_jour').focus();
            $('html, body').animate({ scrollTop: $('#nombre_jour').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le nombre de jour svp.</font>'
            })
            return
        }

        if (debut_sejour == '') {
            $('#debut_sejour').focus();
            $('html, body').animate({ scrollTop: $('#debut_sejour').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de début de séjour.</font>'
            })
            return
        }

        if (fin_sejour == '') {
            $('#fin_sejour').focus();
            $('html, body').animate({ scrollTop: $('#fin_sejour').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de fin de séjour.</font>'
            })
            return
        }

        if (motif_hospitalisation.replace(/\s+/g, '') == '') {
            $('#motif_hospitalisation').focus();
            $('html, body').animate({ scrollTop: $('#motif_hospitalisation').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le motif de l\'hospitalisation.</font>'
            })
            return
        }

        if ((montant_chambre.replace(/\s+/g, '') == '') || (montant_chambre == '0') || (isNaN(montant_chambre))) {
            $('#montant_chambre').focus();
            $('html, body').animate({ scrollTop: $('#montant_chambre').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le montant de la chambre svp (Le montant doit être une valeur numérique et doit être différent de 0).</font>'
            })
            return
        }

        if ((montant_ami.replace(/\s+/g, '') == '') || (isNaN(montant_ami))) {
            $('#montant_ami').focus();
            $('html, body').animate({ scrollTop: $('#montant_ami').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le montant de l\'AMI svp (Le montant doit être une valeur numérique et doit être différent de 0).</font>'
            })
            return
        }
    }

    if (nature_prise_en_charge_selectionnee == 'reeducation|RE|7') {
        var nombre_jour = $("#nombre_seance").val();
        var montant_chambre = $("#prix_seance").val();
        var montant_soin = $("#montant_soin").val();
        var montant_rembourse = $("#montant_rembourse").val();
        var ticket_moderateur = $("#ticket_moderateur").val();
        var motif_hospitalisation = $("#motif_hospitalisation").val();
        var observation = $("#observation").val();

        if ((nombre_jour.replace(/\s+/g, '') == '') || (nombre_jour == '0') || (isNaN(nombre_jour))) {
            $('#nombre_seance').focus();
            $('html, body').animate({ scrollTop: $('#nombre_seance').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le nombre de séances svp.</font>'
            })
            return
        }

        if ((montant_chambre.replace(/\s+/g, '') == '') || (montant_chambre == '0') || (isNaN(montant_chambre))) {
            $('#prix_seance').focus();
            $('html, body').animate({ scrollTop: $('#prix_seance').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le prix de séances svp.</font>'
            })
            return
        }

        if ((ticket_moderateur.replace(/\s+/g, '') == '') || (isNaN(ticket_moderateur))) {
            $('html, body').animate({ scrollTop: $('#ticket_moderateur').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez les montant svp.</font>'
            })
            return
        }

        if (motif_hospitalisation.replace(/\s+/g, '') == '') {
            $('#motif_hospitalisation').focus();
            $('html, body').animate({ scrollTop: $('#motif_hospitalisation').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le motif de la rééducation svp.</font>'
            })
            return
        }
    }

    if ((nature_prise_en_charge_selectionnee == 'soins_dentaires|SD|8') || (nature_prise_en_charge_selectionnee == 'chirugie|CH|4') || (nature_prise_en_charge_selectionnee == 'maternite|MA|2') || (nature_prise_en_charge_selectionnee == 'optique|OP|3')) {
        var montant_soin = $("#montant_soin").val();
        var montant_rembourse = $("#montant_rembourse").val();
        var ticket_moderateur = $("#ticket_moderateur").val();

        if ((ticket_moderateur.replace(/\s+/g, '') == '') || (isNaN(ticket_moderateur))) {
            $('html, body').animate({ scrollTop: $('#ticket_moderateur').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez les montant svp.</font>'
            })
            return
        }
    }

    if ((nature_prise_en_charge_selectionnee == 'maternite|MA|2') || (nature_prise_en_charge_selectionnee == 'chirugie|CH|4')) {
        var motif_hospitalisation = $("#motif_hospitalisation").val();
        var observation = $("#observation").val();
        var nombre_jour = $("#nombre_jour").val();
        var debut_sejour = $("#debut_sejour").val();
        var fin_sejour = $("#fin_sejour").val();

        if (motif_hospitalisation.replace(/\s+/g, '') == '') {
            $('#motif_hospitalisation').focus();
            $('html, body').animate({ scrollTop: $('#motif_hospitalisation').position().top }, 250);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le motif svp.</font>'
            })
            return
        }
    }

    if (nature_prise_en_charge_selectionnee == 'optique|OP|3') {
        var agence = $("#agence").val();

        if (agence == '0') {
            $('#agence').focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez l\'agence svp.</font>'
            })
            return
        }
    }

    var motif_hospitalisation = $("#motif_hospitalisation").val();
    var observation = $("#observation").val();

    $("#div_retour_envoi").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_valider_demande_hospit_maternite_soins_dentaires_bureau_direct").val();

    Toast.fire({
        icon: 'info',
        title: '<font style="font-size: 10pt; color: #073460">Validation en cours. Veuillez patienter svp...</font>'
    })

    $.ajax({
        url: url,
        data: {
            'contact_patient': contact_patient,
            'nature_prise_en_charge_selectionnee': nature_prise_en_charge_selectionnee,
            'type_prise_en_charge_selectionnee': type_prise_en_charge_selectionnee,
            'taux': taux,
            'matricule': matricule,
            'codcomp': codcomp,
            'codpresta': codpresta,
            'nombre_jour': nombre_jour,
            'montant_chambre': montant_chambre,
            'montant_ami': montant_ami,
            'debut_sejour': debut_sejour,
            'fin_sejour': fin_sejour,
            'date_prolongation': date_prolongation,
            'motif_hospitalisation': motif_hospitalisation,
            'observation': observation,
            'montant_soin': montant_soin,
            'montant_rembourse': montant_rembourse,
            'ticket_moderateur': ticket_moderateur,
            'sexe': sexe,
            'agence': agence
        },
        type: 'post',
        success: function(response) {
            $("#div_retour_envoi").html(response);

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            $("#div_envoi_sms_demande_traitee").html(response);
            $('html, body').animate({ scrollTop: '0px' }, 250);

            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">La demande a été validée avec succès.</font>'
            })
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


function recherche_info_garantie(nature_prise_en_charge) {
    var codprod = $('#codprod').val();

    var url = $("#action_recherche_info_garantie").val();
    $.ajax({
        url: url,
        data: { 'codprod': codprod, 'nature_prise_en_charge': nature_prise_en_charge },
        type: 'post',
        success: function(response) {
            $("#div_retour_garantie").html(response);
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

function EditPermissions(id) {

    var editPermissionName = $("#editPermissionName" + id).val();
    var editPermissionLabel = $("#editPermissionLabel" + id).val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    $("#body_modal_marquage").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    var url = $("#action_edit_permissions").val();
    $.ajax({
        url: url,
        data: {
            'editPermissionName': editPermissionName,
            'editPermissionLabel': editPermissionLabel,
            'editPermissionId': id
        },
        type: 'post',
        success: function(response) {
            $("#btn_modal_permissions" + id).click();
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.</font>'
            })
            appelle_page('permissions');
            $('html, body').animate({ scrollTop: '0px' }, 250);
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

function SavePermissions() {

    var addPermissionName = $("#addPermissionName").val();
    var addPermissionLabel = $("#addPermissionLabel").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (addPermissionName === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le champs << Nom de la permission >> svp.</font>'
        })
        return;
    }

    if (addPermissionLabel === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le champs << Description de la permission >> svp.</font>'
        })
        return;
    }

    $("#body_modal_marquage").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    var url = $("#action_save_permissions").val();
    $.ajax({
        url: url,
        data: {
            'addPermissionName': addPermissionName,
            'addPermissionLabel': addPermissionLabel
        },
        type: 'post',
        success: function(response) {
            $("#btn_modal_add_permissions").click();
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.</font>'
            })
            appelle_page('permissions');
            $('html, body').animate({ scrollTop: '0px' }, 250);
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


function SelectPrestation() {

    var codeActe = $("#prestationSelect").val();
    var matricule = $("#matricule").val();

    $('#section_montants').hide('slow');
    $('#section_save').hide('slow');
    $('#section_print').hide('slow');
    $('#bloc').hide();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (codeActe === '' || codeActe ===null) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez selectionner la prestation svp.</font>'
        })
        return;
    }



    var url = $("#action_verification_prestation").val();
    if(codeActe !=null) {
        var $prestationSelect = $("#prestationSelect");
        var $prestationSelect2 = $prestationSelect.next('.select2-container');
        console.log(codeActe);

        $prestationSelect.addClass('is-loading').prop('disabled', true);
        $prestationSelect2.addClass('is-loading');
        $("#retour_verif").html('');
        $.ajax({
        url: url,
        data: {
            'matricule': matricule,
            'codeActe': codeActe
        },
        type: 'post',
        success: function(response) {
            $("#retour_verif").html(response);
            $("#retour_verif").hide();
            var $target = $('#tarif_applique_badge');
            if ($target.length) {
                $target.attr('tabindex', '-1');
                $target.focus();
            }
            if (!$target.length) { $target = $('#section_montants:visible'); }
            if (!$target.length) { $target = $('#section_save:visible'); }
            if (!$target.length) { $target = $('#section_print:visible'); }
            if (!$target.length) { $target = $('#section_prestations:visible'); }
            if ($target.length) {
                $('html, body').animate({ scrollTop: $target.offset().top - 20 }, 300);
            }

            if ($("#message").val() != '') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })

                if ($("#blocage").val() == 'non') {
                    $('#section_montants').show('slow');
                    $('#section_save').show('slow');
                    $('#section_print').hide('slow');

                    if($("#blocage_prescription").val() == 'non') {
                        $('#bloc').show();
                        $('#section_save').show('slow');
                    }
                } else {
                    $('#montant_prestation').val();
                    $('#part_sogemad').val();
                    $('#part_adher').val();
                    $('#section_montants').hide('slow');
                    $('#section_save').hide('slow');
                    $('#section_print').hide('slow');
                    return;
                }
            } else {
                $('#section_montants').show('slow');

                if ($('#new_gestion').val() == 1) {
                    $('#section_save').show(80);
                }

                $('#bloc').show();
                $('#section_print').hide('slow');
            }

            // LE TAUX DE LA POLICE DE L'ASSURE
            var tauxpolice = $('#taux').val();
            var radiocoche = $('input[type="radio"]:checked').attr('id');

            switch (radiocoche) {
                case 'jour':
                    $('#montant_prestation').val($("#montant_jour").val() * 1);
                    $('#montant_base_prestation').val($("#montant_base_jour").val() * 1);
                    break;
                case 'jnf':
                    $('#montant_prestation').val($("#montant_jnf").val() * 1);
                    $('#montant_base_prestation').val($("#montant_base_jnf").val() * 1);
                    break;
                case 'prof':
                    $('#montant_prestation').val($("#montant_prof").val() * 1);
                    $('#montant_base_prestation').val($("#montant_base_prof").val() * 1);
                    break;
                default:
                    $('#montant_prestation').val($("#montant_jour").val() * 1);
                    $('#montant_base_prestation').val($("#montant_base_jour").val() * 1);
                    break;
            }

            // CALCUL DES PARTS
            var forfait = $("#forfait").val();
            var codtypets = $("#codtypets").val();

            if (forfait == 0) {
                if (codeActe != 'SOI') {
                    var montant_base = $('#montant_base_prestation').val() * 1;
                    var montant_base_jour = $("#montant_base_jour").val() * 1;
                    if ((montant_base_jour != '') || (montant_base != '')) {
                        var montant_base = $('#montant_base_prestation').val() * 1;
                        var montant = $('#montant_prestation').val() * 1;
                        if (montant >= montant_base) {
                            var partsogem = montant_base * $('#taux').val() / 100;
                            $('#part_sogemad').val(partsogem * 1);
                            var partassure = montant - $('#part_sogemad').val() * 1;
                            $('#part_adher').val(partassure);
                        } else {
                            $('#montant_prestation').val(montant_base);
                            var partsogem = montant_base * $('#taux').val() * 1 / 100;
                            $('#part_sogemad').val(partsogem * 1);

                            var partassure = montant_base - $('#part_sogemad').val() * 1;
                            $('#part_adher').val(partassure);
                        }
                    } else {
                        $('#montant_prestation').val(montant_base);
                        var montant = $('#montant_prestation').val() * 1;
                        var partsogem = montant * $('#taux').val() / 100;
                        $('#part_sogemad').val(partsogem * 1);

                        var partassure = montant - $('#part_sogemad').val() * 1;
                        $('#part_adher').val(partassure * 1);
                    }
                } else if (codeActe == 'SOI') {
                    // var montantSoin = prompt("Saisir le montant total des soins", "0");

                    if (montantSoin != null) {
                        var montant = parseInt(montantSoin);
                        var partsogem = montant * tauxpolice / 100;
                        $('#part_sogemad').val(partsogem * 1);
                        var partassure = montant - $('#part_sogemad').val() * 1;
                        $('#part_adher').val(partassure * 1);
                        $('#montant_prestation').val(montant * 1);

                    }

                }
            // } else if (forfait == 1 && codtypets == 2) {
            //     var montantPrestation = parseInt($('#montant_prestation').val());
            //     if (montantPrestation < 5000) {
            //         // Ticket modérateur à 0 sans popup
            //         $('#part_adher').val(0);
            //         // La part Sogemad est égale au montant de la prestation
            //         $('#part_sogemad').val(montantPrestation);
            //         $('#section_save').show(80);
            //     } else {
            //         // Calcul détaillé pour montant >= 5000
            //         var montant_base = $('#montant_base_prestation').val() * 1;
            //         var montant_base_jour = $("#montant_base_jour").val() * 1;
            //         var montant = $('#montant_prestation').val() * 1;
            //         if ((montant_base_jour != '') || (montant_base != '')) {
            //             if (montant >= montant_base) {
            //                 var partsogem = montant_base * $('#taux').val() / 100;
            //                 $('#part_sogemad').val(partsogem * 1);
            //                 var partassure = montant - $('#part_sogemad').val() * 1;
            //                 $('#part_adher').val(partassure);
            //             } else {
            //                 $('#montant_prestation').val(montant_base);
            //                 var partsogem = montant_base * $('#taux').val() * 1 / 100;
            //                 $('#part_sogemad').val(partsogem * 1);
            //                 var partassure = montant_base - $('#part_sogemad').val() * 1;
            //                 $('#part_adher').val(partassure);
            //             }
            //         } else {
            //             $('#montant_prestation').val(montant_base);
            //             var montant2 = $('#montant_prestation').val() * 1;
            //             var partsogem = montant2 * $('#taux').val() / 100;
            //             $('#part_sogemad').val(partsogem * 1);
            //             var partassure = montant2 - $('#part_sogemad').val() * 1;
            //             $('#part_adher').val(partassure * 1);
            //         }
            //         $('#section_save').show(80);
            //     }

            // }

            } else if (forfait == 1) {
                var ticketModerateur = prompt("Saisir le ticket moderateur", "0");

                // var ticketModerateur =0;
                Swal.fire({
                title: 'Ticket modérateur ajouté avec succès',
                // input: 'number',
                // inputLabel: 'Montant total',
                // inputPlaceholder: '0',
                // showCancelButton: true,
                }).then((result) => {
                if (result.isConfirmed) {
                    var ticketModerateur = parseInt(result.value);
                    var montantTotal = montantPrestataire + ticketModerateur;
                        $('#montant_prestation').val(montantTotal);
                        $('#part_sogemad').val(montantPrestataire);
                        $('#part_adher').val(ticketModerateur);
                }
                });

                if (ticketModerateur != null) {
                    var montantSogemad = $('#montant_prestation').val() * 1;
                    $('#part_sogemad').val(montantSogemad);
                    $('#part_adher').val(ticketModerateur);
                    var montSog = parseInt(montantSogemad);
                    var ticketMod = parseInt($('#part_adher').val());
                    var MontantTotal = montSog + ticketMod;
                    $('#montant_prestation').val(MontantTotal);
                    $('#section_save').show(80);
                }else
                {
                    $('#section_save').hide(80);
                    return;
                }

            }
            $('#section_save').show(80);
            return;
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        },
        complete: function() {
            $prestationSelect.removeClass('is-loading').prop('disabled', false);
            $prestationSelect2.removeClass('is-loading');
        }
    });
    }

}

function verifierBon() {
    var tarifdouble = $("#tarifdouble").val();

    $('#section_type_consultation').hide('slow');

    $('#section_prestations').hide('slow');

    $('#section_montants').hide('slow');

    $('#infos_recu').hide('slow');
    $('#infos_complementarite').hide('slow');
    $('#prescription_medecin').hide('slow');
    $('#section_save').hide('slow');
    $('#section_print').hide('slow');
    $('#bloc').hide('slow');

    $('#avec_prescription').prop('checked', false);
    $('#sans_prescription').prop('checked', false);
    $('#complementaire').prop('checked', false);
    $('#noncomplementaire').prop('checked', false);

    $('#ticketmoderateur').val('');
    $('#numrecu').val('');
    $('#code_affection').val('');
    $('#medecin').val('');
    $('#prestationSelect').val('');

    var numeroBon = $("#numeroBon").val();
    var matricule = $("#matricule").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numeroBon === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de bon à vérifier.</font>'
        })
        return;
    }

    $("#retour_verif").show();
    $("#retour_verif").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    var url = $("#action_verification_bon").val();

    $.ajax({
        url: url,
        data: {
            'numeroBon': numeroBon,
            'matricule': matricule
        },
        type: 'post',
        success: function(response) {
            $("#retour_verif").html(response);
            $("#retour_verif").hide();
            var $target = $('#tarif_applique_badge');
            if ($target.length) {
                $target.attr('tabindex', '-1');
                $target.focus();
            }
            if (!$target.length) { $target = $('#section_type_consultation:visible'); }
            if (!$target.length) { $target = $('#section_prestations:visible'); }
            if (!$target.length) { $target = $('#section_montants:visible'); }
            if (!$target.length) { $target = $('#section_save:visible'); }
            if (!$target.length) { $target = $('#section_print:visible'); }
            if ($target.length) {
                $('html, body').animate({ scrollTop: $target.offset().top - 20 }, 300);
            }

            var status = $("#status").val();

            switch (status) {
                case 'success':

                    $("#numeroBon").val($("#numeroDeBon").val());

                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })

                    if (tarifdouble == 1) {
                        $('#section_type_consultation').show('slow');
                        $('#section_prestations').hide('slow');
                    } else {

                        $('#section_type_consultation').hide('slow');

                        $('#section_prestations').show('slow');
                    }

                    break;
                case 'error':
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })

                    break;

                default:
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Erreur de parametrage</font>'
                    })

                    break;
            }

            return;
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function saveBonDeConsultation()
{

    var bon_numerique = $('#bon_numerique').val();
    var matricule = $("#matricule").val();
    var codeActe = $("#prestationSelect").val();
    var taux = $("#taux").val() * 1;
    var categoriePresta = $("#categoriePresta").val();
    var montant_prestation = $("#montant_prestation").val() * 1;
    var part_sogemad = $("#part_sogemad").val() * 1;
    var compagnie = $("#compagnie").val() * 1;
    var new_gestion = $("#new_gestion").val() * 1;
    var prestataire = $("#prestataire").val();
    var numero_bon = $("#numeroBon").val();
    var code_affection = $("#code_affection_bm").val();
    var medecin = $("#medecin").val();
    var ticketmoderateur = $("#ticketmoderateur").val();
    var numrecu = $("#numrecu").val();
    var qte_1 = $("#qte_1").val();
    var qte_2 = $("#qte_2").val();
    var qte_3 = $("#qte_3").val();
    var pr_code_1 = $("#pr_code_1").val();
    var pr_code_2 = $("#pr_code_2").val();
    var pr_code_3 = $("#pr_code_3").val();
    var medicament_prescrit = $('#medicament_prescrit').val();

    if(bon_numerique == 1){
        var qte_4 = $("#qte_4").val();
        var qte_5 = $("#qte_5").val();
        var qte_6 = $("#qte_6").val();
        var pr_code_4 = $("#pr_code_4").val();
        var pr_code_5 = $("#pr_code_5").val();
        var pr_code_6 = $("#pr_code_6").val();
    }else{
        var qte_4 = '';
        var qte_5 = '';
        var qte_6 = '';
        var pr_code_4 = '';
        var pr_code_5 = '';
        var pr_code_6 = '';
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 300000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (new_gestion == 0) {

        if (medecin == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le nom du médecin signataire du bon.</font>'
            })
            return;
        }

        if (code_affection == '') {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le(s) code(s) d\'affection du bon.</font>'
            })
            return;
        }

        if (medicament_prescrit == 'oui') {

            if (pr_code_1 == '') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le(s) médicaments prescrits par le médecin.</font>'
                })
                return;
            }

            if (qte_1 == '') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le(s) quantités des médicaments prescrits par le médecin.</font>'
                })
                return;
            }
        }
    }

    var messageBonWindow = window.open('', '_blank');

    function afficherMessageBonDansNouvelOnglet(numeroBon) {
        if (!messageBonWindow || messageBonWindow.closed) {
            return false;
        }

        messageBonWindow.document.open();
        messageBonWindow.document.write(
            '<!doctype html><html lang="fr"><head><meta charset="utf-8">' +
            '<meta name="viewport" content="width=device-width, initial-scale=1">' +
            '<meta name="theme-color" content="#073460">' +
            '<title>Bon de consultation enregistré</title>' +
            '<style>' +
            '*{box-sizing:border-box}body{font-family:Arial,sans-serif;' +
            'background:linear-gradient(135deg,#eef4ff 0%,#f8fafc 55%,#e8f5f3 100%);' +
            'color:#17324d;display:flex;align-items:center;justify-content:center;' +
            'min-height:100vh;margin:0;padding:24px}.notice-card{width:100%;max-width:620px;' +
            'background:#fff;border:1px solid #e3eaf2;border-radius:20px;padding:clamp(28px,6vw,52px);' +
            'text-align:center;box-shadow:0 24px 70px rgba(7,52,96,.14);' +
            'animation:appear .35s ease-out}.status-icon{width:66px;height:66px;margin:0 auto 22px;' +
            'display:flex;align-items:center;justify-content:center;border-radius:50%;' +
            'background:#e8f7ef;color:#16834a;font-size:34px;font-weight:700}.eyebrow{' +
            'margin:0 0 10px;color:#16834a;font-size:.78rem;font-weight:700;letter-spacing:.12em;' +
            'text-transform:uppercase}h1{margin:0;color:#073460;font-size:clamp(1.5rem,4vw,2rem);' +
            'line-height:1.25}.message{margin:20px 0 0;color:#526579;font-size:1.1rem;line-height:1.7}' +
            '.bon-number{display:inline-block;margin:8px 4px;padding:3px 12px;border-radius:8px;' +
            'background:#fff1f1;color:#c62828;font-size:1.35em;font-weight:800;letter-spacing:.04em;' +
            'white-space:nowrap}.hint{margin:26px 0 0;padding-top:18px;border-top:1px solid #edf1f5;' +
            'color:#738397;font-size:.9rem;line-height:1.5}@keyframes appear{from{opacity:0;' +
            'transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}' +
            '@media(max-width:480px){body{padding:16px}.notice-card{border-radius:16px}}' +
            '</style></head><body><main class="notice-card">' +
            '<div class="status-icon" aria-hidden="true">&#10003;</div>' +
            '<p class="eyebrow">Enregistrement réussi</p>' +
            '<h1>Bon de consultation enregistré</h1>' +
            '<p class="message">Veuillez recopier le numéro du bon<br>' +
            '<strong class="bon-number" id="numero-bon"></strong><br>sur l’ordonnance.</p>' +
            '<p class="hint">Conservez ce numéro pour retrouver votre bon de consultation.</p>' +
            '</main></body></html>'
        );
        messageBonWindow.document.close();
        messageBonWindow.document.getElementById('numero-bon').textContent = numeroBon;
        return true;
    }

    $("#retour_verif").show();
    $("#section_save").hide(80);
    $("#retour_verif").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    //$("#btn_ferme_modal_marquage0").hide();
    var url = $("#action_save_consultation").val();
    $.ajax({
        url: url,
        data: {
            'matricule': matricule,
            'codeActe': codeActe,
            'taux': taux,
            'categoriePresta': categoriePresta,
            'montant_prestation': montant_prestation,
            'part_sogemad': part_sogemad,
            'compagnie': compagnie,
            'new_gestion': new_gestion,
            'prestataire': prestataire,
            'numero_bon': numero_bon,
            'code_affection': code_affection,
            'medecin': medecin,
            'ticketmoderateur': ticketmoderateur,
            'numrecu': numrecu,
            'qte_1': qte_1,
            'qte_2': qte_2,
            'qte_3': qte_3,
            'pr_code_1': pr_code_1,
            'pr_code_2': pr_code_2,
            'pr_code_3': pr_code_3,
            'qte_4': qte_4,
            'qte_5': qte_5,
            'qte_6': qte_6,
            'pr_code_4': pr_code_4,
            'pr_code_5': pr_code_5,
            'pr_code_6': pr_code_6,
            'medicament_prescrit': medicament_prescrit,
            'bon_numerique': bon_numerique
        },
        type: 'post',
        success: function(response) {

            $("#retour_verif").html(response);

            $("#retour_verif").hide();
            $("#section_save").show(80);

            if ($("#status").val() == 'erreur') {
                if (messageBonWindow && !messageBonWindow.closed) {
                    messageBonWindow.close();
                }
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);

            var numero_bon = $("#numbon").val() ;

            $('#section_save').hide('slow');
            $('#section_print').hide('slow');

            var message = 'Veuillez recopier le numéro du bon ' + numero_bon + ' sur l’ordonnance.';
            if (afficherMessageBonDansNouvelOnglet(numero_bon)) {
                if (bon_numerique == 1) {
                    appelle_page('consultation_clinique_numerique');
                } else {
                    appelle_page('consultation_clinique');
                }
            } else {
                Swal.fire({
                    icon: 'info',
                    title: 'Bon de consultation enregistré',
                    text: message,
                    confirmButtonText: 'Compris'
                }).then(function() {
                    if (bon_numerique == 1) {
                        appelle_page('consultation_clinique_numerique');
                    } else {
                        appelle_page('consultation_clinique');
                    }
                });
            }

            return;
        },
        statusCode: {
            404: function() {
                if (messageBonWindow && !messageBonWindow.closed) {
                    messageBonWindow.close();
                }
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            if (messageBonWindow && !messageBonWindow.closed) {
                messageBonWindow.close();
            }
            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function verificationMedicament(ligne) {
    console.log("=== FONCTION verificationMedicament APPELÉE ===", ligne);
    console.log("TEST TEST TEST TEST TEST 1111");
    var matricule = $("#matricule").val();
    var numero_bon = $("#numeroBon").val() * 1;
    var code_affection_bm = $("#code_affection_bm").val();
    var code_affection_bi = $("#code_affection_bi").val();
    var bon_complementaire = $("#bon_complementaire").val();
    var pr_code = $("#pr_code_" + ligne).val();
    var taux_couverture = $("#taux_couverture").val();
    var type_bon = $("#type_bon").val();

    // Vérifier si SweetAlert2 est disponible
    if (typeof Swal === 'undefined') {
        console.log("=== ERREUR: SWEETALERT2 NON DISPONIBLE DANS LA FONCTION ===");
        alert("Erreur: SweetAlert2 n'est pas chargé");
        return;
    }

    // Toast de confirmation de sélection
    if (pr_code && pr_code !== '') {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        Toast.fire({
            icon: 'success',
            title: '<font style="font-size: 10pt; color: #073460">Médicament sélectionné avec succès !</font>'
        });
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });
    $("#retour_verif_medicament").show();
    $("#id_btn_maj_code_affection").hide(80);
    $("#retour_verif_medicament").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_verification_medicament").val();
    console.log("URL de vérification médicament:", url);
    $.ajax({
        url: url,
        data: {
            'matricule': matricule,
            'bon_complementaire': bon_complementaire,
            'numero_bon': numero_bon,
            'code_affection_bm': code_affection_bm,
            'code_affection_bi': code_affection_bi,
            'pr_code': pr_code,
            'taux_couverture': taux_couverture,
            'type_bon': type_bon
        },
        type: 'post',
        success: function(response) {
            console.log("Réponse AJAX reçue:", response);

            $("#retour_verif_medicament").html(response);
            $("#retour_verif_medicament").hide();
            $("#id_btn_maj_code_affection").show(80);

            // Correction : gestion du cas d'erreur renvoyé par le backend
            var status = $("#status").val();
            var codaff = $("#code_aff").val();

            console.log("Status trouvé:", status);
            console.log("Code affection :", codaff);
            if (status === 'error') {
                var msg = $("#message_retourne").val() || "Erreur inconnue";
                console.log("Message d'erreur:", msg);
                console.log("SweetAlert2 disponible:", typeof Swal !== 'undefined');
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + msg + '</font>'
                });
                $("#qte_" + ligne).val(0);
                $("#pu_" + ligne).val(0);
                $("#pr_code_" + ligne).val('').trigger('change');
                $("#retour_verif_medicament").html('');
                return; // On arrête tout ici !
            }

            if ($("#medicament_pathologie").val() == 'oui') {

                var btn = $("#declenche_offcanvas_universel")[0];
                if (btn) btn.click();
                else console.log("Bouton #declenche_offcanvas_universel non trouvé");
                offcanvas_universel('renouvellement_medicament', matricule, pr_code, numero_bon, matricule,null ,$("#code_aff").val());
            }
            return;
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}


function verifie_droit_type_prise_en_charge(matricule, radical, type_pch) {

    var codpresta = $("#codpresta").val();
    var sexe = $("#sexe").val();
    var url = $("#action_verifie_droit_type_prise_en_charge").val();

    var nature_prise_en_charge = $('.nature_prise_en_charge');
    nature_prise_en_charge.each(function() {
        if ($(this).is(':checked')) {
            nature_prise_en_charge_selectionnee = $(this).val();
        }
    });

    if ((nature_prise_en_charge_selectionnee == 'maternite|MA|2') && ($('#sexe').val() == '1')) {
        const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: true,
            timer: 15000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La maternité n\'est réservée qu\'aux femmes.</font>'
        })
        return;
    }

    $.ajax({
        url: url,
        data: { 'matricule': matricule, 'radical': radical, 'codpresta': codpresta, 'type_pch': type_pch, 'sexe': sexe },
        type: 'post',
        success: function(response) {
            $("#div_retour_envoi").html(response);
            if ($("#status").val() == 'erreur') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'center-center',
                    showConfirmButton: true,
                    timer: 15000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                })
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            if (nature_prise_en_charge_selectionnee == 'hospitalisation|HO|1') {
                $(".class_slide_type").show(150);
                $("#div_type_pch").show(150);
                $('html, body').animate({ scrollTop: $('#div_type_pch').position().top }, 500);
            } else {
                $(".class_slide_type").hide(150);
                $("#div_type_pch").hide(150);
                $('html, body').animate({ scrollTop: $('#div_rensignement_clinique').position().top }, 500);
            }
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function envoyer_demande_hospit_maternite() {
    var contact_patient = $('#contact_patient').val();
    var service_accueil = $('#service_accueil').val();
    var renseignement_clinique = $('#renseignement_clinique').val();
    var duree = $('#duree').val();
    var medecin = $('#medecin').val();
    var specialite_medecin = $('#specialite_medecin').val();
    var matricule = $('#matricule').val();
    var sexe = $('#sexe').val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ((contact_patient.replace(/\s+/g, '') == '') || (isNaN(contact_patient)) || (contact_patient.length != 10)) {
        $('#contact_patient').focus();
        $('html, body').animate({ scrollTop: $('#contact_patient').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le contact à 10 chiffres de l\'assuré svp.</font>'
        })
        return;
    }

    // NATURE DE LA PRISE EN CHARGE
    var nature_prise_en_charge = $('.nature_prise_en_charge');
    var nature_prise_en_charge_selectionnee = '';
    nature_prise_en_charge.each(function() {
        if ($(this).is(':checked')) {
            nature_prise_en_charge_selectionnee = $(this).val();
        }
    });

    if (nature_prise_en_charge_selectionnee.replace(/\s+/g, '') == '') {
        $('.nature_prise_en_charge').focus();
        $('html, body').animate({ scrollTop: $('.nature_prise_en_charge').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la nature de la prise en charge svp.</font>'
        })
        return;
    }

    var type_prise_en_charge_selectionnee = '0';
    if (nature_prise_en_charge_selectionnee == 'hospitalisation|HO|1') {
        // TYPE DE LA PRISE EN CHARGE
        var type_prise_en_charge = $('.type_prise_en_charge');
        type_prise_en_charge.each(function() {
            if ($(this).is(':checked')) {
                type_prise_en_charge_selectionnee = $(this).val();
            }
        });

        if (type_prise_en_charge_selectionnee.replace(/\s+/g, '') == '0') {
            // $('.type_prise_en_charge').focus();
            // $('html, body').animate({ scrollTop: $('.type_prise_en_charge').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le type de la prise en charge svp.</font>'
            })
            return;
        }
    }

    if (service_accueil.replace(/\s+/g, '') == '') {
        $('#service_accueil').focus();
        $('html, body').animate({ scrollTop: $('#service_accueil').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le service d\'accueil svp.</font>'
        })
        return;
    }

    if (renseignement_clinique.replace(/\s+/g, '') == '') {
        $('#renseignement_clinique').focus();
        $('html, body').animate({ scrollTop: $('#renseignement_clinique').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le renseignement clinique svp.</font>'
        })
        return;
    }

    if (duree.replace(/\s+/g, '') == '') {
        $('#duree').focus();
        $('html, body').animate({ scrollTop: $('#duree').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le nombre de jours svp.</font>'
        })
        return;
    }

    if (medecin.replace(/\s+/g, '') == '') {
        $('#medecin').focus();
        $('html, body').animate({ scrollTop: $('#medecin').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom & prénoms du médecin svp.</font>'
        })
        return;
    }

    if (specialite_medecin.replace(/\s+/g, '') == '') {
        $('#specialite_medecin').focus();
        $('html, body').animate({ scrollTop: $('#specialite_medecin').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la spécialité du médecin svp.</font>'
        })
        return;
    }

    var url = $("#action_envoyer_demande_hospit_maternite").val();
    $('#div_btn_recherche').hide(150);

    Toast.fire({
        icon: 'info',
        title: '<font style="font-size: 10pt; color: #073460">Envoi en cours...</font>'
    })

    $.ajax({
        url: url,
        data: {
            'contact_patient': contact_patient,
            'service_accueil': service_accueil,
            'renseignement_clinique': renseignement_clinique,
            'duree': duree,
            'medecin': medecin,
            'specialite_medecin': specialite_medecin,
            'nature_prise_en_charge_selectionnee': nature_prise_en_charge_selectionnee,
            'type_prise_en_charge_selectionnee': type_prise_en_charge_selectionnee,
            'matricule': matricule,
            'sexe': sexe
        },
        type: 'post',
        success: function(response) {
            $("#div_retour_envoi").html(response);
            $('#div_btn_recherche').show(150);

            if ($("#status").val() == 'erreur') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'center-center',
                    showConfirmButton: true,
                    timer: 15000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                })
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            $('#matricule').val('');

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">La demande a été envoyée à PRINC\'EVAN. Elle sera bientôt traitée.</font>'
            })
            $("#div_retour_demande_envoyee").html('<div class="alert alert-success d-flex align-items-center" role="alert"><span class="alert-icon text-success me-2"><i class="ti ti-check ti-xs"></i></span>' + response + '</div>');
            $('html, body').animate({ scrollTop: '0px' }, 250);
            return;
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

function verification_droit_hospitalisation() {
    var matricule = $('#matricule').val();

    // TYPE DE LA PRISE EN CHARGE
    var type_prise_en_charge = $('.type_prise_en_charge');
    var type_prise_en_charge_selectionnee = '';
    type_prise_en_charge.each(function() {
        if ($(this).is(':checked')) {
            type_prise_en_charge_selectionnee = $(this).val();
        }
    });

    var url = $("#action_verification_droit_hospitalisation").val();
    $.ajax({
        url: url,
        data: { 'matricule': matricule, 'type_prise_en_charge_selectionnee': type_prise_en_charge_selectionnee },
        type: 'post',
        success: function(response) {
            $("#div_retour_envoi").html(response);
            if ($("#status").val() == 'erreur') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'center-center',
                    showConfirmButton: true,
                    timer: 15000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                })

                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);

            return;
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });

}

function annulation_bon() {
    var numbon = $('#numbon').val();
    var motif_annulation = $('#motif_annulation').val();
    var type_bon = $('#type_bon').val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    if (type_bon == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez choisir le type de bon à annuler.</font>'
        })
        return;
    }

    if (numbon == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro du bon.</font>'
        })
        return;
    }

    if (motif_annulation == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le motif du bon à annuler.</font>'
        })
        return;
    }

    $(".buton_annule").hide(80);
    var url = $("#action_annulation_bon").val();
    $.ajax({
        url: url,
        data: { 'numbon': numbon, 'motif_annulation': motif_annulation, 'type_bon': type_bon },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $(".buton_annule").show(80);
            if ($("#status").val() == 'erreur') {

                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            if ($("#status").val() == 'success') {

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })

                appelle_page('annuler_bon');

                return;
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);

            return;
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });

}

//Fonction pour rendre un champs de saisie obligatoirement numerique
function activate_number(e) {
    let key = e.which || e.keyCode;
    let char = String.fromCharCode(key).toUpperCase();

    // Autoriser :
    // - chiffres (0–9) : 48–57
    // - lettres A–Z : 65–90
    // - backspace : 8
    // - tab/esc etc. (0)
    if ((key >= 48 && key <= 57) || (key >= 65 && key <= 90) || key === 8 || key === 0) {
        return true;
    } else {
        e.preventDefault();
        return false;
    }
}

function verificationBonPrescription() {
    var numeroBon = $("#numeroBon").val();
    var $btnVerifier = $("#btn_verifier_prescription");
    var $spinner = $btnVerifier.find('.btn-spinner');

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numeroBon == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro du bon svp.</font>'
        })
        $("#numeroBon").focus();
        return;
    }

    var url = $("#action_verification_bon_prescription").val();
    $("#boutons").hide();
    $("#div_btn_recherche").hide(80);
    $("#div_retour").html(
        '<div role="status" aria-live="polite" style="position:fixed;inset:0;z-index:2000;display:flex;align-items:center;justify-content:center;background:rgba(15,23,42,0.28);">' +
            '<div class="modern-card" style="display:flex;align-items:center;gap:1rem;padding:1.5rem 2rem;max-width:90%;box-shadow:0 12px 40px rgba(15,23,42,0.2);">' +
                '<span class="spinner-border text-primary" aria-hidden="true"></span>' +
                '<span style="font-weight:600;color:#334155;">Chargement du bon et de son formulaire de prescription…</span>' +
            '</div>' +
        '</div>'
    );
    // $btnVerifier.addClass('is-loading').prop('disabled', true);
    $spinner.show();
        $btnVerifier.addClass('is-loading').prop('disabled', true);


    return $.ajax({
        url: url,
        data: {
            'numeroBon': numeroBon
        },
        type: 'post',
        success: function(response) {
            $("#boutons").show();
            $("#div_retour").html(response);
            $("#div_btn_recherche").show(80);
            $btnVerifier.removeClass('is-loading').prop('disabled', false);
            $spinner.hide();

            if ($("#status").val() == 'erreur') {
                afficherVuePrescription(window.modeRecherchePrescription || 'automatique');
                $("#div_retour").empty();
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
            } else {
                afficherVuePrescription('formulaire');
            }
            setTimeout(function() {
                var $target = $('#section_medecin_affection');
                if ($target.length) {
                    $('html, body').animate({ scrollTop: $target.offset().top - 20 }, 300);
                }
            }, 100);
        },
        statusCode: {
            404: function() {
                $btnVerifier.removeClass('is-loading').prop('disabled', false);
                $spinner.hide();
                $("#div_retour").empty();
                afficherVuePrescription(window.modeRecherchePrescription || 'automatique');
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            $btnVerifier.removeClass('is-loading').prop('disabled', false);
            $spinner.hide();
            $("#div_retour").empty();
            afficherVuePrescription(window.modeRecherchePrescription || 'automatique');
            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function saveCodeAffection() {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 60000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    var matricule = $("#matricule").val();
    var codgaran = $("#codgaran").val();
    var numero_bon = $("#numeroBon").val();
    var code_affection = $("#code_affection_bm").val();
    var medecin = $("#medecin").val();
    var ticketmoderateur = $("#ticketmoderateur").val();
    var numrecu = $("#numrecu").val();
    var medicament_prescrit = $('#medicament_prescrit').val();
    var choix = $('#choix').val();

    // Créez un objet pour stocker les valeurs du tableau (Numeros de bon, code produit, prix unitaire et quantité des produits sélectionnés)
    var infosDuTableau = {};
    var medicamentsSelectionnes = [];
    var nombreMedicaments = 0;

    // Récuperer le nombre de ligne que comporte le tableau
    var tableProduitsLength = $("#produits_info_table tbody tr").length;
    // Faire une boucle pour récupérer les informations de chaque ligne du tableau

    for (var x = 0; x < tableProduitsLength; x++) {
        var tr = $("#produits_info_table tbody tr")[x];
        var idAttr = $(tr).attr('id');
        if (!idAttr || idAttr.indexOf('row_') !== 0) continue;
        var count = idAttr.substring(4);

        if ((typeof count !== 'undefined') && $("#pr_code_" + count).val() != '') {
            if ($("#qte_" + count).val() > 0) {
                var $medicament = $("#pr_code_" + count);
                var quantite = $("#qte_" + count).val();
                infosDuTableau[x] = numero_bon + '|' + $medicament.val() + '|' + quantite;
                medicamentsSelectionnes.push({
                    nom: $.trim($medicament.find('option:selected').text()),
                    quantite: quantite
                });
                nombreMedicaments++;
            } else {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la quantité du produit de la ligne ' + count + ' avant de poursuivre.</font>'
                })
                return;
            }
        }
    }

    if (medecin == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le nom du médecin signataire du bon.</font>'
        })
        return;
    }

    if (code_affection == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le(s) code(s) d\'affection du bon.</font>'
        })
        return;
    }

    if (medicament_prescrit == 'oui' && medicamentsSelectionnes.length === 0) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner au moins un médicament prescrit par le médecin.</font>'
        })
        return;
    }

    // Vérification et avertissement si découpage automatique nécessaire
    if (nombreMedicaments > 3 && medicament_prescrit == 'oui') {
        var nombreBons = Math.ceil(nombreMedicaments / 3);
        Swal.fire({
            title: 'Découpage automatique',
            html: '<div style="text-align: left;"><p style="font-size: 11pt; color: #334155; margin-bottom: 1rem;">Vous avez prescrit <strong>' + nombreMedicaments + ' médicaments</strong>.</p>' +
                  '<p style="font-size: 11pt; color: #334155; margin-bottom: 1rem;">Le système va générer automatiquement <strong style="color: #667eea;">' + nombreBons + ' bons liés</strong> :</p>' +
                  '<ul style="font-size: 10pt; color: #64748b; padding-left: 1.5rem;">' +
                  '<li>Bon principal : <strong>1 bon avec les informations complètes</strong></li>' +
                  '<li>Bons complémentaires : <strong>' + (nombreBons - 1) + ' bon(s) en contrôle (CONT)</strong> avec montants à 0</li>' +
                  '</ul>' +
                  '<p style="font-size: 10pt; color: #10b981; margin-top: 1rem;"><i class="ti ti-check-circle"></i> Tous les bons seront liés à la même prescription</p></div>',
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: '<i class="ti ti-check me-1"></i>Continuer',
            cancelButtonText: '<i class="ti ti-x me-1"></i>Annuler',
            confirmButtonColor: '#667eea',
            cancelButtonColor: '#94a3b8',
            customClass: {
                popup: 'swal-wide',
                confirmButton: 'btn btn-primary',
                cancelButton: 'btn btn-secondary'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // L'utilisateur confirme, on continue l'enregistrement
                procederEnregistrement(matricule, codgaran, numero_bon, code_affection, medecin, ticketmoderateur, numrecu, infosDuTableau, medicament_prescrit, choix, nombreMedicaments, medicamentsSelectionnes);
            }
        });
        return; // On arrête ici, la confirmation relancera l'enregistrement
    }

    // Si pas de découpage nécessaire, on procède directement
    procederEnregistrement(matricule, codgaran, numero_bon, code_affection, medecin, ticketmoderateur, numrecu, infosDuTableau, medicament_prescrit, choix, nombreMedicaments, medicamentsSelectionnes);
}

// Fonction séparée pour procéder à l'enregistrement
function procederEnregistrement(matricule, codgaran, numero_bon, code_affection, medecin, ticketmoderateur, numrecu, infosDuTableau, medicament_prescrit, choix, nombreMedicaments, medicamentsSelectionnes) {
    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 60000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    $("#id_btn_maj_code_affection").hide(80);
    $("#retour_verif").show();
    $("#retour_verif").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    var url = $("#action_save_code_affection").val();
    $.ajax({
        url: url,
        data: {
            'matricule': matricule,
            'codgaran': codgaran,
            'numero_bon': numero_bon,
            'code_affection': code_affection,
            'medecin': medecin,
            'ticketmoderateur': ticketmoderateur,
            'numrecu': numrecu,
            'infosDuTableau': infosDuTableau,
            'medicament_prescrit': medicament_prescrit,
            'choix': choix,
            'nombreMedicaments': nombreMedicaments
        },
        type: 'post',
        success: function(response) {

            $("#retour_verif").html(response);

            $("#retour_verif").hide();

            $("#id_btn_maj_code_affection").show(80);

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);

            function echapperHtml(valeur) {
                return String(valeur).replace(/[&<>"']/g, function(caractere) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;'
                    }[caractere];
                });
            }

            var listeMedicaments = medicamentsSelectionnes.length
                ? '<ul style="list-style:none;padding:0;margin:12px 0 0;display:grid;gap:8px;">' +
                    medicamentsSelectionnes.map(function(medicament) {
                        return '<li style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;' +
                            'padding:12px 14px;border:1px solid #e6edf4;border-radius:10px;background:#f8fafc;text-align:left;">' +
                            '<span style="color:#273f56;font-weight:600;line-height:1.45;">' +
                            echapperHtml(medicament.nom) + '</span>' +
                            '<span style="flex:none;padding:4px 9px;border-radius:20px;background:#edf4ff;' +
                            'color:#285d9b;font-size:12px;font-weight:700;">Qté : ' +
                            echapperHtml(medicament.quantite) + '</span></li>';
                    }).join('') +
                    '</ul>'
                : '<p style="margin:12px 0 0;padding:14px;border:1px dashed #d7e0e9;border-radius:10px;' +
                    'color:#738397;">Aucun médicament prescrit.</p>';

            Swal.fire({
                icon: 'success',
                title: 'Prescription enregistrée',
                html: '<div style="text-align:left;">' +
                    '<p style="margin:0 0 6px;color:#64748b;font-size:14px;text-align:center;">' +
                    'Numéro du bon à conserver</p>' +
                    '<p style="margin:0 auto 22px;padding:11px 16px;width:max-content;max-width:100%;' +
                    'border-radius:10px;background:#fff1f1;color:#c62828;font-size:20px;font-weight:800;' +
                    'letter-spacing:.04em;text-align:center;overflow-wrap:anywhere;">' +
                    echapperHtml(numero_bon || 'Non disponible') + '</p>' +
                    '<p style="margin:0;color:#073460;font-size:15px;font-weight:700;">' +
                    'Médicaments enregistrés <span style="color:#738397;font-weight:500;">(' +
                    medicamentsSelectionnes.length + ')</span></p>' +
                    listeMedicaments + '</div>',
                width: '560px',
                confirmButtonText: 'Compris',
                confirmButtonColor: '#635bdb',
                didOpen: function() {
                    window.DashboardApp.prescriptionPrintGuardActive = true;
                },
                willClose: function() {
                    window.DashboardApp.prescriptionPrintGuardActive = false;
                    document.body.classList.remove('prescription-print-refused');
                }
            });

            Object.keys(window.pageCache).forEach(function(cacheKey) {
                if (cacheKey.indexOf('code_affection_') === 0) {
                    delete window.pageCache[cacheKey];
                }
            });
            appelle_page('code_affection')

            return;
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function saveDemandeBiologieImagerie() {
    var contact_patient = $('#contact_patient').val();
    var renseignement_clinique = $('#renseignement_clinique').val();
    var medecin = $('#medecin').val();
    var specialite_medecin = $('#specialite_medecin').val();
    var matricule = $('#matricule').val();
    var choix = $('#choix').val();
    var montant_total = $('#montant_total').val();
    var part_assurance = $('#part_assurance').val();
    var ticket_moderateur = $('#ticket_moderateur').val();
    var montant_prelevement = $('#montant_prelevement').val();
    var valeur_b = $('#valeur_b').val();
    var valeur_z = $('#valeur_z').val();
    var valeur_psang = $('#valeur_psang').val();
    var codePresta = $('#codePresta').val();
    var typeExamen = $('#typeExamen').val();
    var montantPsangApplique = $('#valeur_psang').val();
    var difference_montant_psang = $('#difference_montant_psang').val();

    if ((choix.replace(/\s+/g, '') == 'save_imagerie')) {
        montantPsangApplique = 0;
        difference_montant_psang = 0;
    }

    var montantPsangSouscrit = Number(montantPsangApplique) - Number(difference_montant_psang);


    // Créez un objet pour stocker les valeurs du tableau (Numeros des examens sélectionnés ainsi que les montants)
    var examensEtMontants = {};

    // Récuperer le nombre de ligne que comporte le tableau
    var tableBiologieLength = $("#biologie_info_table tbody tr").length;
    // Faire une boucle pour récupérer l'examen, son montant et la différence de montant de chaque ligne du tableau
    for (x = 0; x < tableBiologieLength; x++) {
        var tr = $("#biologie_info_table tbody tr")[x];
        var count = $(tr).attr('id');
        count = count.substring(4);
        var familleExamen = $('#familleExamen_' + count).val();
        switch (familleExamen) {
            case 'B':
                var montantApplique = valeur_b;
                break;
            case 'Z':
                var montantApplique = $('#valeur_z').val();
                break;
            case 'Y':
                var montantApplique = Number($("#amount_" + count).val());
                break;

            default:
                break;
        }


      var montantSouscrit = montantApplique - Number($("#difference_montant_" + count).val());
      examensEtMontants[x] = $("#biologie_" + count).val() + '|' + montantApplique + '|' + montantSouscrit

    }


    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    var matriculeAffiche = String($('#matricule_info_display').data('matricule') || '').replace(/\s+/g, '').toUpperCase();
    var matriculeDemande = String(matricule || '').replace(/\s+/g, '').toUpperCase();

    if ((matriculeAffiche != '') && (matriculeDemande != matriculeAffiche)) {
        $('html, body').animate({ scrollTop: $('#matricule_info_display').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Le matricule de la demande ne correspond pas au matricule affiché. Veuillez relancer la recherche avant d\'envoyer.</font>'
        })
        return;
    }


    if ((contact_patient.replace(/\s+/g, '') == '') || (isNaN(contact_patient)) || (contact_patient.length != 10)) {
        $('#contact_patient').focus();
        $('html, body').animate({ scrollTop: $('#contact_patient').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le contact à 10 chiffres de l\'assuré svp.</font>'
        })
        return;
    }


    if (renseignement_clinique.replace(/\s+/g, '') == '') {
        $('#renseignement_clinique').focus();
        $('html, body').animate({ scrollTop: $('#renseignement_clinique').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le renseignement clinique svp.</font>'
        })
        return;
    }

    if (medecin.replace(/\s+/g, '') == '') {
        $('#medecin').focus();
        $('html, body').animate({ scrollTop: $('#medecin').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom & prénoms du médecin svp.</font>'
        })
        return;
    }

    if (specialite_medecin.replace(/\s+/g, '') == '') {
        $('#specialite_medecin').focus();
        $('html, body').animate({ scrollTop: $('#specialite_medecin').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la spécialité du médecin svp.</font>'
        })
        return;
    }

    var url = $("#action_save_demande_biologie_imagerie").val();
    $('#zone_save').hide();

    Toast.fire({
        icon: 'info',
        title: '<font style="font-size: 10pt; color: #073460">Envoi en cours...</font>'
    })


    $.ajax({
        url: url,
        data: {
            'contact_patient': contact_patient,
            'renseignement_clinique': renseignement_clinique,
            'medecin': medecin,
            'specialite_medecin': specialite_medecin,
            'matricule': matricule,
            'choix': choix,
            'montant_total': montant_total,
            'part_assurance': part_assurance,
            'ticket_moderateur': ticket_moderateur,
            'montant_prelevement': montant_prelevement,
            'valeur_b': valeur_b,
            'valeur_z': valeur_z,
            'valeur_psang': valeur_psang,
            'codePresta': codePresta,
            'typeExamen': typeExamen,
            'numExamen': examensEtMontants,
            'montantPsangApplique': montantPsangApplique,
            'montantPsangSouscrit': montantPsangSouscrit
        },
        type: 'post',
        success: function(response) {
            $("#div_retour_envoi").html(response);
            $('#boutons').show();

            if ($("#status").val() == 'erreur') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'center-center',
                    showConfirmButton: true,
                    timer: 15000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                })

                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            } else {

                $('html, body').animate({ scrollTop: '0px' }, 250);

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });

                $('#section_save').hide('slow');

                appelle_page('analyse_radio');

                $('#matricule').val('');

                return;

            }


        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}
function updateVentePharmacie() {
    // Récupérer les valeurs des champs du formulaire
    var formData = {
        numeroBon: $('#numeroBon').val(),
        matricule: $('#matricule').val(),
        codeCompagine: $('#codeCompagine').val(),
        taux_couverture: $('#taux_couverture').val(),
        choix: 'update_vente', // C'est ce qui déclenche la logique de modification côté backend
        part_assure: $('#part_assure').val(),
        montant_total: $('#montant_total').val(),
        part_sogemad: $('#part_sogemad').val(),
        part_confort: $('#part_confort').val(),
        type_bon: $('#type_bon').val(),
        codePresta: $('#codePresta').val(),
        infosDuTableau: getInfosDuTableau(), // À adapter selon votre logique de collecte des lignes du tableau
        numeroDeFamille: $('#numfamille').val(),
        code_affection_bm: $('#code_affection_bm').val(),
        code_affection_bi: $('#code_affection_bi').val(),
        numbon_confort: $('#numbon_confort').val(),
        carte_confort: $('#carte_confort').val(),
        bonManuel: $('#bonManuel').val(),
        sans_affection: $('#sans_affection').val(),
        taux_confort: $('#taux_confort').val(),
        codeTypeBon: $('#codeTypeBon').val(),
        // Ajoutez d'autres champs si besoin
    };

    $.ajax({
        url: 'save_vente_pharmacie',
        type: 'POST',
        data: formData,
        success: function(response) {
            // Traitez la réponse (affichage d'un toast, redirection, etc.)
            Swal.fire('Succès', 'Le bon a bien été modifié.', 'success');
            // Redirection ou autre action
        },
        error: function(xhr) {
            Swal.fire('Erreur', 'Une erreur est survenue lors de la modification.', 'error');
        }
    });
}

// Exemple de fonction pour collecter les lignes du tableau des produits
function getInfosDuTableau() {
    var infos = [];
    $('#produits_info_table tbody tr').each(function() {
        var row = $(this);
        var pr_code = row.find('select[id^="pr_code_"]').val();
        var pu = row.find('input[id^="pu_"]').val();
        var qte = row.find('select[id^="qte_"]').val();
        var taux = row.find('select[id^="taux_"]').val();
        // Format attendu par le backend (à adapter si besoin)
        infos.push([row.attr('id'), pr_code, pu, qte, taux].join('|'));
    });
    return infos;
}
function saveVentePharmacie() {
    $('#numeroBon').val($('#numbon').val());
    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 300000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    var numeroBon = $('#numeroBon').val();
    var matricule = $('#matricule').val();
    var codeCompagine = $('#codeCompagine').val();
    var taux_couverture = $('#taux_couverture').val();
    var choix = $('#choix').val();
    var montant_total = $('#montant_total').val();
    var part_assure = $('#part_assure').val();
    var part_sogemad = $('#part_sogemad').val();
    var part_confort = $('#part_confort').val();
    var type_bon = $('#type_bon').val() * 1;
    var codePresta = $('#codePresta').val();
    var numfamille = $('#numfamille').val();
    var code_affection_bm = $('#code_affection_bm').val();
    var code_affection_bi = $('#code_affection_bi').val();
    var numbon_confort = $('#numbon_confort').val();
    var carte_confort = $('#carte_confort').val();
    var bonManuel = $('#bonManuel').val();
    var sans_affection = $('#sans_affection').val();
    var taux_confort = $('#taux_confort').val();
    var codeTypeBon = $('#codeTypeBon').val() * 1;
    var rattrapageDeBon = $("#rattrapageDeBon").val();
    var type_de_complementarite = $('#type_de_complementarite').val();
    var bon_complementaire = $('#bon_complementaire').val();

    if ($.trim(rattrapageDeBon) == 'oui') {

        var date_caisse = $("#date_caisse").val();

        if ($.trim(date_caisse) == '') {

            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date du ticket de caisse (date à laquelle vous avez servir les produits du bon) svp.</font>'
            })
            $("#date_caisse").focus();
            return;
        }
    } else {
        var date_caisse = '';
    }

    // Créez un objet pour stocker les valeurs du tableau (Numeros de bon, code produit, prix unitaire et quantité des produits sélectionnés)
    var infosDuTableau = {};

    // Récuperer le nombre de ligne que comporte le tableau
    var tableProduitsLength = $("#produits_info_table tbody tr").length;
    // Faire une boucle pour récupérer les informations de chaque ligne du tableau

    for (x = 0; x < tableProduitsLength; x++) {
        var tr = $("#produits_info_table tbody tr")[x];
        var count = $(tr).attr('id');
        count = count.substring(4);



        if(type_de_complementarite == 'MUGEFCI')
        {
            if (($("#pr_code_" + count).val() != ''))
            {
                infosDuTableau[x] = numeroBon + '|' + $("#pr_code_" + count).val() + '|' + $("#pu_" + count).val() + '|' + $("#qte_" + count).val() + '|' +$("#taux_" + count).val();
            }
        }else
        {
            if (($("#pr_code_" + count).val() != ''))
            {
                infosDuTableau[x] = numeroBon + '|' + $("#pr_code_" + count).val() + '|' + $("#pu_" + count).val() + '|' + $("#qte_" + count).val() + '|' + taux_couverture;
            }
        }
    }

    // Validation des données envoyées

    if ((numeroBon.replace(/\s+/g, '') == '')) {
        $('#numbon').focus();
        $('html, body').animate({ scrollTop: $('#numbon').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numero du bon svp.</font>'
        })
        return;
    }


    if (matricule.replace(/\s+/g, '') == '') {
        $('#matricule').focus();
        $('html, body').animate({ scrollTop: $('#matricule').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule du patient svp.</font>'
        })
        return;
    }

    // Validation spécifique pour l'onglet SOGEAMD CONFORT
    if (type_de_complementarite === 'CONFORT') {
        // Vérifier que le numbon_confort est renseigné
        if (numbon_confort.replace(/\s+/g, '') == '') {
            $('#numbon_confort').focus();
            $('html, body').animate({ scrollTop: $('#numbon_confort').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Le numéro de bon confort pour l\'assuré ne s\'est pas enregistré. Sûrement l\'assuré n\'est pas lié au confort. Veuillez contacter SOGEMAD.</font>'
            });
            return;
        }

        // Vérifier que la carte confort est renseignée
        if (carte_confort.replace(/\s+/g, '') == '') {
            $('#carte_confort').focus();
            $('html, body').animate({ scrollTop: $('#carte_confort').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de la carte confort svp.</font>'
            });
            return;
        }
    }

    // Vérification du seuil pharmacie
    if (matricule.replace(/\s+/g, '') != '') {
        var seuilCheck = false;
        $.ajax({
            url: 'verifier_seuil_pharmacie',
            type: 'POST',
            data: {
                matricule: matricule,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            async: false, // Synchronous pour bloquer l'exécution
            success: function(response) {
                if (response.status === 'error') {
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + response.message + '</font>',
                        showConfirmButton: true,
                        timer: 0
                    });
                    seuilCheck = true; // Marquer qu'il y a une erreur
                }
            },
            error: function() {
                // En cas d'erreur, on continue quand même
                console.log('Erreur lors de la vérification du seuil pharmacie');
            }
        });

        // Si il y a une erreur de seuil, arrêter l'exécution
        if (seuilCheck) {
            return false;
        }
    }

    if (montant_total.replace(/\s+/g, '') == '') {
        $('#montant_total').focus();
        $('html, body').animate({ scrollTop: $('#montant_total').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner les montants svp.</font>'
        })
        return;
    }

    if (type_bon == 2) {

        if (numbon_confort.replace(/\s+/g, '') == '') {
            $('#numbon_confort').focus();
            $('html, body').animate({ scrollTop: $('#numbon_confort').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro du bon confort svp.</font>'
            })
            return;
        }

        if (carte_confort.replace(/\s+/g, '') == '') {
            $('#carte_confort').focus();
            $('html, body').animate({ scrollTop: $('#carte_confort').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de la carte confort svp.</font>'
            })
            return;
        }

    }

    var url = $("#action_save_vente_pharmacie").val();
    $('#section_save').hide();

    if (choix == 'save_vente') {
        var msg = 'Enregistremement en cours...';
    } else {
        var msg = 'Modification en cours...';
    }

    $("#div_loader_enregistrement").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    // Toast.fire({
    //     icon: 'info',
    //     title: '<font style="font-size: 10pt; color: #073460">' + msg + '</font>'
    // })

    $.ajax({
        url: url,
        data: {
            'numeroBon': numeroBon,
            'matricule': matricule,
            'codeCompagine': codeCompagine,
            'taux_couverture': taux_couverture,
            'choix': choix,
            'montant_total': montant_total,
            'part_assure': part_assure,
            'part_sogemad': part_sogemad,
            'part_confort': part_confort,
            'type_bon': type_bon,
            'codePresta': codePresta,
            'infosDuTableau': infosDuTableau,
            'numeroDeFamille': numfamille,
            'code_affection_bm': code_affection_bm,
            'code_affection_bi': code_affection_bi,
            'numbon_confort': numbon_confort,
            'carte_confort': carte_confort,
            'bonManuel': bonManuel,
            'sans_affection': sans_affection,
            'taux_confort': taux_confort,
            'codeTypeBon': codeTypeBon,
            'date_caisse': date_caisse,
            'rattrapageDeBon': rattrapageDeBon,
            'bon_complementaire': bon_complementaire
        },
        type: 'post',
        success: function(response) {
            $("#div_retour_envoi").html(response);
            $("#div_loader_enregistrement").html('');
            $('#boutons').show();
            $("#message").show();

            if ($("#status").val() == 'error') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })

                $("#message").hide();
                $('#section_save').show(80);
                return;
            } else {

                $('html, body').animate({ scrollTop: '0px' }, 250);

                $("#message").hide();

                $('#section_save').hide('slow');

                // Toast de succès pour confirmer l'enregistrement
                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Bon enregistré avec succès !</font>',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });

                var bonServiUrl = $("#bon_servi_url").val();
                if (bonServiUrl) {
                    window.open(bonServiUrl, "_blank");
                }

                // Redirection automatique après un délai
                setTimeout(function() {
                    if (choix == 'save_vente') {
                        appelle_page('servir_bon');
                    } else {
                        appelle_page('modifier_bon');
                    }

                    $('#matricule').val('');
                    $('#numbon').val('');
                }, 3000);

                // $.confirm({
                //         title: 'Impression du bon',
                //         content: '<hr style="height: 1px; background-color: #00B5E3;border: 0;">Voulez-vous afficher le bon numérique ?<hr style="height: 1px; background-color: #00B5E3;border: 0;">',
                //         autoClose: 'Non|20000',
                //         buttons: {
                //             supprime: {
                //                 btnClass: 'btn-red',
                //                 text: 'OUI',
                //                 action: function() {

                //                         var redirection = $("#action_impression_bon_consultation").val();
                //                         window.open(redirection + '/' + numeroBon, "_blank");

                //                         if (choix == 'save_vente')
                //                         {
                //                             appelle_page('servir_bon');
                //                         } else {
                //                             appelle_page('modifier_bon');
                //                         }

                //                         $('#matricule').val('');

                //                         $('#numbon').val('');

                //                         return;
                //                 }
                //             },
                //             Non: function() {
                //                 if (choix == 'save_vente')
                //                 {
                //                     appelle_page('servir_bon');
                //                 } else {
                //                     appelle_page('modifier_bon');
                //                 }

                //                 $('#matricule').val('');

                //                 $('#numbon').val('');

                //                 return;
                //             }
                //         }
                //     });


            }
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

function verification_bon_manuel() {

    var numbon = $("#numbon").val();
    var matriculeSaisi = $("#matriculeSaisi").val();
    var codePrestaSaisi = $("#codePrestaSaisi").val();
    var typeBon = $("#codeTypeBon").val();
    var bon_manuel_presta = $("#bon_manuel_presta").val();
    var bon_manuel_site = $("#bon_manuel_site").val();
    var bon_manuel = $("#bon_manuel").val();
    var rattrapageDeBon = $("#rattrapageDeBon").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ($.trim(numbon) == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro du bon svp.</font>'
        })
        $("#numbon").focus();
        return;
    }

    if ($.trim(rattrapageDeBon) == 'oui') {

        var date_caisse = $("#date_caisse").val();

        if ($.trim(date_caisse) == '') {

            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date du ticket de caisse (date à laquelle vous avez servir les produits du bon) svp.</font>'
            })
            $("#numbon").focus();
            return;
        }
    } else {
        var date_caisse = '';
    }


    if (($.trim(matriculeSaisi) == '') && (bon_manuel == 'oui') && (typeBon != 5)) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le matricule du malade svp.</font>'
        })
        $("#numbon").focus();
        return;
    }

    if (($.trim(matriculeSaisi) == '') && (typeBon == 5) && (bon_manuel == 'oui')) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro de la carte CONFORT svp.</font>'
        })
        $("#numbon").focus();
        return;
    }

    if (($.trim(matriculeSaisi) == '') && (bon_manuel_site == 'oui')) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le matricule du patient svp.</font>'
        })
        $("#numbon").focus();
        return;
    }

    if ((matriculeSaisi == '') && (bon_manuel_presta == 'oui')) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le matricule du malade svp.</font>'
        })
        $("#numbon").focus();
        return;
    }

    if ((codePrestaSaisi == '') && (bon_manuel_presta == 'oui')) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le centre qui a fait la prescription svp.</font>'
        })
        $("#numbon").focus();
        return;
    }



    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_verification_bon_manuel").val();
    $("#boutons").hide();

    $.ajax({
        url: url,
        data: {
            'numbon': numbon,
            'matriculeSaisi': matriculeSaisi,
            'codePrestaSaisi': codePrestaSaisi,
            'typeBon': typeBon,
            'bon_manuel_presta': bon_manuel_presta,
            'bon_manuel_site': bon_manuel_site,
            'bon_manuel': bon_manuel,
            'rattrapageDeBon': rattrapageDeBon,
            'date_caisse': date_caisse
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });

                $("#boutons").hide();
                return;
            }

            if ($("#bon_manuel").val() == 'oui') {
                $('#div_matricule').show();
                $('#div_codpresta').hide();
                $('#boutons_2').show();
                $("#matricule").focus();
                $("#numbon").prop("disabled", true);
                $("#boutons").hide();
                return;
            }

            if ($("#bon_manuel_presta").val() == 'oui') {
                $('#div_matricule').show();
                $('#div_codpresta').show();
                $('#boutons_2').show();
                $("#matricule").focus();
                $("#numbon").prop("disabled", true);
                $("#boutons").hide();
                return;
            }

            if ($("#bon_manuel_site").val() == 'oui') {
                $('#div_matricule').show();
                $('#div_codpresta').hide();
                $('#boutons_2').show();
                $("#matricule").focus();
                $("#numbon").prop("disabled", true);
                $("#boutons").hide();
                return;
            }

            $('#boutons_2').show();
            $('html, body').animate({ scrollTop: '0px' }, 250);
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function imprimer_prise_en_charge_avec_code_validation() {
    var numpch = $("#numpch").val();
    var code_validation = $("#code_validation").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numpch.replace(/\s+/g, '') == '') {
        $('#numpch').focus();
        $('html, body').animate({ scrollTop: $('#numpch').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro de la prise en charge svp.<br>Le numéro se trouve dans le message que le patient a reçu.</font>'
        })
        return;
    }

    if (code_validation.replace(/\s+/g, '') == '') {
        $('#code_validation').focus();
        $('html, body').animate({ scrollTop: $('#code_validation').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le code de validation svp.<br>Le code de validation se trouve dans le message que le patient a reçu.</font>'
        })
        return;
    }

    $("#div_boutons").hide(250);
    $("#div_lien_imprime").hide();
    var url = $("#action_verifier_code_validation").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: { 'numpch': numpch, 'code_validation': code_validation },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#div_boutons").show(250);
            if ($("#status").val() == 'erreur') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'center-center',
                    showConfirmButton: true,
                    timer: 15000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                })
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }
            // OUVERTURE DU LIEN D'IMPRESSION
            var decoup = numpch.split('/');
            $("#div_lien_imprime").show();
            if ((decoup[0] == 'ANA') || (decoup[0] == 'RAD')) {
                $("#lien_imprime").attr('href', $("#url_de_base").val() + 'impression_bon_biologie_imagerie/' + $("#numpch").val());
                window.open($("#url_de_base").val() + 'impression_bon_biologie_imagerie/' + $("#numpch").val(), '_blank');
            } else {
                $("#lien_imprime").attr('href', $("#url_de_base").val() + 'imprimer/' + $("#numpch").val());
                window.open($("#url_de_base").val() + 'imprimer/' + $("#numpch").val(), '_blank');
            }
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

function visualisation(status) {

    var url = $("#action_visualisation_tab").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#accordees").html("");
    $("#en_attente").html("");
    $("#refusees").html("");
    $("#bons_analyse").html("");
    $.ajax({
        url: url,
        data: { 'status': status },
        type: 'post',
        success: function(response) {
            $("#div_retour").html('');
            $("#" + status).html(response);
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

function afficher_demande_a_visualiser(status) {

    var date_debut = $("#date_debut").val();
    var date_fin = $("#date_fin").val();
    var num_demande = $("#num_demande").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    var demande = $('.demande');
    var type_selectionnee = "";
    demande.each(function() {
        if ($(this).is(':checked')) {
            type_selectionnee = $(this).val();
        }
    });

    if (type_selectionnee.replace(/\s+/g, '') == '') {
        $('.demande').focus();
        $('html, body').animate({ scrollTop: $('.demande').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Cochez la nature de prise en charge que vous voulez afficher.</font>'
        })
        return;
    }

    if ((date_debut.replace(/\s+/g, '') == '') && (date_fin.replace(/\s+/g, '') == '') && (num_demande.replace(/\s+/g, '') == '')) {
        $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de début et la date de fin.<br> <center><strong>OU</strong></center> <br>Saisissez le numéro de la prise en charge.</font>'
        })
        return;
    }

    if ((((date_debut.replace(/\s+/g, '') != '') && (date_fin.replace(/\s+/g, '') == '')) || ((date_debut.replace(/\s+/g, '') == '') && (date_fin.replace(/\s+/g, '') != ''))) && (num_demande.replace(/\s+/g, '') == '')) {
        $('html, body').animate({ scrollTop: $('#num_demande').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Si vous voulez rechercher par date alors saisissez la date de début et la date de fin.</font>'
        })
        return;
    }

    if (num_demande.replace(/\s+/g, '') == '') {
        var affichage_par = 'date';
    } else { var affichage_par = 'num_demande'; }

    $(".btn_afficher").hide(250);
    var url = $("#action_affiche_donnees_visualisation").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: { 'date_debut': date_debut, 'date_fin': date_fin, 'type_selectionnee': type_selectionnee, 'status': status, 'num_demande': num_demande, 'affichage_par': affichage_par },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $(".btn_afficher").show(250);
            $('html, body').animate({ scrollTop: $('#div_retour').position().top }, 500);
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

function appelle_formulaire_tableau_de_bord(parametre) {
    form_tableau_de_bord = `
        <div class="modern-alert-info" style="background: linear-gradient(135deg, #f0fdfa 0%, #e0e7ff 100%); border-left: 5px solid #667eea; margin-bottom: 1.2em;">
            <i class="ti ti-search" style="font-size:2em; color:#667eea;"></i>
            <span style="font-size:1.1em; color:#374151;">Saisir la période pour afficher les données</span>
        </div>
        <div class="modern-date-form" style="background: #f4f6fb; border: 1.5px solid #d1d5db; border-radius: 14px; padding: 1.5em 2em; box-shadow: 0 2px 12px rgba(102,126,234,0.06);">
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
                <div style="min-width:220px; flex:1;">
                    <label for="date_debut" class="modern-label" style="font-size:1em;">
                        <i class="ti ti-calendar" style="margin-right: 0.3em; color:#667eea;"></i>
                        Du <span style="color:#ef4444;">*</span> :
                    </label>
                    <input autocomplete="off" class="form-control modern-date-input" style="font-size:1.05em;" type="date" id="date_debut" placeholder="Date de début">
                </div>
                <div style="min-width:220px; flex:1;">
                    <label for="date_fin" class="modern-label" style="font-size:1em;">
                        <i class="ti ti-calendar" style="margin-right: 0.3em; color:#667eea;"></i>
                        Au <span style="color:#ef4444;">*</span> :
                    </label>
                    <input autocomplete="off" class="form-control modern-date-input" style="font-size:1.05em;" type="date" id="date_fin" placeholder="Date de fin" value="${typeof dateheure === 'function' ? dateheure(3) : ''}">
                </div>
                <div style="min-width:200px; flex:1; display:flex; align-items:end;">
                    <button id="btn_affiche_visualisation" onclick="recherche_affiche_donnees_tableau_bord();" type="button" class="modern-btn-search w-100" style="font-size:1.08em; padding:1em 0.5em; border-radius:12px;">
                        <i class="ti ti-search" style="font-size:1.2em;"></i>
                        <span>Rechercher & afficher</span>
                    </button>
                </div>
            </div>
        </div>
    `;

    // Nettoyage des blocs
    $("#consultations_clinique").html('');
    $("#analyse_radio").html('');
    $("#hospit_maternite").html('');
    $("#bon_non_complementaires").html('');
    $("#bon_complementaires").html('');
    $("#tout_bons_confondus").html('');
    $("#consultation_dentaires").html('');
    $("#soins_dentaires").html('');
    $("#optique").html('');
    $("#div_retour").html('');

    // Variable globale
    type_de_bon = parametre;

    // Injection HTML
    $("#" + parametre).html(form_tableau_de_bord);

    // ✅ Mise automatique de la date système
    var formattedDate = new Date().toISOString().split('T')[0];

    $("#date_debut").val(formattedDate);
    $("#date_fin").val(formattedDate);
}

function appelle_formulaire_facturation_mensuelle(parametre) {
    $("#facturation_externe").html('');
    $("#facturation_interne").html('');
    $("#bon_non_complementaires").html('');
    $("#bon_complementaires").html('');
    $("#dentaire_optique").html('');
    // VARIABLE GLOBALE DU TYPE DE BON A AFFICHER DANS TABLEAU DE BORD
    type_de_facturation = parametre;

    var url = $("#action_appelle_formulaire_facturation_mensuelle").val();
    $.ajax({
        url: url,
        data: {},
        type: 'post',
        success: function(response) {
            $("#" + parametre).html(response);
            $("#div_retour").html('');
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

function recherche_affiche_donnees_tableau_bord() {
    var date_debut = $("#date_debut").val();
    var date_fin = $("#date_fin").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (date_debut.replace(/\s+/g, '') == '') {
        $("#date_debut").focus();
        $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de début svp.</font>'
        })
        return;
    }

    if (date_fin.replace(/\s+/g, '') == '') {
        $("#date_debut").focus();
        $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de fin svp.</font>'
        })
        return;
    }

    $(".btn_afficher").hide(100);
    var url = $("#action_affiche_donnees_tableau_bord").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: { 'date_debut': date_debut, 'date_fin': date_fin, 'type_de_bon': type_de_bon },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $(".btn_afficher").show(250);
            $('html, body').animate({ scrollTop: $('#div_retour').position().top }, 500);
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

function recherche_donnees_bon_a_facturer() {
    var numbon = $("#numero_prise_en_charge").val();
    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numbon.replace(/\s+/g, '') == '') {
        $("#numero_prise_en_charge").focus();
        $('html, body').animate({ scrollTop: $('#numero_prise_en_charge').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro de la prise en charge que vous voulez facturer svp.</font>'
        })
        return;
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_recherche_donnees_bon_a_facturer").val();
    $("#boutons").hide(100);

    $.ajax({
        url: url,
        data: { 'numbon': numbon },
        type: 'post',
        success: function(response) {
            $("#boutons").show(100);
            $("#affiche_les_pages").html(response);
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

function enregistrer_facturation_interne() {
    var montant_facture = $("#montant_facture").val();
    var numbon = $("#numbon").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ((montant_facture.replace(/\s+/g, '') == '') || (isNaN(montant_facture)) || (montant_facture.replace(/\s+/g, '') <= '0')) {
        $("#montant_facture").focus();
        $('html, body').animate({ scrollTop: $('#montant_facture').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Le montant remboursé par SOGEMAD est obligatoire et doit être supérieur à 0 F.CFA.</font>'
        })
        return;
    }

    var url = $("#action_enregistrer_facturation_interne").val();
    $('#div_body_offcanvas').html('<br><br><br><br><br><br><br><center><strong>Enregistrement en cours...<strong></center>');
    $("#btn_ferme_offcanvas").hide();

    $.ajax({
        url: url,
        data: { 'montant_facture': montant_facture, 'numbon': numbon },
        type: 'post',
        success: function(response) {
            $("#div_retour").hide();
            $("#div_retour").html(response);

            if ($("#page_retour").val() == 'facturation_interne') {
                appelle_page('facturation_interne');
            }
            if ($("#page_retour").val() == 'facturation_mensuelle') {
                recherche_affiche_donnees_facturation_mensuelle();
            }
            $("#div_retour").html('');
            $("#div_retour").show();
            $("#btn_ferme_offcanvas")[0].click();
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

function recherche_affiche_donnees_facturation_mensuelle() {
    var mois = $("#mois").val();
    var annee = $("#annee").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (mois.replace(/\s+/g, '') == '') {
        $("#mois").focus();
        $('html, body').animate({ scrollTop: $('#mois').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le mois svp.</font>'
        })
        return;
    }

    if (annee.replace(/\s+/g, '') == '') {
        $("#annee").focus();
        $('html, body').animate({ scrollTop: $('#annee').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez l\'année svp.</font>'
        })
        return;
    }

    $(".btn_afficher").hide(100);
    var url = $("#action_affiche_donnees_facturation_mensuelle").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: { 'mois': mois, 'annee': annee, 'type_de_facturation': type_de_facturation },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $(".btn_afficher").show(250);
            $('html, body').animate({ scrollTop: $('#div_retour').position().top }, 500);

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
            }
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

function supprimer_bon_facturation_mensuelle(table, champ, champ_annule, champ_date_annule, champ_user_annule, champ_motif_annule, numbon) {
    Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment supprimer le bon N° " + numbon + " ?",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#3aba73',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui',
        cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {
            var url = $('#action_supprime_bon_facturation_mensuelle').val();

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Suppression en cours...</font>'
            })

            $.ajax({
                url: url,
                data: {
                    'table': table,
                    'champ': champ,
                    'champ_annule': champ_annule,
                    'champ_date_annule': champ_date_annule,
                    'champ_user_annule': champ_user_annule,
                    'champ_motif_annule': champ_motif_annule,
                    'numbon': numbon
                },
                type: 'post',
                success: function(response) {
                    recherche_affiche_donnees_facturation_mensuelle();
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Suppression effectué avec succès.</font>'
                    })
                    return;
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
    })
}

function verification_bon_modification() {
    var numbon = $("#numbon").val();
    var rattrapageDeBon = $("#rattrapageDeBon").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ($.trim(numbon) == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro du bon svp.</font>'
        })
        $("#numbon").focus();
        return;
    }

    if ($.trim(rattrapageDeBon) == 'oui') {

        var date_caisse = $("#date_caisse").val();

        if ($.trim(date_caisse) == '') {

            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date du ticket de caisse (date à laquelle vous avez servir les produits du bon) svp.</font>'
            })
            $("#date_caisse").focus();
            return;
        }
    } else {
        var date_caisse = '';
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_verification_bon_modification").val();
    $("#boutons").hide();

    $.ajax({
        url: url,
        data: {
            'numbon': numbon,
            'rattrapageDeBon': rattrapageDeBon,
            'date_caisse': date_caisse
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);

            if ($("#status").val() == 'erreur') {

                //if ($("#blocage").val() == 'oui') {

                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });

                $("#boutons").show();
                return;
                //}

                /*Toast.fire({
                    icon: 'info',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });*/
            }

            $("#codeTypeBon").val($("#typeBon").val());

            if ($("#bon_manuel").val() == 'oui') {
                if ($("#typeBon").val() == 5) {
                    $("#matriculeSaisi").prop("placeholder", "Saisir le numéro de la carte confort");
                }
                $('#div_matricule').show();
                $('#div_codpresta').hide();
                $('#boutons_2').show();
                $("#matricule").focus();
                $("#numbon").prop("disabled", true);
                $("#boutons").hide();
                return;
            }

            if ($("#bon_manuel_presta").val() == 'oui') {
                $('#div_matricule').show();
                $('#div_codpresta').show();
                $('#boutons_2').show();
                $("#matricule").focus();
                $("#numbon").prop("disabled", true);
                $("#boutons").hide();
                return;
            }

            if ($("#bon_manuel_site").val() == 'oui') {
                $('#div_matricule').show();
                $('#boutons_2').show();
                $("#matricule").focus();
                $("#numbon").prop("disabled", true);
                $("#boutons").hide();
                return;
            }


            $("#boutons").show();
            $('html, body').animate({ scrollTop: '0px' }, 250);
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Erreur serveur</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function verifierBonConfort() {

    $('#section_products').hide('slow');

    var numbon_confort = $("#numbon_confort").val();
    var carte_confort = $("#carte_confort").val();
    var choix = $("#choix").val();
    var numbon_normal = $("#numbon").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numbon_confort === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de bon confort à vérifier.</font>'
        })
        $("#numbon_confort").focus();
        return;
    }

    if (carte_confort === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de la carte confort à vérifier.</font>'
        })
        $("#carte_confort").focus();
        return;
    }

    $("#retour_verif").show();
    $("#retour_verif").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    var url = $("#action_verification_bon_confort").val();

    $.ajax({
        url: url,
        data: {
            'numbon_confort': numbon_confort,
            'carte_confort': carte_confort,
            'choix': choix,
            'numbon_normal': numbon_normal
        },
        type: 'post',
        success: function(response) {
            $("#retour_verif").html(response);
            $("#retour_verif").hide();

            var status = $("#status").val();

            switch (status) {
                case 'success':

                    $("#numbon_confort").val($("#numbon_confort").val());

                    $('#section_products').show('slow');

                    $('#verifier_bon_confort').hide();

                    if (choix == 'update_vente') {
                        $('#section_save').show('slow');
                    }

                    break;
                case 'erreur':
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })

                    $("#numbon_confort").focus();

                    $('#section_products').hide('slow');

                    break;

                default:
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Erreur de parametrage</font>'
                    })

                    break;
            }

            return;
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function suppression_bon_pharmacie_formulaire() {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    var numbon = $("#numbon").val();

    if (numbon === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de bon à supprimer.</font>'
        })
        $("#numbon").focus();
        return;
    }

    Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment supprimer le numéro de bon " + numbon + " ?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui',
        cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {

            var url = $('#action_suppression_bon_pharmacie').val();
            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Suppression en cours...</font>'
            })

            $.ajax({
                url: url,
                data: { 'numbon': numbon },
                type: 'post',
                success: function(response) {
                    $("#div_retour").html(response);
                    $("#div_retour").hide();

                    var status = $("#status").val();

                    switch (status) {
                        case 'success':

                            Toast.fire({
                                icon: 'success',
                                title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                            })

                            appelle_page('voir_bon_supprime_pharmacie');

                            break;
                        case 'erreur':
                            Toast.fire({
                                icon: 'error',
                                title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                            })

                            $("#numbon").focus();

                            break;

                        default:
                            Toast.fire({
                                icon: 'error',
                                title: '<font style="font-size: 10pt; color: #073460">Erreur de parametrage</font>'
                            })
                            break;
                    }
                    return;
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
    })
}

function restauration_bon_pharmacie(numero_bon) {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    Swal.fire({
        title: 'Restaurer ce bon ?',
        text: "Le bon " + numero_bon + " sera réactivé dans la gestion de la pharmacie.",
        icon: 'question',
        iconColor: '#8f1d2c',
        width: '440px',
        padding: '1.6rem',
        backdrop: 'rgba(35, 18, 22, 0.58)',
        showCloseButton: true,
        showCancelButton: true,
        reverseButtons: true,
        focusCancel: true,
        confirmButtonColor: '#8f1d2c',
        cancelButtonColor: '#6f6a72',
        confirmButtonText: 'Oui, restaurer',
        cancelButtonText: 'Annuler',
        footer: '<small style="color:#77727a;">La liste sera actualisée après la restauration.</small>',
    }).then((result) => {
        if (result.isConfirmed) {

            var url = $('#action_restauration_bon_pharmacie').val();
            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Restauration en cours...</font>'
            })

            $.ajax({
                url: url,
                data: { 'numbon': numero_bon },
                type: 'post',
                success: function(response) {
                    $("#div_retour").html(response);
                    $("#div_retour").hide();

                    var status = $("#status").val();

                    switch (status) {
                        case 'success':

                            Toast.fire({
                                icon: 'success',
                                title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                            })

                            appelle_page('voir_bon_supprime_pharmacie');

                            break;
                        case 'erreur':
                            Toast.fire({
                                icon: 'error',
                                title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                            })

                            $("#numbon").focus();

                            break;

                        default:
                            Toast.fire({
                                icon: 'error',
                                title: '<font style="font-size: 10pt; color: #073460">Erreur de parametrage</font>'
                            })
                            break;
                    }
                    return;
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
    })
}

function suppression_bon_pharmacie() {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    var numbon = $("#numbon").val();

    if (numbon === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de bon à supprimer.</font>'
        })
        $("#numbon").focus();
        return;
    }

    Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment supprimer le numéro de bon " + numbon + " ?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui',
        cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {

            var url = $('#action_suppression_bon_pharmacie').val();
            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Suppression en cours...</font>'
            })

            $.ajax({
                url: url,
                data: {
                    'table': table,
                    'champ': champ,
                    'champ_annule': champ_annule,
                    'champ_date_annule': champ_date_annule,
                    'champ_user_annule': champ_user_annule,
                    'champ_motif_annule': champ_motif_annule,
                    'numbon': numbon
                },
                type: 'post',
                success: function(response) {
                    recherche_affiche_donnees_facturation_mensuelle();
                    Toast.fire({
                            icon: 'success',
                            title: '<font style="font-size: 10pt; color: #073460">Suppression effectué avec succès.</font>'
                        }),
                        $("#div_retour").html(response);

                    $("#div_retour").hide();

                    var status = $("#status").val();

                    switch (status) {
                        case 'success':

                            Toast.fire({
                                icon: 'success',
                                title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                            })

                            appelle_page('voir_bon_supprime_pharmacie');

                            break;
                        case 'erreur':
                            Toast.fire({
                                icon: 'error',
                                title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                            })

                            $("#numbon").focus();

                            break;

                        default:
                            Toast.fire({
                                icon: 'error',
                                title: '<font style="font-size: 10pt; color: #073460">Erreur de parametrage</font>'
                            })
                            break;
                    }
                    return;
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
    })
}



function reporter_bon_facturation_mensuelle(table, champ, champ_daterattrapage, numbon) {
    Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment transférer le bon N° " + numbon + " dans la prochaine facturation mensuelle ?",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#3aba73',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui transférer',
        cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {
            var url = $('#action_reporter_bon_facturation_mensuelle').val();

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Transfert en cours...</font>'
            })

            $.ajax({
                url: url,
                data: {
                    'table': table,
                    'champ': champ,
                    'champ_daterattrapage': champ_daterattrapage,
                    'numbon': numbon
                },
                type: 'post',
                success: function(response) {
                    recherche_affiche_donnees_facturation_mensuelle();
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Transfert effectué avec succès.</font>'
                    })
                    return;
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
    })
}

function valider_imprimer_facture_mensuelle(montant_total_facture) {

    var numero_facture_presta = $("#numero_facture_presta").val();
    var montant_facture_presta = $("#montant_facture_presta").val();
    var periode_facture = $("#periode_facture").val();
    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numero_facture_presta.replace(/\s+/g, '') == '') {
        $("#numero_facture_presta").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro de votre facture adressée à SOGEMAD svp.</font>'
        })
        return;
    }

    if ((montant_facture_presta.replace(/\s+/g, '') == '') || (isNaN(montant_facture_presta)) || (montant_facture_presta.replace(/\s+/g, '') <= '0')) {
        $("#montant_facture_presta").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Le montant de votre facture est obligatoire et doit être supérieur à 0 F.CFA.</font>'
        })
        return;
    }

    if (montant_total_facture * 1 != montant_facture_presta * 1) {
        $("#montant_facture_presta").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Le montant de la facture que vous deposez doit être égal à celui du bordereau.<br> Si ce n\'est pas le cas, alors veuillez nous contacter aux contacts suivants pour obtenir de l\'aide : 27 20 22 09 71 / 01 53 43 44 45 / 07 57 35 95 19.</font>'
        })
        return;
    }

    Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment valider la facture avec le montant " + montant_total_facture + " F.CFA ?",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#3aba73',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui valider la facture',
        cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {
            var url = $('#action_valider_imprimer_facturation_mensuelle').val();

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Génération du bordereau de facturation mensuelle en cours...</font>'
            })
            $("#div_lien_imprime").hide();
            $.ajax({
                url: url,
                data: {
                    'type_de_facturation': type_de_facturation,
                    'periode_facture': periode_facture,
                    'numero_facture_presta': numero_facture_presta,
                },
                type: 'post',
                success: function(response) {
                    $('#div_retour').html(response);

                    if($("#input_facture_email").val() == '1')
                    {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'center-center',
                            showConfirmButton: true,
                            timer: 150000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.addEventListener('mouseenter', Swal.stopTimer)
                                toast.addEventListener('mouseleave', Swal.resumeTimer)
                            }
                        })
                        Toast.fire({
                            icon: 'success',
                            title: '<font style="font-size: 10pt; color: #073460">Le bordereau a été généré et a été envoyé automatiquement par email à SOGEMAD.</font>'
                        })
                    }else
                    {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'center-center',
                            showConfirmButton: true,
                            timer: 15000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.addEventListener('mouseenter', Swal.stopTimer)
                                toast.addEventListener('mouseleave', Swal.resumeTimer)
                            }
                        })
                        Toast.fire({
                            icon: 'success',
                            title: '<font style="font-size: 10pt; color: #073460">Le bordereau a été généré avec succès.</font>'
                        })
                    }

                    // OUVERTURE DU LIEN D'IMPRESSION
                    $("#div_lien_imprime").show();
                    window.open($("#url_de_base").val() + 'imprimer_bordereau', '_blank');
                    //  window.open($("#url_de_base").val() + 'imprimer_details_bordereau', '_blank'); // Pour imprimer les détails du bordereau
                    return;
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
    })
}

function afficherConfirmationImpressionBon(fenetre, numbon, medicaments) {
    if (!fenetre || fenetre.closed) {
        return false;
    }

    fenetre.document.open();
    fenetre.document.write(
        '<!doctype html><html lang="fr"><head><meta charset="utf-8">' +
        '<meta name="viewport" content="width=device-width, initial-scale=1">' +
        '<meta name="theme-color" content="#073460">' +
        '<title>Bon de consultation validé</title>' +
        '<style>*{box-sizing:border-box}body{font-family:Arial,sans-serif;' +
        'background:linear-gradient(135deg,#eef4ff 0%,#f8fafc 55%,#e8f5f3 100%);' +
        'color:#17324d;display:flex;align-items:center;justify-content:center;' +
        'min-height:100vh;margin:0;padding:24px}.notice-card{width:100%;max-width:620px;' +
        'background:#fff;border:1px solid #e3eaf2;border-radius:20px;' +
        'padding:clamp(28px,6vw,48px);text-align:center;' +
        'box-shadow:0 24px 70px rgba(7,52,96,.14)}.status-icon{width:62px;height:62px;' +
        'margin:0 auto 18px;display:flex;align-items:center;justify-content:center;' +
        'border-radius:50%;background:#e8f7ef;color:#16834a;font-size:32px;font-weight:700}' +
        '.eyebrow{margin:0 0 8px;color:#16834a;font-size:.78rem;font-weight:700;' +
        'letter-spacing:.12em;text-transform:uppercase}h1{margin:0;color:#073460;' +
        'font-size:clamp(1.45rem,4vw,1.9rem)}.intro{margin:18px 0 8px;color:#526579;' +
        'font-size:1.05rem;line-height:1.6}.bon-number{display:block;width:max-content;' +
        'max-width:100%;margin:0 auto 22px;padding:10px 18px;border-radius:10px;' +
        'background:#fff1f1;color:#c62828;font-size:1.25rem;font-weight:800;' +
        'letter-spacing:.04em;overflow-wrap:anywhere}.list-title{margin:0 0 12px;color:#073460;' +
        'font-size:1rem;text-align:left}.medicine-list{list-style:none;padding:0;margin:0;' +
        'display:grid;gap:10px;text-align:left}.medicine-item{display:flex;align-items:center;' +
        'justify-content:space-between;gap:16px;padding:14px 16px;border:1px solid #e6edf4;' +
        'border-radius:12px;background:#f9fbfd}.medicine-name{font-weight:600;color:#273f56}' +
        '.medicine-quantity{flex:none;padding:5px 10px;border-radius:20px;background:#edf4ff;' +
        'color:#285d9b;font-size:.9rem;font-weight:700}.empty-list{color:#738397;text-align:center;' +
        'padding:18px;border:1px dashed #d7e0e9;border-radius:12px}.hint{margin:22px 0 0;padding-top:16px;' +
        'border-top:1px solid #edf1f5;color:#738397;font-size:.9rem;line-height:1.5}' +
        '@media(max-width:480px){body{padding:16px}.notice-card{border-radius:16px}.medicine-item{' +
        'align-items:flex-start}}' +
        '</style></head><body><main class="notice-card">' +
        '<div class="status-icon" aria-hidden="true">&#10003;</div>' +
        '<p class="eyebrow">Bon vérifié</p>' +
        '<h1>Bon de consultation validé</h1>' +
        '<p class="intro">Numéro du bon :</p>' +
        '<strong class="bon-number" id="numero-bon"></strong>' +
        '<h2 class="list-title">Médicaments prescrits</h2>' +
        '<ul class="medicine-list" id="liste-medicaments"></ul>' +
        '<p class="hint">Voici les médicaments enregistrés avec ce bon.</p>' +
        '</main></body></html>'
    );
    fenetre.document.close();
    fenetre.document.getElementById('numero-bon').textContent = numbon;

    var liste = fenetre.document.getElementById('liste-medicaments');
    if (!Array.isArray(medicaments) || medicaments.length === 0) {
        var emptyItem = fenetre.document.createElement('li');
        emptyItem.className = 'empty-list';
        emptyItem.textContent = 'Aucun médicament prescrit pour ce bon.';
        liste.appendChild(emptyItem);
        return true;
    }

    medicaments.forEach(function(medicament) {
        var item = fenetre.document.createElement('li');
        item.className = 'medicine-item';

        var name = fenetre.document.createElement('span');
        name.className = 'medicine-name';
        name.textContent = medicament.nom;

        var quantity = fenetre.document.createElement('span');
        quantity.className = 'medicine-quantity';
        quantity.textContent = medicament.quantite !== ''
            ? 'Quantité : ' + medicament.quantite
            : 'Quantité non renseignée';

        item.appendChild(name);
        item.appendChild(quantity);
        liste.appendChild(item);
    });

    return true;
}

function impressionBonConsultation() {

    var numbon = $("#numbon").val();
    var fenetreMessage = null;

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: false,
        timer: 5000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numbon === '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de bon à imprimer.</font>'
        })
        $("#numbon").focus();
        return;
    }

    fenetreMessage = window.open('', '_blank');

    $("#div_retour").show();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-chase sk-primary"><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div></div></center></div>');

    var url = $("#action_verification_bon_impression").val();

    $.ajax({
        url: url,
        data: {
            'numbon': numbon
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#div_retour").hide();

            var status = $("#status").val();

            switch (status) {
                case 'success':
                    var medicaments = [];
                    try {
                        medicaments = JSON.parse($("#medicaments_bon").val() || '[]');
                    } catch (error) {
                        if (fenetreMessage && !fenetreMessage.closed) fenetreMessage.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Impossible de charger les médicaments du bon'
                        });
                        return;
                    }

                    if (!afficherConfirmationImpressionBon(fenetreMessage, numbon, medicaments)) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Bon de consultation validé',
                            text: 'Le numéro du bon est ' + numbon + '. ' +
                                (medicaments.length
                                    ? 'Médicaments : ' + medicaments.map(function(medicament) {
                                        return medicament.nom + ' (quantité : ' + medicament.quantite + ')';
                                    }).join(', ')
                                    : 'Aucun médicament prescrit pour ce bon.')
                        });
                    }
                    break;
                case 'erreur':
                    if (fenetreMessage && !fenetreMessage.closed) fenetreMessage.close();
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })

                    $("#numbon").focus();

                    break;

                default:
                    if (fenetreMessage && !fenetreMessage.closed) fenetreMessage.close();
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Erreur de parametrage</font>'
                    })

                    break;
            }

            return;
        },
        statusCode: {
            404: function() {
                if (fenetreMessage && !fenetreMessage.closed) fenetreMessage.close();
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            if (fenetreMessage && !fenetreMessage.closed) fenetreMessage.close();
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function verification_existance_produit_pharmaceutique() {
    var medicament = $("#medicament").val();
    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (medicament.replace(/\s+/g, '') == '') {
        $("#medicament").focus();
        $('html, body').animate({ scrollTop: $('#medicament').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom du médicament svp.</font>'
        })
        return;
    }
    $("#declenche_offcanvas_universel")[0].click();

    $("#boutons_2").hide(100);
    var url = $("#action_verification_existance_produit_pharmaceutique").val();
    $('#offcanvas_universel').html('<br><br><br><br><br><br><br><center><strong>Vérification en cours...<strong></center>');

    $.ajax({
        url: url,
        data: { 'medicament': medicament },
        type: 'post',
        success: function(response) {
            $('#offcanvas_universel').html(response);
            $("#boutons_2").show(100);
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

function prix_produit_pharmaceutique() {
    var medicament = $("#medicament").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (medicament.replace(/\s+/g, '') == '') {
        $("#medicament").focus();
        $('html, body').animate({ scrollTop: $('#medicament').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom du produit svp.</font>'
        })
        return;
    }
    $("#declenche_offcanvas_universel")[0].click();

    var url = $("#action_prix_produit_pharmaceutique").val();
    $('#offcanvas_universel').html('<br><br><br><br><br><br><br><center><strong>Recherche en cours...<strong></center>');

    $.ajax({
        url: url,
        data: { 'medicament': medicament },
        type: 'post',
        success: function(response) {
            $('#offcanvas_universel').html(response);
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

function enregistrer_produit_pharmaceutique() {
    var medicament = $("#medicament").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (medicament.replace(/\s+/g, '') == '') {
        $("#medicament").focus();
        $('html, body').animate({ scrollTop: $('#medicament').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom du médicament svp.</font>'
        })
        return;
    }

    $("#boutons_2").hide(100);
    var url = $("#action_enregistrer_produit_pharmaceutique").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: { 'medicament': medicament },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#medicament").val("");
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le produit a été ajouté avec succès.</font>'
            })
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function executer_suppression_bon() {
    var numbon = $("#numbon").val();

    var supprimer_bon_selectionnee = '';
    var supprimer_bon = $('.supprimer_bon');
    supprimer_bon.each(function() {
        if ($(this).is(':checked')) {
            supprimer_bon_selectionnee = $(this).val();
        }
    });

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (supprimer_bon_selectionnee == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une action à exécuter svp.</font>'
        })
        return;
    }

    if (numbon.replace(/\s+/g, '') == '') {
        $("#numbon").focus();
        $('html, body').animate({ scrollTop: $('#numbon').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro du bon svp.</font>'
        })
        return;
    }

    Swal.fire({
        title: 'Confirmation',
        text: "Cette action est irreversible, voulez-vous vraiment l'exécuter ? ",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#3aba73',
        cancelButtonColor: '#d33',
        confirmButtonText: "Oui exécuter l'action",
        cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {
            var url = $('#action_executer_suppression_bon').val();
            $('#boutons').hide(100);
            $.ajax({
                url: url,
                data: {
                    'supprimer_bon_selectionnee': supprimer_bon_selectionnee,
                    'numbon': numbon
                },
                type: 'post',
                dataType: 'json',
                success: function(response) {
                    $('#boutons').show(100);
                    if (!response || response.success !== true) {
                        var message = (response && response.message) ? response.message : 'Bon introuvable.';
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">' + message + '</font>'
                        })
                        return;
                    }
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Action exécutée avec succès.</font>'
                    })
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
                    if (x && x.responseJSON && x.responseJSON.message) {
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">' + x.responseJSON.message + '</font>'
                        })
                        return;
                    }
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
    })
}

function enregistrer_utilisateur() {

    var prestataire = $("#prestataire").val();
    var login = $("#login").val();
    var nom = $("#nom").val();
    var prenoms = $("#prenoms").val();
    var contact = $("#contact").val();
    var periode = $("#periode").val();
    var date_expiration = $("#date_expiration").val();
    var profil = $("#profil").val();
    var etat = $("#etat").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    var type_compte_selectionnee = '';
    var type_compte = $('.type_compte');
    type_compte.each(function() {
        if ($(this).is(':checked')) {
            type_compte_selectionnee = $(this).val();
        }
    });

    if (type_compte_selectionnee.replace(/\s+/g, '') == '') {
        $(".type_compte").focus();
        $('html, body').animate({ scrollTop: $('.type_compte').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Cochez le type de compte que vous voulez créer svp.</font>'
        })
        return;
    }

    if (prestataire.replace(/\s+/g, '') == '0') {
        $("#prestataire").focus();
        $('html, body').animate({ scrollTop: $('#prestataire').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le prestataire svp.</font>'
        })
        return;
    }

    if (login.replace(/\s+/g, '') == '') {
        $("#login").focus();
        $('html, body').animate({ scrollTop: $('#login').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Entrez le login svp.</font>'
        })
        return;
    }

    if (nom.replace(/\s+/g, '') == '') {
        $("#nom").focus();
        $('html, body').animate({ scrollTop: $('#nom').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Entrez le nom svp.</font>'
        })
        return;
    }

    if (prenoms.replace(/\s+/g, '') == '') {
        $("#prenoms").focus();
        $('html, body').animate({ scrollTop: $('#prenoms').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Entrez le prénom svp.</font>'
        })
        return;
    }

    if ((contact.replace(/\s+/g, '') == '') || (isNaN(contact)) || (contact.length != 10)) {
        $("#contact").focus();
        $('html, body').animate({ scrollTop: $('#contact').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Entrez le contact à 10 chiffres de l\'utilisateur svp.</font>'
        })
        return;
    }

    if (periode.replace(/\s+/g, '') == '0') {
        $("#periode").focus();
        $('html, body').animate({ scrollTop: $('#periode').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la période avant l\'actualisation svp.</font>'
        })
        return;
    }

    if (date_expiration.replace(/\s+/g, '') == '0') {
        $("#date_expiration").focus();
        $('html, body').animate({ scrollTop: $('#date_expiration').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Entrez la date d\'expiration svp.</font>'
        })
        return;
    }

    if (profil.replace(/\s+/g, '') == '0') {
        $("#profil").focus();
        $('html, body').animate({ scrollTop: $('#profil').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le profil svp.</font>'
        })
        return;
    }

    if (etat.replace(/\s+/g, '') != '0') {
        $("#etat").focus();
        $('html, body').animate({ scrollTop: $('#etat').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">L\'état du compte doit être actif.</font>'
        })
        return;
    }

    $(".btn_afficher").hide(100);
    var url = $("#action_enregistrer_utilisateur").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'type_compte_selectionnee': type_compte_selectionnee,
            'prestataire': prestataire,
            'login': login,
            'nom': nom,
            'prenoms': prenoms,
            'contact': contact,
            'periode': periode,
            'date_expiration': date_expiration,
            'profil': profil,
            'etat': etat
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $(".btn_afficher").show(100);
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le compte a été créé avec succès.<br>Le login à utiliser est <span style="color: red;">' + login + '</span>. <br>Le mot de passe par défaut à utiliser est <span style="color: red;">0000</span>.<br>Après la première connexion avec ce compte, le logiciel demandera à l\'utilisateur de changer le mot de passe par défaut.</font>'
            })
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function modifier_mot_de_passe_par_defaut() {
    var nouveau_mdp = $("#nouveau_mdp").val();
    var confirmation_nouveau_mdp = $("#confirmation_nouveau_mdp").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (nouveau_mdp.replace(/\s+/g, '') == '') {
        $("#btn_ferme_modal_changement_mdp")[0].click();
        Swal.fire({
            text: "Veuillez renseigner le nouveau mot de passe svp.",
            icon: 'info',
            showCancelButton: true,
            showCancelButton: false,
            confirmButtonColor: '#52c9ef',
            cancelButtonColor: '#d33',
            confirmButtonText: "Renseigner le nouveau mot de passe",
        }).then((result) => {
            $("#btn_lance_modal_changement_mdp")[0].click();
            $("#nouveau_mdp").focus();
            return;
        })
    }

    if (nouveau_mdp.replace(/\s+/g, '') == 'password') {
        $("#btn_ferme_modal_changement_mdp")[0].click();
        Swal.fire({
            text: "Le nouveau mot de passe doit être différent de 'password'.",
            icon: 'info',
            showCancelButton: true,
            showCancelButton: false,
            confirmButtonColor: '#52c9ef',
            cancelButtonColor: '#d33',
            confirmButtonText: "Renseigner le nouveau mot de passe",
        }).then((result) => {
            $("#btn_lance_modal_changement_mdp")[0].click();
            $("#nouveau_mdp").focus();
            return;
        })
    }

    if (confirmation_nouveau_mdp.replace(/\s+/g, '') == '') {
        $("#btn_ferme_modal_changement_mdp")[0].click();
        Swal.fire({
            text: "Veuillez ressaisir le nouveau mot de passe svp.",
            icon: 'info',
            showCancelButton: true,
            showCancelButton: false,
            confirmButtonColor: '#52c9ef',
            cancelButtonColor: '#d33',
            confirmButtonText: "Ressaisir le nouveau mot de passe",
        }).then((result) => {
            $("#btn_lance_modal_changement_mdp")[0].click();
            $("#confirmation_nouveau_mdp").focus();
            return;
        })
    }

    if (nouveau_mdp.replace(/\s+/g, '') != confirmation_nouveau_mdp.replace(/\s+/g, '')) {
        $("#btn_ferme_modal_changement_mdp")[0].click();
        Swal.fire({
            text: "Confirmez le nouveau mot de passe svp. Les valeurs saisies doivent être les mêmes.",
            icon: 'info',
            showCancelButton: true,
            showCancelButton: false,
            confirmButtonColor: '#52c9ef',
            cancelButtonColor: '#d33',
            confirmButtonText: "Renseigner les mots de passe",
        }).then((result) => {
            $("#btn_lance_modal_changement_mdp")[0].click();
            $("#nouveau_mdp").focus();
            return;
        })
    }

    $("#btn_ferme_modal_changement_mdp")[0].click();
    var url = $("#action_modifier_mot_de_passe_par_defaut").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'confirmation_nouveau_mdp': confirmation_nouveau_mdp,
            'nouveau_mdp': nouveau_mdp
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html('');
            $("#user_firstime").val(1);

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le mot de passe a été changé avec succès.<br>Désormais votre mot de passe est celui que vous avez créé.<br>Le login reste le même.</font>'
            })
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function rechercher_radios_du_bon() {
    var numbon = $("#numbon").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numbon.replace(/\s+/g, '') == '') {
        $("#numbon").focus();
        $('html, body').animate({ scrollTop: $('#numbon').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro de la prise en charge.</font>'
        })
        return;
    }
    return;
    $("#boutons_2").hide(100);
    var url = $("#action_rechercher_radios_du_bon").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: { 'numbon': numbon },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#medicament").val("");
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le produit a été ajouté avec succès.</font>'
            })
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function rechercher_factures_prestataire() {
    var prestataire = $("#prestataire").val();
    var mois = $("#mois").val();
    var annee = $("#annee").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (prestataire.replace(/\s+/g, '') == '0') {
        $("#prestataire").focus();
        $('html, body').animate({ scrollTop: $('#prestataire').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le prestataire svp.</font>'
        })
        return;
    }

    if (mois.replace(/\s+/g, '') == '0') {
        $("#mois").focus();
        $('html, body').animate({ scrollTop: $('#mois').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le mois svp.</font>'
        })
        return;
    }

    if (annee.replace(/\s+/g, '') == '0') {
        $("#annee").focus();
        $('html, body').animate({ scrollTop: $('#annee').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez l\'année svp.</font>'
        })
        return;
    }

    $("#declenche_offcanvas_universel")[0].click();
    $(".boutons").hide(100);
    var url = $("#action_rechercher_factures_prestataire").val();
    $("#offcanvas_universel").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'prestataire': prestataire,
            'mois': mois,
            'annee': annee
        },
        type: 'post',
        success: function(response) {
            $(".boutons").show(100);
            $("#offcanvas_universel").html(response);
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, rechargez la page svp.</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, rechargez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function valider_depot_facture_box() {
    var total_facture = $("#total_facture").val();
    var periode = $("#periode").val();
    var codpresta = $("#codpresta").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    $("#boutons_2").hide(100);
    var url = $("#action_valider_depot_facture_box").val();
    $("#corps_ofcanvas").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'total_facture': total_facture,
            'periode': periode,
            'codpresta': codpresta
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#btn_ferme_offcanvas")[0].click();
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }
            appelle_page('reception_factures_box');
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le depôt de la facture a été validé avec succès.</font>'
            })
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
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
                title: '<font style="font-size: 13pt;"><center>Ce médicament existe déjà</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        }
    });
}

function verifier_prise_lunettes() {
    var matricule = $("#matricule_verification").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (matricule.replace(/\s+/g, '') == '') {
        $("#matricule_verification").focus();
        $('html, body').animate({ scrollTop: $('#matricule_verification').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le matricule de l\'assuré ici svp.</font>'
        })
        return;
    }
    $("#declenche_offcanvas_universel")[0].click();

    var url = $("#action_verifier_prise_lunettes").val();
    $('#offcanvas_universel').html('<br><br><br><br><br><br><br><center><strong>Recherche en cours...<strong></center>');

    $.ajax({
        url: url,
        data: { 'matricule': matricule },
        type: 'post',
        success: function(response) {
            $('#offcanvas_universel').html(response);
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

function imprimer_code_validation_optique_par_matricule() {
    var matricule = $("#matricule_code_validation").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (matricule.replace(/\s+/g, '') == '') {
        $("#matricule_code_validation").focus();
        $('html, body').animate({ scrollTop: $('#matricule_code_validation').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le matricule de l\'assuré ici svp.</font>'
        })
        return;
    }
    $("#declenche_offcanvas_universel")[0].click();

    var url = $("#action_imprimer_code_validation_optique_par_matricule").val();
    $('#offcanvas_universel').html('<br><br><br><br><br><br><br><center><strong>Recherche du code en cours...<strong></center>');

    $.ajax({
        url: url,
        data: { 'matricule': matricule },
        type: 'post',
        success: function(response) {
            $('#offcanvas_universel').html(response);

            if ($("#donnees_pch").val() != '') {
                $("#btn_ferme_offcanvas")[0].click();
                window.open($("#url_de_base").val() + 'code/' + $("#donnees_pch").val(), '_blank');
            }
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

function liste_des_clients() {
    var url = $("#action_liste_des_clients").val();
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {},
        type: 'post',
        success: function(response) {
            $('#body_modal_historique').html(response);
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

function tab_process_client(tab) {

    var url = $("#action_tab_process_client").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#polices").html("");
    $("#produits").html("");
    $("#parametrages_cartes").html("");
    $("#avenants").html("");

    $.ajax({
        url: url,
        data: { 'tab': tab },
        type: 'post',
        success: function(response) {
            $("#div_retour").html('');
            if ((tab == 'polices') || (tab == 'produits')) {
                $("#" + tab).html(response);
            }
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

function enregistrer_police() {

    var date_saisie = $("#date_saisie").val();
    var date_adhesion = $("#date_adhesion").val();
    var date_effet = $("#date_effet").val();
    var date_echeance = $("#date_echeance").val();
    var numcli = $("#numcli").val();

    if (numcli == '0') {
        var client = $("#client_select").val();
    } else {
        if ($('#select_autre_client').is(':checked')) {
            var client = $("#client_select").val();
        } else {
            var client = $("#numcli").val();
        }
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ((client.replace(/\s+/g, '') == '0') || (client.replace(/\s+/g, '') == '')) {
        $("#client_select").focus();
        $('html, body').animate({ scrollTop: $('#client_select').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le client svp.</font>'
        })
        return;
    }

    if (date_saisie.replace(/\s+/g, '') == '') {
        $("#date_saisie").focus();
        $('html, body').animate({ scrollTop: $('#date_saisie').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date de saisie svp.</font>'
        })
        return;
    }

    if (date_adhesion.replace(/\s+/g, '') == '') {
        $("#date_adhesion").focus();
        $('html, body').animate({ scrollTop: $('#date_adhesion').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date d\'adhésion svp.</font>'
        })
        return;
    }

    if (date_effet.replace(/\s+/g, '') == '') {
        $("#date_effet").focus();
        $('html, body').animate({ scrollTop: $('#date_effet').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date d\'effet svp.</font>'
        })
        return;
    }

    if (date_echeance.replace(/\s+/g, '') == '') {
        $("#date_echeance").focus();
        $('html, body').animate({ scrollTop: $('#date_echeance').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date d\'échéance svp.</font>'
        })
        return;
    }

    if (date_adhesion < date_effet) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La date d\'adhésion doit forcément être supérieure ou égale à la date d\'effet.<br> Revoyez les dates saisies svp.</font>'
        })
        return;
    }

    if (date_effet >= date_echeance) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La date d\'échéance doit forcément être supérieure à la date d\'effet.<br> Revoyez les dates saisies svp.</font>'
        })
        return;
    }


    $("#btn_enregistre_police").hide(100);
    var url = $("#action_enregistrer_police").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'date_saisie': date_saisie,
            'date_adhesion': date_adhesion,
            'date_effet': date_effet,
            'date_echeance': date_echeance,
            'client': client
        },
        type: 'post',
        success: function(response) {
            $('#div_retour').html(response);
            $("#btn_enregistre_police").show(100);
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">La police a été créée avec succès. La création de ses produits peut se faire.</font>'
            })
            $("#tab_produits")[0].click();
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

function modifier_police() {

    var date_saisie = $("#date_saisie").val();
    var date_adhesion = $("#date_adhesion").val();
    var date_effet = $("#date_effet").val();
    var date_echeance = $("#date_echeance").val();
    var police_modif = $("#police_modif").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ((police_modif.replace(/\s+/g, '') == '')) {
        $("#client_select").focus();
        $('html, body').animate({ scrollTop: $('#client_select').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Pour modifier les dates d\'une police, sélectionnez le client d\'abord dans la rubrique client.</font>'
        })
        return;
    }

    if (date_saisie.replace(/\s+/g, '') == '') {
        $("#date_saisie").focus();
        $('html, body').animate({ scrollTop: $('#date_saisie').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date de saisie svp.</font>'
        })
        return;
    }

    if (date_adhesion.replace(/\s+/g, '') == '') {
        $("#date_adhesion").focus();
        $('html, body').animate({ scrollTop: $('#date_adhesion').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date d\'adhésion svp.</font>'
        })
        return;
    }

    if (date_effet.replace(/\s+/g, '') == '') {
        $("#date_effet").focus();
        $('html, body').animate({ scrollTop: $('#date_effet').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date d\'effet svp.</font>'
        })
        return;
    }

    if (date_echeance.replace(/\s+/g, '') == '') {
        $("#date_echeance").focus();
        $('html, body').animate({ scrollTop: $('#date_echeance').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date d\'échéance svp.</font>'
        })
        return;
    }

    if (date_adhesion < date_effet) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La date d\'adhésion doit forcément être supérieure ou égale à la date d\'effet.<br> Revoyez les dates saisies svp.</font>'
        })
        return;
    }

    if (date_effet >= date_echeance) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La date d\'échéance doit forcément être supérieure à la date d\'effet.<br> Revoyez les dates saisies svp.</font>'
        })
        return;
    }


    $("#btn_modifie_police").hide(100);
    var url = $("#action_modifier_police").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'date_saisie': date_saisie,
            'date_adhesion': date_adhesion,
            'date_effet': date_effet,
            'date_echeance': date_echeance,
            'police_modif': police_modif
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#btn_modifie_police").show(100);
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">La police a été modifiée avec succès.</font>'
            })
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

function enregistrer_produit() {

    var libelle_produit = $("#libelle_produit").val();
    var cotisation = $("#cotisation").val();
    var cout_enfant_supplementaire = $("#cout_enfant_supplementaire").val();
    var age_maxi = $("#age_maxi").val();
    var plafond_famille = $("#plafond_famille").val();
    var plafond_individuel = $("#plafond_individuel").val();
    var branche = $("#branche").val();
    var niveau = $("#niveau").val();

    if (numcli == '0') {
        var client = $("#client_select").val();
    } else {
        if ($('#select_autre_client').is(':checked')) {
            var client = $("#client_select").val();
        } else {
            var client = $("#numcli").val();
        }
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (client.replace(/\s+/g, '') == '0') {
        $("#select_autre_client").focus();
        $('html, body').animate({ scrollTop: $('#select_autre_client').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le client svp.</font>'
        })
        return;
    }

    if (libelle_produit.replace(/\s+/g, '') == '') {
        $("#libelle_produit").focus();
        $('html, body').animate({ scrollTop: $('#libelle_produit').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le libellé du produit svp.</font>'
        })
        return;
    }

    if ((cotisation.replace(/\s+/g, '') == '') || (cotisation.replace(/\s+/g, '') <= 0)) {
        $("#cotisation").focus();
        $('html, body').animate({ scrollTop: $('#cotisation').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la cotisation svp.<br>La cotisation doit être numérique et supérieure à 0.</font>'
        })
        return;
    }

    if ((cout_enfant_supplementaire.replace(/\s+/g, '') == '') || (cout_enfant_supplementaire.replace(/\s+/g, '') <= 0)) {
        $("#cout_enfant_supplementaire").focus();
        $('html, body').animate({ scrollTop: $('#cout_enfant_supplementaire').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le coût pour un enfant supplémentaire svp.<br>Le coût pour un enfant supplémentaire doit être numérique et supérieur à 0.</font>'
        })
        return;
    }

    if ((age_maxi.replace(/\s+/g, '') == '') || ((age_maxi.length > 3)) || (age_maxi.replace(/\s+/g, '') <= 0)) {
        $("#age_maxi").focus();
        $('html, body').animate({ scrollTop: $('#age_maxi').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez l\'âge maxi svp.<br>L\'âge maxi doit être numérique, supérieur à 0 et ne doit pas dépasser 3 chiffres.</font>'
        })
        return;
    }

    if ((plafond_famille.replace(/\s+/g, '') == '') || (plafond_famille.replace(/\s+/g, '') <= 0)) {
        $("#plafond_famille").focus();
        $('html, body').animate({ scrollTop: $('#plafond_famille').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le plafond par famille svp.<br>Le plafond doit être numérique et supérieur à 0.</font>'
        })
        return;
    }

    if ((plafond_individuel.replace(/\s+/g, '') == '') || (plafond_individuel.replace(/\s+/g, '') <= 0)) {
        $("#plafond_individuel").focus();
        $('html, body').animate({ scrollTop: $('#plafond_individuel').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le plafond individuel svp.<br>Le plafond doit être numérique et supérieur à 0.</font>'
        })
        return;
    }

    if (niveau.replace(/\s+/g, '') == '0') {
        $("#niveau").focus();
        $('html, body').animate({ scrollTop: $('#niveau').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le niveau du produit svp.</font>'
        })
        return;
    }

    $("#boutons").hide(100);
    var url = $("#action_enregistrer_produit").val();
    $("#div_tableau_porduits").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'libelle_produit': libelle_produit,
            'cotisation': cotisation,
            'cout_enfant_supplementaire': cout_enfant_supplementaire,
            'age_maxi': age_maxi,
            'plafond_famille': plafond_famille,
            'plafond_individuel': plafond_individuel,
            'branche': branche,
            'niveau': niveau,
            'client': client
        },
        type: 'post',
        success: function(response) {
            $('#div_tableau_porduits').html(response);
            $("#boutons").show(100);
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le produit a été ajouté avec succès.</font>'
            })
            $("#tab_produits")[0].click();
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

function les_produits_du_client() {
    if ($("#numcli_apres_parametrage").val() == "") {
        client_select = $("#client_select").val();
    } else {
        client_select = $("#numcli_apres_parametrage").val();
    }

    var url = $("#action_affiche_les_produits_du_client").val();
    $.ajax({
        url: url,
        data: { 'client_select': client_select },
        type: 'post',
        success: function(response) {
            $(".div_tableau_porduits").show(15);
            $('.div_tableau_porduits').html(response);
            $("#numcli_apres_parametrage").val("");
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

function parametrage_carte(codprod, libprod, numniv) {
    var url = $("#action_parametrage_carte").val();
    $("#tab_parametrages_cartes")[0].click();

    $.ajax({
        url: url,
        data: {
            'codprod': codprod,
            'libprod': libprod,
            'numniv': numniv,
        },
        type: 'post',
        success: function(response) {
            $('#parametrages_cartes').html(response);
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

function gestion_avenant(codprod, libprod, numniv) {
    var url = $("#action_gestion_avenant").val();
    $("#tab_avenants")[0].click();
    $.ajax({
        url: url,
        data: {
            'codprod': codprod,
            'libprod': libprod,
            'numniv': numniv,
        },
        type: 'post',
        success: function(response) {
            $('#avenants').html(response);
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

function enregistrer_parametrage_garanties_produit() {
    var donnees_tableau = [];
    var codprod = $("#codprod").val();
    var autorise_enregistrement = "non";

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    for (var i = 1; i <= $("#nombre_lignes").val(); i++) {

        // CONTROLE DES VALEURS SAISIES
        if (($("#tauxpol_" + i).val() != '') || ($("#tauxpub_" + i).val() != '') || ($("#tauxcomp_" + i).val() != '') || ($("#carence_" + i).val() != '') || ($("#plafond_" + i).val() != '')) {

            if (($("#tauxpol_" + i).val().replace(/\s+/g, '') == '') || ($("#tauxpol_" + i).val().replace(/\s+/g, '') < 0) || ($("#tauxpol_" + i).val().length > 3)) {
                $("#tauxpol_" + i).focus();
                $('html, body').animate({ scrollTop: $("#tauxpol_" + i).position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez le taux au privé pour la garantie ' + $("#libtypgar_" + i).val() + ' svp. <br> Le taux doit être un numérique positif à 3 chiffres maximum.</font>'
                })
                return;
            }

            if (($("#tauxpub_" + i).val().replace(/\s+/g, '') == '') || ($("#tauxpub_" + i).val().replace(/\s+/g, '') < 0) || ($("#tauxpub_" + i).val().length > 3)) {
                $("#tauxpub_" + i).focus();
                $('html, body').animate({ scrollTop: $("#tauxpub_" + i).position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez le taux au public pour la garantie ' + $("#libtypgar_" + i).val() + ' svp. <br> Le taux doit être un numérique positif à 3 chiffres maximum.</font>'
                })
                return;
            }

            if ((($("#tauxcomp_" + i).val().replace(/\s+/g, '') == '') || ($("#tauxcomp_" + i).val().replace(/\s+/g, '') < 0) || ($("#tauxcomp_" + i).val().length > 3)) && ($("#libtypgar_" + i).val() == 'PHARMACIE')) {
                $("#tauxcomp_" + i).focus();
                $('html, body').animate({ scrollTop: $("#tauxcomp_" + i).position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez le taux en complémentaire pour la garantie ' + $("#libtypgar_" + i).val() + ' svp. <br> Le taux doit être un numérique positif à 3 chiffres maximum.</font>'
                })
                return;
            }

            if (($("#carence_" + i).val().replace(/\s+/g, '') == '') || ($("#carence_" + i).val().replace(/\s+/g, '') < 0) || ($("#carence_" + i).val().length > 2)) {
                $("#carence_" + i).focus();
                $('html, body').animate({ scrollTop: $("#carence_" + i).position().top }, 500);
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Saisissez le délai de carence (en mois) pour la garantie ' + $("#libtypgar_" + i).val() + ' svp. <br> Le délai de carence doit être un numérique positif à 2 chiffres maximum.</font>'
                })
                return;
            }

            // if (($("#plafond_" + i).val().replace(/\s+/g, '') == '') || ($("#plafond_" + i).val().replace(/\s+/g, '') < 0)) {
            //     $("#plafond_" + i).focus();
            //     $('html, body').animate({ scrollTop: $("#plafond_" + i).position().top }, 500);
            //     Toast.fire({
            //         icon: 'error',
            //         title: '<font style="font-size: 10pt; color: #073460">Saisissez le plafond pour la garantie ' + $("#libtypgar_" + i).val() + ' svp. <br> Le plafond doit être un numérique positif.</font>'
            //     })
            //     return;
            // }
            autorise_enregistrement = "oui";
        }
        // FIN CONTROLE DES VALEURS SAISIES

        var donnees = {
            codtypgar: $("#codtypgar_" + i).val(),
            tauxpol: $("#tauxpol_" + i).val(),
            tauxpub: $("#tauxpub_" + i).val(),
            tauxcomp: $("#tauxcomp_" + i).val(),
            carence: $("#carence_" + i).val(),
            plafond: $("#plafond_" + i).val()
        };
        donnees_tableau.push(donnees);
    }

    if (autorise_enregistrement == 'non') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Pour enregistrer le paramétrage des cartes de ce produit, vous devez renseigner au moins une ligne de garantie.</font>'
        })
        return;
    }

    var url = $("#action_enregistrer_garanties_produit").val();
    $.ajax({
        url: url,
        data: {
            'donnees_tableau': donnees_tableau,
            'codprod': codprod
        },
        type: 'post',
        success: function(response) {
            $('#parametrages_cartes').html(response);

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
            })
            $("#tab_produits")[0].click();
            $("#numcli_apres_parametrage").val(client_select);
            les_produits_du_client();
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

function revenir_au_produit() {
    $("#tab_produits")[0].click();
    $("#numcli_apres_parametrage").val(client_select);
    les_produits_du_client();
}

function enregistrer_avenant() {

    var type_avenant = $("#type_avenant").val();
    var actif = $("#actif").val();
    var date_effet = $("#date_effet").val();
    var date_echeance = $("#date_echeance").val();
    var codprod = $("#codprod").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (type_avenant.replace(/\s+/g, '') == '0') {
        $("#type_avenant").focus();
        $('html, body').animate({ scrollTop: $('#type_avenant').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le type d\'avenant svp.</font>'
        })
        return;
    }

    if (date_effet.replace(/\s+/g, '') == '') {
        $("#date_effet").focus();
        $('html, body').animate({ scrollTop: $('#date_effet').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date d\'effet svp.</font>'
        })
        return;
    }

    if (date_echeance.replace(/\s+/g, '') == '') {
        $("#date_echeance").focus();
        $('html, body').animate({ scrollTop: $('#date_echeance').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date d\'échéance svp.</font>'
        })
        return;
    }

    if (date_effet.replace(/\s+/g, '') >= date_echeance.replace(/\s+/g, '')) {
        $("#date_effet").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Vérifiez la date d\'effet ou la date d\'échéance svp.<br>La date d\'effet doit être inférieure à la date d\'échéance.</font>'
        })
        return;
    }

    $("#boutons").hide(100);
    var url = $("#action_enregistrer_avenant").val();
    $("#div_tableau_avenant").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'type_avenant': type_avenant,
            'actif': actif,
            'date_effet': date_effet,
            'date_echeance': date_echeance,
            'codprod': codprod
        },
        type: 'post',
        success: function(response) {
            $('#div_tableau_avenant').html(response);
            $("#boutons").show(100);
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">L\'avenant a été créé avec succès.</font>'
            })

            $("#type_avenant").val(0);
            $("#actif").val(1);
            $("#date_effet").val('');
            $("#date_echeance").val('');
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

function enregistrer_adherent() {
    console.log('DEBUG: enregistrer_adherent() DEMARRE');
    console.log('DEBUG: fichier_carte_ant_assur existe?', $('#fichier_carte_ant_assur').length, 'fichier_prelevement existe?', $('#fichier_prelevement').length);

    var nom = $("#nom").val();
    var prenoms = $("#prenoms").val();
    var status_adherent = $("#status_adherent").val();
    var apporteur = $("#apporteur").val();
    var profession = $("#profession").val();
    var residence = $("#residence").val();
    var tel = $("#tel").val();
    var email = $("#email").val();
    var date_adhesion = $("#date_adhesion").val();
    var date_incorporation = $("#date_incorporation").val();
    var codprod = $("#codprod").val();
    var sexe = $("#sexe").val();
    var datenais = $("#datenais").val();
    var lieunaiss = $("#lieunaiss").val();
    var filiation = $("#filiation").val();
    var prime_de_base = $("#prime_de_base").val();
    var prime_a_prelever = $("#prime_a_prelever").val();
    var mode_prelevement = $("#mode_prelevement").val();
    var type_tarification = $("#type_tarification").val();
    var prime_acpci = $("#prime_acpci").val();
    var plafond_pharmacie = $("#plafond_pharmacie").val();
    var prime_individuel_accident = $("#prime_individuel_accident").val();
    var date_individuel_accident = $("#date_individuel_accident").val();
    var matricule_cnam = $("#matricule_cnam").val();
    var polrempl = $("#polrempl").val();
    var produit_souscrit_confort_genere = '0';

    if ($('#preleve_solde').is(':checked')) {
        var matricule_solde = $("#matricule_solde").val();
    } else {
        var matricule_solde = "";
    }

    if ($('#adherent_deja_assure').is(':checked')) {
        var replik = 1;
    } else {
        var replik = 0;
    }

    if ($('#preleve_banque').is(':checked')) {
        var code_guichet = $("#code_guichet").val();
        var num_compte = $("#num_compte").val();
        var cle_rib = $("#cle_rib").val();
        var banque = $("#banque").val();
    } else {
        var code_guichet = "";
        var num_compte = "";
        var cle_rib = "";
        var banque = "";
    }

    if ($('#checkbox_pathologie_chronique').is(':checked')) {
        var taux_majoration = $("#taux_majoration").val();
        var pathologie_chronique = $("#pathologie_chronique").val();
        var accord_majoration = $("#accord_majoration").val();
        var date_declaration = $("#date_declaration").val();
        var date_annulation = $("#date_annulation").val();
    } else {
        var taux_majoration = "";
        var pathologie_chronique = "";
        var accord_majoration = "";
        var date_declaration = "";
        var date_annulation = "";
    }

    if ($('#majore_prime').is(':checked')) {
        var montant_pathologie = $("#montant_pathologie").val();
        var montant_autre = $("#montant_autre").val();
        var motif_majoration = $("#motif_majoration").val();
    } else {
        var montant_pathologie = "";
        var montant_autre = "";
        var motif_majoration = "";
        var taux_majoration = "";
        var pathologie_chronique = "";
        var accord_majoration = "";
        var date_declaration = "";
        var date_annulation = "";
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (nom.replace(/\s+/g, '') == '') {
        $("#nom").focus();
        $('html, body').animate({ scrollTop: $('#nom').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le nom de l\'assuré svp.</font>'
        })
        return;
    }

    if (prenoms.replace(/\s+/g, '') == '') {
        $("#prenoms").focus();
        $('html, body').animate({ scrollTop: $('#prenoms').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le prénom de l\'assuré svp.</font>'
        })
        return;
    }

    if (apporteur.replace(/\s+/g, '') == '0') {
        $("#apporteur").focus();
        $('html, body').animate({ scrollTop: $('#apporteur').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez l\'apporteur svp.</font>'
        })
        return;
    }

    if (profession.replace(/\s+/g, '') == '') {
        $("#profession").focus();
        $('html, body').animate({ scrollTop: $('#profession').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la profession de l\'assuré svp.</font>'
        })
        return;
    }

    if (residence.replace(/\s+/g, '') == '') {
        $("#residence").focus();
        $('html, body').animate({ scrollTop: $('#residence').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la résidence de l\'assuré svp.</font>'
        })
        return;
    }

    if ((tel.replace(/\s+/g, '') == '') || (isNaN(tel.replace(/\s+/g, ''))) || (tel.replace(/\s+/g, '').length != 10) || (tel.replace(/\s+/g, '') < 0)) {
        $("#tel").focus();
        $('html, body').animate({ scrollTop: $('#tel').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le contact de l\'assuré svp.<br>Le contact doit être un numérique positif à 10 chiffres.</font>'
        })
        return;
    }

    if (date_adhesion.replace(/\s+/g, '') == '') {
        $("#date_adhesion").focus();
        $('html, body').animate({ scrollTop: $('#date_adhesion').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date d\'adhésion svp.</font>'
        })
        return;
    }

    if ((codprod.replace(/\s+/g, '') == '0') || (codprod.replace(/\s+/g, '') == '')) {
        $("#produit_souscrit").focus();
        $('html, body').animate({ scrollTop: $('#produit_souscrit').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le produit souscrit svp.</font>'
        })
        return;
    }

    if (sexe.replace(/\s+/g, '') == '0') {
        $("#sexe").focus();
        $('html, body').animate({ scrollTop: $('#sexe').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le sexe de l\'assuré svp.</font>'
        })
        return;
    }

    if (datenais.replace(/\s+/g, '') == '') {
        $("#datenais").focus();
        $('html, body').animate({ scrollTop: $('#datenais').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date de naissance svp.</font>'
        })
        return;
    }

    if (lieunaiss.replace(/\s+/g, '') == '') {
        $("#lieunaiss").focus();
        $('html, body').animate({ scrollTop: $('#lieunaiss').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le lieu de naissance svp.</font>'
        })
        return;
    }

    if (mode_prelevement.replace(/\s+/g, '') == '0') {
        $("#mode_prelevement").focus();
        $('html, body').animate({ scrollTop: $('#mode_prelevement').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le mode de prélèvement svp.</font>'
        })
        return;
    }

    if (type_tarification.replace(/\s+/g, '') == '0') {
        $("#type_tarification").focus();
        $('html, body').animate({ scrollTop: $('#type_tarification').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le type de tarification svp.</font>'
        })
        return;
    }

    if (plafond_pharmacie.replace(/\s+/g, '') == '') {
        $("#plafond_pharmacie").focus();
        $('html, body').animate({ scrollTop: $('#plafond_pharmacie').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le plafond mensuel en pharmacie svp.</font>'
        })
        return;
    }

    if ($('#generer_famille_confort').is(':checked')) {
        produit_souscrit_confort_genere = $("#produit_souscrit_confort_genere").val();
        if (produit_souscrit_confort_genere.replace(/\s+/g, '') == '0') {
            $("#produit_souscrit_confort_genere").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le produit confort svp.</font>'
            })
            return;
        }
    }

    // Sauvegarder les fichiers PDF avant de masquer le formulaire
    var fichier_carte_ant_assur_sauvegarde = ($('#fichier_carte_ant_assur')[0] && $('#fichier_carte_ant_assur')[0].files.length > 0) ? $('#fichier_carte_ant_assur')[0].files[0] : null;
    var fichier_prelevement_sauvegarde = ($('#fichier_prelevement')[0] && $('#fichier_prelevement')[0].files.length > 0) ? $('#fichier_prelevement')[0].files[0] : null;
    console.log('DEBUG FICHIERS AVANT AJAX:', 'carte_ant_assur=', fichier_carte_ant_assur_sauvegarde, 'prelevement=', fichier_prelevement_sauvegarde);

    // Wills
    $("#boutons").hide(100);
    var url = $("#action_enregistrer_adherent").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'nom': nom,
            'prenoms': prenoms,
            'status_adherent': status_adherent,
            'apporteur': apporteur,
            'profession': profession,
            'residence': residence,
            'residence': residence,
            'tel': tel,
            'email': email,
            'date_adhesion': date_adhesion,
            'date_incorporation': date_incorporation,
            'codprod': codprod,
            'sexe': sexe,
            'datenais': datenais,
            'lieunaiss': lieunaiss,
            'replik': replik,
            'filiation': filiation,
            'prime_a_prelever': prime_a_prelever,
            'mode_prelevement': mode_prelevement,
            'type_tarification': type_tarification,
            'prime_acpci': prime_acpci,
            'plafond_pharmacie': plafond_pharmacie,
            'prime_individuel_accident': prime_individuel_accident,
            'date_individuel_accident': date_individuel_accident,
            'matricule_solde': matricule_solde,
            'code_guichet': code_guichet,
            'num_compte': num_compte,
            'cle_rib': cle_rib,
            'banque': banque,
            'taux_majoration': taux_majoration,
            'pathologie_chronique': pathologie_chronique,
            'accord_majoration': accord_majoration,
            'date_declaration': date_declaration,
            'date_annulation': date_annulation,
            'montant_pathologie': montant_pathologie,
            'montant_autre': montant_autre,
            'motif_majoration': motif_majoration,
            'prime_de_base': prime_de_base,
            'matricule_cnam': matricule_cnam,
            'polrempl': polrempl,
            'produit_souscrit_confort_genere': produit_souscrit_confort_genere
        },
        type: 'post',
        success: function(response) {
            $('#div_retour').html(response);
            $('#div_infos_adherent_principal').hide(100);
            $('#retour_numfam').html('Famille de base : ' + $('#numfam_cree').val());
            $('#retour_matricule').html($('#matricule_cree').val());

            if ($('#numfam_confort_cree').val()) {
                $('#retour_numfam_confort').html('Famille confort : ' + $('#numfam_confort_cree').val());
                $('#retour_matricule_confort').html($('#matricule_confort_cree').val());
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);
            $(".retour_creation_adherent").show(100);
            $('#div_btn_creer_beneficiaire').show(250);
            $('#btn_creer_beneficiaire').attr('onclick', "nouveau_beneficiaire('" + $('#matricule_cree').val() + "', '2','" + $('#numfam_cree').val() + "')");

            // MISE EN LIGNE DE LA PHOTO S'IL Y EN A
            if ($('#photo_1').val()) {
                upload_image($('#matricule_cree').val());
            }

            if (($('#photo_1').val()) && ($('#numfam_confort_cree').val())) {
                upload_image($('#matricule_confort_cree').val());
            }

            // MISE EN LIGNE DES DOCUMENTS PDF (CARTE ANCIEN ASSUREUR & PRELEVEMENT)
            console.log('DEBUG DANS SUCCESS: carte=', fichier_carte_ant_assur_sauvegarde, 'prelevement=', fichier_prelevement_sauvegarde, 'matricule=', $('#matricule_cree').val(), 'numfam=', $('#numfam_cree').val());
            if (fichier_carte_ant_assur_sauvegarde) {
                upload_documents_creation_famille($('#matricule_cree').val(), $('#numfam_cree').val(), 'carte_ant_assur', fichier_carte_ant_assur_sauvegarde);
            }
            if (fichier_prelevement_sauvegarde) {
                upload_documents_creation_famille($('#matricule_cree').val(), $('#numfam_cree').val(), 'prelevement', fichier_prelevement_sauvegarde);
            }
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

function selectionne_img(param) {
    div_img = "div_" + param;
    $("#" + param)[0].click();
}

function loadFile(event) {
    var output = document.getElementById(div_img);
    output.src = URL.createObjectURL(event.target.files[0]);
    output.onload = function() {
        URL.revokeObjectURL(output.src)
    }
};

function upload_image(matricule) {
    if (matricule == '') { return; }
    // Créer un objet FormData
    var formData = new FormData();
    // Récupérer le fichier photo_1
    var photo_1 = $('#photo_1')[0].files[0];
    // Ajouter le fichier au FormData
    formData.append('photo_1', photo_1);
    formData.append('matricule', matricule);
    var url = $("#action_upload_image").val();
    $.ajax({
        url: url,
        data: formData,
        type: 'POST',
        contentType: false,
        cache: false,
        processData: false,
        success: function(response) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">' + response + '</font>'
            })
        },
        error: function(xhr, textStatus, errorThrown) {
            // Gérer les erreurs
            if (xhr.status == 404) {
                alert('Erreur 404: Ressource non trouvée.');
            } else {
                alert('Erreur serveur, veuillez recharger la page svp.');
            }
        }
    });
}

function upload_documents_creation_famille(matricule, numfam, type_doc, fichier) {
    console.log('DEBUG upload_documents_creation_famille APPELE:', 'matricule=', matricule, 'numfam=', numfam, 'type_doc=', type_doc, 'fichier=', fichier);
    if (matricule == '' || numfam == '' || !fichier) { console.log('DEBUG: SORTIE PREMATUREE'); return; }
    var formData = new FormData();
    formData.append('matricule', matricule);
    formData.append('numfam', numfam);
    formData.append('type_doc', type_doc);
    formData.append('fichier_document', fichier);

    var url = $("#action_upload_documents_creation_famille").val();
    console.log('DEBUG URL upload:', url);
    $.ajax({
        url: url,
        data: formData,
        type: 'POST',
        contentType: false,
        cache: false,
        processData: false,
        success: function(response) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            if (response == 'ok') {
                var label = (type_doc == 'carte_ant_assur') ? 'Carte ancien assureur' : 'Document de prélèvement';
                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">' + label + ' uploadé avec succès.</font>'
                })
            } else {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + response + '</font>'
                })
            }
        },
        error: function(xhr, textStatus, errorThrown) {
            alert('Erreur serveur lors de l\'upload du document.');
        }
    });
}

function selectionne_img_famille(param) {
    div_img = "div_" + param;
    $("#" + param)[0].click();
}

function upload_image_famille(matricule) {
    if (matricule == '') { return; }
    // Créer un objet FormData
    var formData = new FormData();
    // Récupérer le fichier photo_1
    var photo_1 = $('#photo_' + matricule)[0].files[0];
    // Ajouter le fichier au FormData
    formData.append('photo_1', photo_1);
    formData.append('matricule', matricule);
    var url = $("#action_upload_image").val();
    $.ajax({
        url: url,
        data: formData,
        type: 'POST',
        contentType: false,
        cache: false,
        processData: false,
        success: function(response) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">' + response + '</font>'
            })
        },
        error: function(xhr, textStatus, errorThrown) {
            // Gérer les erreurs
            if (xhr.status == 404) {
                alert('Erreur 404: Ressource non trouvée.');
            } else {
                alert('Erreur serveur, veuillez recharger la page svp.');
            }
        }
    });
}

function selectionne_img_beneficiaire(param) {
    div_img = "div_" + param;
    $("#" + param)[0].click();
}

function upload_image_beneficiaire(matricule) {
    if (matricule == '') { return; }
    // Créer un objet FormData
    var formData = new FormData();
    // Récupérer le fichier photo_1
    var photo_1 = $('#photo_' + matricule + '_beneficiaire')[0].files[0];
    // Ajouter le fichier au FormData
    formData.append('photo_1', photo_1);
    formData.append('matricule', matricule);
    var url = $("#action_upload_image").val();
    $.ajax({
        url: url,
        data: formData,
        type: 'POST',
        contentType: false,
        cache: false,
        processData: false,
        success: function(response) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">' + response + '</font>'
            })
        },
        error: function(xhr, textStatus, errorThrown) {
            // Gérer les erreurs
            if (xhr.status == 404) {
                alert('Erreur 404: Ressource non trouvée.');
            } else {
                alert('Erreur serveur, veuillez recharger la page svp.');
            }
        }
    });
}

function recherche_assure(page, categorie_recherche) {
    var numfam = $("#numfam_recherche").val();
    var matricule = $("#matricule").val();
    var nom = $("#nom").val();
    var type_recherche = '';
    var terme_recherche = '';

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numfam.replace(/\s+/g, '') != '') {
        var type_recherche = 'numfam';
        var terme_recherche = numfam;
    }

    if (matricule.replace(/\s+/g, '') != '') {
        var type_recherche = 'matricule';
        var terme_recherche = matricule;
    }

    if (nom.replace(/\s+/g, '') != '') {
        var type_recherche = 'nom';
        var terme_recherche = nom;
    }

    if (type_recherche.replace(/\s+/g, '') == '') {
        $("#div_retour").html('');
        $('html, body').animate({ scrollTop: $('#familles_existantes').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez un champ selon l\'information que vous avez.</font>'
        })
        return;
    }

    $("#boutons").hide(150);
    $("#ouvre_canvas_recherche")[0].click();
    $("#offcanvas_universel").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_recherche_assure").val();

    $.ajax({
        url: url,
        data: { 'type_recherche': type_recherche, 'terme_recherche': terme_recherche, 'page': page },
        type: 'post',
        success: function(response) {
            $("#offcanvas_universel").html(response);
            $("#boutons").show(150);
            return;
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function affiche_toutes_informations_famille_assure(numfam) {
    if (!numfam) { return; }
    $("#btn_ferme_offcanvas")[0].click();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#mode_gestion_electronique").val() == "1" ? $("#action_affiche_toutes_informations_famille_assure_gestion_electronique").val() : $("#action_affiche_toutes_informations_famille_assure").val();
    // var url = $("#action_affiche_toutes_informations_famille_assure").val();
    $.ajax({
        url: url,
        data: { 'numfam': numfam },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function afficher_les_prelements_assure(numfam) {
    if (!numfam) { return; }
    $("#btn_ferme_offcanvas")[0].click();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_afficher_les_prelements_assure").val();
    $.ajax({
        url: url,
        data: { 'numfam': numfam },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

// function affiche_informations_beneficiaire(matricule, confort, matricule_confort_adherent) {
//     $("#titre_modal_historique").html('<div style="border-radius: 5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); text-align: center;" class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> INFORMATION DU MEMBRE [ <span style="color: red; font-weight: bold;">' + matricule + '</span> ] </div>');
//     $("#btn_declenche_modal_universel_historique")[0].click();
//     $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
//     var url = $("#action_affiche_informations_beneficiaire").val();
//     $.ajax({
//         url: url,
//         data: { 'matricule': matricule, 'confort': confort, 'matricule_confort_adherent': matricule_confort_adherent },
//         type: 'post',
//         success: function(response) {
//             $("#body_modal_historique").html(response);
//             return;
//         },
//         statusCode: {
//             404: function() {
//                 alert('Erreur serveur.');
//                 return;
//             }
//         },
//         error: function(x, xs, xt) {
//             alert('Erreur serveur, veuillez recharger la page svp.');
//             return;
//         }
//     });
// }

function affiche_informations_beneficiaire(matricule, confort, matricule_confort_adherent) {
    $("#titre_modal_historique").html('<div style="border-radius: 5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); text-align: center;" class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> INFORMATION DU MEMBRE [ <span style="color: red; font-weight: bold;">' + matricule + '</span> ] </div>');
    $("#btn_declenche_modal_universel_historique")[0].click();
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_affiche_informations_beneficiaire").val();
    $.ajax({
        url: url,
        data: { 'matricule': matricule, 'confort': confort, 'matricule_confort_adherent': matricule_confort_adherent, 'mode_gestion_electronique': $('#mode_gestion_electronique').val() || 0 },
        type: 'post',
        success: function(response) {
            $("#body_modal_historique").html(response);
            return;
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function modifie_beneficiaire(matricule) {

    var nom = $("#nom_beneficiaire").val();
    var prenoms = $("#prenoms_beneficiaire").val();
    var datenais = $("#datenais_beneficiaire").val();
    var lieunaiss = $("#lieu_beneficiaire").val();
    var profession = $("#profession_beneficiaire").val();
    var sexe = $("#sexe_beneficiaire").val();
    var filiation = $("#filiation_beneficiaire").val();
    var date_certificat_frequentataion = $("#date_certificat_frequentataion_beneficiaire").val();
    var date_certificat_tutelle = $("#date_certificat_tutelle_beneficiaire").val();
    var date_suspension = $("#date_suspension_beneficiaire").val();
    var date_retrait = $("#date_retrait_beneficiaire").val();
    var motif_suspension = $("#motif_suspension_beneficiaire").val();
    var motif_retrait = $("#motif_retrait_beneficiaire").val();
    var matricule_cnam = $("#matricule_cnam_beneficiaire").val();
    var matricule_confort = $("#matricule_confort_beneficiaire").val();
    var plafond_mensuel_individuel = $("#plafond_mensuel_individuel_beneficiaire").val();
    var plafond_annuel_individuel = $("#plafond_annuel_individuel_beneficiaire").val();
    var plafond_annuel_famille = $("#plafond_annuel_famille_beneficiaire").val();
    var type_tarification = $("#type_tarification_beneficiaire").val();
    var taux_majoration = $("#taux_majoration_beneficiaire").val();
    var accord_majoration = $("#accord_majoration_beneficiaire").val();
    var date_declaration = $("#date_declaration_beneficiaire").val();
    var date_annulation = $("#date_annulation_beneficiaire").val();
    var pathologie_chronique = $("#pathologie_chronique_beneficiaire").val();
    var medicaments_delacres = $("#medicaments_delacres_beneficiaire").val();
    var medicaments_interdits = $("#medicaments_interdits_beneficiaire").val();
    var motif_interdiction = $("#motif_interdiction_beneficiaire").val();
    var motif_majoration_beneficiaire = $("#motif_majoration_beneficiaire").val();
    var plafond_mensuel_famille_beneficiaire = $("#plafond_mensuel_famille_beneficiaire").val();
    var numfam = $("#numfam_beneficiaire").val();
    var produit_souscrit_beneficiaire = $("#produit_souscrit_beneficiaire").val();
    var date_incorpor_modif_benef = $("#date_incorpor_modif_benef").val();
    var date_edition_carte = $("#date_edition_carte").val();
    var date_remise_carte = $("#date_remise_carte").val();
    var carte = "";
    var confort = "";


    $("#div_msg_erreur").hide(100);
    $("#div_msg_erreur").html("");

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ($("#checkbox_carte_editee_beneficiaire").is(':checked')) { carte = 1; } else {
        carte = 0;
    }

    if ($("#checkbox_confort").is(':checked')) { confort = 1; } else {
        confort = 0;
    }

    if (nom.replace(/\s+/g, '') == '') {
        $("#nom_beneficiaire").focus();
        $("#nom_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("<div class='alert alert-danger alert-dismissible' role='alert'>Renseignez le nom de l'assuré svp.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>");
        return;
    }

    if (prenoms.replace(/\s+/g, '') == '') {
        $("#prenoms_beneficiaire").focus();
        $("#prenoms_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("<div class='alert alert-danger alert-dismissible' role='alert'>Renseignez le prénom de l'assuré svp.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>");
        return;
    }

    if (datenais.replace(/\s+/g, '') == '') {
        $("#datenais_beneficiaire").focus();
        $("#datenais_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("<div class='alert alert-danger alert-dismissible' role='alert'>Renseignez la date de naissance de l'assuré svp.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>");
        return;
    }

    if (lieunaiss.replace(/\s+/g, '') == '') {
        $("#lieu_beneficiaire").focus();
        $("#lieu_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("<div class='alert alert-danger alert-dismissible' role='alert'>Renseignez le lieu de naissance de l'assuré svp.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>");
        return;
    }

    if (profession.replace(/\s+/g, '') == '') {
        $("#profession_beneficiaire").focus();
        $("#profession_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("<div class='alert alert-danger alert-dismissible' role='alert'>Renseignez la profession de l'assuré svp.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>");
        return;
    }

    if (sexe.replace(/\s+/g, '') == '0') {
        $("#sexe_beneficiaire").focus();
        $("#sexe_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("<div class='alert alert-danger alert-dismissible' role='alert'>Renseignez le sexe de l'assuré svp.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>");
        return;
    }

    if (filiation.replace(/\s+/g, '') == '0') {
        $("#filiation_beneficiaire").focus();
        $("#filiation_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("<div class='alert alert-danger alert-dismissible' role='alert'>Renseignez la filiation de l'assuré svp.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>");
        return;
    }

    if (date_incorpor_modif_benef.replace(/\s+/g, '') == '') {
        $("#date_incorpor_modif_benef").focus();
        $("#date_incorpor_modif_benef").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("<div class='alert alert-danger alert-dismissible' role='alert'>Renseignez la date d'incorporation svp.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>");
        return;
    }

    if ((date_suspension) && (motif_suspension.replace(/\s+/g, '') == '')) {
        $("#motif_suspension_beneficiaire").focus();
        $("#motif_suspension_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("<div class='alert alert-danger alert-dismissible' role='alert'>Renseignez le motif de suspension de l'assuré svp.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>");
        return;
    }

    if ((date_retrait) && (motif_retrait.replace(/\s+/g, '') == '')) {
        $("#motif_retrait_beneficiaire").focus();
        $("#motif_retrait_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("<div class='alert alert-danger alert-dismissible' role='alert'>Renseignez le motif de retrait de l'assuré svp.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>");
        return;
    }

    if ((confort == 1) && (matricule_confort == '')) {
        $("#matricule_confort_beneficiaire").focus();
        $("#matricule_confort_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("<div class='alert alert-danger alert-dismissible' role='alert'>Renseignez le matricule confort de l'assuré svp ou décochez confort.<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>");
        return;
    }

    $("#div_retour_beneficiaire").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#boutons_beneficiaire").hide(250);
    var url = $("#action_modifie_beneficiaire").val();
    $.ajax({
        url: url,
        data: {
            'nom': nom,
            'prenoms': prenoms,
            'datenais': datenais,
            'lieunaiss': lieunaiss,
            'profession': profession,
            'sexe': sexe,
            'filiation': filiation,
            'date_certificat_frequentataion': date_certificat_frequentataion,
            'date_certificat_tutelle': date_certificat_tutelle,
            'date_suspension': date_suspension,
            'date_retrait': date_retrait,
            'motif_suspension': motif_suspension,
            'motif_retrait': motif_retrait,
            'matricule_cnam': matricule_cnam,
            'matricule_confort': matricule_confort,
            'plafond_mensuel_individuel': plafond_mensuel_individuel,
            'plafond_annuel_individuel': plafond_annuel_individuel,
            'plafond_annuel_famille': plafond_annuel_famille,
            'plafond_mensuel_famille_beneficiaire': plafond_mensuel_famille_beneficiaire,
            'type_tarification': type_tarification,
            'taux_majoration': taux_majoration,
            'accord_majoration': accord_majoration,
            'date_declaration': date_declaration,
            'date_annulation': date_annulation,
            'pathologie_chronique': pathologie_chronique,
            'medicaments_delacres': medicaments_delacres,
            'medicaments_interdits': medicaments_interdits,
            'produit_souscrit_beneficiaire': produit_souscrit_beneficiaire,
            'carte': carte,
            'confort': confort,
            'motif_interdiction': motif_interdiction,
            'motif_majoration_beneficiaire': motif_majoration_beneficiaire,
            'date_incorpor_modif_benef': date_incorpor_modif_benef,
            'numfam': numfam,
            'date_edition_carte': date_edition_carte,
            'date_remise_carte': date_remise_carte,
            'matricule': matricule
        },
        type: 'post',
        success: function(response) {
            $("#div_retour_beneficiaire").html("");
            $("#boutons_beneficiaire").show(250);
            $("#btn_ferme_modal_historique")[0].click();
            affiche_toutes_informations_famille_assure(numfam);
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function modifie_adherent_principal(matricule) {
    var status_adherent = $("#status_adherent").val();
    var apporteur = $("#apporteur").val();
    var residence = $("#residence").val();
    var tel = $("#tel").val();
    var email = $("#email").val();
    var datenais = $("#datenais").val();
    var sexe = $("#sexe").val();
    var lieunaiss = $("#lieunaiss").val();
    var produit_souscrit = $("#produit_souscrit").val();
    var matricule_solde = $("#matricule_solde").val();
    var code_guichet = $("#code_guichet").val();
    var num_compte = $("#num_compte").val();
    var cle_rib = $("#cle_rib").val();
    var banque = $("#banque").val();
    var montant_pathologie = $("#montant_pathologie").val();
    var montant_autre = $("#montant_autre").val();
    var taux_majoration = $("#taux_majoration").val();
    var pathologie_chronique = $("#pathologie_chronique").val();
    var accord_majoration = $("#accord_majoration").val();
    var date_declaration = $("#date_declaration").val();
    var date_annulation = $("#date_annulation").val();
    var motif_majoration = $("#motif_majoration").val();
    var mode_prelevement = $("#mode_prelevement").val();
    var type_tarification = $("#type_tarification").val();
    var prime_acpci = $("#prime_acpci").val();
    var plafond_mensuel_individuel = $("#plafond_mensuel_individuel").val();
    var plafond_mensuel_famille = $("#plafond_mensuel_famille").val();
    var plafond_annuel_individuel = $("#plafond_annuel_individuel").val();
    var plafond_annuel_famille = $("#plafond_annuel_famille").val();
    var prime_individuel_accident = $("#prime_individuel_accident").val();
    var date_individuel_accident = $("#date_individuel_accident").val();
    var matricule_cnam = $("#matricule_cnam").val();
    var prime_a_prelever = $("#prime_a_prelever").val();
    var prime_de_base = $("#prime_de_base").val();
    var numfam = $("#numfam").val();
    var matricule_confort_retrait = $("#matricule_confort_retrait").val();
    var checkbox_preleve_solde = $("#checkbox_preleve_solde").val();
    var checkbox_preleve_banque = $("#checkbox_preleve_banque").val();
    var preleve = 0;

    if ($("#checkbox_preleve_solde").is(':checked')) { preleve = 1; } else { preleve = 0; }
    if ($("#adherent_deja_assure").is(':checked')) { var adherent_deja_assure = 1; } else { var adherent_deja_assure = 0; }
    if ($("#checkbox_preleve_banque").is(':checked')) { prebanc = 1; } else { prebanc = 0; }

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (apporteur.replace(/\s+/g, '') == '0') {
        $("#apporteur").focus();
        $('html, body').animate({ scrollTop: $('#apporteur').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez l\'apporteur svp.</font>'
        })
        return;
    }

    if (datenais.replace(/\s+/g, '') == '') {
        $("#datenais").focus();
        $('html, body').animate({ scrollTop: $('#datenais').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez la date de naissance svp.</font>'
        })
        return;
    }

    if (lieunaiss.replace(/\s+/g, '') == '') {
        $("#lieunaiss").focus();
        $('html, body').animate({ scrollTop: $('#lieunaiss').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le lieu de naissance svp.</font>'
        })
        return;
    }

    if (tel.replace(/\s+/g, '') == '') {
        $("#tel").focus();
        $('html, body').animate({ scrollTop: $('#tel').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le contact de l\'adhérent principal svp.</font>'
        })
        return;
    }

    if (sexe.replace(/\s+/g, '') == '0') {
        $("#sexe").focus();
        $('html, body').animate({ scrollTop: $('#sexe').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le sexe svp.</font>'
        })
        return;
    }

    if ((plafond_mensuel_individuel.replace(/\s+/g, '') == '') || (plafond_mensuel_individuel.replace(/\s+/g, '') == '0')) {
        $("#plafond_mensuel_individuel").focus();
        $('html, body').animate({ scrollTop: $('#plafond_mensuel_individuel').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le plafond mensuel individuel de l\'adhérent principal svp.</font>'
        })
        return;
    }

    if (plafond_mensuel_famille.replace(/\s+/g, '') == '') {
        $("#plafond_mensuel_famille").focus();
        $('html, body').animate({ scrollTop: $('#plafond_mensuel_famille').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le plafond mensuel de la famille svp.</font>'
        })
        return;
    }

    if (plafond_annuel_individuel.replace(/\s+/g, '') == '') {
        $("#plafond_annuel_individuel").focus();
        $('html, body').animate({ scrollTop: $('#plafond_annuel_individuel').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le plafond annuel individuel de l\'adhérent principal svp.</font>'
        })
        return;
    }

    if (plafond_annuel_famille.replace(/\s+/g, '') == '') {
        $("#plafond_annuel_famille").focus();
        $('html, body').animate({ scrollTop: $('#plafond_annuel_famille').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le plafond annuel de la famille svp.</font>'
        })
        return;
    }

    if ((prime_a_prelever.replace(/\s+/g, '') == '') || (prime_a_prelever.replace(/\s+/g, '') == '0')) {
        $("#prime_a_prelever").focus();
        $('html, body').animate({ scrollTop: $('#prime_a_prelever').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La prime à prélever est obligatoire svp.</font>'
        })
        return;
    }

    if ($("#coche_decoche_confort").is(':checked')) { coche_decoche_confort = 1; } else {
        coche_decoche_confort = 0;
    }

    $("#div_retour_adherent").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#boutons_modifie_adherent").hide(250);
    var url = $("#action_modifie_adherent_principal").val();

    $.ajax({
        url: url,
        data: {
            'status_adherent': status_adherent,
            'adherent_deja_assure': adherent_deja_assure,
            'apporteur': apporteur,
            'residence': residence,
            'tel': tel,
            'datenais': datenais,
            'lieunaiss': lieunaiss,
            'sexe': sexe,
            'email': email,
            'produit_souscrit': produit_souscrit,
            'matricule_solde': matricule_solde,
            'code_guichet': code_guichet,
            'num_compte': num_compte,
            'cle_rib': cle_rib,
            'banque': banque,
            'montant_pathologie': montant_pathologie,
            'montant_autre': montant_autre,
            'taux_majoration': taux_majoration,
            'pathologie_chronique': pathologie_chronique,
            'accord_majoration': accord_majoration,
            'date_declaration': date_declaration,
            'date_annulation': date_annulation,
            'motif_majoration': motif_majoration,
            'mode_prelevement': mode_prelevement,
            'type_tarification': type_tarification,
            'prime_acpci': prime_acpci,
            'plafond_mensuel_individuel': plafond_mensuel_individuel,
            'plafond_mensuel_famille': plafond_mensuel_famille,
            'plafond_annuel_individuel': plafond_annuel_individuel,
            'plafond_annuel_famille': plafond_annuel_famille,
            'prime_individuel_accident': prime_individuel_accident,
            'date_individuel_accident': date_individuel_accident,
            'matricule_cnam': matricule_cnam,
            'prime_a_prelever': prime_a_prelever,
            'matricule': matricule,
            'numfam': numfam,
            'coche_decoche_confort': coche_decoche_confort,
            'matricule_confort_retrait': matricule_confort_retrait,
            'prime_de_base': prime_de_base,
            'preleve': preleve,
            'prebanc': prebanc
        },
        type: 'post',
        success: function(response) {
            $("#div_retour_adherent").html(response);
            $("#boutons_modifie_adherent").show(250);
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Modification effectuée avec succès.</font>'
            })
            $('html, body').animate({ scrollTop: $('#slide_famille').position().top }, 500);
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}


function nouveau_beneficiaire(matricule, num_membre, numfam) {
    $("#titre_modal_historique").html('<div style="border-radius: 5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); text-align: center;" class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-plus ti-xs"></i> AJOUT D\'UN MEMBRE DANS LA FAMILLE [ <span style="color: red; font-weight: bold;">' + numfam + '</span> ] </div>');
    $("#btn_declenche_modal_universel_historique")[0].click();
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_nouveau_beneficiaire").val();
    $.ajax({
        url: url,
        data: {
            'matricule': matricule,
            'num_membre': num_membre,
        },
        type: 'post',
        success: function(response) {
            $("#body_modal_historique").html(response);
            return;
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function enregistrer_beneficiaire(police, numfam, num_membre, codprod) {

    var nom = $("#nom_beneficiaire").val();
    var prenoms = $("#prenoms_beneficiaire").val();
    var datenais = $("#datenais_beneficiaire").val();
    var lieunaiss = $("#lieu_beneficiaire").val();
    var profession = $("#profession_beneficiaire").val();
    var sexe = $("#sexe_beneficiaire").val();
    var filiation = $("#filiation_beneficiaire").val();
    var date_incorporation = $("#date_incorporation_beneficiaire").val();
    var date_adhesion = $("#date_adhesion").val();
    var date_certificat_frequentataion = $("#date_certificat_frequentataion_beneficiaire").val();
    var date_certificat_tutelle = $("#date_certificat_tutelle_beneficiaire").val();
    var date_suspension = $("#date_suspension_beneficiaire").val();
    var date_retrait = $("#date_retrait_beneficiaire").val();
    var motif_suspension = $("#motif_suspension_beneficiaire").val();
    var motif_retrait = $("#motif_retrait_beneficiaire").val();
    var matricule_cnam = $("#matricule_cnam_beneficiaire").val();
    var matricule_confort = $("#matricule_confort_beneficiaire").val();
    var plafond_mensuel_individuel = $("#plafond_mensuel_individuel_beneficiaire").val();
    var plafond_annuel_individuel = $("#plafond_annuel_individuel_beneficiaire").val();
    var plafond_annuel_famille = $("#plafond_annuel_famille_beneficiaire").val();
    var type_tarification = $("#type_tarification_beneficiaire").val();
    var taux_majoration = $("#taux_majoration_beneficiaire").val();
    var accord_majoration = $("#accord_majoration_beneficiaire").val();
    var date_declaration = $("#date_declaration_beneficiaire").val();
    var date_annulation = $("#date_annulation_beneficiaire").val();
    var pathologie_chronique = $("#pathologie_chronique_beneficiaire").val();
    var medicaments_delacres = $("#medicaments_delacres_beneficiaire").val();
    var medicaments_interdits = $("#medicaments_interdits_beneficiaire").val();
    var motif_interdiction = $("#motif_interdiction_beneficiaire").val();
    var motif_majoration_beneficiaire = $("#motif_majoration_beneficiaire").val();
    var plafond_mensuel_famille_beneficiaire = $("#plafond_mensuel_famille_beneficiaire").val();

    $("#div_msg_erreur").hide(100);
    $("#div_msg_erreur").html("");

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (nom.replace(/\s+/g, '') == '') {
        $("#nom_beneficiaire").focus();
        $("#nom_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("Renseignez le nom de l'assuré svp.");
        return;
    }

    if (prenoms.replace(/\s+/g, '') == '') {
        $("#prenoms_beneficiaire").focus();
        $("#prenoms_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("Renseignez le prénom de l'assuré svp.");
        return;
    }

    if (datenais.replace(/\s+/g, '') == '') {
        $("#datenais_beneficiaire").focus();
        $("#datenais_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("Renseignez la date de naissance de l'assuré svp.");
        return;
    }

    if (lieunaiss.replace(/\s+/g, '') == '') {
        $("#lieu_beneficiaire").focus();
        $("#lieu_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("Renseignez le lieu de naissance de l'assuré svp.");
        return;
    }

    if (profession.replace(/\s+/g, '') == '') {
        $("#profession_beneficiaire").focus();
        $("#profession_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("Renseignez la profession de l'assuré svp.");
        return;
    }

    if (sexe.replace(/\s+/g, '') == '0') {
        $("#sexe_beneficiaire").focus();
        $("#sexe_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("Renseignez le sexe de l'assuré svp.");
        return;
    }

    if (filiation.replace(/\s+/g, '') == '0') {
        $("#filiation_beneficiaire").focus();
        $("#filiation_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("Renseignez la filiation de l'assuré svp.");
        return;
    }

    if (date_incorporation.replace(/\s+/g, '') == '0') {
        $("#filiation_beneficiaire").focus();
        $("#filiation_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("Renseignez la date d\'incorporation de l'assuré svp.");
        return;
    }

    if ((date_suspension) && (motif_suspension.replace(/\s+/g, '') == '')) {
        $("#motif_suspension_beneficiaire").focus();
        $("#motif_suspension_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("Renseignez le motif de suspension de l'assuré svp.");
        return;
    }

    if ((date_retrait) && (motif_retrait.replace(/\s+/g, '') == '')) {
        $("#motif_suspension_beneficiaire").focus();
        $("#motif_suspension_beneficiaire").css("border-color", "red");
        $("#div_msg_erreur").show(100);
        $("#div_msg_erreur").html("Renseignez le motif de retrait de l'assuré svp.");
        return;
    }

    $("#div_retour_beneficiaire").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#boutons_ajout_beneficiaire").hide(250);
    var url = $("#action_enregistrer_beneficiaire").val();
    $.ajax({
        url: url,
        data: {
            'nom': nom,
            'prenoms': prenoms,
            'datenais': datenais,
            'lieunaiss': lieunaiss,
            'profession': profession,
            'sexe': sexe,
            'filiation': filiation,
            'date_incorporation': date_incorporation,
            'date_certificat_frequentataion': date_certificat_frequentataion,
            'date_certificat_tutelle': date_certificat_tutelle,
            'date_suspension': date_suspension,
            'date_retrait': date_retrait,
            'motif_suspension': motif_suspension,
            'motif_retrait': motif_retrait,
            'matricule_cnam': matricule_cnam,
            'matricule_confort': matricule_confort,
            'plafond_mensuel_individuel': plafond_mensuel_individuel,
            'plafond_annuel_individuel': plafond_annuel_individuel,
            'plafond_annuel_famille': plafond_annuel_famille,
            'plafond_mensuel_famille_beneficiaire': plafond_mensuel_famille_beneficiaire,
            'type_tarification': type_tarification,
            'taux_majoration': taux_majoration,
            'accord_majoration': accord_majoration,
            'date_declaration': date_declaration,
            'date_annulation': date_annulation,
            'pathologie_chronique': pathologie_chronique,
            'medicaments_delacres': medicaments_delacres,
            'medicaments_interdits': medicaments_interdits,
            'motif_interdiction': motif_interdiction,
            'motif_majoration_beneficiaire': motif_majoration_beneficiaire,
            'date_adhesion': date_adhesion,
            'police': police,
            'codprod': codprod,
            'numfam': numfam,
            'num_membre': num_membre,
        },
        type: 'post',
        success: function(response) {
            $("#div_retour_beneficiaire").html(response);
            $("#boutons_ajout_beneficiaire").show(250);
            // MISE EN LIGNE DE LA PHOTO S'IL Y EN A
            var matricule = $('#matricule_nouveau_membre_cree').val();
            matricule_beneficiaire = $('#matricule_nouveau_membre_cree').val();
            if ($('#photo_1').val()) {
                upload_image(matricule);
            }

            // MISE EN LIGNE DES DOCUMENTS PDF S'IL Y EN A
            upload_documents_beneficiaire(matricule, filiation, numfam);



            $("#btn_ferme_modal_historique")[0].click();
            affiche_toutes_informations_famille_assure(numfam);

            $("#tab_beneficiaires")[0].click();
            affiche_informations_beneficiaire($('#matricule_nouveau_membre_cree').val());
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function upload_documents_beneficiaire(matricule, filiation, numfam) {
    if (!matricule) { return; }
    var formData = new FormData();
    formData.append('matricule', matricule);
    formData.append('filiation', filiation);
    formData.append('numfam', numfam);
    var hasFile = false;

    // Adhérent (1), conjoint (2) / seconde épouse (6) → CNI + rapport médical
    if (filiation == '1' || filiation == '2' || filiation == '6') {
        var cni = $('#doc_cni_beneficiaire')[0];
        if (cni && cni.files.length > 0) {
            formData.append('doc_cni', cni.files[0]);
            hasFile = true;
        }
        var rapportMedical = $('#doc_rapport_medical_beneficiaire')[0];
        if (rapportMedical && rapportMedical.files.length > 0) {
            formData.append('doc_rapport_medical', rapportMedical.files[0]);
            hasFile = true;
        }
    }

    // Enfants (3, 4, 5) → Extrait + certificat de fréquentation + rapport médical
    if (filiation == '3' || filiation == '4' || filiation == '5') {
        var extrait = $('#doc_extrait_naissance_beneficiaire')[0];
        if (extrait && extrait.files.length > 0) {
            formData.append('doc_extrait_naissance', extrait.files[0]);
            hasFile = true;
        }
        var certfreq = $('#doc_certificat_frequentation_beneficiaire')[0];
        if (certfreq && certfreq.files.length > 0) {
            formData.append('doc_certificat_frequentation', certfreq.files[0]);
            hasFile = true;
        }
        var rapportMedicalEnfant = $('#doc_rapport_medical_beneficiaire')[0];
        if (rapportMedicalEnfant && rapportMedicalEnfant.files.length > 0) {
            formData.append('doc_rapport_medical', rapportMedicalEnfant.files[0]);
            hasFile = true;
        }
    }

    // Enfant hors famille (5) → certificat de tutelle en plus
    if (filiation == '5') {
        var certTutelle = $('#doc_certificat_tutelle_beneficiaire')[0];
        if (certTutelle && certTutelle.files.length > 0) {
            formData.append('doc_certificat_tutelle', certTutelle.files[0]);
            hasFile = true;
        }
    }

    if (!hasFile) { return; }

    var url = $("#action_upload_documents_beneficiaire").val();
    $.ajax({
        url: url,
        data: formData,
        type: 'POST',
        contentType: false,
        cache: false,
        processData: false,
        success: function(response) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">' + response + '</font>'
            })
        },
        error: function(xhr, textStatus, errorThrown) {
            if (xhr.status == 404) {
                alert('Erreur 404: Ressource non trouvée.');
            } else {
                alert('Erreur lors de l\'envoi des documents PDF.');
            }
        }
    });
}

function upload_fiche_adhesion(numfam) {
    var input = $('#input_fiche_adhesion')[0];
    if (!input || input.files.length == 0) {
        Swal.fire({
            icon: 'error',
            title: '<font style="font-size: 13pt;">Veuillez sélectionner un fichier PDF svp.</font>',
            showConfirmButton: true,
            timer: 5000,
        });
        return;
    }

    var fichier = input.files[0];
    var ext = fichier.name.split('.').pop().toLowerCase();
    if (ext !== 'pdf') {
        Swal.fire({
            icon: 'error',
            title: '<font style="font-size: 13pt;">Le fichier doit être au format PDF.</font>',
            showConfirmButton: true,
            timer: 5000,
        });
        return;
    }

    var formData = new FormData();
    formData.append('numfam', numfam);
    formData.append('fiche_adhesion', fichier);

    var url = $("#action_upload_fiche_adhesion").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    $.ajax({
        url: url,
        data: formData,
        type: 'POST',
        contentType: false,
        cache: false,
        processData: false,
        success: function(response) {
            if (response.trim() == 'ok') {
                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Fiche d\'adhésion importée avec succès.</font>'
                })
                // Recharger l'affichage famille pour afficher le PDF
                affiche_toutes_informations_famille_assure(numfam);
            } else {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + response + '</font>'
                })
            }
        },
        error: function(xhr, textStatus, errorThrown) {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Erreur lors de l\'envoi du fichier.</font>'
            })
        }
    });
}

function carte_egaree_generation_autre_matricule(matricule, numfam) {

    Swal.fire({
        title: 'Confirmation',
        text: "Vous êtes dans ce menu parce que le membre portant le matricule " + matricule + " a égaré sa carte. Cette action générera un autre matricule pour le membre sélectionné et le matricule actuel sera inutilisable. Voulez-vous confirmer cette action svp ?",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#073454',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui générer le nouveau matricule',
        cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

            $("#div_retour_affiche_famille").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
            var url = $('#action_carte_egaree_generation_autre_matricule').val();

            $.ajax({
                url: url,
                data: { 'matricule': matricule },
                type: 'post',
                success: function(response) {
                    $("#div_retour_affiche_famille").html(response);

                    if ($("#status").val() == 'erreur') {
                        Toast.fire({
                            icon: 'error',
                            title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                        })
                        return;
                    }

                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.</font>'
                    })
                    affiche_toutes_informations_famille_assure(numfam);
                    return;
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
    })
}

function resiliation_suspension_famille(numfam) {
    var date_suspension_famille = $("#date_suspension_famille").val();
    var date_retrait_famille = $("#date_retrait_famille").val();
    var motif_suspension_famille = $("#motif_suspension_famille").val();
    var motif_retrait_famille = $("#motif_retrait_famille").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ((date_suspension_famille) && (motif_suspension_famille.replace(/\s+/g, '') == '')) {
        $("#motif_suspension_famille").focus();
        $("#motif_suspension_famille").css("border-color", "red");
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le motif de suspension de la famille svp.</font>'
        })
        return;
    } else { $("#motif_suspension_famille").css("border-color", "#c9c8ce"); }

    if ((date_retrait_famille) && (motif_retrait_famille.replace(/\s+/g, '') == '')) {
        $("#motif_retrait_famille").focus();
        $("#motif_retrait_famille").css("border-color", "red");
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Renseignez le motif de retrait de la famille svp.</font>'
        })
        return;
    } else { $("#motif_retrait_famille").css("border-color", "#c9c8ce"); }

    if ($("#checkbox_validation_resiliation_famille").is(':checked')) {} else {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez mentionner que vous connaissez la portée de cette action svp.</font>'
        })
        return;
    }

    var url = $("#action_resiliation_suspension_famille").val();
    $("#div_retour_affiche_famille").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'date_suspension_famille': date_suspension_famille,
            'date_retrait_famille': date_retrait_famille,
            'motif_suspension_famille': motif_suspension_famille,
            'motif_retrait_famille': motif_retrait_famille,
            'numfam': numfam
        },
        type: 'post',
        success: function(response) {
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.</font>'
            })
            affiche_toutes_informations_famille_assure(numfam);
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

function genere_famille_confort(numfam, matricule) {
    var produit_souscrit_confort = $("#produit_souscrit_confort").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (produit_souscrit_confort.replace(/\s+/g, '') == '0') {
        $("#produit_souscrit_confort").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez un produit confort svp.</font>'
        })
        return;
    }

    var url = $("#action_genere_famille_confort").val();
    $("#div_retour_affiche_famille").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: { 'numfam': numfam, 'matricule': matricule, 'produit_souscrit_confort': produit_souscrit_confort },
        type: 'post',
        success: function(response) {
            $("#div_retour_affiche_famille").html(response);

            if ($("#status").val() == 'erreur')
            {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            } else
            {
                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.</font>'
                })
                affiche_toutes_informations_famille_assure(numfam);
            }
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

function debute_process_facture_societe() {
    var societe = $("#societe").val();
    var periode = $("#periode").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (societe.replace(/\s+/g, '') == '0') {
        $("#societe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une société svp.</font>'
        })
        return;
    }

    if (periode.replace(/\s+/g, '') == '0') {
        $("#periode").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une période svp.</font>'
        })
        return;
    }

    var url = $("#action_debute_process_facture_societe").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: { 'societe': societe, 'periode': periode },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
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

function enregistre_surcotisation() {
    var matricule_prelevement = $("#matricule_prelevement").val();
    var nom_prenoms_assure = $("#nom_prenoms_assure").val();
    var surcotisation = $("#surcotisation").val();
    var droit_adhesion = $("#droit_adhesion").val();
    var produit = $("#produit").val();
    var numcli = $("#numcli").val();
    var numsouscli = $("#numsouscli").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (nom_prenoms_assure.replace(/\s+/g, '') == '') {
        $("#nom_prenoms_assure").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom & prénoms de l\'assuré svp.</font>'
        })
        return;
    }

    if (produit.replace(/\s+/g, '') == '0') {
        $("#produit").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le produit de l\'assuré svp.</font>'
        })
        return;
    }

    var url = $("#action_enregistre_surcotisation").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'matricule_prelevement': matricule_prelevement,
            'nom_prenoms_assure': nom_prenoms_assure,
            'surcotisation': surcotisation,
            'droit_adhesion': droit_adhesion,
            'produit': produit,
            'numsouscli': numsouscli,
            'numcli': numcli
        },
        type: 'post',
        success: function(response) {
            // $("#div_retour_facture_externe").html(response);
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Surcotisation ajoutée avec succès.</font>'
            })
            debute_process_facture_societe();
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

function charge_donnees_validation_facture_societes_privees() {
    var periode = $("#periode").val();
    var societe = $("#societe").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (periode.replace(/\s+/g, '') == '0') {
        $("#periode").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la période de la facture svp.</font>'
        })
        return;
    }

    var url = $("#action_charge_donnees_validation_facture_societes_privees").val();
    $("#tab_validation_facture").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'societe': societe,
            'periode': periode
        },
        type: 'post',
        success: function(response) {
            $("#tab_validation_facture").html(response);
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

function valider_facture_societe_privee() {
    var mois_facture = $("#mois_facture").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (mois_facture.replace(/\s+/g, '') == '0') {
        $("#mois_facture").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le mois de la facture svp.</font>'
        })
        return;
    }

    var url = $("#action_valider_facture_societe_privee").val();
    $("#tab_validation_facture").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'mois_facture': mois_facture
        },
        type: 'post',
        success: function(response) {
            $("#tab_validation_facture").html(response);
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

function recherche_facture_societe() {
    var societe = $("#societe").val();
    var annee = $("#annee").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (societe.replace(/\s+/g, '') == '0') {
        $("#societe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une société svp.</font>'
        })
        return;
    }

    if (annee.replace(/\s+/g, '') == '0') {
        $("#annee").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une année svp.</font>'
        })
        return;
    }

    var url = $("#action_recherche_facture_societe").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: { 'societe': societe, 'annee': annee },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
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

function recherche_les_sous_societes_de_la_societe() {
    var societe = $("#societe").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (societe.replace(/\s+/g, '') == '0') {
        $("#societe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une société svp.</font>'
        })
        return;
    }

    var url = $("#action_recherche_les_sous_societes_de_la_societe").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: { 'societe': societe },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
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

function enregistre_sous_societe() {
    var nom_sous_societe = $("#nom_sous_societe").val();
    var numcli = $("#numcli").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (nom_sous_societe.replace(/\s+/g, '') == '') {
        $("#nom_sous_societe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le nom de la sous-société svp.</font>'
        })
        return;
    }

    var url = $("#action_enregistre_sous_societe").val();
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'nom_sous_societe': nom_sous_societe,
            'numcli': numcli
        },
        type: 'post',
        success: function(response) {
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Sous-société créée avec succès.</font>'
            })
            recherche_les_sous_societes_de_la_societe();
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

function affecter_adherent_dans_sous_societe() {
    var societe = $("#societe").val();
    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (societe.replace(/\s+/g, '') == '0') {
        $("#societe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la société svp.</font>'
        })
        return;
    }

    var url = $("#action_affecter_adherent_dans_sous_societe").val();
    $("#tab_affecter_adherent").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'societe': societe
        },
        type: 'post',
        success: function(response) {
            $("#tab_affecter_adherent").html(response);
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

function affecter_dans_la_sous_societe() {

    var sous_societe_affectation = $("#sous_societe_affectation").val();
    var les_matricules_selectionnes = [];

    var checkbox_affectation_cochees = $('.checkbox_affectation:checked');
    checkbox_affectation_cochees.each(function() {
        les_matricules_selectionnes.push($(this).val());
    });

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (sous_societe_affectation.replace(/\s+/g, '') == '0') {
        $("#sous_societe_affectation").focus();
        $('html, body').animate({ scrollTop: $('#sous_societe_affectation').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la sous-société svp.</font>'
        })
        return;
    }

    var url = $("#action_affecter_dans_la_sous_societe").val();
    $("#tab_affecter_adherent").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'sous_societe_affectation': sous_societe_affectation,
            'les_matricules_selectionnes': les_matricules_selectionnes
        },
        type: 'post',
        success: function(response) {
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Affectation effectuée avec succès.</font>'
            })
            affecter_adherent_dans_sous_societe();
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

function listing_sous_societes() {
    var societe = $("#societe").val();
    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (societe.replace(/\s+/g, '') == '0') {
        $("#societe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la société svp.</font>'
        })
        return;
    }

    var url = $("#action_listing_sous_societes").val();
    $("#tab_listing_sous_societes").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'societe': societe
        },
        type: 'post',
        success: function(response) {
            $("#tab_listing_sous_societes").html(response);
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

function enregistre_facture_externe() {
    var societe = $("#societe").val();
    var periode = $("#periode").val();
    var numfacture_externe = $("#numfacture_externe").val();
    var date_facture_externe = $("#date_facture_externe").val();
    var nombre_assure_externe = $("#nombre_assure_externe").val();
    var cotisation_base_externe = $("#cotisation_base_externe").val();
    var total_majoration_externe = $("#total_majoration_externe").val();
    var droit_adhesion_externe = $("#droit_adhesion_externe").val();
    var total_facture_externe = $("#total_facture_externe").val();
    var mois_facture_externe = $("#mois_facture_externe").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (societe.replace(/\s+/g, '') == '0') {
        $("#societe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le nom de la société svp.</font>'
        })
        return;
    }

    if (periode.replace(/\s+/g, '') == '0') {
        $("#periode").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une période svp.</font>'
        })
        return;
    }

    if (numfacture_externe.replace(/\s+/g, '') == '') {
        $("#numfacture_externe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro de la facture svp.</font>'
        })
        return;
    }

    if (date_facture_externe.replace(/\s+/g, '') == '') {
        $("#date_facture_externe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de la facture svp.</font>'
        })
        return;
    }

    if (nombre_assure_externe.replace(/\s+/g, '') == '') {
        $("#nombre_assure_externe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez l\'effectif d\'assurés couverts svp.</font>'
        })
        return;
    }

    if (cotisation_base_externe.replace(/\s+/g, '') == '') {
        $("#cotisation_base_externe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la cotisation de base svp.</font>'
        })
        return;
    }

    if (total_majoration_externe.replace(/\s+/g, '') == '') {
        $("#total_majoration_externe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le montant total des mojorations svp.</font>'
        })
        return;
    }

    if (droit_adhesion_externe.replace(/\s+/g, '') == '') {
        $("#droit_adhesion_externe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le montant total des droits d\'adhésion svp.</font>'
        })
        return;
    }

    if (total_facture_externe.replace(/\s+/g, '') == '') {
        $("#total_facture_externe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le montant total de la facture svp.</font>'
        })
        return;
    }

    if (mois_facture_externe.replace(/\s+/g, '') == '0') {
        $("#mois_facture_externe").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le mois de la facture svp.</font>'
        })
        return;
    }

    var url = $("#action_enregistre_facture_externe").val();
    $("#div_retour_facture_externe").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'societe': societe,
            'periode': periode,
            'numfacture_externe': numfacture_externe,
            'date_facture_externe': date_facture_externe,
            'nombre_assure_externe': nombre_assure_externe,
            'cotisation_base_externe': cotisation_base_externe,
            'total_majoration_externe': total_majoration_externe,
            'droit_adhesion_externe': droit_adhesion_externe,
            'total_facture_externe': total_facture_externe,
            'mois_facture_externe': mois_facture_externe
        },
        type: 'post',
        success: function(response) {
            $("#div_retour_facture_externe").html(response);
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">La facture a été enregistrée avec succès.</font>'
                })
                //debute_process_facture_societe();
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

function ouvrir_la_caisse(page_retour) {
    var montant_report = $("#montant_report").val();
    var url = $("#action_ouvrir_la_caisse").val();
    $("#div_body_offcanvas").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: url,
        data: {
            'montant_report': montant_report
        },
        type: 'post',
        success: function(response) {
            $("#div_body_offcanvas").html(response);
            $("#btn_ferme_offcanvas")[0].click();

            if (page_retour == 'encaissements') {
                appelle_page('encaissements', '', 'non');
            }
            if (page_retour == 'paiement_commissions') {
                appelle_page('paiement_commissions', '', 'non');
            }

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

function cloturer_la_caisse() {
    var balance = $("#balance").val();
    $("#div_body_offcanvas").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_cloturer_la_caisse").val(),
        data: {
            'balance': balance
        },
        type: 'post',
        success: function(response) {
            $("#div_body_offcanvas").html(response);
            $("#btn_ferme_offcanvas")[0].click();
            appelle_page('encaissements', '', 'non');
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

function recherche_factures_societe_privee() {
    var societe_privee = $("#societe_privee").val();
    $("#montant").val('');
    decoup = societe_privee.split('|');
    var numcli = decoup[0];
    if (societe_privee == '0') { $('#div_retour_recherche_factures_societe_privee').hide(150); return; }
    var url = $("#action_recherche_factures_societe_privee").val();
    $("#div_retour_recherche_factures_societe_privee").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $('#div_infos_facture_client').hide(80);

    $.ajax({
        url: $("#action_recherche_facture_societe_societe_privee").val(),
        data: { 'societe_privee': numcli },
        type: 'post',
        success: function(response) {
            $('#div_retour_recherche_factures_societe_privee').show(150);
            $("#div_retour_recherche_factures_societe_privee").html(response);
            $('html, body').animate({ scrollTop: $('#div_retour_recherche_factures_societe_privee').position().top }, 500);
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

function ajoute_encaissement_temporaire() {
    var operation = $("#operation").val();
    var mode_reglement = $("#mode_reglement").val();
    var montant = $("#montant").val();
    var mois = $("#mois").val();
    var annee = $("#annee").val();
    var banque = $("#banque").val();
    var numero_cheque = $("#numero_cheque").val();
    var societe_privee = $("#societe_privee").val();
    var montant_regle = $("#montant_regle").val();
    var montant_restant = $("#montant_restant").val();
    var facture_selectionnee = $("#facture_selectionnee").val();
    var facture = "";

    decoup = societe_privee.split('|');
    var numcli = decoup[0];

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    var radio_facture_client = $('.radio_facture_client:checked');
    radio_facture_client.each(function() {
        facture = $(this).val();
    });

    if (operation.replace(/\s+/g, '') == '0') {
        $("#operation").focus();
        $('html, body').animate({ scrollTop: $('#operation').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez l\'opération svp.</font>'
        })
        return;
    }

    if (mode_reglement.replace(/\s+/g, '') == '0') {
        $("#mode_reglement").focus();
        $('html, body').animate({ scrollTop: $('#mode_reglement').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le mode de règlement svp.</font>'
        })
        return;
    }

    if ((montant.replace(/\s+/g, '') == '') || (montant.replace(/\s+/g, '') == '0')) {
        $("#montant").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sasissez le montant svp.</font>'
        })
        return;
    }
    if ((facture_selectionnee == 'oui')) {
        if (montant * 1 > montant_restant * 1) {
            $("#montant").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Le montant à régler ne doit pas dépasser le montant restant.<br>Sasissez le montant correct à régler svp.</font>'
            })
            return;
        }
    }


    if ($.isEmptyObject(mois)) {
        $("#mois").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le mois svp.</font>'
        })
        return;
    }

    if (annee.replace(/\s+/g, '') == '0') {
        $("#annee").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez l\'année svp.</font>'
        })
        return;
    }

    if ((operation == 3) || (operation == 4)) {
        if ((operation == 4) && (societe_privee == 0)) {
            $("#societe_privee").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la société privée svp.</font>'
            })
            return;
        }

        if ($.isEmptyObject(mois)) {
            $("#mois").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le mois svp.</font>'
            })
            return;
        }

        if (annee.replace(/\s+/g, '') == '0') {
            $("#annee").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez l\'année svp.</font>'
            })
            return;
        }

        if (mode_reglement.replace(/\s+/g, '') == '3') {
            if (banque.replace(/\s+/g, '') == '0') {
                $("#banque").focus();
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la banque svp.</font>'
                })
                return;
            }

            if (numero_cheque.replace(/\s+/g, '') == '') {
                $("#numero_cheque").focus();
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sasissez le numéro du chèque svp.</font>'
                })
                return;
            }
        }
    }

    $("#div_ajoute_encaissement_temporaire").hide(150);
    $("#div_retour_encaissement_temp").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_ajoute_encaissement_temporaire").val(),
        data: {
            'operation': operation,
            'mode_reglement': mode_reglement,
            'montant': montant,
            'mois': mois,
            'annee': annee,
            'banque': banque,
            'facture': facture,
            'societe_privee': numcli,
            'montant_regle': montant_regle,
            'numero_cheque': numero_cheque
        },
        type: 'post',
        success: function(response) {
            $("#div_retour_encaissement_temp").html(response);
            $("#div_ajoute_encaissement_temporaire").show(150);
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Ajout effectué avec succès.</font>'
            })
            $('#div_style_tableau_ajout_temp').show(250);
            $('html, body').animate({ scrollTop: $('#div_style_tableau_ajout_temp').position().top }, 500);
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

function supprime_ajout_temp_encaissement(id) {

    Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment supprimer cette ligne ?",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui',
        cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: true,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Suppression en cours...</font>'
            })
            $("#div_retour_encaissement_temp").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

            $.ajax({
                url: $("#action_supprime_ajout_temp_encaissement").val(),
                data: { 'id': id },
                type: 'post',
                success: function(response) {

                    $("#div_retour_encaissement_temp").html(response);
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Suppression effectuée avec succès.</font>'
                    })
                    $('html, body').animate({ scrollTop: $('#div_retour_encaissement_temp').position().top }, 500);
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
    })
}

function enregistre_operation_caisse() {
    var operation = $("#operation").val();
    var branche_assurance = $("#branche_assurance").val();
    var date_operation = $("#date_operation").val();
    var compte_operation = $("#compte_operation").val();
    var mouvement = $("#mouvement").val();
    var nom_assure = $("#nom_assure").val();
    var societe_privee = $("#societe_privee").val();
    var contact = $("#contact").val();
    var code_guichet = $("#code_guichet").val();
    var num_compte = $("#num_compte").val();
    var cle_rib = $("#cle_rib").val();
    var libelle_encaissement = $("#libelle_encaissement").val();
    var code_mouvement = $("#code_mouvement").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (branche_assurance.replace(/\s+/g, '') == '0') {
        $("#branche_assurance").focus();
        $('html, body').animate({ scrollTop: $('#branche_assurance').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la branche svp.</font>'
        })
        return;
    }

    if (operation != 4) {
        if (nom_assure.replace(/\s+/g, '') == '') {
            $("#nom_assure").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Recherchez ou saisissez un nom svp.</font>'
            })
            return;
        }
    }

    if (libelle_encaissement.replace(/\s+/g, '') == '') {
        $("#libelle_encaissement").focus();
        $('html, body').animate({ scrollTop: $('#libelle_encaissement').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le libellé de l\'opération svp.</font>'
        })
        return;
    }

    $("#btn_ajout_temporaire").hide();
    $("#div_retour_encaissement_temp").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_enregistre_operation_caisse").val(),
        data: {
            'branche_assurance': branche_assurance,
            'date_operation': date_operation,
            'compte_operation': compte_operation,
            'mouvement': mouvement,
            'nom_assure': nom_assure,
            'societe_privee': societe_privee,
            'contact': contact,
            'code_guichet': code_guichet,
            'num_compte': num_compte,
            'cle_rib': cle_rib,
            'libelle_encaissement': libelle_encaissement,
            'code_mouvement': code_mouvement
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Opération enregistrée avec succès.</font>'
            })
            appelle_page('encaissements', '', 'non', response);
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

function rechercher_afficher_resultat_etat_comptabilite() {
    var date_debut = $("#date_debut").val();
    var date_fin = $("#date_fin").val();
    var numero_recu = $("#numero_recu").val();
    var societe = $("#societe").val();
    var client_encaissement = '';
    var champ_client_encaissement = $("#client_encaissement");
    if (champ_client_encaissement.length > 0) {
        client_encaissement = champ_client_encaissement.val();
    }
    if ((typeof client_encaissement === 'undefined') || (client_encaissement === null)) {
        client_encaissement = $("select[id='client_encaissement']:visible").first().val();
    }
    if ((typeof client_encaissement === 'undefined') || (client_encaissement === null)) {
        client_encaissement = '';
    }
    client_encaissement = String(client_encaissement).trim();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    // NATURE DE LA PRISE EN CHARGE
    var critere_etats_comptables = $('.critere_etats_comptables');
    var critere_etats_comptables_selectionnee = '';
    critere_etats_comptables.each(function() {
        if ($(this).is(':checked')) {
            critere_etats_comptables_selectionnee = $(this).val();
        }
    });

    if (critere_etats_comptables_selectionnee.replace(/\s+/g, '') == '') {
        $(".critere_etats_comptables").focus();
        $('html, body').animate({ scrollTop: $('.critere_etats_comptables').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Cochez un critère d\'affichage svp.</font>'
        })
        return;
    }

    if ((date_debut.replace(/\s+/g, '') == '') && (numero_recu.replace(/\s+/g, '')) == '') {
        $("#date_debut").focus();
        $('html, body').animate({ scrollTop: $('#date_debut').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la date de début svp.</font>'
        })
        return;
    }

    if ((date_fin.replace(/\s+/g, '') == '') && (numero_recu.replace(/\s+/g, '')) == '') {
        $("#date_fin").focus();
        $('html, body').animate({ scrollTop: $('#date_fin').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la date de fin svp.</font>'
        })
        return;
    }

    if ((critere_etats_comptables_selectionnee.replace(/\s+/g, '') == 'reglement_fonds_maladie') && (societe == '0')) {
        $("#societe").focus();
        $('html, body').animate({ scrollTop: $('#societe').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélécetionnez une société svp.</font>'
        })
        $("#div_retour_etat").html("");
        return;
    }

    $("#div_rechercher_afficher_resultat_etat_comptabilite").hide();
    $("#div_btn_recherche").hide(150);
    $("#div_retour_etat").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_rechercher_afficher_resultat_etat_comptabilite").val(),
        data: {
            'critere_etats_comptables_selectionnee': critere_etats_comptables_selectionnee,
            'date_debut': date_debut,
            'numero_recu': numero_recu,
            'societe': societe,
            'client_encaissement': client_encaissement,
            'date_fin': date_fin
        },
        type: 'post',
        success: function(response) {
            $("#div_rechercher_afficher_resultat_etat_comptabilite").show();
            $("#div_btn_recherche").show(150);
            $("#div_retour_etat").html(response);

            if (critere_etats_comptables_selectionnee == 'reglement_fonds_maladie')
            {
                if ($("#status").val() == 'erreur')
                {
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    });
                    return;
                }else
                {
                    window.open($("#action_etat_reglement_fonds_maladie_societe_privee").val(), '_blank');
                }
            }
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

function verifie_archivage_electronique(numcheq, banq, reedition_cheq) {

    if(reedition_cheq == 'oui')
    {
        var numero_cheque = numcheq;
        var banque = banq;
    }
    else
    {
        var numero_cheque = $("#numero_cheque").val();
        var banque = $("#banque").val();
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numero_cheque.replace(/\s+/g, '') == '') {
        $("#numero_cheque").focus();
        $('html, body').animate({ scrollTop: $('#numero_cheque').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro du chèque svp.</font>'
        })
        return;
    }

    if (banque.replace(/\s+/g, '') == '0') {
        $("#banque").focus();
        $('html, body').animate({ scrollTop: $('#banque').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la banque svp.</font>'
        })
        return;
    }

    $("#div_retour").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_verifie_archivage_electronique").val(),
        data: {
            'numero_cheque': numero_cheque,
            'banque': banque,
            'reedition_cheq': reedition_cheq
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
            }
            $('html, body').animate({ scrollTop: $('.img_image_facture').position().top }, 500);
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

function upload_image_archivage(num_facture) {
    if (num_facture == '') { return; }
    // Créer un objet FormData
    var formData = new FormData();
    // Récupérer le fichier photo_1
    var photo_1 = $('#photo_' + num_facture)[0].files[0];
    // Ajouter le fichier au FormData
    formData.append('photo_1', photo_1);
    formData.append('num_facture', num_facture);
    $("#div_retour_upload_image").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $.ajax({
        url: $("#action_upload_archivage").val(),
        data: formData,
        type: 'POST',
        contentType: false,
        cache: false,
        processData: false,
        success: function(response) {
            $("#div_retour_upload_image").html('');
            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: false,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">' + response + '</font>'
            })
            $("#numero_cheque").val('');
            $("#banque").val('0');
            $("#numero_cheque").focus();
            $('html, body').animate({ scrollTop: $('#numero_cheque').position().top }, 500);
            $("#span_btn_supprime_fichier_archive").show();
        },
        error: function(xhr, textStatus, errorThrown) {
            // Gérer les erreurs
            if (xhr.status == 404) {
                alert('Erreur 404: Ressource non trouvée.');
            } else {
                alert('Erreur serveur, veuillez recharger la page svp.');
            }
        }
    });
}

function supprime_fichier_facture_archivee(nom_fichier_archive, numero_cheque, banque) {
    Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment supprimer ce fichier ?",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui',
        cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {
            $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: false,
                timer: 15000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Suppression en cours...</font>'
            })

            $.ajax({
                url: $("#action_supprime_fichier_facture_archivee").val(),
                data: {
                    'nom_fichier_archive': nom_fichier_archive,
                    'numero_cheque': numero_cheque,
                    'banque': banque,
                },
                type: 'post',
                success: function(response) {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'center-center',
                        showConfirmButton: true,
                        timer: 15000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        }
                    })
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Le fichier a été désarchivé électroniquement et supprimé avec succès.</font>'
                    })
                    verifie_archivage_electronique();
                    $("#span_btn_supprime_fichier_archive").hide();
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
    })
}

function selectionne_client_du_commercial() {
    var commercial = $("#commercial").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (commercial.replace(/\s+/g, '') == '0') {
        $("#commercial").focus();
        $('html, body').animate({ scrollTop: $('#commercial').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez un commercial svp.</font>'
        })
        return;
    }

    $("#div_societes_privees").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_selectionne_client_du_commercial").val(),
        data: {
            'commercial': commercial
        },
        type: 'post',
        success: function(response) {
            $("#div_societes_privees").html(response);

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
            }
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

function afficher_resultat_commissions() {

    // var commercial = $("#commercial").val();
    // var branche = $("#branche").val();
    // var syndicat = $("#syndicat").val();
    // var fonctionnaire = $("#fonctionnaire").val();
    // var societe_privee = $("#societe_privee").val();
    // var date_debut = $("#date_debut").val();
    // var date_fin = $("#date_fin").val();
    // var societes_differentes = $("#societes_differentes").val();
    // Wills ici pour les commissions

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (commercial.replace(/\s+/g, '') == '0') {
        $("#commercial").focus();
        $('html, body').animate({ scrollTop: $('#commercial').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez un commercial svp.</font>'
        })
        return;
    }

    // NATURE DE LA PRISE EN CHARGE
    var nature_prise_en_charge = $('.nature_prise_en_charge');
    var nature_prise_en_charge_selectionnee = '';
    nature_prise_en_charge.each(function() {
        if ($(this).is(':checked')) {
            nature_prise_en_charge_selectionnee = $(this).val();
        }
    });

    $("#div_societes_privees").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_selectionne_client_du_commercial").val(),
        data: {
            'commercial': commercial
        },
        type: 'post',
        success: function(response) {
            $("#div_societes_privees").html(response);

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
            }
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

function enregistre_emprunt_document() {
    var agent = $("#agent").val();
    var reference_document = $("#reference_document").val();
    var date_emprunt = $("#date_emprunt").val();
    var delai_emprunt = $("#delai_emprunt").val();
    var date_retour = $("#date_retour").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (agent.replace(/\s+/g, '') == '0') {
        $("#agent").focus();
        $('html, body').animate({ scrollTop: $('#agent').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez un agent svp.</font>'
        })
        return;
    }

    // NATURE DU DOCUMENT
    var document_emprunte = $('.document_emprunte');
    var document_emprunte_selectionne = '';
    document_emprunte.each(function() {
        if ($(this).is(':checked')) {
            document_emprunte_selectionne = $(this).val();
        }
    });

    if (document_emprunte_selectionne == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Cochez le type de document emprunté svp.</font>'
        })
        return;
    }

    if (reference_document.replace(/\s+/g, '') == '') {
        $("#reference_document").focus();
        $('html, body').animate({ scrollTop: $('#reference_document').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la référence du document svp.</font>'
        })
        return;
    }

    if (date_emprunt.replace(/\s+/g, '') == '') {
        $("#date_emprunt").focus();
        $('html, body').animate({ scrollTop: $('#date_emprunt').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de l\'emprunt svp.</font>'
        })
        return;
    }

    if (delai_emprunt.replace(/\s+/g, '') == '') {
        $("#delai_emprunt").focus();
        $('html, body').animate({ scrollTop: $('#delai_emprunt').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez de délai de l\'emprunt svp.</font>'
        })
        return;
    }

    if (date_retour.replace(/\s+/g, '') == '') {
        $("#date_retour").focus();
        $('html, body').animate({ scrollTop: $('#date_retour').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de retour de l\'emprunt svp.</font>'
        })
        return;
    }
    $("#div_retour").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#div_boutons").hide(250);

    $.ajax({
        url: $("#action_enregistre_emprunt_document").val(),
        data: {
            'agent': agent,
            'document_emprunte_selectionne': document_emprunte_selectionne,
            'reference_document': reference_document,
            'date_emprunt': date_emprunt,
            'delai_emprunt': delai_emprunt,
            'date_retour': date_retour
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html('');
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Opération effecuée avec succès.</font>'
            })
            appelle_page('emprunter_document', '', 'non');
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

function recherche_factures_a_regler() {

    var prestataire = $("#prestataire").val();
    var compagnie = $("#compagnie").val();
    var mois_conso = $("#mois_conso").val();
    var annee_conso = $("#annee_conso").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (prestataire.replace(/\s+/g, '') == '0') {
        $("#prestataire").focus();
        $('html, body').animate({ scrollTop: $('#prestataire').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez un prestataire svp.</font>'
        })
        return;
    }

    $("#div_retour").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#btn_recherche_facture_reglement").hide(150);

    $.ajax({
        url: $("#action_recherche_factures_a_regler").val(),
        data: {
            'prestataire': prestataire,
            'compagnie': compagnie,
            'mois_conso': mois_conso,
            'annee_conso': annee_conso
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#btn_recherche_facture_reglement").show(150);
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
            }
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

function valider_reglement() {

    var banque = $("#banque").val();
    var mandate = $("#mandate").val();
    var numero_cheque = $("#numero_cheque").val();
    var date_remboursement = $("#date_remboursement").val();
    var nap = $("#nap").val();
    var libelcheq = $("#libelcheq").val();
    var codpresta_reglement = $("#codpresta_reglement").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (banque.replace(/\s+/g, '') == '0') {
        $("#banque").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez une banque svp.</font>'
        })
        return;
    }

    if (codpresta_reglement.replace(/\s+/g, '') != 'SINDIV') {
        // if (mandate.replace(/\s+/g, '') == '0') {
        //     $("#mandate").focus();
        //     Toast.fire({
        //         icon: 'error',
        //         title: '<font style="font-size: 10pt; color: #073460">Sélectionnez un mandaté svp.</font>'
        //     })
        //     return;
        // }

        if (numero_cheque.replace(/\s+/g, '') == '') {
            $("#numero_cheque").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro du chèque svp.</font>'
            })
            return;
        }
    }

    $("#div_valider_reglement").hide();
    $("#retour_validation_reglement").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_valider_reglement").val(),
        data: {
            'banque': banque,
            'mandate': mandate,
            'numero_cheque': numero_cheque,
            'date_remboursement': date_remboursement,
            'nap': nap,
            'libelcheq': libelcheq
        },
        type: 'post',
        success: function(response) {
            $("#div_valider_reglement").show();
            $("#retour_validation_reglement").html(response);
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }
            $(".div_a_cacher_apres_validation").hide();

            // OUVERTURE DU LIEN D'IMPRESSION
            $("#div_lien_imprime_cheque").show();
            $("#lien_imprime_bordereau_reglement").attr('href', $("#url_de_base").val() + 'imprimer_bordereau_reglement/' + $("#numero_cheque").val() + '/' + $("#banque_reglement").val());
            $("#lien_imprime_cheque").attr('href', $("#url_de_base").val() + 'impression_cheques/' + $("#codpresta_reglement").val() + '/' + $("#banque_reglement").val() + '/' + $("#date_reglement").val() + '/' + $("#montpaye_reglement").val());
            window.open($("#url_de_base").val() + 'imprimer_bordereau_reglement/' + $("#numero_cheque").val() + '/' + $("#banque_reglement").val(), '_blank');
            window.open($("#url_de_base").val() + 'impression_cheques/' + $("#codpresta_reglement").val() + '/' + $("#banque_reglement").val() + '/' + $("#date_reglement").val() + '/' + $("#montpaye_reglement").val(), '_blank');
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

function recherche_informations_remise_cheque() {

    var numero_cheque = $("#numero_cheque").val();
    var banque = $("#banque0").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numero_cheque.replace(/\s+/g, '') == '') {
        $("#numero_cheque").focus();
        $('html, body').animate({ scrollTop: $('#numero_cheque').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro de chèque svp.</font>'
        })
        return;
    }

    if (banque.replace(/\s+/g, '') == '0') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la banque svp.</font>'
        })
        return;
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#div_rechercher_infos").hide(150);

    $.ajax({
        url: $("#action_recherche_informations_remise_cheque").val(),
        data: { 'numero_cheque': numero_cheque, 'banque': banque },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#div_rechercher_infos").show(150);
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
            }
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

function recherche_factures_systeme() {
    $("#div_lien_imprime").hide();
    var numregle = $("#numregle").val();
    var mois = $("#mois").val();
    var annee = $("#annee").val();
    var codpresta = $("#prestataire").val();
    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 8000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ($.trim(mois) == '' || $.trim(annee) == '' || $.trim(codpresta) == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez remplir tous les champs obligatoires.</font>'
        })
        return;
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_recherche_factures_systeme").val();
    $('.boutons').hide();

    $.ajax({
        url: url,
        data: {
            'mois': mois,
            'annee': annee,
            'codpresta': codpresta
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);

        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);


            if (response == 'erreur') {
                $("#div_retour").html('');
                //$("#numregle").focus();
                Toast.fire({
                    icon: 'warning',
                    title: '<font style="font-size: 10pt; color: #073460">Le numéro saisie ne correspond pas à celui d\'une facture générée par un prestataire. Veuillez réessayer svp.</font>'
                });
                $('.boutons').show();
                return;
            }

            if (response == 'traite') {
                $("#div_retour").html('');
                //$("#numregle").focus();
                Toast.fire({
                    icon: 'warning',
                    title: '<font style="font-size: 10pt; color: #073460">Facture déjà traitée.</font>'
                });
                $('.boutons').show();
                return;
            }


            $('.boutons').show();
            $('html, body').animate({ scrollTop: '0px' }, 250);
        },
        statusCode: {

            404: function() {
                $('.boutons').show();
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 10000
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            $('.boutons').show();

            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 10000
            })
            return;
        }
    });
}

function commencer_saisie_manuelle_facture() {
    $("#div_lien_imprime").hide();
    var codpresta = $("#prestataire").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 8000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ($.trim(codpresta) == 0) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">VEUILLEZ SELECTIONNER LE PRESTATAIRE SVP.</font>'
        })
        $("#prestataire").focus();
        return;
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_commencer_saisie_factures_manuelles").val();
    $('.boutons').hide();

    $.ajax({
        url: url,
        data: {
            'codpresta': codpresta
        },
        type: 'post',
        success: function(response) {


            if (response == 'erreur') {
                $("#div_retour").html('');
                $("#numregle").focus();
                Toast.fire({
                    icon: 'warning',
                    title: '<font style="font-size: 10pt; color: #073460">Facture déjà traitée.</font>'
                });
                $('.boutons').show();
                return;
            } {
                $("#div_retour").html(response);
            }


            $('.boutons').show();
            $('html, body').animate({ scrollTop: '0px' }, 250);
        },
        statusCode: {

            404: function() {
                $('.boutons').show();
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 10000
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            $('.boutons').show();

            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 10000
            })
            return;
        }
    });
}

function ajouter_une_ligne() {

    $("#ajouterlignebtn").hide();
    var url = $("#action_ajouter_une_ligne").val();
    var nombreligne = $("#nombreligne").val() * 1 + 1;
    $("#ajoutligneLoader").show();

    $.ajax({
        url: url,
        data: {
            'nombreligne': nombreligne
        },
        type: 'post',
        success: function(response) {
            $("#suite_" + nombreligne).html(response);
            $("#nombreligne").val(nombreligne);
            $("#ajoutligneLoader").hide();
            $("#ajouterlignebtn").show();
        },
        statusCode: {

            404: function() {
                $("#ajoutligneLoader").hide();
                $("#ajouterlignebtn").show();
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 10000
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            $("#ajoutligneLoader").hide();
            $("#ajouterlignebtn").show();

            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 10000
            })
            return;
        }
    });

}

function traiter_reception_facture_systeme() {

    var numregle = $("#numregle").val();
    var codpresta = $("#codpresta").val();
    var codmed = $("#codmed").val();
    var datedep = $("#datedep").val();
    var typefact = $("#typefact").val();
    var recep_form = $("#recep_form").serialize();
    var mois = $("#mois").val();
    var annee = $("#annee").val();
    var codpresta = $("#prestataire").val();
    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })


    if (datedep == '') {
        $("#datedep").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460"> Veuillez renseigner la date de dépôt de la facture svp</font>'
        })
        return;
    }

    var today = new Date().toISOString().slice(0, 10);
    if (datedep > today) {
        $("#datedep").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La date de dépôt ne doit pas être supérieure à la date du jour.</font>'
        })
        return;
    }

    var dateFacture = $('#date_facture').val();
    if (dateFacture && datedep < dateFacture) {
        $("#datedep").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La date de dépôt doit être supérieure ou égale à la date de facture.</font>'
        })
        return;
    }

    if (typefact == 2 && codmed == 0) {
        $("#codmed").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer le medecin en charge de la facture svp</font>'
        })
        return;
    }


    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_traiter_reception_facture_systeme").val();
    $('.boutons').hide();

    $.ajax({
        url: url,
        data: recep_form + "&numregle=" + numregle + "&codpresta=" + codpresta + "&codmed=" + codmed + "&datedep=" + datedep + "&mois=" + mois + "&annee=" + annee,
        type: 'post',
        success: function(response) {
            $("#div_retour").html('');

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
            }

            if (response == 'ok') {
                $("#numregle").focus();
                $("#numero_reglement_cache").val($("#numregle").val());
                $("#numregle").val('');
                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Facture receptionée et traitée avec succès.</font>'
                });

                // OUVERTURE DU LIEN D'IMPRESSION
                $("#div_lien_imprime").show();
                //window.open($("#url_de_base").val() + 'imprimer_bordereau_reception/' + numregle, '_blank');
            }

            $('.boutons').show();
            $('html, body').animate({ scrollTop: '0px' }, 250);
        },
        statusCode: {

            404: function() {
                $('.boutons').show();
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 10000
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            $('.boutons').show();

            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 10000
            })
            return;
        }
    });
}

// function traiter_reception_factures_manuelles() {

//     var complement = 0;
//     var prefin = 0;
//     var codpresta = $("#prestataire").val();
//     var datfact = $("#datfact").val();
//     var datdep = $("#datdep").val();
//     var mois = $("#mois").val();
//     var annee = $("#annee").val();
//     // var periodconso = $("#periodconso").val();
//     var typfact = $("#typfact").val();
//     var codmed = $("#codmed").val();
//     //var montanttotal = $("#montanttotal").val();
//     var complementaire = $("#complementaire");
//     var prefinance = $("#prefinance");
//     var nombreligne = $("#nombreligne").val();
//     var recep_form = $("#recep_form").serialize();
//     var periodconso = mois + "/" + annee;

//     const Toast = Swal.mixin({
//         toast: true,
//         position: 'center-center',
//         showConfirmButton: true,
//         timer: 15000,
//         timerProgressBar: true,
//         didOpen: (toast) => {
//             toast.addEventListener('mouseenter', Swal.stopTimer)
//             toast.addEventListener('mouseleave', Swal.resumeTimer)
//         }
//     })

//     if (complementaire.is(":checked")) {
//         complement = 1;
//     }

//     if (prefinance.is(":checked")) {
//         prefin = 1;
//     }

//     if (codpresta == 0) {
//         $("#prestataire").focus();
//         Toast.fire({
//             icon: 'error',
//             title: '<font style="font-size: 10pt; color: #073460"> Veuillez renseigner le prestataire facture svp</font>'
//         })
//         return;
//     }

//     if (datfact == '') {
//         $("#datfact").focus();
//         Toast.fire({
//             icon: 'error',
//             title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer la date de facturation de la facture svp</font>'
//         })
//         return;
//     }

//     if (datdep == '') {
//         $("#datdep").focus();
//         Toast.fire({
//             icon: 'error',
//             title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer la date de depôt de la facture svp</font>'
//         })
//         return;
//     }

//     if (mois == '0') {
//         $("#mois").focus();
//         Toast.fire({
//             icon: 'error',
//             title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer le mois de la facture svp</font>'
//         })
//         return;
//     }

//     if (annee == '0') {
//         $("#annee").focus();
//         Toast.fire({
//             icon: 'error',
//             title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer l\'année de la facture svp</font>'
//         })
//         return;
//     }

//     if (periodconso == '') {
//         $("#periodconso").focus();
//         Toast.fire({
//             icon: 'error',
//             title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer la période de consommation svp</font>'
//         })
//         return;
//     }

//     if (typfact == 0) {
//         $("#typfact").focus();
//         Toast.fire({
//             icon: 'error',
//             title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer le type de la facture svp</font>'
//         })
//         return;
//     }

//     if ((codmed == 0) && (complement == 0)) {
//         $("#codmed").focus();
//         Toast.fire({
//             icon: 'error',
//             title: '<font style="font-size: 10pt; color: #073460"> Veuillez sélectionner le médecin svp</font>'
//         })
//         return;
//     }

//     // if (montanttotal==0 ||montanttotal=='' ) {
//     //     $("#typfact").focus();
//     //     Toast.fire({
//     //         icon: 'error',
//     //         title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer le type de la facture svp</font>'
//     //     })
//     //     return;
//     // }

//     $("#div_retour_verif").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
//     var url = $("#action_traiter_reception_factures_manuelles").val();
//     $('.boutons').hide();

//     $.ajax({
//         url: url,
//         data: recep_form + "&codpresta=" + codpresta + "&datfact=" + datfact + "&datdep=" + datdep + "&periodconso=" + periodconso + "&typfact=" + typfact + "&codmed=" + codmed + "&complementaire=" + complement + "&prefinance=" + prefin + "&nombreligne=" + nombreligne,
//         type: 'post',
//         success: function(response) {

//             $("#div_retour_verif").html(response);
//             if ($("#status").val() == 'erreur') {
//                 Toast.fire({
//                     icon: 'error',
//                     title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
//                 })
//                 $('.boutons').show();
//                 return;
//             }

//             $("#div_retour").html('');

//             if (response !== 'erreur') {
//                 $("#prestataire").focus();
//                 $("#numero_reglement_cache").val(response);
//                 $("#prestataire").val('');
//                 Toast.fire({
//                     icon: 'success',
//                     title: '<font style="font-size: 10pt; color: #073460">La facture a été enregistrée avec succès.</font>'
//                 });

//                 // OUVERTURE DU LIEN D'IMPRESSION
//                 $("#div_lien_imprime").show();
//                 window.open($("#url_de_base").val() + 'imprimer_bordereau_reception/' + response, '_blank');

//             }

//             $('.boutons').show();
//             $('html, body').animate({ scrollTop: '0px' }, 250);
//         },
//         statusCode: {

//             404: function() {
//                 $('.boutons').show();
//                 Swal.fire({
//                     position: 'top-center',
//                     icon: 'error',
//                     title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
//                     showConfirmButton: true,
//                     timer: 10000
//                 })
//                 return;
//             }
//         },
//         error: function(x, xs, xt) {
//             $('.boutons').show();

//             Swal.fire({
//                 position: 'top-center',
//                 icon: 'error',
//                 title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
//                 showConfirmButton: true,
//                 timer: 10000
//             })
//             return;
//         }
//     });
// }

function traiter_reception_facture_systeme() {

    var numregle = $("#numregle").val();
    var codpresta = $("#codpresta").val();
    var codmed = $("#codmed").val();
    var datedep = $("#datedep").val();
    var typefact = $("#typefact").val();
    var recep_form = $("#recep_form").serialize();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })


    if (datedep == '') {
        $("#datedep").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460"> Veuillez renseigner la date de dépôt de la facture svp</font>'
        })
        return;
    }

    var today = new Date().toISOString().slice(0, 10);
    if (datedep > today) {
        $("#datedep").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La date de dépôt ne doit pas être supérieure à la date du jour.</font>'
        })
        return;
    }

    var dateFacture = $('#date_facture').val();
    if (dateFacture && datedep < dateFacture) {
        $("#datedep").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La date de dépôt doit être supérieure ou égale à la date de facture.</font>'
        })
        return;
    }

    if (typefact == 2 && codmed == 0) {
        $("#codmed").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer le medecin en charge de la facture svp</font>'
        })
        return;
    }


    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_traiter_reception_facture_systeme").val();
    $('.boutons').hide();

    $.ajax({
        url: url,
        data: recep_form + "&numregle=" + numregle + "&codpresta=" + codpresta + "&codmed=" + codmed + "&datedep=" + datedep,
        type: 'post',
        success: function(response) {
            $("#div_retour").html('');

            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
            }

            if (response == 'ok') {
                $("#numregle").focus();
                $("#numero_reglement_cache").val($("#numregle").val());
                $("#numregle").val('');
                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Facture receptionée et traitée avec succès.</font>'
                });

                // OUVERTURE DU LIEN D'IMPRESSION
                $("#div_lien_imprime").show();
                window.open($("#url_de_base").val() + 'imprimer_bordereau_reception/' + numregle, '_blank');
            }

            $('.boutons').show();
            $('html, body').animate({ scrollTop: '0px' }, 250);
        },
        statusCode: {

            404: function() {
                $('.boutons').show();
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Erreur serveur, actualisez la page svp.</font>'
                }).then(function() {
                    recherche_factures_systeme();
                })
                return;
            }
        },
        error: function(xhr) {
            $('.boutons').show();

            let serverMessage = 'Erreur serveur, actualisez la page svp.';
            if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
                serverMessage = xhr.responseJSON.message;
            }

            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">' + serverMessage + '</font>'
            }).then(function() {
                recherche_factures_systeme();
            })
            return;
        }
    });
}

function traiter_reception_factures_manuelles() {

    var complement = 0;
    var prefin = 0;
    var codpresta = $("#prestataire").val();
    var datfact = $("#datfact").val();
    var datdep = $("#datdep").val();
    var mois = $("#mois").val();
    var annee = $("#annee").val();
    // var periodconso = $("#periodconso").val();
    var typfact = $("#typfact").val();
    var codmed = $("#codmed").val();
    //var montanttotal = $("#montanttotal").val();
    var complementaire = $("#complementaire");
    var prefinance = $("#prefinance");
    var nombreligne = $("#nombreligne").val();
    var recep_form = $("#recep_form").serialize();
    var periodconso = mois + "/" + annee;

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (complementaire.is(":checked")) {
        complement = 1;
    }

    if (prefinance.is(":checked")) {
        prefin = 1;
    }

    if (codpresta == 0) {
        $("#prestataire").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460"> Veuillez renseigner le prestataire facture svp</font>'
        })
        return;
    }

    if (datfact == '') {
        $("#datfact").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer la date de facturation de la facture svp</font>'
        })
        return;
    }

    if (datdep == '') {
        $("#datdep").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer la date de depôt de la facture svp</font>'
        })
        return;
    }

    var today = new Date().toISOString().slice(0, 10);
    if (datdep > today) {
        $("#datdep").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La date de dépôt ne doit pas être supérieure à la date du jour.</font>'
        })
        return;
    }

    if (datdep < datfact) {
        $("#datdep").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">La date de dépôt doit être supérieure ou égale à la date de facture.</font>'
        })
        return;
    }

    if (mois == '0') {
        $("#mois").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer le mois de la facture svp</font>'
        })
        return;
    }

    if (annee == '0') {
        $("#annee").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer l\'année de la facture svp</font>'
        })
        return;
    }

    if (periodconso == '') {
        $("#periodconso").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer la période de consommation svp</font>'
        })
        return;
    }

    if (typfact == 0) {
        $("#typfact").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer le type de la facture svp</font>'
        })
        return;
    }

    if ((codmed == 0) && (complement == 0)) {
        $("#codmed").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460"> Veuillez sélectionner le médecin svp</font>'
        })
        return;
    }

    // if (montanttotal==0 ||montanttotal=='' ) {
    //     $("#typfact").focus();
    //     Toast.fire({
    //         icon: 'error',
    //         title: '<font style="font-size: 10pt; color: #073460"> Veuillez indiquer le type de la facture svp</font>'
    //     })
    //     return;
    // }

    $("#div_retour_verif").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_traiter_reception_factures_manuelles").val();
    $('.boutons').hide();

    $.ajax({
        url: url,
        data: recep_form + "&codpresta=" + codpresta + "&datfact=" + datfact + "&datdep=" + datdep + "&periodconso=" + periodconso + "&typfact=" + typfact + "&codmed=" + codmed + "&complementaire=" + complement + "&prefinance=" + prefin + "&nombreligne=" + nombreligne,
        type: 'post',
        success: function(response) {

            $("#div_retour_verif").html(response);
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                $('.boutons').show();
                return;
            }

            $("#div_retour").html('');

            if (response !== 'erreur') {
                $("#prestataire").focus();
                $("#numero_reglement_cache").val(response);
                $("#prestataire").val('');
                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">La facture a été enregistrée avec succès.</font>'
                });

                // OUVERTURE DU LIEN D'IMPRESSION
                $("#div_lien_imprime").show();
                window.open($("#url_de_base").val() + 'imprimer_bordereau_reception/' + response, '_blank');

            }

            $('.boutons').show();
            $('html, body').animate({ scrollTop: '0px' }, 250);
        },
        statusCode: {

            404: function() {
                $('.boutons').show();
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Erreur serveur, actualisez la page svp.</font>'
                })
                return;
            }
        },
        error: function(xhr) {
            $('.boutons').show();

            let serverMessage = 'Erreur serveur, actualisez la page svp.';
            if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
                serverMessage = xhr.responseJSON.message;
            }

            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">' + serverMessage + '</font>'
            })
            return;
        }
    });
}
rwt = function(e) {
    e.href = $(e).data('wpurl') + '/' + $("#numero_reglement_cache").val();
}

function liste_des_sinistres_du_prestataire() {

    var codpresta = $("#prestataire").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 8000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if ($.trim(codpresta) == 0) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le prestataire svp.</font>'
        })
        $("#prestataire").focus();
        return;
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_liste_des_sinistres_du_prestataire").val();
    $('.boutons').hide();

    $.ajax({
        url: url,
        data: {
            'codpresta': codpresta
        },
        type: 'post',
        success: function(response) {
            $('.boutons').show();
            $("#div_retour").html(response);
            if ($("#status").val() == 'erreur') {
                $("#numregle").focus();
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });
                return;
            }
            $('html, body').animate({ scrollTop: '0px' }, 250);
        },
        statusCode: {

            404: function() {
                $('.boutons').show();
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 10000
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            $('.boutons').show();

            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 10000
            })
            return;
        }
    });
}

function saisir_des_bons_sur_le_sinistre(num_sinistre, total_sinistre) {

    $("#btn_ferme_modal_historique")[0].click();

    var codpresta = $("#prestataire").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 8000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    var url = $("#action_affichage_du_sinistre").val();
    $('.boutons').hide();

    $.ajax({
        url: url,
        data: {
            'codpresta': codpresta,
            'num_sinistre': num_sinistre,
            'total_sinistre': total_sinistre,
        },
        type: 'post',
        success: function(response) {
            $('.boutons').show();
            $("#div_retour").html(response);
            if ($("#status").val() == 'erreur') {
                $("#numregle").focus();
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });
                return;
            }
            $('html, body').animate({ scrollTop: '0px' }, 250);
        },
        statusCode: {

            404: function() {
                $('.boutons').show();
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 10000
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            $('.boutons').show();

            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 10000
            })
            return;
        }
    });
}

function montrer_les_details_du_sinitre_a_saisir(detail) {
    $("#numregle").val(detail.numregle);
    $("#nomcli").val(detail.nomcli);
    $("#nomedecin").val(detail.nomedecin);
    $("#libfact").val(detail.libfact);
    $("#typfact").val(detail.typfact);
    $("#idtypfact").val(detail.typfact);
    $("#refact").val(detail.refact);
    $("#datfact").val(detail.datfact);
    $("#datcrea").val(detail.datcrea);
    $("#montdepot").val(detail.montdepot);
    $("#datdep").val(detail.datdep);
    $("#montantsin").val(detail.montantsin);
    $("#montpaye").val(detail.montpaye);
    $("#montrejet").val(detail.montpaye);
    $("#numcli").val(detail.numcli);
    $("#numclisinistre").val(detail.numcli);
    $("#datecrea").val(detail.datcrea);
    $("#codtypets").val(detail.codtypets);
    $("#codmed").val(detail.codmed);
    $("#numrecep").val(detail.numrecep);
    $("#client_modif_sinistre").val(detail.numcli);
    $("#medecin_modif_sinistre").val(detail.codmed);
    $("#typfact_modif_sinistre").val(detail.typfact);
    $("#num_sinistre_modif").val(detail.numrecep);
    var period_affic = "";

    var decoup_period = detail.periodconso.split('-');
    if (decoup_period[1] == "01") {
        period_affic = "JANVIER " + decoup_period[0];
        $("#periodconso").val(period_affic);
        $("#mois").val(decoup_period[1]);
        $("#annee").val(decoup_period[0]);
    }
    if (decoup_period[1] == "02") {
        period_affic = "FEVRIER " + decoup_period[0];
        $("#periodconso").val(period_affic);
        $("#mois").val(decoup_period[1]);
        $("#annee").val(decoup_period[0]);
    }
    if (decoup_period[1] == "03") {
        period_affic = "MARS " + decoup_period[0];
        $("#periodconso").val(period_affic);
        $("#mois").val(decoup_period[1]);
        $("#annee").val(decoup_period[0]);
    }
    if (decoup_period[1] == "04") {
        period_affic = "AVRIL " + decoup_period[0];
        $("#periodconso").val(period_affic);
        $("#mois").val(decoup_period[1]);
        $("#annee").val(decoup_period[0]);
    }
    if (decoup_period[1] == "05") {
        period_affic = "MAI " + decoup_period[0];
        $("#periodconso").val(period_affic);
        $("#mois").val(decoup_period[1]);
        $("#annee").val(decoup_period[0]);
    }
    if (decoup_period[1] == "06") {
        period_affic = "JUIN " + decoup_period[0];
        $("#periodconso").val(period_affic);
        $("#mois").val(decoup_period[1]);
        $("#annee").val(decoup_period[0]);
    }
    if (decoup_period[1] == "07") {
        period_affic = "JUILLET " + decoup_period[0];
        $("#periodconso").val(period_affic);
        $("#mois").val(decoup_period[1]);
        $("#annee").val(decoup_period[0]);
    }
    if (decoup_period[1] == "08") {
        period_affic = "AOÛT " + decoup_period[0];
        $("#periodconso").val(period_affic);
        $("#mois").val(decoup_period[1]);
        $("#annee").val(decoup_period[0]);
    }
    if (decoup_period[1] == "09") {
        period_affic = "SEPTEMBRE " + decoup_period[0];
        $("#periodconso").val(period_affic);
        $("#mois").val(decoup_period[1]);
        $("#annee").val(decoup_period[0]);
    }
    if (decoup_period[1] == "10") {
        period_affic = "OCTOBRE " + decoup_period[0];
        $("#periodconso").val(period_affic);
        $("#mois").val(decoup_period[1]);
        $("#annee").val(decoup_period[0]);
    }
    if (decoup_period[1] == "11") {
        period_affic = "NOVEMBRE " + decoup_period[0];
        $("#periodconso").val(period_affic);
        $("#mois").val(decoup_period[1]);
        $("#annee").val(decoup_period[0]);
    }
    if (decoup_period[1] == "01") {
        period_affic = "JANVIER " + decoup_period[0];
        $("#periodconso").val(period_affic);
        $("#mois").val(decoup_period[1]);
        $("#annee").val(decoup_period[0]);
    }
    if (decoup_period[1] == "12") {
        period_affic = "DECEMBRE " + decoup_period[0];
        $("#periodconso").val(period_affic);
        $("#mois").val(decoup_period[1]);
        $("#annee").val(decoup_period[0]);
    }

    if (detail.complement == '1') {
        $("#complementaire").prop("checked", true);
    } else { $("#complementaire").prop("checked", false); }
    if (detail.valide == '1') {
        $("#validee").prop("checked", true);
        $("#en_reglement").prop("checked", true);
    } else {
        $("#validee").prop("checked", false);
        $("#en_reglement").prop("checked", false);
    }
    if (detail.prefinance == '1') {
        $("#prefinancee").prop("checked", true);
    } else { $("#prefinancee").prop("checked", false); }
    if (detail.regler == '1') {
        $("#reglee").prop("checked", true);
    } else { $("#reglee").prop("checked", false); }
    if (detail.archive == '1') {
        $("#archivee").prop("checked", true);
    } else { $("#archivee").prop("checked", false); }

    $("#numsin").val(detail.numrecep);
    $("#ref").val(detail.refact);
    //$("#datecrea").val($.date(detail.datcrea));

    $("#recep_form").hide();
    $("#form_detail").show();

    var url = $("#action_mise_en_session_montant_depose").val();

    $.ajax({
        url: url,
        data: {
            'montant': detail.montdepot,
        },
        type: 'post',
        success: function(response) {},
        statusCode: {
            404: function() {
                $("#btn_recherche_assure").show();
                $(".loader_recherche_assure").hide();
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 10000
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            $("#btn_recherche_assure").show();
            $(".loader_recherche_assure").hide();
            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 10000
            })
            return;
        }
    });
}

function retour_a_la_liste_des_sinistres() {
    $("#recep_form").show();
    $("#form_detail").hide();
    $("#form_saisir").hide();
    $('.valeurs_modifiables').prop('disabled', true);
}

function saisie_des_bons_du_sinistre_selectionne() {
    $("#recep_form").hide();
    $("#matricule").focus();
    $("#form_detail").hide();
    $("#form_saisir").show();
}

$.date = function(dateObject) {
    var d = new Date(dateObject);
    var day = d.getDate();
    var month = d.getMonth() + 1;
    var year = d.getFullYear();
    if (day < 10) {
        day = "0" + day;
    }
    if (month < 10) {
        month = "0" + month;
    }
    var date = day + "/" + month + "/" + year;

    return date;
};


function recherche_assure_pour_saisir_de_bons_manuels() {
    var matricule = $("#matricule").val();
    var numcli = $("#numcli").val();
    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (matricule == '') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le matricule de l\'assuré svp.</font>'
        })
        $("#matricule").focus();
        return;
    }

    var url = $("#action_recherche_matricule_saisi_de_bon").val();
    $("#btn_recherche_assure").hide();
    $('#buttondiv').show();
    $('#tablegif').hide();
    $('#loader_garanties').show();

    $(".loader_recherche_assure").show();

    $.ajax({
        url: url,
        data: {
            'matricule': matricule,
            'numcli': numcli
        },
        type: 'post',
        success: function(response) {
            $("#btn_recherche_assure").show();
            $(".loader_recherche_assure").hide();
            $("#div_retour_assure").html(response);

            $('#tablegif').show();
            $('#loader_garanties').hide();
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });
                $("#matricule").focus();
                $("#etapesGaranties").html('<span class="badge rounded-pill bg-youtube" style="font-size: 16pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">1/ RENSEIGNEZ LE MATRICULE DE L\'ASSURÉ</span>');
                return;
            } else {
                $("#nomassure").show();
                $("#nomassure").html($("#nom").val());
                afficher_liste_des_garanties_pour_le_type_de_bon();
                $("#etapesGaranties").html('<span class="badge rounded-pill bg-youtube" style="font-size: 16pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">2/ VEUILLEZ SELECTIONNER LE TYPE DE BON</span>');
            }

            $('html, body').animate({ scrollTop: '0px' }, 250);
        },
        statusCode: {
            404: function() {
                $("#btn_recherche_assure").show();
                $(".loader_recherche_assure").hide();
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 10000
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            $("#btn_recherche_assure").show();
            $(".loader_recherche_assure").hide();
            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 10000
            })
            return;
        }
    });
}


function afficher_liste_des_garanties_pour_le_type_de_bon(select_garantie) {
    $('#tablegif').hide();
    $('#loader_garanties').show();
    $('#loader_garanties1').show();
    var typebon = $("#typebon").val();
    var codpresta = $("#codpresta").val();
    var codtypets = $("#codtypets").val();
    var typfact = $("#idtypfact").val();
    var codgaran = $("#codgaran").val();
    var codprod = $("#codprod").val();
    var codgaransexiste = $("#codgaransexiste").val();
    var url = $("#action_afficher_liste_des_garanties").val();
    var mode = $('#mode').val();

    if (mode != 'MODIFICATION') {
        if ((typfact != 5) && (typfact != 2)) {
            $('#max_numbon').val(typebon);
            if (typebon == '') {

                $("#numbon").attr('readonly', 'readonly');

            } else if (typebon == 'CONS') {

                $("#numbon").removeAttr('readonly');
                document.getElementById("numbon").attributes["type"].value = "number";
                ////
                //$('#numbon').attr('maxlength', 7);

            } else {
                $("#numbon").removeAttr('readonly');
                document.getElementById("numbon").attributes["type"].value = "text";
                $("#numbon").val($("#typebon").val());
            }
        } else {

            if (typebon != 'CONS') {
                $("#numbon").val($("#typebon").val());
            }
            $("#numbon").removeAttr('readonly');
            document.getElementById("numbon").attributes["type"].value = "text";
        }

    } else {
        $("#numbon").removeAttr('readonly');
        document.getElementById("numbon").attributes["type"].value = "text";
    }

    if (select_garantie == 'oui') {
        $('html, body').animate({ scrollTop: $('#affiche_garanties').position().top }, 250);
    }

    $.ajax({
        url: url,
        data: {
            'typebon': typebon,
            'codpresta': codpresta,
            'codtypets': codtypets,
            'typfact': typfact,
            'codgaran': codgaran,
            'codprod': codprod,
            'codgaransexiste': codgaransexiste
        },
        type: 'post',
        success: function(response) {


            $("#affiche_garanties").html(response);
            //$("#tablegif").html(response);
            $('#tablegif').show();
            $('#loader_garanties').hide();
            //$('#loader_garanties1').hide();
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                });
                $("#typebon").focus();
                return;
            }
        },
        statusCode: {
            404: function() {
                $('#tablegif').show();
                $('#loader_garanties').hide();
                //$('#loader_garanties1').hide();
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 10000
                })
                return;
            }
        },
        error: function(x, xs, xt) {
            $('#tablegif').show();
            $('#loader_garanties').hide();
            //$('#loader_garanties1').hide();
            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 10000
            })
            return;
        }
    });

}


function enregistrer_le_bon_dans_decompt() {

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    var matricule = $("#matricule").val();
    var codpresta = $("#codpresta").val();
    var refact = $('#refact').val();
    var typebon = $("#typebon").val();
    var numbon = $("#numbon").val();
    var typfact = $('#typfact').val();
    var mode = $('#mode').val();
    // var id = $('#id').val();
    var today = $('#today').val();
    var datesoin = $('#datesoin').val();
    var datefinsoin = $('#datefinsoin').val();

    var numcli = $('#numclisinistre').val();
    var taux = $('#taux').val();
    var numrecep = $('#numrecep').val();
    var mtconv = $('#mtconv').val();
    var mtsoin = $('#mtsoin').val();
    var mtremb = $('#mtremb').val();
    var typpresta = $('#typpresta').val();
    var codgarans = $('#codgarans').val();
    var codmed = $('#codmed').val();
    var liste_codes_affection_saisie_bon = $('#liste_codes_affection_saisie_bon').val();

    //var nomassure = $("#nomassure").val(); Wills decompt
    if ((!matricule)) {

        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le matricule de l\'assuré svp.</font>'
        })
        $("#matricule").focus();
    }

    if (!typebon) {

        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez choisir le type de bon à saisir.</font>'
        })
        $("#typebon").focus();
        return;
    }

    if (!numbon) {

        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le numéro de bon.</font>'
        })
        $("#numbon").focus();
        return;
    }

    //2EME VERIFICATION DES MONTANTS
    var mtsoin = $("#mtsoin").val() * 1;
    var mtremb = $("#mtremb").val() * 1;
    if (mtsoin < mtremb) {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Impossible d\'avoir le montant de soins qui est strictement inférieur au montant remboursé.<br>Veuillez donc revoir les montants saisis.</font>'
        })
        $("#mtsoin").focus();
        return;
    }

    if (mode != 'MODIFICATION') {

        if ((typfact != 5) && (typfact != 2)) {
            if (typebon == 'CONS') {
                var max = 7;
                var min = 7;
                var msg = "Veuillez vérifier le numéro de bon, la longueur doit être de 7 caractères.";
            } else if ((typebon == 'ANA/') || (typebon == 'RAD/') || (typebon == 'ARM/')) {
                var max = 12;
                var min = 12;
                var msg = "Veuillez vérifier le numéro de la prise en charge, la longueur doit être de 12 caractères.";
            } else {
                var max = 11;
                var min = 11;
                var msg = "Veuillez vérifier le numéro de la prise en charge, la longueur doit être de 11 caractères.";
            }
            var long = numbon.length;
            if (long !== max) {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + msg + '</font>'
                })

                return;
            }
        } else {
            if (typebon != 'CONS') {
                if ((typebon == 'ANA/') || (typebon == 'RAD/')) {
                    var max = 14;
                    var min = 12;
                    var msg = "Veuillez vérifier le numéro de la prise en charge, la longueur doit être comprise entre 12 et 14 caractères.";
                } else {
                    var max = 13;
                    var min = 11;
                    var msg = "Veuillez vérifier le numéro de la prise en charge, la longueur doit comprise entre 11 et 13 caractères.";
                }
                var long = numbon.length;
                if (long > max) {
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + msg + '</font>'
                    })
                    return;
                }
                if (long < min) {
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + msg + '</font>'
                    });
                    return;
                }
            }
        }

    } else {

        var long = numbon.length;
        var msg = "Veuillez vérifier le numéro de la prise en charge, la longueur doit comprise entre 10 et 14 caractères.";
        if (long > 14) {

            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">' + msg + '</font>'
            })
            $("#numbon").focus();
            return;
        }
        if (long < 10) {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">' + msg + '</font>'
            })
            $("#numbon").focus();
            return;
        }
    }

    if (!datesoin) {

        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner la date de soin indiqué sur le bon</font>'
        })
        $("#datesoin").focus();
        return;
    }

    if (today < datesoin) {
        $('#datesoin').val('');
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Vous avez saisi une date de soin incorrect !!!</font>'
        })
        $("#datesoin").focus();
        return;
    }
    if (today < datefinsoin) {

        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Vous avez saisi une date de fin de soin incorrect !!!</font>'
        })
        $("#datefinsoin").focus();
        $('#datefinsoin').val('');
        return;
    }
    if (!codgarans) {

        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Veuillez cocher la garantie dans le tableau sur la gauche</font>'
        })
        $("#codgarans").focus();
        return;
    }

    var code_affection = $('#code_affection option:selected').toArray().map(item => item.value).join();

    if ((mode != 'MODIFICATION') && (typebon == 'CONS')) {
        if (!code_affection) {
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez indiquer les codes d\'affection sur le bon</font>'
            })
            $("#code_affection").focus();
            return;
        }
    }

    if (typpresta == 'P') {
        var code_medicament = $('#code_medicament').val();

        if ((mtexclu) && (mtexclu != 0)) {

            if (!motif) {

                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le motif du rejet</font>'
                })
                $("#code_medicament").focus();
                return;
            }

            var code_motif = $('#code_motif').val();

            if (!code_motif) {

                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le motif du rejet</font>'
                })
                $("#code_motif").focus();
                return;
            }

            var code_medicament = $('#code_medicament').val();

            if ((code_motif == 1) && (!code_medicament)) {

                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le ou les médicaments concernés par le rejet.</font>'
                })
                $("#code_motif").focus();
                return;
            }

            if ((code_motif == 1) && (!code_affection)) {

                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le ou les code(s) mentionné(s) sur le bon.</font>'
                })
                $("#code_affection").focus();
                return;
            }

            if ((code_motif == 2) && (!code_medicament)) {

                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le ou les médicaments concernés par le rejet.</font>'
                })
                $("#code_medicament").focus();
                return;
            }

            if (!code_medecin) {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Veuillez sélectionner le medecin qui à fait le rejet.</font>'
                })
                $("#code_medicament").focus();
                return;
            }
        }
    } else {
        var code_medicament = '';
        var code_affection = '';
    }

    if (isNaN(mtremb)) {

        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Impossible d\'enregistrer le bon sans montant à rembourser.</font>'
        })
        $("#mtremb").focus();
        return;
    }
    var mtexclu = $('#mtexclu').val();
    var motif = $('#motif').val();
    if ((mtexclu) && (mtexclu != 0)) {
        if (!motif) {

            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Veuillez renseigner le motif du rejet.</font>'
            })
            $("#motif").focus();
            return;
        }
    }

    $('#loader_fin_de_saisie').show(50);
    $('#div_retour').hide(50);
    $("#retour_enregistre_decompt").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_enregistre_bon_manuel").val(),
        data: {
            'matricule': matricule,
            'refact': refact,
            'typebon': typebon,
            'typfact': typfact,
            'numbon': numbon,
            'datesoin': datesoin,
            'datefinsoin': datefinsoin,
            'codgaran': codgarans,
            'code_affection': liste_codes_affection_saisie_bon,
            'numcli': numcli,
            'taux': taux,
            'numrecep': numrecep,
            'mtconv': mtconv,
            'mtsoin': mtsoin,
            'mtremb': mtremb,
            'mtexclu': mtexclu,
            'motif': motif,
            'codpresta': codpresta,
            'mode': mode,
            'typpresta': typpresta,
            'code_medicament': code_medicament,
            'codmed': codmed
        },
        type: 'post',
        success: function(reponse) {
            $('#retour_enregistre_decompt').html(reponse);

            $('#loader_fin_de_saisie').hide(50);
            $('#div_retour').show(50);

            if ($("#status_enreg_decompt").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }

            $(".vid").val(''); // réinitialiser les champs
            $(".vide").prop("checked", false); // réinitialiser les checkbox et radios
            $('#nomassure').hide();
            $('#nomassure').html('');
            document.getElementById("typebon").value = 0;
            $("#affiche_garanties").html('<table class="table table-bordered table-condensed" id="tablegif" style="height:331px;  width:100%;"><thead><th></th><th>Codes </th><th>Garanties</th></thead><tbody><tr><td colspan="3" style="text-align: center"><br><br><br><label style="color: red; font-size: 18px;text-align:center"><span class="badge rounded-pill bg-youtube" style="font-size: 16pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">1/ RENSEIGNEZ LE MATRICULE DE L\'ASSURÉ</span></label></td></tr></tbody></table>');
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le bon a été enregistré avec succès</font>',
            })
            vide_code_affection();
        },
        statusCode: {
            404: function() {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 10000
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
                timer: 10000
            })
            return;
        }



    });

}

function effectuer_remise_cheque(num_cheque_modif, codpresta) {
    var mandate = $("#mandate").val();
    var date_remise = $("#date_remise").val();
    var date_cheque = $("#date_cheque").val();
    var num_cheque = $("#num_cheque").val();
    var banque = $("#banque").val();
    var ancienne_banque = $("#ancienne_banque").val();
    var modifie_juste_info = $("#modifie_juste_info");

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (date_cheque.replace(/\s+/g, '') == '') {
        $("#date_cheque").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la date du chèque svp.</font>'
        })
        return;
    }

    if (num_cheque.replace(/\s+/g, '') == '') {
        $("#num_cheque").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro du chèque svp.</font>'
        })
        return;
    }

    if (banque.replace(/\s+/g, '') == '0') {
        $("#banque").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la banque svp.</font>'
        })
        return;
    }



    if (modifie_juste_info.is(":checked")) {
        var modification_juste = 'oui';
    } else {
        if (mandate.replace(/\s+/g, '') == '0') {
            $("#mandate").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le mandaté svp.</font>'
            })
            return;
        }

        if (date_remise.replace(/\s+/g, '') == '') {
            $("#date_remise").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de remise du chèque svp.</font>'
            })
            return;
        }
        var modification_juste = '';
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_effectuer_remise_cheque").val(),
        data: {
            'mandate': mandate,
            'num_cheque': num_cheque,
            'num_cheque_modif': num_cheque_modif,
            'codpresta': codpresta,
            'date_cheque': date_cheque,
            'ancienne_banque': ancienne_banque,
            'banque': banque,
            'date_remise': date_remise,
            'modification_juste': modification_juste
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Remise de chèque enregistrée avec succès.</font>'
                })
                // appelle_page('remise_cheque');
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

function rechercher_cheques_en_instance() {

    var prestataire = $("#prestataire").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (prestataire.replace(/\s+/g, '') == '0') {
        $("#prestataire").focus();
        $('html, body').animate({ scrollTop: $('#prestataire').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez un prestataire svp.</font>'
        })
        return;
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#div_rechercher_infos").hide(150);

    $.ajax({
        url: $("#action_rechercher_cheques_en_instance").val(),
        data: {
            'prestataire': prestataire
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#div_rechercher_infos").show(150);
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
            }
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

function alerter_le_prestataire_cheque_disponible() {
    var codpresta = $("#codpresta").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (codpresta.replace(/\s+/g, '') == '0') {
        $("#codpresta").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le prestataire svp.</font>'
        })
        return;
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_alerter_le_prestataire_cheque_disponible").val(),
        data: {
            'codpresta': codpresta
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le prestataire a été alerté avec succès.</font>'
            })
            appelle_page('alerter_prestataire_cheque_disponible');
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

function prestataires_deja_alertes_cheque_disponible() {
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $.ajax({
        url: $("#action_prestataires_deja_alertes_cheque_disponible").val(),
        data: {},
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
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

function recherche_informations_de_reedition_de_cheque() {
    var numero_cheque_a_remplacer = $("#numero_cheque_a_remplacer").val();
    var banque = $("#banque0").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numero_cheque_a_remplacer.replace(/\s+/g, '') == '') {
        $("#numero_cheque_a_remplacer").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro de chèque à remplacer svp.</font>'
        })
        return;
    }

    if (banque.replace(/\s+/g, '') == '0') {
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la banque svp.</font>'
        })
        return;
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#div_btn_verifier").hide(150);

    $.ajax({
        url: $("#action_recherche_informations_de_reedition_de_cheque").val(),
        data: { 'numero_cheque_a_remplacer': numero_cheque_a_remplacer, 'banque': banque },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            $("#div_btn_verifier").show(150);
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })
                return;
            }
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

function enregistrer_reedition_cheque(numcheq, ancien_montant, codpresta) {
    var numero_nouveau_cheque = $("#numero_nouveau_cheque").val();
    var montant_nouveau_cheque = $("#montant_nouveau_cheque").val();
    var date_edition_nouveau_cheque = $("#date_edition_nouveau_cheque").val();
    var date_remise_nouveau_cheque = $("#date_remise_nouveau_cheque").val();
    var banque_nouveau_cheque = $("#banque_nouveau_cheque").val();
    var mandate_nouveau_cheque = $("#mandate_nouveau_cheque").val();
    var motif_reprise_cheque = $("#motif_reprise_cheque").val();
    var banque_ancien_cheque = $("#banque_ancien_cheque").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numero_nouveau_cheque.replace(/\s+/g, '') == '') {
        $("#numero_nouveau_cheque").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro du nouveau chèque svp.</font>'
        })
        return;
    }

    if (montant_nouveau_cheque.replace(/\s+/g, '') == '') {
        $("#montant_nouveau_cheque").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le montant du nouveau chèque svp.</font>'
        })
        return;
    }

    if (date_edition_nouveau_cheque.replace(/\s+/g, '') == '') {
        $("#date_edition_nouveau_cheque").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la date d\'édition du nouveau chèque svp.</font>'
        })
        return;
    }

    if (date_remise_nouveau_cheque.replace(/\s+/g, '') == '') {
        $("#date_remise_nouveau_cheque").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de remise du nouveau chèque svp.</font>'
        })
        return;
    }

    if (banque_nouveau_cheque.replace(/\s+/g, '') == '0') {
        $("#banque_nouveau_cheque").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la banque du nouveau chèque svp.</font>'
        })
        return;
    }

    if (mandate_nouveau_cheque.replace(/\s+/g, '') == '0') {
        $("#mandate_nouveau_cheque").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le mandaté du nouveau chèque svp.</font>'
        })
        return;
    }

    if (motif_reprise_cheque.replace(/\s+/g, '') == '') {
        $("#motif_reprise_cheque").focus();
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le motif de reprise du chèque svp.</font>'
        })
        return;
    }

    $("#div_retour_verif").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#div_bouton_enregistrer").hide(150);

    $.ajax({
        url: $("#action_enregistrer_reedition_cheque").val(),
        data: {
            'numcheq': numcheq,
            'ancien_montant': ancien_montant,
            'numero_nouveau_cheque': numero_nouveau_cheque,
            'montant_nouveau_cheque': montant_nouveau_cheque,
            'date_edition_nouveau_cheque': date_edition_nouveau_cheque,
            'date_remise_nouveau_cheque': date_remise_nouveau_cheque,
            'banque_nouveau_cheque': banque_nouveau_cheque,
            'banque_ancien_cheque': banque_ancien_cheque,
            'mandate_nouveau_cheque': mandate_nouveau_cheque,
            'codpresta': codpresta,
            'motif_reprise_cheque': motif_reprise_cheque
        },
        type: 'post',
        success: function(response) {
            $("#div_retour_verif").html(response);
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Enregistrement effectué avec succès.</font>'
            })
            appelle_page('cheques_reedites');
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

function afficher_la_liste_des_cheques_reedites() {
    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $.ajax({
        url: $("#action_afficher_la_liste_des_cheques_reedites").val(),
        data: {},
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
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

function ajoute_sinistre(codpresta) {

    var numero_reglement = $("#numero_reglement").val();
    var facture_complementaire = $("#facture_complementaire");
    var facture_prefinancee = $("#facture_prefinancee");
    var societe = $("#societe").val();
    var montant = $("#montant").val();
    var reference_facture = $("#reference_facture").val();
    var type_facture = $("#type_facture").val();
    var date_depot = $("#date_depot").val();
    var date_facture = $("#date_facture").val();
    var medecin = $("#medecin").val();
    var periode_conso = $("#periode_conso").val();
    var num_regle = $("#num_regle").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numero_reglement.replace(/\s+/g, '') == '0') {
        $("#numero_reglement").focus();
        $('#conteneur_erreur').html('Sélectionnez le numéro de règlement svp.');
        $('#div_message_erreur').show();
        return;
    }

    if (facture_complementaire.is(":checked")) {
        facture_complementaire = '1';
    } else { facture_complementaire = '0'; }

    if (facture_prefinancee.is(":checked")) {
        facture_prefinancee = '1';
    } else { facture_prefinancee = '0'; }

    if (societe.replace(/\s+/g, '') == '0') {
        $("#societe").focus();
        $('#conteneur_erreur').html('Sélectionnez la société svp.');
        $('#div_message_erreur').show();
        return;
    }

    if ((montant.replace(/\s+/g, '') == '') || (montant.replace(/\s+/g, '') == '0')) {
        $("#montant").focus();
        $('#conteneur_erreur').html('Saisissez le montant du sinistre svp.');
        $('#div_message_erreur').show();
        return;
    }

    if (reference_facture.replace(/\s+/g, '') == '') {
        $("#reference_facture").focus();
        $('#conteneur_erreur').html('Saisissez la référence de la facture svp.');
        $('#div_message_erreur').show();
        return;
    }

    if (type_facture.replace(/\s+/g, '') == '0') {
        $("#type_facture").focus();
        $('#conteneur_erreur').html('Sélectionnez le type de la facture svp.');
        $('#div_message_erreur').show();
        return;
    }

    if (date_depot.replace(/\s+/g, '') == '') {
        $("#date_depot").focus();
        $('#conteneur_erreur').html('Saisissez la date de dépôt svp.');
        $('#div_message_erreur').show();
        return;
    }

    if (date_facture.replace(/\s+/g, '') == '') {
        $("#date_facture").focus();
        $('#conteneur_erreur').html('Saisissez la date de la facture svp.');
        $('#div_message_erreur').show();
        return;
    }

    if (medecin.replace(/\s+/g, '') == '0') {
        $("#medecin").focus();
        $('#conteneur_erreur').html('Sélectionnez un médecin svp.');
        $('#div_message_erreur').show();
        return;
    }


    $("#div_loader_offcanvas").html('<br><br><br><br><br><br><br><div style=""><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#div_body_offcanvas").hide(150);

    $.ajax({
        url: $("#action_ajoute_sinistre").val(),
        data: {
            'numero_reglement': numero_reglement,
            'facture_complementaire': facture_complementaire,
            'facture_prefinancee': facture_prefinancee,
            'societe': societe,
            'montant': montant,
            'reference_facture': reference_facture,
            'type_facture': type_facture,
            'date_depot': date_depot,
            'date_facture': date_facture,
            'periode_conso': periode_conso,
            'num_regle': num_regle,
            'codpresta': codpresta,
            'medecin': medecin
        },
        type: 'post',
        success: function(response) {
            $("#div_loader_offcanvas").html(response);
            if ($("#status").val() == 'erreur') {
                $('#conteneur_erreur').html($("#message").val());
                $('#div_message_erreur').show();
                $("#div_body_offcanvas").show(150);
                return;
            }
            $("#btn_ferme_offcanvas")[0].click();
            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Le sinistre a été ajouté avec succès.</font>'
            })
            liste_des_sinistres_du_prestataire();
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

function fin_de_saisie_des_bons_du_sinistre(action, id, param, montant_sinistre) {

    if (action == 'fin_saisie') {
        var numrecep = $('#numrecep').val();
    }
    if (action == 'validation') {
        var numrecep = id;
    }

    $("#titre_modal_historique").html('<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> LISTE DES BONS DU SINISTRE [ ' + numrecep + ' ] </div>');
    $("#btn_declenche_modal_universel_historique")[0].click();
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $.ajax({
        url: $("#action_fin_de_saisie_des_bons_du_sinistre").val(),
        data: { 'numrecep': numrecep, 'action': action, 'param': param, 'montant_sinistre': montant_sinistre },
        type: 'post',
        success: function(response) {
            $("#body_modal_historique").html(response);
            return;
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}


function valider_terminer_saisie(numrecep) {
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: true,
            timer: 15000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })
        // return;
    $.ajax({
        url: $("#action_valider_terminer_saisie").val(),
        data: { 'numrecep': numrecep },
        type: 'post',
        success: function(response) {
            $("#body_modal_historique").html(response);
            $("#btn_ferme_modal_historique")[0].click();

            liste_des_sinistres_du_prestataire();

            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">Saisie terminée pour la facture n° ' + numrecep + ', vous pouvez passer à une autre.</font>'
            })
            return;
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function valider_la_facture(numrecep) {
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: true,
            timer: 15000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })
        // return;
    $.ajax({
        url: $("#action_valider_la_facture").val(),
        data: { 'numrecep': numrecep },
        type: 'post',
        success: function(response) {
            $("#body_modal_historique").html(response);
            $("#btn_ferme_modal_historique")[0].click();

            recherche_factures_a_valider();

            Toast.fire({
                icon: 'success',
                title: '<font style="font-size: 10pt; color: #073460">La facture N° ' + numrecep + ' a été validée avec succès, vous pouvez passer à une autre.</font>'
            })
            return;
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function ajout_medicaments_declares_et_interdits(numfam_beneficiaire, matricule_beneficiaire) {
    $("#btn_ferme_modal_historique")[0].click();
    $(".espace_photo_beneficiaire").hide(150);
    $(".espace_ajout_medicaments_interdits_declares").show(150);
    $("#numfam_beneficiaire_medicament_ajout").val(numfam_beneficiaire);
    $("#matricule_beneficiaire_medicament_ajout").val(matricule_beneficiaire);
    $("#matricule_medicaments").html(matricule_beneficiaire);
    $("#boutons_ajout_medicaments").hide(150);
}

function vide_code_affection() {
    $.ajax({
        url: $("#action_vide_code_affection").val(),
        data: {},
        type: 'post',
        success: function(response) {
            $("#span_code_affection").html(response);
        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');
            return;
        }
    });
}

function affiche_plafonds_atteints(parametre) {
    if (parametre == 'retour') {} else { $("#btn_declenche_modal_universel_historique")[0].click(); }
    $("#titre_modal_historique").html('<div style="border-radius: 5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); text-align: center;" class="alert alert-primary d-flex align-items-center" role="alert"><i class="ti ti-list ti-xs"></i> PLAFONDS PHARMACIES ATTEINTS </div>');
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
        url: $("#action_affiche_plafonds_atteints").val(),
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

function rechercheInfosAssureConfort() {

    var matriculeConfort = $("#matriculeConfort").val();
    var numbon = $("#numbon").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    if (numbon.replace(/\s+/g, '') == '') {
        $("#numbon").focus();
        $('html, body').animate({ scrollTop: $('#numbon').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le numéro du bon.</font>'
        })
        return;
    }

    if (matriculeConfort.replace(/\s+/g, '') == '') {
        $("#matriculeConfort").focus();
        $('html, body').animate({ scrollTop: $('#matriculeConfort').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Saisissez le matricule confort.</font>'
        })
        return;
    }

    $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
    $("#div_rechercher_infos").hide(150);

    $.ajax({
        url: $("#action_recherche_infos_assure_confort").val(),
        data: {
            'numbon': numbon,'matriculeConfort': matriculeConfort,
        },
        type: 'post',
        success: function(response) {
            $("#div_retour").html(response);
            //$("#div_rechercher_infos").show(150);
            if ($("#status").val() == 'erreur') {
                Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                })

                return;
            }

            $('#section_products').show('slow');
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

function modifier_le_bon_decompt(details_bon) {
    var option = $("#option").val();

    $('#div_retour_modification_bon').html("");
    $('#div_retour_modification_bon').show(80);
    $('#div_retour').hide(80);
    // $("#body_modal_historique").html('<span style="font-weight: bold;"><center>En cours d\'affichage. Merci de patienter...</center></span>');
    $.ajax({
        url: $("#action_modifier_le_bon_decompt").val(),
        data: {
            'details_bon': details_bon,
            'option': option
        },
        type: 'post',
        success: function(response) {
            $("#div_retour_modification_bon").html(response);
            $("#btn_ferme_modal_historique")[0].click();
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

function liberer_demande(table, champ, numpch)
{
    Swal.fire({
    title: 'Confirmation',
    text: 'Cette demande est en cours de traitement. Voulez-vous la libérer quand même svp ?',
    icon: 'question',
    showCancelButton: true,
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Oui',
    cancelButtonText: 'Non',
    }).then((result) => {
        if (result.isConfirmed) {

            const Toast = Swal.mixin({
                toast: true,
                position: 'center-center',
                showConfirmButton: false,
                timer: 60000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

            var url = $('#action_libere_demande_prischar').val();

            Toast.fire({
                icon: 'info',
                title: '<font style="font-size: 10pt; color: #073460">Opération en cours. Veuillez patienter...</font>'
            })

            $.ajax({
                url: url,
                data: { 'table': table, 'champ': champ, 'numpch': numpch },
                type: 'post',
                success: function(response) {

                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'center-center',
                        showConfirmButton: true,
                        timer: 15000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        }
                    })

                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.</font>'
                    })

                    appelle_page('traiter_demandes');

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
        } else {
            if (page_retour == 'modal_liste_client') {
                $("#btn_liste_client")[0].click();
            }
        }
    })
}


function appelle_formulaire(form)
{
    $("#btn_declenche_modal_universel_historique")[0].click();
    $("#titre_modal_historique").html('');
    $("#body_modal_historique").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

    $.ajax({
    url: $("#action_form_parametre_archivage").val(),
    data: {'form': form},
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

function recherche_stats(param)
{
    var formData = new FormData();
    formData.append('param', param);

    if(param == 'famille')
    {
        formData.append('annee_famille', $("#annee_famille").val());
        formData.append('matricule_famille', $("#matricule_famille").val());
    }

    if(param == 'assure')
    {
        formData.append('annee_assure', $("#annee_assure").val());
        formData.append('matricule', $("#matricule").val());
    }

    if(param == 'client')
    {
        formData.append('annee_client', $("#annee_client").val());
        // formData.append('date_debut', $("#date_debut").val());
        // formData.append('date_fin', $("#date_fin").val());
        formData.append('client', $("#client").val());

        if($("#date_debut").val()=='' || $("#client").val()=='' || $("#date_fin").val()==''){
            $("error_stats").addClass("show");
            return
        }
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-right',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    })

    $(".div_btn_graph").hide(80);
    $("#retour_stats").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-chase sk-primary"><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div></div></center></div>');
    var iframe = $('<iframe>', {
            id: 'myIframe',
            style: 'width:100%;height:500px;border:none;'
        });

    $.ajax({
    url: $("#action_recherche_stats").val(),
    data: formData,
    type: 'POST',
    contentType: false,
    cache: false,
    processData: false,
    success: function(response){
            $("#retour_stats").html(response);
            $(".div_btn_graph").show(80);
            var donnees_graphe = $("#donnees_graphe").val();
            var tableauDonnees = JSON.parse(donnees_graphe);
            cree_graphe(tableauDonnees);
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
            $("#retour_stats").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-chase sk-primary"><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div><div class="sk-chase-dot"></div></div></center></div>');
            Swal.fire({
                position: 'top-center',
                icon: 'error',
                title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                showConfirmButton: true,
                timer: 15000,
            })
            return;
        },
        complete : function name(params) {
            // $("#retour_stats").html('');
            return ;
        }
    });
}

function imprimer_statistique_client(){

}

function cree_graphe(valeurs)
{
    const xValues = ["Jan.", "Fév.", "Mar.", "Avr.", "Mai", "Juin", "Juil.", "Août", "Sept.", "Oct.", "Nov.", "Déc."];
    const yValues = valeurs;
    const barColors = ["#210c9a", "#210c9a", "#210c9a", "#210c9a", "#210c9a", "#210c9a", "#210c9a", "#210c9a", "#210c9a", "#210c9a", "#210c9a", "#210c9a"];

    new Chart("graphe", {
        type: "bar",
        data: {
            labels: xValues,
            datasets: [{
                backgroundColor: barColors,
                data: yValues
            }]
        },
        options: {
            legend: { display: false },
            title: {
                display: true,
                text: ""
            }
        }
    });
}
} // Fermeture du bloc if (typeof window.dashboardScriptsInitialized === 'undefined')

// Fonction pour ouvrir le modal d'information sur un bon
function ouvrir_modal_information_bon() {
    try {
        console.log('📋 [ouvrir_modal_information_bon] Ouverture du modal');

        // Titre du modal
        const titleHtml = `
            <div style="border-radius: 5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); text-align: center;" class="alert alert-primary d-flex align-items-center" role="alert">
                <i class="bi bi-info-circle-fill"></i>&nbsp; INFORMATION SUR UN BON
            </div>
        `;

        // Formulaire de recherche
        const bodyHtml = `
            <div class="card" style="box-shadow: 0 4px 16px rgba(32,72,112,0.13); border-radius: 14px;">
                <div class="card-body">
                    <form id="form_recherche_information_bon">
                        <div class="row">
                            <div class="col-12 text-center>
                                <label class="form-label">Numéro du bon</label>
                                <input type="text" class="form-control" id="numero_bon_modal" name="numero_bon" placeholder="Entrez le numéro du bon">
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-12 text-center">
                                <button type="button" class="btn btn-primary" onclick="rechercher_information_bon_modal()">
                                    <i class="bi bi-search"></i> Rechercher
                                </button>
                            </div>
                        </div>
                    </form>
                    <div id="resultats_information_bon_modal" class="mt-4"></div>
                </div>
            </div>
        `;

        $("#titre_modal_historique").html(titleHtml);
        $("#body_modal_historique").html(bodyHtml);

        // Ouvrir le modal
        if (document.getElementById('btn_declenche_modal_universel_historique')) {
            document.getElementById('btn_declenche_modal_universel_historique').click();
        }

    } catch (e) {
        console.error('❌ [ouvrir_modal_information_bon] Erreur:', e);
    }
}

// Fonction pour rechercher les informations du bon dans le modal
function rechercher_information_bon_modal() {
    try {
        console.log('🔍 [rechercher_information_bon_modal] Recherche lancée');

        const numero_bon = $("#numero_bon_modal").val();
        const matricule_assure = $("#matricule_assure_modal").val();

        // Validation
        if (!numero_bon && !matricule_assure) {
            Swal.fire({
                icon: 'warning',
                title: 'Attention',
                text: 'Veuillez renseigner au moins un critère de recherche',
                timer: 3000
            });
            return;
        }

        // Loader
        $("#resultats_information_bon_modal").html(`
            <div style="text-align: center; padding: 20px;">
                <div class="sk-chase sk-primary">
                    <div class="sk-chase-dot"></div>
                    <div class="sk-chase-dot"></div>
                    <div class="sk-chase-dot"></div>
                    <div class="sk-chase-dot"></div>
                    <div class="sk-chase-dot"></div>
                    <div class="sk-chase-dot"></div>
                </div>
            </div>
        `);

        // Requête AJAX
        $.ajax({
            url: 'rechercher_information_bon',
            type: 'POST',
            data: {
                numero_bon: numero_bon,
                matricule_assure: matricule_assure,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log('✅ [rechercher_information_bon_modal] Succès');
                $("#resultats_information_bon_modal").html(response);
            },
            error: function(xhr, status, error) {
                console.error('❌ [rechercher_information_bon_modal] Erreur:', error);
                $("#resultats_information_bon_modal").html(`
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i>
                        Erreur lors de la recherche. Veuillez réessayer.
                    </div>
                `);
            }
        });

    } catch (e) {
        console.error('❌ [rechercher_information_bon_modal] Erreur:', e);
    }
}
