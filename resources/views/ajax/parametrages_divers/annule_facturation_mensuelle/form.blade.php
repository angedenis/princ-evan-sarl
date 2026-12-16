@php $mois_actuel = date('m'); @endphp
<style>
    .modern-card-annule {
        container: annule-facturation / inline-size;
        /* border: 1px solid #e2eaf1; */
        /* border-top: 4px solid #58b8e5; */
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 14px 36px rgba(27, 55, 79, 0.09);
        margin-bottom: 1.5rem;
    }
    .modern-card-annule > .card-body {
        padding: clamp(1rem, 2.2vw, 2rem);
    }
    .annule-page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .annule-page-heading__title {
        display: flex;
        align-items: center;
        gap: 0.9rem;
    }
    .annule-page-heading__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 48px;
        height: 48px;
        border-radius: 12px;
        color: #087e8b;
        background: #e8f7f8;
        font-size: 1.4rem;
    }
    .annule-page-heading h1 {
        margin: 0;
        color: #17324d;
        font-size: clamp(1.2rem, 2vw, 1.55rem);
        font-weight: 700;
        letter-spacing: -0.02em;
    }
    .annule-page-heading p {
        margin: 0.25rem 0 0;
        color: #718096;
        font-size: 0.9rem;
    }
    .modern-btn-annule-danger,
    .modern-btn-annule-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        min-height: 44px;
        padding: 0.65rem 1rem;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 650;
        line-height: 1.2;
        text-decoration: none;
        transition: background-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }
    .modern-btn-annule-danger {
        color: #fff;
        background: #c9344d;
        box-shadow: 0 5px 12px rgba(201, 52, 77, 0.16);
    }
    .modern-btn-annule-danger:hover {
        color: #fff;
        background: #ad293f;
        transform: translateY(-1px);
    }
    .modern-btn-annule-cancel {
        color: #475569;
        background: #fff;
        border-color: #d7e0e8;
    }
    .modern-btn-annule-cancel:hover {
        color: #17324d;
        background: #f5f8fa;
        box-shadow: 0 4px 12px rgba(27, 55, 79, 0.08);
    }
    .modern-btn-annule-ouvrir {
        color: #fff;
        background: #087e8b;
        border-color: #087e8b;
        box-shadow: 0 5px 12px rgba(8, 126, 139, 0.16);
    }
    .modern-btn-annule-ouvrir:hover {
        color: #fff;
        background: #066a75;
        transform: translateY(-1px);
    }
    .modern-btn-annule-fermer {
        color: #fff;
        background: #475569;
        border-color: #475569;
    }
    .modern-btn-annule-fermer:hover {
        color: #fff;
        background: #334155;
    }
    .annule-warning {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
        padding: 0.9rem 1rem;
        border: 1px solid #f1d9a8;
        border-radius: 12px;
        color: #76521b;
        background: #fff9eb;
        font-size: 0.88rem;
    }
    .annule-warning i {
        margin-top: 0.1rem;
        font-size: 1.1rem;
    }
    .annule-fields.row {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
        margin: 0 0 1.25rem;
    }
    .annule-fields.row > [class*="col-"] {
        width: auto;
        max-width: none;
        padding: 0;
        margin: 0 !important;
    }
    .annule-field-provider {
        grid-column: span 2;
    }
    .modern-card-annule .form-label {
        display: block;
        margin-bottom: 0.4rem;
        color: #40566d;
        font-size: 0.83rem;
        font-weight: 650;
    }
    .modern-card-annule .select2-container {
        width: 100% !important;
    }
    .modern-card-annule .select2-container--default .select2-selection--single {
        height: 46px;
        border: 1px solid #d7e1e9;
        border-radius: 9px;
        background: #fbfcfd;
    }
    .modern-card-annule .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding-left: 12px;
        color: #243b53;
        line-height: 44px;
        font-size: 0.9rem;
    }
    .modern-card-annule .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 44px;
        right: 4px;
    }
    .annule-period-hint {
        margin: -0.35rem 0 1.25rem;
        color: #718096;
        font-size: 0.82rem;
    }
    #div_btn_recherche {
        margin-top: 1rem;
        padding: 1rem;
        border: 1px solid #e7edf3;
        border-radius: 14px;
        background: #f8fafc;
    }
    .annule-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
    }
    .annule-actions .modern-btn-annule-danger {
        min-width: 220px;
    }
    .annule-actions .modern-btn-annule-cancel {
        min-width: 150px;
    }
    @container annule-facturation (max-width: 900px) {
        .annule-fields.row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @container annule-facturation (max-width: 560px) {
        .annule-page-heading {
            align-items: flex-start;
            flex-direction: column;
        }
        .annule-page-heading .modern-btn-annule-cancel {
            width: 100%;
        }
        .annule-fields.row {
            grid-template-columns: minmax(0, 1fr);
        }
        .annule-field-provider {
            grid-column: auto;
        }
        .annule-actions {
            flex-direction: column-reverse;
        }
        .annule-actions .modern-btn-annule-danger,
        .annule-actions .modern-btn-annule-cancel {
            width: 100%;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .modern-btn-annule-danger,
        .modern-btn-annule-cancel {
            transition: none;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    {{-- <div class="modern-breadcrumb-annule">
        <a onclick="appelle_page('accueil')">Accueil</a> /
        <a onclick="appelle_page('parametrages_divers')"><strong>Paramétrages divers</strong></a> /
        <span style="color:#e11d48;"><i class="menu-icon tf-icons ti ti-x"></i> {{@$bandeau}}</span>
    </div> --}}
    <div class="col-12">
        <div class="modern-card-annule">
            <div class="card-body">
                <header class="annule-page-heading">
                    <div class="annule-page-heading__title">
                        <span class="annule-page-heading__icon" aria-hidden="true"><i class="ti ti-file-invoice"></i></span>
                        <div>
                            <h1>Annuler une facturation mensuelle</h1>
                            <p>Sélectionnez un prestataire et la période de dépôt à traiter.</p>
                        </div>
                    </div>
                    <button type="button" id="btn_ouvrir_mois" class="modern-btn-annule-cancel modern-btn-annule-ouvrir" onclick="ouvrir_mois_depot();">
                        <i class="ti ti-lock-open" aria-hidden="true"></i> Ouvrir mois/année
                    </button>
                </header>
                <div class="annule-warning" role="note">
                    <i class="ti ti-alert-triangle" aria-hidden="true"></i>
                    <span>La suppression des données de facturation est définitive. Vérifiez le prestataire et la période avant de continuer.</span>
                </div>
                <div class="row g-3 align-items-end annule-fields">
                    <div class="col-md-6 col-12 mb-2 annule-field-provider">
                        <label for="prestataire" class="form-label">Prestataire *</label>
                        <select id="prestataire" class="select2 form-select form-select-lg">
                            <option value="0">Sélectionnez</option>
                            @foreach($presta as $value)
                            <option value="{{$value->codpresta}}">{{$value->codpresta}} - {{$value->nompresta}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-12 mb-2">
                        <label for="mois" class="form-label">Mois de dépôt *</label>
                        <select disabled id="mois" class="select2 form-select form-select-lg">
                            <option @if(date('m') == '01') selected @endif value="01">JANVIER</option>
                            <option @if(date('m') == '02') selected @endif value="02">FEVRIER</option>
                            <option @if(date('m') == '03') selected @endif value="03">MARS</option>
                            <option @if(date('m') == '04') selected @endif value="04">AVRIL</option>
                            <option @if(date('m') == '05') selected @endif value="05">MAI</option>
                            <option @if(date('m') == '06') selected @endif value="06">JUIN</option>
                            <option @if(date('m') == '07') selected @endif value="07">JUILLET</option>
                            <option @if(date('m') == '08') selected @endif value="08">AOÛT</option>
                            <option @if(date('m') == '09') selected @endif value="09">SEPTEMBRE</option>
                            <option @if(date('m') == '10') selected @endif value="10">OCTOBRE</option>
                            <option @if(date('m') == '11') selected @endif value="11">NOVEMBRE</option>
                            <option @if(date('m') == '12') selected @endif value="12">DECEMBRE</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-12 mb-2">
                        <label for="annee" class="form-label">Année de dépôt *</label>
                        <select disabled id="annee" class="select2 form-select form-select-lg">
                            <option selected value="{{date('Y')}}">{{date('Y')}}</option>
                        </select>
                    </div>

                </div>
                <p class="annule-period-hint"><i class="ti ti-info-circle me-1" aria-hidden="true"></i>Le mois et l’année restent verrouillés jusqu’à l’ouverture de la période.</p>
                <div class="row">
                    <div class="col-12">
                        <div class="btn_afficher" id="div_btn_recherche">
                            <div class="annule-actions">
                                <button onclick="supprime_facturation_mensuelle();" type="button" class="modern-btn-annule-danger">
                                    <i class="ti ti-trash" aria-hidden="true"></i> Supprimer les données
                                </button>
                                <button onclick="appelle_page('parametrages_divers');" type="button" class="modern-btn-annule-cancel">
                                    <i class="ti ti-x" aria-hidden="true"></i> Annuler
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_supprime_facturation_mensuelle" value="{{('supprime_facturation_mensuelle')}}">

<script>
    function ouvrir_mois_depot() {
        var estDesactive = $("#mois").prop("disabled");

        $("#mois, #annee").prop("disabled", !estDesactive);

        if (estDesactive) {
            $("#btn_ouvrir_mois")
                .removeClass("modern-btn-annule-ouvrir")
                .addClass("modern-btn-annule-fermer")
                .html('Fermer mois/année <i class="ti ti-lock me-1"></i>');
        } else {
            $("#btn_ouvrir_mois")
                .removeClass("modern-btn-annule-fermer")
                .addClass("modern-btn-annule-ouvrir")
                .html('Ouvrir mois/année <i class="ti ti-lock-open me-1"></i>');
        }
    }

    function supprime_facturation_mensuelle()
    {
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
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le prestataire svp.</font>'
            })
            return;
        }

        if (mois.replace(/\s+/g, '') == '0') {
            $("#mois").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le mois de dépôt de facture svp.</font>'
            })
            return;
        }

        if (annee.replace(/\s+/g, '') == '0') {
            $("#annee").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez l\'année de dépôt de facture svp.</font>'
            })
            return;
        }

        $(".btn_afficher").hide(100);
        var url = $("#action_supprime_facturation_mensuelle").val();
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: url,
            data: {
                    'prestataire': prestataire,
                    'mois': mois,
                    'annee': annee
                  },
            type: 'post',
            success: function(response) {
                $("#div_retour").html(response);
                $(".btn_afficher").show(100);

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.</font>'
                })
                appelle_page('annule_facturation_mensuelle');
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
</script>
