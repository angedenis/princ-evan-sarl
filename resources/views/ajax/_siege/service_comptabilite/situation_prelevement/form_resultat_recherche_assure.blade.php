<style>
    .auth-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: radial-gradient(1200px circle at 20% -10%, #e9f5ff 0%, transparent 55%),
                    radial-gradient(900px circle at 120% 10%, #f7ecff 0%, transparent 50%),
                    #f6f8fb;
        padding: 32px 12px;
    }
    .auth-shell {
        width: 100%;
        max-width: 1200px;
        position: relative;
    }
    .auth-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(16, 24, 40, 0.08);
        background: #fff;
    }
    .auth-header {
        background: linear-gradient(135deg, #2f80ed 0%, #56ccf2 100%);
        color: #fff;
        padding: 18px 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .auth-header .badge {
        background: rgba(255, 255, 255, 0.18) !important;
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #fff !important;
    }
    .auth-card .form-control,
    .auth-card .form-select {
        border-radius: 12px;
        border: 1px solid #e6eaf0;
        box-shadow: none;
    }
    .auth-card .form-control:focus,
    .auth-card .form-select:focus {
        border-color: #56ccf2;
        box-shadow: 0 0 0 0.2rem rgba(86, 204, 242, 0.15);
    }
    .auth-card .btn { border-radius: 999px; }
    .auth-illustration {
        position: absolute;
        right: -40px;
        top: -40px;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle at 30% 30%, #56ccf2 0%, #2f80ed 70%);
        border-radius: 50%;
        opacity: 0.12;
        filter: blur(1px);
        pointer-events: none;
    }
    .soft-box {
        border: 1px solid #e6eef7 !important;
        border-radius: 16px !important;
        box-shadow: 0 6px 18px rgba(16, 24, 40, 0.06) !important;
        width: 100% !important;
    }
    @media (max-width: 992px) {
        .auth-illustration { display: none; }
        .auth-page { padding: 20px 8px; }
    }
</style>

<div class="auth-page">
    <div class="auth-shell">
        <div class="auth-illustration"></div>
        <div class="auth-card">
            <div class="auth-header">
                <span class="badge rounded-pill px-3 py-2 shadow-sm">
                    <i class="ti ti-user me-2"></i> Situation prélèvements
                </span>
                <span class="small">Dossier adhérent</span>
            </div>
            <div class="card-body">
@php
    use Illuminate\Support\Facades\Session;
    use App\Models\All_model;
    $all_model = new All_model();
    $premier_jour_annee = date('Y').'-01-01';

    $total_prelevement = 0;
    $i = 0;
    $toutes_donnees = [];
    $donnees_impayes = [];
    $donnees_payes = [];
@endphp
<div id="div_famille_existante" class="row card-body">
    <div class="col-xl-12">
        <!-- <h6 class="text-muted">Filled Pills</h6> -->
        <div id="slide_famille_prelev"></div>
        <div class="nav-align-top mb-4">
            <div class="tab-content soft-box" style="border-bottom: 2px solid #58b8e5; border-top: 4px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5;">
                <div class="tab-pane fade show active" id="navs-pills-justified-home" role="tabpanel">
                    <div class="card-body">
                        <div class="row soft-box" style="border-bottom: 1px solid #58b8e5; border-top: 2px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; font-size: 12pt; font-weight: bold;">
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-2 col-form-label">Police :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{$resultat[0]->polrempl}}</span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Compagnie :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary">{{$resultat[0]->libcomp}}</span>
                                    </div>
                                    <div class="col-md-2 col-form-label">N° de carte :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{$resultat[0]->numcart ?? 'Aucun'}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Client :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{$resultat[0]->nomcli}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Effet :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr($resultat[0]->dateff)}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Echéance :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr($resultat[0]->datech)}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Famille :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{$resultat[0]->numfam}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Matricule :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="color: red;">{{$resultat[0]->matricule}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Nom :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{$resultat[0]->nom}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Prénoms :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{$resultat[0]->prenoms}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Carte éditée :</div>
                                    <div class="col-md-2 col-form-label">
                                    @if($resultat[0]->carte == 1)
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
                                        @if($resultat[0]->replik == 1)
                                            <label class="switch switch-primary">
                                                <span class="switch-label"style="font-size: 12pt;"><strong>Oui</strong></span>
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
                                                <span class="switch-label"style="font-size: 12pt;"><strong>Non</strong></span>
                                                <input id="adherent_deja_assure" type="checkbox" class="switch-input" disabled>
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
                                        @if($resultat[0]->confort == 1)
                                            <label class="switch switch-primary">
                                                <span class="switch-label"style="font-size: 12pt;"><strong>Oui</strong></span>
                                                <input id="coche_decoche_confort" type="checkbox" class="switch-input" checked="" disabled>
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
                                    <div class="col-md-4 col-form-label">
                                        <label for="date_adhesion" class="form-label" style="font-size: 12pt;"><strong>Commercial :</strong></label>
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-dark"><span style="color: #073460;">{{$resultat[0]->codcom ?? ""}} &nbsp;</span></span>
                                    </div>
                                    <div class="col-md-8 col-form-label">
                                        <label for="date_adhesion" class="form-label" style="font-size: 12pt;"><strong>&nbsp;</strong></label>
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-dark"><span style="color: #073460;">{{$all_model->get_field_by_id('commerciaux', 'nomcom', 'codcom', $resultat[0]->codcom ?? "")}} &nbsp;</span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <br>
                                <center>
                                    <img style="border-bottom: 3px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 3px solid #58b8e5; border-radius: 10px; width: 200px; height: 210px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" src="{{photo_assure($resultat[0]->matricule)}}">
                                </center><br>
                                <input style="display: none;" onchange="upload_image_famille('{{$resultat[0]->matricule}}'); loadFile(event);" accept="image/png" name="photo_{{$resultat[0]->matricule}}" id="photo_{{$resultat[0]->matricule}}" type="file" />
                            </div>
                        </div>
                        <br>
                        <div class="row soft-box" style="border-bottom: 1px solid #58b8e5; border-top: 2px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; font-size: 12pt; font-weight: bold;">
                            <div class="col-md-3 col-form-label">
                                <label for="numero_compte" class="form-label" style="font-size: 12pt;"><strong>Numéro de compte :</strong></label>
                                <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-dark"><span style="color: #073460;">{{$resultat[0]->numcptbanq ?? ""}} &nbsp;</span></span>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="solde" class="form-label" style="font-size: 12pt;"><strong>Solde :</strong></label>
                                <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-dark"><span style="color: #073460;">{{$resultat[0]->matprel ?? ""}} &nbsp;</span></span>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="prime_mensuelle" class="form-label" style="font-size: 12pt;"><strong>Prime Mensuelle :</strong></label>
                                <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-dark"><span style="color: red;">{{number_format($resultat[0]->primeprelve ?? "0", 0, ',', '.')}} &nbsp;</span></span></span>
                            </div>
                            <div class="col-md-3 col-form-label">
                                <label for="date_adhesion" class="form-label" style="font-size: 12pt;"><strong>Date d'adhésion :</strong></label>
                                <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-dark"><span style="color: #073460;">{{date_fr($resultat[0]->datadh ?? "")}} &nbsp;</span></span>
                            </div>
                        </div>
                        <br>
                        <div class="row soft-box" style="border-bottom: 1px solid #58b8e5; border-top: 2px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; font-size: 12pt; font-weight: bold;">
                            <div class="col-md-2 col-form-label">
                                <label for="date_debut" class="form-label" style="font-size: 12pt;"><strong>Période du :</strong></label>
                            </div>
                            <div class="col-md-2 col-form-label">
                                <input autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_debut" value="{{$premier_jour_annee}}">
                            </div>
                            <div class="col-md-2 col-form-label">
                                <label for="date_fin" class="form-label" style="font-size: 12pt;"><strong>Au :</strong></label>
                            </div>
                            <div class="col-md-2 col-form-label">
                                <input max="{{dateheure(3)}}" autocomplete="off" style="font-weight: bold;" class="form-control" type="date" id="date_fin" value="{{dateheure(3)}}">
                            </div>
                            <div id="div_btn_recherche_prelevement" class="col-md-4 col-form-label">
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" onclick="recherche_les_prelevements('{{$resultat[0]->matricule}}')" type="button" class="btn btn-instagram waves-effect waves-light">
                                    <i class='menu-icon tf-icons ti ti-search'></i> Rechercher les prélèvements
                                </button>
                            </div>
                        </div>
                        <br>
                        <div class="row soft-box" style="border-bottom: 6px solid #58b8e5; border-top: 6px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; font-size: 12pt; font-weight: bold;">
                            <div id="retour_recherche_prelevement_date" class="col-md-12">
                                @php
                                    $total_prelevement = 0;
                                    $infos_prelevements = $all_model->requete_situation_prelevement_adherent($resultat[0]->matricule, $premier_jour_annee, dateheure(3));
                                    $i = 0;
                                @endphp
                                <table id="tableau" class="table table-striped" style="border-bottom: 4px solid #073454; border-top: 4px solid #073454; border-left: 1px solid #073454; border-right: 1px solid #073454; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); font-size: 12pt; font-weight: bold;">
                                    <thead>
                                        <tr style="background: #073454; font-size: 14pt;">
                                            <th style="color: #fff; font-weight: bold;">Matricule</th>
                                            <th style="color: #fff; font-weight: bold;">Mois</th>
                                            <th style="color: #fff; font-weight: bold;">Montant (F.CFA)</th>
                                            <th style="color: #fff; font-weight: bold;">Libellé</th>
                                            <th style="color: #fff; font-weight: bold;">Date prélèvement</th>
                                            <th style="color: #fff; font-weight: bold;">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($infos_prelevements as $value)
                                            @php
                                                if ($value->mois==1){$mois="Janvier";}
                                                if ($value->mois==2){$mois="Février";}
                                                if ($value->mois==3){$mois="Mars";}
                                                if ($value->mois==4){$mois="Avril";}
                                                if ($value->mois==5){$mois="Mai";}
                                                if ($value->mois==6){$mois="Juin";}
                                                if ($value->mois==7){$mois="Juillet";}
                                                if ($value->mois==8){$mois="Août";}
                                                if ($value->mois==9){$mois="Septembre";}
                                                if ($value->mois==10){$mois="Octobre";}
                                                if ($value->mois==11){$mois="Novembre";}
                                                if ($value->mois==12){$mois="Décembre";}

                                                $montant = $value->mtpreleve;
                                                $class = 'success';
                                                $couleur = 'green';
                                                if($value->codetraite !== '00')
                                                {
                                                    $montant = 0; $class = 'danger'; $couleur = 'red';
                                                    $donnees_impayes[] = $value;
                                                }else
                                                {
                                                    $donnees_payes[] = $value;
                                                }

                                                $toutes_donnees[] = $value;

                                                $total_prelevement += $montant;
                                                $i++;
                                            @endphp
                                            <tr>
                                                <td>
                                                    {{$value->matricule}}
                                                </td>
                                                <td>
                                                    {{$mois}} {{substr($value->datexe, 0, 4);}}
                                                </td>
                                                <td>
                                                    <span class="badge bg-label-primary me-1" style="width: 100%; font-weight: bold;">
                                                        <span style="color: {{$couleur}};">
                                                        @if($montant > 0)
                                                            +{{number_format($montant ?? "0", 0, ',', '.')}}
                                                        @else
                                                            {{number_format($montant ?? "0", 0, ',', '.')}}
                                                        @endif
                                                        </span>
                                                    </span>
                                                </td>
                                                <td>
                                                    {{$value->libcourt}}
                                                </td>
                                                <td>
                                                    {{date_fr($value->datexe)}}
                                                </td>
                                                <td>
                                                    <span class="badge badge-dot bg-{{$class}} me-1"></span> {{$value->designation}}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr style="background: #073454; font-size: 14pt;">
                                            <td style="color: #fff" colspan="2">
                                                TOTAL DES PRELEVEMENTS
                                            </td>
                                            <td style="color: #fff">
                                                <center>{{number_format($total_prelevement ?? "0", 0, ',', '.')}}</center>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                                @if($i > 0)
                                    <input type="hidden" name="nbre_prel" name="nbre_prel" id="{{$i}}">
                                    <div class="mb-3 row">
                                        <div id="boutons" class="col-md-12">
                                            <div style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                                                <br>
                                                    <center>
                                                        <a target="_blank" href="{{URL('imprime_situation_prelevement/imprimer_payes').'?'.http_build_query(['matricule' => $resultat[0]->matricule, 'date_debut' => $premier_jour_annee, 'date_fin' => dateheure(3)])}}">
                                                            <button name="btn_imprimer_impayes" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" class="btn btn-success waves-effect waves-light">
                                                                <i class='menu-icon tf-icons ti ti-check'></i> Payés uniquement &nbsp; <i class='menu-icon tf-icons ti ti-printer'></i>
                                                            </button>
                                                        </a>
                                                        <a target="_blank" href="{{URL('imprime_situation_prelevement/imprimer_impayes').'?'.http_build_query(['matricule' => $resultat[0]->matricule, 'date_debut' => $premier_jour_annee, 'date_fin' => dateheure(3)])}}">
                                                            <button name="btn_imprimer_impayes" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" class="btn btn-youtube waves-effect waves-light">
                                                                <i class='menu-icon tf-icons ti ti-x'></i> Impayés uniquement &nbsp; <i class='menu-icon tf-icons ti ti-printer'></i>
                                                            </button>
                                                        </a>
                                                        <a target="_blank" href="{{URL('imprime_situation_prelevement/imprimer_tout_etat').'?'.http_build_query(['matricule' => $resultat[0]->matricule, 'date_debut' => $premier_jour_annee, 'date_fin' => dateheure(3)])}}">
                                                            <button name="btn_imprimer_tout_etat" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" class="btn btn-info waves-effect waves-light">
                                                                <i class='menu-icon tf-icons ti ti-barcode'></i> Payés & impayés &nbsp; <i class='menu-icon tf-icons ti ti-printer'></i>
                                                            </button>
                                                        </a>
                                                    </center>
                                                <br>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="mb-3 text-center">
                                        <a target="_blank" href="{{URL('imprime_situation_prelevement/imprimer_tout_etat').'?'.http_build_query(['matricule' => $resultat[0]->matricule, 'date_debut' => $premier_jour_annee, 'date_fin' => dateheure(3)])}}">
                                            <button name="btn_imprimer_tout_etat" type="button" class="btn btn-info waves-effect waves-light">
                                                <i class="menu-icon tf-icons ti ti-printer"></i> Imprimer les prélèvements
                                            </button>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour_affiche_famille"></div>

            </div>
        </div>
    </div>
</div>

@php
    $nom_prenom = $resultat[0]->nom." ".$resultat[0]->prenoms;
    Session::put('nom_prenom_adherent_preleve', serialize($nom_prenom));
    Session::put('nomcli_adherent_preleve', serialize($resultat[0]->nomcli));

    Session::put('donnees_payes', serialize($donnees_payes));
    Session::put('donnees_impayes', serialize($donnees_impayes));
    Session::put('toutes_donnees', serialize($toutes_donnees));
    Session::put('infos_prelevements', serialize($infos_prelevements));
    Session::put('date_debut', serialize($premier_jour_annee));
    Session::put('date_fin', serialize(dateheure(3)));
    Session::put('prelevement_matricule', $resultat[0]->matricule);
    Session::put('prelevement_numfam', $resultat[0]->numfam);
    Session::put('prelevement_nomassure', $resultat[0]->nomassure ?? trim(($resultat[0]->nom ?? '').' '.($resultat[0]->prenoms ?? '')));
@endphp

<input type="hidden" id="action_recherche_prelevement_date" value="{{('recherche_prelevement_date')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>

    $(document).ready(function() {
        $('#tableau').DataTable();
    });
    $('html, body').animate({ scrollTop: $('#slide_famille').position().top }, 500);

    function recherche_les_prelevements(matricule)
    {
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

        if (date_debut.replace(/\s+/g, '') == '')
        {
            $("#date_debut").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de début svp.</font>'
            })
            return;
        }

        if (date_fin.replace(/\s+/g, '') == '')
        {
            $("#date_fin").focus();
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Saisissez la date de fin svp.</font>'
            })
            return;
        }

        $("#div_btn_recherche_prelevement").hide(80);
        $("#retour_recherche_prelevement_date").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_recherche_prelevement_date").val(),
            data: {
                    'date_debut': date_debut,
                    'date_fin': date_fin,
                    'matricule': matricule
                },
            type: 'post',
            success: function(response) {
                $("#retour_recherche_prelevement_date").html(response);
                $("#div_btn_recherche_prelevement").show(150);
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
</script>
