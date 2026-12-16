@php
    use App\Models\All_model;
    $all_model = new All_model();

    if((session()->get('userdata')['user_profil'] == '4')||(session()->get('userdata')['user_profil'] == '5')||(session()->get('userdata')['user_profil'] == '8')||(session()->get('userdata')['user_profil'] == '9'))
    {
        $champs_desactive = 'disabled';
    }else
    {
        $champs_desactive = '';
    }
@endphp
<style>
    /* Vue-like login look */
    .modern-card {
        background: radial-gradient(120% 120% at 0% 0%, #f8fafc 0%, #eef5ff 40%, #ffffff 100%);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(2, 8, 23, 0.08), 0 2px 8px rgba(2, 8, 23, 0.04);
        padding: 24px 20px 20px 20px;
        margin-bottom: 28px;
        border: 1px solid #e2e8f0;
    }
    .modern-badge {
        background: #3b82f6;
        color: #fff;
        border-radius: 999px;
        font-size: 11pt;
        padding: 6px 12px;
        margin-right: 6px;
        font-weight: 600;
        box-shadow: 0 6px 14px rgba(59, 130, 246, 0.18);
    }
    .modern-btn {
        border-radius: 999px;
        font-weight: 600;
        font-size: 11pt;
        padding: 8px 18px;
        margin: 2px 4px;
        box-shadow: 0 8px 18px rgba(2, 8, 23, 0.12);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .modern-btn-success {
        background: linear-gradient(135deg, #22c55e 0%, #86efac 100%);
        color: #0f172a;
        border: none;
    }
    .modern-btn-info {
        background: linear-gradient(135deg, #3b82f6 0%, #93c5fd 100%);
        color: #0f172a;
        border: none;
    }
    .modern-btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #fca5a5 100%);
        color: #0f172a;
        border: none;
    }
    .modern-btn-success:hover, .modern-btn-info:hover, .modern-btn-danger:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 24px rgba(2, 8, 23, 0.18);
        color: #fff;
    }
    .modern-section-title {
        font-size: 18pt;
        font-weight: 700;
        color: #fff;
        margin-bottom: 18px;
    }
    .modern-tab-content {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 8px 22px rgba(2, 8, 23, 0.06);
        background: #ffffff;
        margin-bottom: 24px;
        padding: 18px 12px 12px 12px;
    }
    .modern-tab-nav .nav-link.active {
        background: #4560a1;
        color: #fff !important;
        font-weight: 700;
        border-radius: 12px 12px 0 0;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
    }
    .modern-tab-nav .nav-link {
        color: #4560a1;
        font-weight: 600;
        font-size: 12.5pt;
        border-radius: 12px 12px 0 0;
        margin-right: 4px;
        background: #f1f5f9;
        transition: background 0.2s, color 0.2s;
    }
    .modern-tab-nav .nav-link:not(.active):hover {
        background: #e2e8f0;
        color: #fff;
    }
    .modern-label {
        font-size: 12.5px;
        font-weight: 600;
        color: #0f172a;
    }
    .modern-panel {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 24px rgba(2, 8, 23, 0.06);
        background: #ffffff;
        width: 100%;
        padding-top: 6px;
        padding-bottom: 6px;
    }
    .modern-panel-danger {
        border: 1px solid #fecaca;
        background: #fff1f2;
        box-shadow: 0 10px 24px rgba(239, 68, 68, 0.12);
        border-radius: 14px;
        width: 100%;
        padding-top: 6px;
        padding-bottom: 6px;
    }
    .modern-actions {
        background: #f8fafc;
        border: 1px dashed #e2e8f0;
        border-radius: 14px;
        width: 100%;
        padding: 10px 0;
    }
    .modern-photo {
        width: 180px;
        height: 210px;
        /*object-fit: cover;*/
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 22px rgba(2, 8, 23, 0.12);
        cursor: pointer;
    }
    .modern-soft-badge {
        background: #eff6ff;
        color: #1e3a8a;
        border-radius: 10px;
        font-weight: 700;
    }

    .prime-base-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
        margin: 8px 0;
        padding: 14px 18px;
        border: 1px solid #d6e5f2;
        border-left: 5px solid #58b8e5;
        border-radius: 14px;
        background: linear-gradient(115deg, #f3f8ff 0%, #ffffff 58%, #eef8fc 100%);
        box-shadow: 0 7px 18px rgba(32, 72, 112, 0.09);
    }

    .prime-base-card__label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #315a7d;
        font-size: 0.98rem;
        font-weight: 700;
    }

    .prime-base-card__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #e4f3fb;
        color: #2785b3;
        font-size: 1.1rem;
    }

    .prime-base-card__amount {
        color: #b42332;
        font-size: clamp(1.15rem, 2.2vw, 1.5rem);
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        text-align: right;
        white-space: nowrap;
    }

    .prime-base-card__currency {
        margin-left: 5px;
        color: #64748b;
        font-size: 0.85rem;
        font-weight: 700;
    }

    @media (max-width: 575.98px) {
        .prime-base-card {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
            padding: 12px 14px;
        }

        .prime-base-card__amount {
            padding-left: 43px;
            text-align: left;
        }
    }
</style>

<div id="div_famille_existante" class="row modern-card">
    <div class="col-xl-12">
        <!-- <h6 class="text-muted">Filled Pills</h6> -->
        <div class="modern-tab-nav nav nav-pills mb-3 nav-fill" role="tablist">
            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-justified-home" aria-controls="navs-pills-justified-home" aria-selected="true"><i class="tf-icons ti ti-user ti-xs me-1"></i> <strong>Renseignements famille</strong></button>
            <button id="tab_beneficiaires" type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#beneficiaires" aria-controls="beneficiaires" aria-selected="false"><i class="tf-icons ti ti-users ti-xs me-1"></i> <strong>Bénéficiaires</strong> <span class="modern-badge bg-danger">{{count($resultat) ?? 0}}</span></button>
            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#fiche_adhesion" aria-controls="fiche_adhesion" aria-selected="false"><i class="tf-icons ti ti-file-text ti-xs me-1"></i> <strong>Fiche d'adhésion</strong></button>
        </div>
        <div class="tab-content modern-tab-content">
                <div class="tab-pane fade show active" id="navs-pills-justified-home" role="tabpanel">
                    <div class="card-body">
                        <div class="row modern-panel" style="font-size: 12pt; font-weight: bold;">
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-2 col-form-label">Police :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$resultat[0]->polrempl ?? ""}}</span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Compagnie :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$resultat[0]->libcomp ?? ""}}</span>
                                    </div>
                                    <div class="col-md-2 col-form-label">N° de carte :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->numcart ?? 'Aucun'}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Client :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->nomcli ?? ""}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Adhésion :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr(@$resultat[0]->datadh ?? "")}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Incorporation :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr(@$resultat[0]->dateincorp ?? "")}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Famille :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{@$resultat[0]->numfam ?? ""}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Matricule :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{@$resultat[0]->matricule ?? ""}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Nom :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->nom ?? ""}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Prénoms :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->prenoms ?? ""}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Carte éditée :</div>
                                    <div class="col-md-2 col-form-label">
                                    @if(@$resultat[0]->carte == 1)
                                        <label class="switch switch-primary">
                                            <span class="switch-label"style="font-size: 12pt;"><strong>Oui</strong></span>
                                            <input id="checkbox_carte_editee" type="checkbox" class="switch-input" checked="" disabled>
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on">
                                                    <i class="ti ti-check"></i>
                                                </span>
                                                <span class="switch-off">
                                                    <i class="ti ti-x"></i>
                                                </span>
                                            </span>
                                        </label>
                                    @else
                                        <label class="switch switch-primary">
                                            <span class="switch-label"style="font-size: 12pt;"><strong>Non</strong></span>
                                            <input id="checkbox_carte_editee" type="checkbox" class="switch-input" disabled>
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on">
                                                    <i class="ti ti-check"></i>
                                                </span>
                                                <span class="switch-off">
                                                    <i class="ti ti-x"></i>
                                                </span>
                                            </span>
                                        </label>
                                    @endif
                                    </div>
                                    <div class="col-md-2 col-form-label">Assurance :</div>
                                    <div class="form-check col-md-2 col-form-label">
                                        @if(@$resultat[0]->replik == 1)
                                            <label class="switch switch-primary">
                                                <!--<span class="switch-label"style="font-size: 12pt;"><strong>Oui</strong></span>-->
                                                <input id="adherent_deja_assure" type="checkbox" class="switch-input" checked="" disabled>
                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on">
                                                        <i class="ti ti-check"></i>
                                                    </span>
                                                    <span class="switch-off">
                                                        <i class="ti ti-x"></i>
                                                    </span>
                                                </span>
                                            </label>
                                        @else
                                            <label class="switch switch-primary">
                                                <!--<span class="switch-label"style="font-size: 12pt;"><strong>Non</strong></span>-->
                                                <input id="adherent_deja_assure" type="checkbox" class="switch-input">
                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on">
                                                        <i class="ti ti-check"></i>
                                                    </span>
                                                    <span class="switch-off">
                                                        <i class="ti ti-x"></i>
                                                    </span>
                                                </span>
                                            </label>
                                        @endif
                                    </div>
                                    <div class="col-md-2 col-form-label">Confort :</div>
                                    <div class="form-check col-md-2 col-form-label">
                                        @if(@$resultat[0]->confort == 1)
                                            <label class="switch switch-primary">
                                                <span class="switch-label"style="font-size: 12pt;"><strong>Oui</strong></span>
                                                <input id="coche_decoche_confort" type="checkbox" class="switch-input" checked="">
                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on">
                                                        <i class="ti ti-check"></i>
                                                    </span>
                                                    <span class="switch-off">
                                                        <i class="ti ti-x"></i>
                                                    </span>
                                                </span>
                                            </label>
                                        @else
                                            <label class="switch switch-primary">
                                                <span class="switch-label"style="font-size: 12pt;"><strong>Non</strong></span>
                                                <input id="coche_decoche_confort" type="checkbox" class="switch-input" disabled>
                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on">
                                                        <i class="ti ti-check"></i>
                                                    </span>
                                                    <span class="switch-off">
                                                        <i class="ti ti-x"></i>
                                                    </span>
                                                </span>
                                            </label>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <br>
                                <center>
                                    <img @if($champs_desactive == '') onclick="selectionne_img_famille('photo_{{@$resultat[0]->matricule }}');" id="div_photo_{{@$resultat[0]->matricule }}" @endif class="modern-photo" src="{{photo_assure(@$resultat[0]->matricule )}}">
                                </center><br>
                                <input style="display: none;" onchange="upload_image_famille('{{@$resultat[0]->matricule }}'); loadFile(event);" accept="image/png" name="photo_{{@$resultat[0]->matricule }}" id="photo_{{@$resultat[0]->matricule }}" type="file" />
                            </div>
                        </div>
                        <br>

                        {{-- Documents PDF : Carte ancien assureur & Prélèvement --}}
                        @php
                            $numfam_docs = @$resultat[0]->numfam;
                            $matricule_docs = @$resultat[0]->matricule;
                            $dossier_docs = "../doc_archives/" . $numfam_docs . "/";
                            $fichier_carte_ant = "CARTE_ANT_ASSUR_" . $matricule_docs . ".PDF";
                            $fichier_prelevement = "PRELEVEMENT_" . $matricule_docs . ".PDF";
                            $carte_ant_existe = File::exists($dossier_docs . $fichier_carte_ant);
                            $prelevement_existe = File::exists($dossier_docs . $fichier_prelevement);
                            $url_carte_ant = "https://sogemad.com/doc_archives/" . $numfam_docs . "/" . $fichier_carte_ant;
                            $url_prelevement = "https://sogemad.com/doc_archives/" . $numfam_docs . "/" . $fichier_prelevement;
                        @endphp
                        @if($carte_ant_existe || $prelevement_existe)
                        <div class="row modern-panel p-3" style="font-size: 12pt; font-weight: bold;">
                            <div class="col-md-12 mb-2">
                                <h6 style="font-weight: 700; color: #0f172a;"><i class="ti ti-file-description me-1"></i> Documents de l'adhérent</h6>
                            </div>
                            <div class="col-md-12 mb-2">
                                @if($carte_ant_existe)
                                <button type="button" class="btn rounded-pill btn-primary waves-effect waves-light me-2" onclick="toggle_iframe_doc('iframe_carte_ant_assur');" style="box-shadow: 0 6px 14px rgba(59,130,246,0.18);">
                                    <i class="ti ti-file-text me-1"></i> Carte ancien assureur
                                </button>
                                @endif
                                @if($prelevement_existe)
                                <button type="button" class="btn rounded-pill btn-info waves-effect waves-light" onclick="toggle_iframe_doc('iframe_prelevement');" style="box-shadow: 0 6px 14px rgba(59,130,246,0.18);">
                                    <i class="ti ti-file-text me-1"></i> Document de prélèvement
                                </button>
                                @endif
                            </div>
                            @if($carte_ant_existe)
                            <div id="iframe_carte_ant_assur" class="col-md-12 mt-2" style="display: none;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong>Carte ancien assureur</strong>
                                    <a href="{{ $url_carte_ant }}" target="_blank" class="btn btn-sm rounded-pill btn-outline-primary"><i class="ti ti-external-link me-1"></i> Ouvrir dans un nouvel onglet</a>
                                </div>
                                <iframe src="{{ $url_carte_ant }}" style="width: 100%; height: 500px; border: 1px solid #e2e8f0; border-radius: 10px;"></iframe>
                            </div>
                            @endif
                            @if($prelevement_existe)
                            <div id="iframe_prelevement" class="col-md-12 mt-2" style="display: none;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong>Document de prélèvement</strong>
                                    <a href="{{ $url_prelevement }}" target="_blank" class="btn btn-sm rounded-pill btn-outline-info"><i class="ti ti-external-link me-1"></i> Ouvrir dans un nouvel onglet</a>
                                </div>
                                <iframe src="{{ $url_prelevement }}" style="width: 100%; height: 500px; border: 1px solid #e2e8f0; border-radius: 10px;"></iframe>
                            </div>
                            @endif
                        </div>
                        <br>
                        @endif

                    </div>
                </div>
                <div class="tab-pane fade" id="beneficiaires" role="tabpanel">
                    <div class="row p-sm-4 p-0 espace_photo_beneficiaire modern-panel">
                        @php $i = 1; @endphp
                        @foreach($resultat as $value)
                            <div class="col-sm-6 col-xs-6 col-md-3 col-lg-3 mb-3">
                                <div class="modern-panel" style="padding: 6px;">
                                    <div class="mb-md-0 mb-4 ps-0">
                                        <center>
                                            <img id="membre_{{$value->matricule}}" data-bs-toggle="modal" data-bs-target="#exLargeModal" onclick="affiche_informations_beneficiaire('{{$value->matricule}}', '{{@$resultat[0]->confort}}', '{{@$resultat[0]->matricule_confort}}');" class="modern-photo" style="margin-top: 5px;" src="{{photo_assure($value->matricule)}}">
                                            <!-- <span class="badge rounded-pill bg-danger text-white badge-notifications h-px-20 w-px-20">{{$i}}</span> -->
                                        </center><br>
                                    </div>
                                    <strong>
                                        <center>{{$value->matricule}}</center>
                                        <center>{{$value->nomassure}}</center>
                                        <center>
                                            @if($value->datret)
                                                <center><span class="badge bg-label-danger" style="font-size: 12pt; width: 100%;">Retiré le {{date_fr($value->datret)}}</span></center>
                                            @endif
                                            @if($value->datesuspend)
                                                <center><span class="badge bg-label-danger" style="font-size: 12pt; width: 100%;">Suspendu le {{date_fr($value->datesuspend)}}</span></center>
                                            @endif
                                            @if((!$value->datret)&&(!$value->datesuspend))
                                                <center><span class="badge bg-label-success" style="font-size: 12pt; width: 100%;">Actif</span></center>
                                            @endif
                                        </center>
                                    </strong>
                                </div>
                            </div>
                            @php $i++; @endphp
                        @endforeach
                    </div>
                    @if($champs_desactive == '')
                    <div class="row p-sm-4 p-0 espace_ajout_medicaments_interdits_declares modern-panel" style="font-size: 12pt; font-weight: bold;">
                        <div class="col-md-2 col-form-label">
                            <button onclick="annuler_ajout_medicaments_interdits_declares();" type="button" class="btn btn-dark waves-effect waves-light">
                                <i class="tf-icons ti ti-arrow-left ti-xs me-1"></i> Retour
                            </button>
                            <br>
                            <br>
                        </div>
                        <span class="badge rounded-pill bg-warning bg-glow" style="font-size: 14pt; font-weight: bold;">Ajout de médicaments déclarés ou interdits sur le matricule : <span id="matricule_medicaments"></span></span>
                        <div class="col-md-4 col-form-label">
                            <label for="medicaments_declares_ajout" class="form-label" style="font-size: 12pt;"><strong>Médicament déclaré * :</strong></label>
                            <input style="font-weight: bold;" class="form-control" type="text" id="medicaments_declares_ajout" placeholder="Saisir un médicament">
                            <div id="affiche_medicaments_declares"></div>
                        </div>
                        <div id="div_btn_ajoute_medicament_declare" class="col-md-1 col-form-label">
                            <br>
                            <button title="Ajouter le médicament déclaré" onclick="ajoute_medicament_declare();" type="button" class="btn btn-icon rounded-pill btn-info waves-effect waves-light">
                                <i class="tf-icons ti ti-plus"></i>
                            </button>
                        </div>
                        <div class="col-md-3 col-form-label">
                            <label for="medicaments_interdits_ajout" class="form-label" style="font-size: 12pt;"><strong>Médicament interdit * :</strong></label>
                            <input style="font-weight: bold;" class="form-control" type="text" id="medicaments_interdits_ajout" placeholder="Saisir un médicament">
                            <div id="affiche_medicaments_interdits"></div>
                        </div>
                        <div class="col-md-3 col-form-label">
                            <label for="motif_interdiction_medicament" class="form-label" style="font-size: 12pt;"><strong>Motif * :</strong></label>
                            <input style="font-weight: bold;" class="form-control" type="text" id="motif_interdiction_medicament" placeholder="Saisir un motif">
                        </div>
                        <div id="div_btn_ajoute_medicament_interdit" class="col-md-1 col-form-label">
                            <br>
                            <button title="Ajouter le médicament interdit" onclick="ajoute_medicament_interdit();" type="button" class="btn btn-icon rounded-pill btn-youtube waves-effect waves-light">
                                <i class="tf-icons ti ti-plus"></i>
                            </button>
                        </div>
                        <div id="retour_ajout_produits"></div>
                    </div>
                    <br>
                    @endif

                </div>
                {{-- Tab Fiche d'adhésion --}}
                <div class="tab-pane fade" id="fiche_adhesion" role="tabpanel">
                    @php
                        $numfam_fiche = @$resultat[0]->numfam;
                        $matricule_fiche = @$resultat[0]->matricule;
                        $dossier_fiche = "../doc_archives/" . $numfam_fiche . "/";
                        $fichier_fiche = "FI_ADH_" . $numfam_fiche . ".PDF";
                        $fichier_carte_ant_fiche = "CARTE_ANT_ASSUR_" . $matricule_fiche . ".PDF";
                        $fichier_prelevement_fiche = "PRELEVEMENT_" . $matricule_fiche . ".PDF";
                        $fiche_existe = File::exists($dossier_fiche . $fichier_fiche);
                        $carte_ant_fiche_existe = File::exists($dossier_fiche . $fichier_carte_ant_fiche);
                        $prelevement_fiche_existe = File::exists($dossier_fiche . $fichier_prelevement_fiche);
                        $url_fiche = "https://sogemad.com/doc_archives/" . $numfam_fiche . "/" . $fichier_fiche;
                        $url_carte_ant_fiche = "https://sogemad.com/doc_archives/" . $numfam_fiche . "/" . $fichier_carte_ant_fiche;
                        $url_prelevement_fiche = "https://sogemad.com/doc_archives/" . $numfam_fiche . "/" . $fichier_prelevement_fiche;
                    @endphp
                    <div class="row modern-panel p-3" style="font-size: 12pt; font-weight: bold;">
                        <div class="col-md-12 mb-3">
                            <h5 style="font-weight: 700; color: #0f172a;"><i class="ti ti-file-text me-1"></i> Fiche d'adhésion - Famille {{ $numfam_fiche }}</h5>
                        </div>
                        @if($fiche_existe)
                        <!--<div class="col-md-12 mb-3">-->
                        <!--    <iframe src="{{ $url_fiche }}" style="width: 100%; height: 600px; border: 1px solid #e2e8f0; border-radius: 10px;"></iframe>-->
                        <!--</div>-->
                        <div class="col-md-12 mb-3 text-center">
                            <a href="{{ $url_fiche }}" target="_blank" class="btn rounded-pill btn-primary waves-effect waves-light" style="box-shadow: 0 8px 18px rgba(2, 8, 23, 0.12);">
                                <i class="ti ti-file ti-xs me-1"></i> Ouvrir la fiche d'adhésion
                            </a>
                        </div>
                        @else
                        <div class="col-md-12 mb-3">
                            <div class="alert alert-warning" style="border-radius: 10px; font-size: 12pt;">
                                <i class="ti ti-alert-triangle me-1"></i> Aucune fiche d'adhésion n'a été importée pour cette famille. Veuillez importer le document ci-dessous.
                            </div>
                        </div>
                        @endif
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-size: 12pt;"><strong>{{ $fiche_existe ? 'Remplacer' : 'Importer' }} la fiche d'adhésion (PDF) :</strong></label>
                            <input type="file" accept=".pdf" id="input_fiche_adhesion" class="form-control" style="font-weight: bold;" @if($champs_desactive == 'disabled') disabled @endif>
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <button onclick="upload_fiche_adhesion('{{ $numfam_fiche }}');" type="button" class="btn rounded-pill btn-success waves-effect waves-light" style="box-shadow: 0 8px 18px rgba(2, 8, 23, 0.12);" @if($champs_desactive == 'disabled') disabled @endif>
                                <i class="ti ti-upload ti-xs me-1"></i> {{ $fiche_existe ? 'Remplacer le document' : 'Importer le document' }}
                            </button>
                        </div>

                        <div class="col-md-12 mt-2 mb-3">
                            <h5 style="font-weight: 700; color: #0f172a;"><i class="ti ti-id me-1"></i> Carte ancien assureur</h5>
                        </div>

                        @if($carte_ant_fiche_existe)
                        <!--<div class="col-md-12 mb-3">-->
                        <!--    <iframe src="{{ $url_carte_ant_fiche }}" style="width: 100%; height: 600px; border: 1px solid #e2e8f0; border-radius: 10px;"></iframe>-->
                        <!--</div>-->
                        <div class="col-md-12 mb-3 text-center">
                            <a href="{{ $url_carte_ant_fiche }}" target="_blank" class="btn rounded-pill btn-primary waves-effect waves-light" style="box-shadow: 0 8px 18px rgba(2, 8, 23, 0.12);">
                                <i class="ti ti-card ti-xs me-1"></i> Ouvrir la carte ancien assureur
                            </a>
                        </div>
                        @else
                        <div class="col-md-12 mb-3">
                            <div class="alert alert-warning" style="border-radius: 10px; font-size: 12pt;">
                                <i class="ti ti-alert-triangle me-1"></i> Aucune carte ancien assureur n'a été importée pour cet adhérent. Veuillez importer le document ci-dessous.
                            </div>
                        </div>
                        @endif
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-size: 12pt;"><strong>{{ $carte_ant_fiche_existe ? 'Remplacer' : 'Importer' }} la carte ancien assureur (PDF) :</strong></label>
                            <input type="file" accept=".pdf" id="input_carte_ancien_assureur_fiche" class="form-control" style="font-weight: bold;" @if($champs_desactive == 'disabled') disabled @endif>
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <button onclick="upload_documents_creation_famille('{{ $matricule_fiche }}', '{{ $numfam_fiche }}', 'carte_ant_assur', ($('#input_carte_ancien_assureur_fiche')[0] && $('#input_carte_ancien_assureur_fiche')[0].files.length > 0) ? $('#input_carte_ancien_assureur_fiche')[0].files[0] : null);" type="button" class="btn rounded-pill btn-success waves-effect waves-light" style="box-shadow: 0 8px 18px rgba(2, 8, 23, 0.12);" @if($champs_desactive == 'disabled') disabled @endif>
                                <i class="ti ti-upload ti-xs me-1"></i> {{ $carte_ant_fiche_existe ? 'Remplacer le document' : 'Importer le document' }}
                            </button>
                        </div>
                        <div class="col-md-12 mt-2 mb-3">
                            <h5 style="font-weight: 700; color: #0f172a;"><i class="ti ti-credit-card me-1"></i> Document de prélèvement</h5>
                        </div>

                        @if($prelevement_fiche_existe)
                        <!--<div class="col-md-12 mb-3">-->
                        <!--    <iframe src="{{ $url_prelevement_fiche }}" style="width: 100%; height: 600px; border: 1px solid #e2e8f0; border-radius: 10px;"></iframe>-->
                        <!--</div>-->
                        <div class="col-md-12 mb-3 text-center">
                            <a href="{{ $url_prelevement_fiche }}" target="_blank" class="btn rounded-pill btn-info waves-effect waves-light" style="box-shadow: 0 8px 18px rgba(2, 8, 23, 0.12);">
                                <i class="ti ti-cash ti-xs me-1"></i> Ouvrir le document de prélèvement
                            </a>
                        </div>
                        @else
                        <div class="col-md-12 mb-3">
                            <div class="alert alert-warning" style="border-radius: 10px; font-size: 12pt;">
                                <i class="ti ti-alert-triangle me-1"></i> Aucun document de prélèvement n'a été importé pour cet adhérent. Veuillez importer le document ci-dessous.
                            </div>
                        </div>
                        @endif
                        <div class="col-md-6 mb-3">
                            <label class="form-label" style="font-size: 12pt;"><strong>{{ $prelevement_fiche_existe ? 'Remplacer' : 'Importer' }} le document de prélèvement (PDF) :</strong></label>
                            <input type="file" accept=".pdf" id="input_document_prelevement_fiche" class="form-control" style="font-weight: bold;" @if($champs_desactive == 'disabled') disabled @endif>
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <button onclick="upload_documents_creation_famille('{{ $matricule_fiche }}', '{{ $numfam_fiche }}', 'prelevement', ($('#input_document_prelevement_fiche')[0] && $('#input_document_prelevement_fiche')[0].files.length > 0) ? $('#input_document_prelevement_fiche')[0].files[0] : null);" type="button" class="btn rounded-pill btn-success waves-effect waves-light" style="box-shadow: 0 8px 18px rgba(2, 8, 23, 0.12);" @if($champs_desactive == 'disabled') disabled @endif>
                                <i class="ti ti-upload ti-xs me-1"></i> {{ $prelevement_fiche_existe ? 'Remplacer le document' : 'Importer le document' }}
                            </button>
                        </div>
                    </div>
                </div>
                @if($champs_desactive == '')
                <div class="tab-pane fade" id="carte_egaree" role="tabpanel">
                    <div class="row p-sm-4 p-0 modern-panel">
                        @php $i = 1; @endphp
                        @foreach($resultat as $value)
                            <div class="col-sm-6 col-xs-6 col-md-3 col-lg-3 mb-3">
                                <div class="modern-panel" style="padding: 6px;">
                                    <div class="mb-md-0 mb-4 ps-0">
                                        <center>
                                            <img id="carte_membre_{{$value->matricule}}" onclick="carte_egaree_generation_autre_matricule('{{$value->matricule}}', '{{@$resultat[0]->numfam}}');" class="modern-photo" src="{{photo_assure($value->matricule)}}">
                                            <span class="badge rounded-pill bg-danger text-white badge-notifications h-px-20 w-px-20">{{$i}}</span>
                                        </center><br>
                                    </div>
                                    <strong>
                                        <center>{{$value->matricule}}</center>
                                        <center>{{$value->nomassure}}</center>
                                        <center>
                                            @if($value->cartedesactive)
                                                <center><span class="badge bg-label-danger" style="font-size: 12pt; width: 100%;">Carte égarée</span></center>
                                            @else
                                                <center><span class="badge bg-label-success" style="font-size: 12pt; width: 100%;">Carte active</span></center>
                                            @endif
                                        </center>
                                    </strong>
                                </div>
                            </div>
                            @php $i++; @endphp
                        @endforeach
                    </div>
                </div>
                <div class="tab-pane fade" id="resiliation_suspension" role="tabpanel">
                    <div class="row modern-panel" style="font-size: 12pt; font-weight: bold;">
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-2 col-form-label">Police :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$resultat[0]->polrempl}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Compagnie :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$resultat[0]->libcomp}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Police interne :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$resultat[0]->numpol}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Carte éditée :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">@if(@$resultat[0]->carte == 1) Oui @else Non @endif</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">N° de carte :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->numcart ?? 'Aucun'}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Client :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->nomcli}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Adhésion :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr(@$resultat[0]->datadh)}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Incoporation :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr(@$resultat[0]->dateincorp)}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Famille :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{@$resultat[0]->numfam}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Matricule :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{@$resultat[0]->matricule}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Nom :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->nom}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Prénoms :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->prenoms}}</span></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <br>
                            <center>
                                <img onclick="selectionne_img_famille('photo_{{@$resultat[0]->matricule}}');" id="div_photo_{{@$resultat[0]->matricule}}" class="modern-photo" src="{{photo_assure(@$resultat[0]->matricule)}}">
                            </center><br>
                            <input style="display: none;" onchange="upload_image_famille('{{@$resultat[0]->matricule}}'); loadFile(event);" accept="image/png" name="photo_{{@$resultat[0]->matricule}}" id="photo_{{@$resultat[0]->matricule}}" type="file" />
                        </div>
                    </div>
                    <br>
                    <div class="row p-sm-4 p-0 modern-panel" style="font-size: 12pt; font-weight: bold;">
                        <div class="col-md-6 col-form-label">
                            <label for="date_suspension_famille" class="form-label" style="font-size: 12pt;"><strong>Date de suspension de la famille :</strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_suspension_famille" placeholder="Date de suspension" value="{{@$resultat[0]->datesuspend}}">
                        </div>
                        <div class="col-md-6 col-form-label">
                            <label for="date_retrait_famille" class="form-label" style="font-size: 12pt;"><strong>Date de retrait de la famille :</strong></label>
                            <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_retrait_famille" placeholder="Date de retrait" value="{{@$resultat[0]->datret}}">
                        </div>
                        <div class="col-md-6 col-form-label">
                            <label for="motif_suspension_famille" class="form-label" style="font-size: 12pt;"><strong>Motif de suspension de la famille :</strong></label>
                            <textarea class="form-control" id="motif_suspension_famille" rows="2" placeholder="Motif de suspension" style="font-weight: bold;">{{@$resultat[0]->motif_suspension}}</textarea>
                        </div>
                        <div class="col-md-6 col-form-label">
                            <label for="motif_retrait_famille" class="form-label" style="font-size: 12pt;"><strong>Motif de retrait de la famille :</strong></label>
                            <textarea class="form-control" id="motif_retrait_famille" rows="2" placeholder="Motif de retrait" style="font-weight: bold;">{{@$resultat[0]->motif_retrait}}</textarea>
                        </div>
                    </div>
                    <br>
                    <div class="row p-sm-4 p-0 modern-panel" style="font-size: 12pt; font-weight: bold;">
                        <div class="col-md-12 col-form-label">
                            <label class="switch switch-primary">
                                <span class="switch-label"style="font-size: 12pt;"><strong>Cette action s'applique à toute la famille. Je comprends et je veux l'exécuter : </strong></span>
                                <input id="checkbox_validation_resiliation_famille" type="checkbox" class="switch-input">
                                <span class="switch-toggle-slider">
                                    <span class="switch-on">
                                        <i class="ti ti-check"></i>
                                    </span>
                                    <span class="switch-off">
                                        <i class="ti ti-x"></i>
                                    </span>
                                </span>
                            </label>
                        </div>
                    </div>
                    <div id="boutons_suspension_resiliation" class="divider divider-dashed">
                        <div class="modern-actions">
                            <br>
                            <center>
                                <button onclick="resiliation_suspension_famille('{{@$resultat[0]->numfam}}');" type="button" class="btn rounded-pill btn-warning waves-effect waves-light">
                                    <i class="tf-icons ti ti-check ti-xs me-1"></i> Appliquer à toute la famille
                                </button>
                                <button onclick="affiche_toutes_informations_famille_assure('{{@$resultat[0]->numfam}}');" type="button" class="btn rounded-pill btn-youtube waves-effect waves-light">
                                    <i class="tf-icons ti ti-x ti-xs me-1"></i> Annuler l'opération
                                </button>
                            </center>
                            <br>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="famille_confort" role="tabpanel">
                    <div class="divider divider-dashed">
                        <div class="divider-text">
                            <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge rounded-pill bg-dark">Informations de la famille de base</span>
                        </div>
                    </div>
                    <div class="row modern-panel" style="font-size: 12pt; font-weight: bold;">
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-2 col-form-label">Police :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$resultat[0]->polrempl}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Compagnie :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$resultat[0]->libcomp}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Police interne :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$resultat[0]->numpol}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Carte éditée :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">@if(@$resultat[0]->carte == 1) Oui @else Non @endif</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">N° de carte :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->numcart ?? 'Aucun'}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Client :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->nomcli}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Adhésion :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr(@$resultat[0]->datadh)}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Incoporation :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr(@$resultat[0]->dateincorp)}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Famille :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{@$resultat[0]->numfam}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Matricule :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{@$resultat[0]->matricule}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Nom :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->nom}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Prénoms :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$resultat[0]->prenoms}}</span></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <br>
                            <center>
                                <img onclick="selectionne_img_famille('photo_{{@$resultat[0]->matricule}}');" id="div_photo_{{@$resultat[0]->matricule}}" class="modern-photo" src="{{photo_assure(@$resultat[0]->matricule)}}">
                            </center><br>
                            <input style="display: none;" onchange="upload_image_famille('{{@$resultat[0]->matricule}}'); loadFile(event);" accept="image/png" name="photo_{{@$resultat[0]->matricule}}" id="photo_{{@$resultat[0]->matricule}}" type="file" />
                        </div>
                    </div>
                    @if((@$resultat[0]->confort != 1)&&(@$resultat[0]->polrempl != '1262'))
                    <br>
                    <div class="row modern-panel" style="font-size: 12pt; font-weight: bold;">
                        <div class="col-md-12 col-form-label">
                            <label for="produit_souscrit_confort" class="form-label" style="font-size: 12pt;"><strong>Sélectionnez le produit confort souscrit par l'assuré :</strong></label>
                            <select id="produit_souscrit_confort" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez le produit</option>
                                @foreach($produits_confort as $value)
                                <option value="{{$value->codprod}}|{{$value->mtprod}}">{{$value->libprod}}</option>
                                @endforeach
                            </select>
                            <div id="div_affiche_prime_de_base" class="mt-3"></div>
                        </div>
                    </div>
                    <br>
                    <div class="row modern-panel" style="font-size: 12pt; font-weight: bold;">
                        <div id="boutons_suspension_resiliation" class="divider divider-dashed">
                            <div class="modern-actions">
                                <br>
                                <center>
                                    @if(@$resultat[0]->confort != 1)
                                    <button onclick="genere_famille_confort('{{@$resultat[0]->numfam}}', '{{@$resultat[0]->matricule}}');" type="button" class="btn rounded-pill btn-primary active waves-effect waves-light">
                                        <i class="tf-icons ti ti-umbrella ti-xs me-1"></i> Générer et lier la famille confort
                                    </button>
                                    <button onclick="affiche_toutes_informations_famille_assure('{{@$resultat[0]->numfam}}');" type="button" class="btn rounded-pill btn-youtube waves-effect waves-light">
                                        <i class="tf-icons ti ti-x ti-xs me-1"></i> Annuler l'opération
                                    </button>
                                    @else
                                    <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge rounded-pill bg-dark">Informations de la famille confort</span>
                                    @endif
                                </center>
                                <br>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(@$resultat[0]->confort == 1)
                    @php
                        $matricule_confort = @$resultat[0]->matricule_confort;
                        $suite_req = " AND adherent.matricule = '$matricule_confort' ORDER BY codefiliation ASC ";
                        $infos_confort = $all_model->recherche_assure($suite_req);
                    @endphp
                    <div class="divider divider-dashed">
                        <div class="divider-text">
                            <span style="width: 100%; margin-bottom: 5px; font-weight: bold; font-size: 13pt;" class="badge rounded-pill bg-dark">Informations de la famille confort</span>
                        </div>
                    </div>
                    <div class="row modern-panel" style="font-size: 12pt; font-weight: bold;">
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-2 col-form-label">Police :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$infos_confort[0]->polrempl ?? ""}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Compagnie :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$infos_confort[0]->libcomp ?? ""}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Police interne :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{@$infos_confort[0]->numpol ?? ""}}</span>
                                </div>
                                <div class="col-md-2 col-form-label">Carte éditée :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">@if(@$infos_confort[0]->carte ?? "" == 1) Oui @else Non @endif</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">N° de carte :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$infos_confort[0]->numcart ?? 'Aucun'}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Client :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$infos_confort[0]->nomcli ?? ""}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Adhésion :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr(@$infos_confort[0]->datadh)}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Incoporation :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr(@$infos_confort[0]->dateincorp)}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Famille confort :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{@$infos_confort[0]->numfam ?? ""}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Matricule confort :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{@$infos_confort[0]->matricule ?? ""}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Nom :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$infos_confort[0]->nom ?? ""}}</span></span>
                                </div>
                                <div class="col-md-2 col-form-label">Prénoms :</div>
                                <div class="col-md-4 col-form-label">
                                    <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{@$infos_confort[0]->prenoms ?? ""}}</span></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <br>
                            <center>
                                <img onclick="selectionne_img_famille('photo_{{@$resultat[0]->matricule}}');" id="div_photo_{{@$resultat[0]->matricule}}" class="modern-photo" src="{{photo_assure(@$resultat[0]->matricule)}}">
                            </center><br>
                            <input style="display: none;" onchange="upload_image_famille('{{@$resultat[0]->matricule}}'); loadFile(event);" accept="image/png" name="photo_{{@$resultat[0]->matricule}}" id="photo_{{@$resultat[0]->matricule}}" type="file" />
                        </div>
                        <div id="boutons_suspension_resiliation" class="divider divider-dashed">
                            <div class="modern-actions">
                                <br>
                                <center>
                                    <button onclick="affiche_toutes_informations_famille_assure('{{@$infos_confort[0]->numfam ?? ''}}');" type="button" class="btn rounded-pill btn-primary active waves-effect waves-light">
                                        <i class="tf-icons ti ti-users ti-xs me-1"></i> Sélectionner & afficher toute cette famille confort
                                    </button>
                                    <button onclick="genere_famille_confort('{{@$resultat[0]->numfam}}', '{{@$resultat[0]->matricule}}');" type="button" class="btn rounded-pill btn-success active waves-effect waves-light">
                                        <i class="tf-icons ti ti-umbrella ti-xs me-1"></i> Générer et lier les membres confort
                                    </button>
                                    <button onclick="affiche_toutes_informations_famille_assure('{{@$resultat[0]->numfam ?? ''}}');" type="button" class="btn rounded-pill btn-youtube waves-effect waves-light">
                                        <i class="tf-icons ti ti-x ti-xs me-1"></i> Annuler
                                    </button>
                                </center>
                                <br>
                            </div>
                        </div>
                        <input type="hidden" id="produit_souscrit_confort" value="{{@$infos_confort[0]->codprod ?? ''}}|{{@$infos_confort[0]->primbase ?? 0}}">
                    </div>
                    @endif
                </div>
            @endif
            </div>
        </div>
    </div>
</div>
<div id="div_retour_affiche_famille"></div>
<input type="hidden" id="prime_de_base" value="{{$mtprod ?? 0}}">
<input type="hidden" id="numfam" value="{{@$resultat[0]->numfam ?? ''}}">
<input type="hidden" id="matricule_confort_retrait" value="{{@$resultat[0]->matricule_confort ?? ''}}">
<input type="hidden" id="numfam_beneficiaire_medicament_ajout" value="">
<input type="hidden" id="matricule_beneficiaire_medicament_ajout" value="">
<input type="hidden" id="medicaments_declares_dernier" value="">
<input type="hidden" id="medicaments_interdits_dernier" value="">
<input type="hidden" id="action_autocomplete_medicaments_delacres_beneficiaire" value="{{('autocomplete_medicaments_delacres_beneficiaire')}}">
<input type="hidden" id="action_ajoute_medicament_declare" value="{{('ajoute_medicament_declare')}}">
<input type="hidden" id="action_ajoute_medicaments_interdits" value="{{('ajoute_medicaments_interdits')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
    $(function () {
        $('#medicaments_declares_ajout').autocomplete({
            source: $('#action_autocomplete_medicaments_delacres_beneficiaire').val(),
            minLength: 2,  // MINIMUM CARACTERE : 2
        });

        $('#medicaments_interdits_ajout').autocomplete({
            source: $('#action_autocomplete_medicaments_delacres_beneficiaire').val(),
            minLength: 2,  // MINIMUM CARACTERE : 2
        });
    });
</script>

<script>
    $(document).ready(function(){
        var champ_numerique = $('.champ_positif');
        champ_numerique.on('input', function() {
            var valeur = $(this).val();
            var nombre = parseFloat(valeur);
            if((nombre < 0) || isNaN(nombre))
            {
                $(this).val('');
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });

    function toggle_iframe_doc(id) {
        var el = $('#' + id);
        if (el.is(':visible')) {
            el.slideUp(200);
        } else {
            // Fermer l'autre iframe s'il est ouvert
            $('#iframe_carte_ant_assur, #iframe_prelevement').not('#' + id).slideUp(200);
            el.slideDown(200);
        }
    }

    $('html, body').animate({ scrollTop: $('#slide_famille').position().top }, 500);

    function affiche_carte_prime_de_base(montant)
    {
        var valeur = Number(montant);
        var montantFormate = new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 2 }).format(Number.isFinite(valeur) ? valeur : 0);
        var carte = $('<div>', { class: 'prime-base-card', role: 'status' });
        var libelle = $('<span>', { class: 'prime-base-card__label' });
        var icone = $('<i>', { class: 'ti ti-cash prime-base-card__icon', 'aria-hidden': 'true' });
        var montantAffiche = $('<strong>', { class: 'prime-base-card__amount' }).text(montantFormate);
        var devise = $('<span>', { class: 'prime-base-card__currency' }).text('F.CFA');

        libelle.append(icone, document.createTextNode('Prime de base'));
        montantAffiche.append(devise);
        carte.append(libelle, montantAffiche);
        $('#div_affiche_prime_de_base').empty().append(carte);
    }

    affiche_carte_prime_de_base($('#prime_de_base').val());
    var montant_pathologie = $('#montant_pathologie').val()*1;
    var montant_autre = $('#montant_autre').val()*1;
    var prime_acpci = $('#prime_acpci').val()*1;
    var prime_individuel_accident = $('#prime_individuel_accident').val()*1;
    var prime_de_base = $('#prime_de_base').val()*1;
    var prime_a_prelever = prime_de_base + montant_pathologie + montant_autre + prime_acpci + prime_individuel_accident;
    if(prime_a_prelever < 0){prime_a_prelever = 0;}
    // $('#prime_a_prelever').val(prime_a_prelever);

    // $(".champs_solde").hide();
    // $(".champs_banque").hide();
    // $(".champs_majoration").hide();
    // $(".pathologie_chronique").hide();
    $(".retour_creation_adherent").hide();
    $(".espace_photo_beneficiaire").show();
    $(".espace_ajout_medicaments_interdits_declares").hide();

    if ($("#checkbox_preleve_banque").is(':checked'))
    {
        $(".champs_banque").show(80);
    }else
    {
        $(".champs_banque").hide();
    }

    function affiche_champs_solde()
    {
        if($('#preleve_solde').is(':checked'))
        {
            $(".champs_banque").hide(100);
            $(".champs_solde").show(100);
            $("#preleve_banque").prop("checked", false);
        }else
        {
            $(".champs_solde").hide(100);
        }
    }

    function affiche_champs_banque()
    {
        if($('#preleve_banque').is(':checked'))
        {
            $(".champs_banque").show(100);
            $(".champs_solde").hide(100);
            $("#preleve_solde").prop("checked", false);
        }else
        {
            $(".champs_banque").hide(100);
        }
    }

    function affiche_champs_majoration_prime()
    {
        if($('#majore_prime').is(':checked'))
        {
            $(".champs_majoration").show(100);
        }else
        {
            $(".champs_majoration").hide(100);
            $(".pathologie_chronique").hide(100);
        }
    }

    function affiche_champs_pathologie_chronique()
    {
        if($('#checkbox_pathologie_chronique').is(':checked'))
        {
            $(".pathologie_chronique").show(100);
        }else
        {
            $(".pathologie_chronique").hide(100);
        }
    }

    function calcul_prime_a_prelever()
    {
        var montant_pathologie = $('#montant_pathologie').val()*1;
        var montant_autre = $('#montant_autre').val()*1;
        var prime_acpci = $('#prime_acpci').val()*1;
        var prime_individuel_accident = $('#prime_individuel_accident').val()*1;
        var prime_de_base = $('#prime_de_base').val()*1;

        var prime_a_prelever = prime_de_base + montant_pathologie + montant_autre + prime_acpci + prime_individuel_accident;
        if(prime_a_prelever < 0){prime_a_prelever = 0;}
        $('#prime_a_prelever').val(prime_a_prelever);
    }

    function affiche_prime_de_base()
    {
        var produit_select = $("#produit_souscrit").val();
        if(produit_select == '0')
        {
            $("#prime_de_base").val("0");
            $("#codprod").val("");
            $("#div_affiche_prime_de_base").hide(100);
            calcul_prime_a_prelever();
            return;
        }else
        {
            $("#div_affiche_prime_de_base").show(100);
        }
        var decoup = produit_select.split('|');
        $("#codprod").val(decoup[0]);
        $("#prime_de_base").val(decoup[1]);
        affiche_carte_prime_de_base(decoup[1]);
        calcul_prime_a_prelever();
    }

    function annuler_ajout_medicaments_interdits_declares()
    {
        affiche_informations_beneficiaire($("#matricule_beneficiaire_medicament_ajout").val());
        $(".espace_photo_beneficiaire").show(150);
        $(".espace_ajout_medicaments_interdits_declares").hide(150);
    }

    function ajoute_medicament_declare()
    {
        var medicaments_declares_ajout = $("#medicaments_declares_ajout").val();
        var matricule_beneficiaire_medicament_ajout = $("#matricule_beneficiaire_medicament_ajout").val();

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

        if (medicaments_declares_ajout.replace(/\s+/g, '') == '')
        {
            $("#medicaments_declares_ajout").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez puis sélectionnez un produit dans ce champ svp.</font>'
            })
            return;
        }

        $("#div_btn_ajoute_medicament_declare").hide(150);
        $("#div_btn_ajoute_medicament_interdit").hide(150);
        $("#retour_ajout_produits").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_ajoute_medicament_declare").val(),
            data: { 'medicaments_declares_ajout': medicaments_declares_ajout, 'matricule_beneficiaire_medicament_ajout': matricule_beneficiaire_medicament_ajout },
            type: 'post',
            success: function(response) {
                $("#retour_ajout_produits").html(response);
                $("#div_btn_ajoute_medicament_declare").show(150);
                $("#div_btn_ajoute_medicament_interdit").show(150);

                if ($("#status").val() == 'erreur')
                {
                    $("#medicaments_declares_ajout").focus();
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })
                    return;
                }

                var decoup = medicaments_declares_ajout.split(' | ');
                var garde = '| <span style="color: #00bad1; font-weight: bold;">'+decoup[1]+"</span>"+'<br>'+$("#medicaments_declares_dernier").val();
                $("#medicaments_declares_dernier").val(garde);
                $("#affiche_medicaments_declares").html(garde);
                $("#medicaments_declares_ajout").val("");

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Médicament déclaré ajouté avec succès.</font>'
                }).then(function() { refreshAfterToast(); });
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

    function ajoute_medicament_interdit()
    {
        var medicaments_interdits_ajout = $("#medicaments_interdits_ajout").val();
        var motif_interdiction_medicament = $("#motif_interdiction_medicament").val();
        var matricule_beneficiaire_medicament_ajout = $("#matricule_beneficiaire_medicament_ajout").val();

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

        if (medicaments_interdits_ajout.replace(/\s+/g, '') == '')
        {
            $("#medicaments_interdits_ajout").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez puis sélectionnez un produit dans ce champ svp.</font>'
            })
            return;
        }

        if (motif_interdiction_medicament.replace(/\s+/g, '') == '')
        {
            $("#motif_interdiction_medicament").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez le motif de l\'interdiction de ce médicament à l\'assuré svp.</font>'
            })
            return;
        }

        $("#div_btn_ajoute_medicament_declare").hide(150);
        $("#div_btn_ajoute_medicament_interdit").hide(150);
        $("#retour_ajout_produits").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_ajoute_medicaments_interdits").val(),
            data: {
                    'medicaments_interdits_ajout': medicaments_interdits_ajout,
                    'matricule_beneficiaire_medicament_ajout': matricule_beneficiaire_medicament_ajout,
                    'motif_interdiction_medicament': motif_interdiction_medicament
                },
            type: 'post',
            success: function(response) {
                $("#retour_ajout_produits").html(response);
                $("#div_btn_ajoute_medicament_declare").show(150);
                $("#div_btn_ajoute_medicament_interdit").show(150);

                if ($("#status").val() == 'erreur')
                {
                    $("#medicaments_interdits_ajout").focus();
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">' + $("#message").val() + '</font>'
                    })
                    return;
                }

                var decoup = medicaments_interdits_ajout.split(' | ');
                var garde = '| <span style="color: red; font-weight: bold;">'+decoup[1]+"</span>"+'<br>'+$("#medicaments_interdits_dernier").val();
                $("#medicaments_interdits_dernier").val(garde);
                $("#affiche_medicaments_interdits").html(garde);

                $("#medicaments_interdits_ajout").val("");
                $("#motif_interdiction_medicament").val("");

                Toast.fire({
                    icon: 'success',
                    title: '<font style="font-size: 10pt; color: #073460">Le médicament a été interdit avec succès pour cet assuré.</font>'
                }).then(function() { refreshAfterToast(); });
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

    function deselectionne_preleve_solde()
    {
        if ($("#checkbox_preleve_solde").is(':checked'))
        {
            $("#checkbox_preleve_solde").prop("checked", true);
            $(".champs_banque").hide(80);
        }
        else
        {
            $("#checkbox_preleve_solde").prop("checked", false);
            $("#checkbox_preleve_banque").prop("checked", false);
            $(".champs_banque").hide(80);
        }
    }

    function selectionne_preleve_solde()
    {
        if ($("#checkbox_preleve_banque").is(':checked'))
        {
            $("#checkbox_preleve_solde").prop("checked", true);
            $("#checkbox_preleve_banque").prop("checked", true);
            $(".champs_banque").show(80);
        }
        else
        {
            $("#checkbox_preleve_banque").prop("checked", false);
            $(".champs_banque").hide(80);
        }
    }

    function refreshAfterToast()
    {
        try {
            var numfam = $('#numfam').val() || '{{@$resultat[0]->numfam ?? ''}}';
            if(typeof affiche_toutes_informations_famille_assure === 'function') {
                affiche_toutes_informations_famille_assure(numfam);
            } else {
                location.reload();
            }
        } catch(e) {
            location.reload();
        }
    }
</script>
