@php
    use App\Models\All_model;
    $all_model = new All_model();

    $champs_desactive = 'disabled';


    // VERIFIER SI LA FAMIILLE ETAIT ASSUREE AVANT DE SOUSCRIRE A SOGEMAD
    $nbre_replik = $all_model->check_replik($resultat[0]->numfam);
@endphp
<style>
    .beneficiaire-vue {
        --accent: #58b8e5;
        --accent-strong: #2b7faa;
        --surface: #ffffff;
        --panel: #f7fbff;
        --shadow: 0 10px 25px rgba(16, 24, 40, 0.12);
        --shadow-soft: 0 6px 18px rgba(16, 24, 40, 0.08);
    }

    .beneficiaire-vue .info-panel {
        background: var(--panel);
        border: 1px solid rgba(88, 184, 229, 0.4) !important;
        border-top: 3px solid var(--accent) !important;
        border-radius: 12px;
        padding: 12px 10px;
        box-shadow: var(--shadow-soft) !important;
        font-size: 12pt;
        font-weight: bold;
    }

    .beneficiaire-vue .info-panel--header {
        border-top-width: 6px !important;
    }

    .beneficiaire-vue .form-label strong {
        color: #21485f;
    }

    .beneficiaire-vue .form-control,
    .beneficiaire-vue .form-control-sm,
    .beneficiaire-vue .form-select {
        border-radius: 10px;
        border-color: #c7d9e5;
        background: #ffffff;
        box-shadow: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .beneficiaire-vue .form-control:focus,
    .beneficiaire-vue .form-control-sm:focus,
    .beneficiaire-vue .form-select:focus {
        border-color: var(--accent-strong);
        box-shadow: 0 0 0 3px rgba(88, 184, 229, 0.18);
    }

    .beneficiaire-vue .badge.bg-label-primary {
        background: rgba(88, 184, 229, 0.12) !important;
        color: #1f4a63 !important;
        border: 1px solid rgba(88, 184, 229, 0.35);
    }

    .beneficiaire-vue .photo-placeholder {
        border-radius: 14px !important;
        border: 1px dashed rgba(88, 184, 229, 0.8);
        box-shadow: var(--shadow) !important;
        background: #ffffff;
        padding: 6px;
    }

    .beneficiaire-vue .form-actions-bar {
        background: linear-gradient(90deg, rgba(88, 184, 229, 0.12), rgba(88, 184, 229, 0.04));
        border-radius: 12px;
        border: 1px solid rgba(88, 184, 229, 0.35);
        padding: 10px 0;
        box-shadow: var(--shadow-soft);
    }

    .beneficiaire-vue .doc-upload-note {
        background: rgba(88, 184, 229, 0.08);
        border: 1px dashed rgba(88, 184, 229, 0.6);
        border-radius: 10px;
        padding: 8px 10px;
    }

    .beneficiaire-vue .btn {
        border-radius: 999px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .beneficiaire-vue .photo-placeholder {
            width: 100% !important;
            height: auto !important;
            max-width: 240px;
        }
    }
</style>

<div class="row card-body beneficiaire-vue">
    <div class="col-xl-12">
        <div class="nav-align-top mb-4">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="navs-pills-justified-home" role="tabpanel">
                    <div class="card-body">
                        <div class="row info-panel info-panel--header" style="border-bottom: 1px solid #58b8e5; border-top: 6px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:102%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); font-size: 12pt; font-weight: bold;">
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
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{$resultat[0]->numcart ?? 'Aucun numéro'}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Client :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{$resultat[0]->nomcli}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Adhésion :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr($resultat[0]->datadh)}}</span></span>
                                    </div>
                                    <div class="col-md-2 col-form-label">Incoporation :</div>
                                    <div class="col-md-4 col-form-label">
                                        <span style="font-weight: bold; font-size: 12pt; width: 100%;" class="badge bg-label-primary"><span style="">{{date_fr($resultat[0]->dateincorp)}}</span></span>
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
                                    <div class="col-md-1 col-form-label">Carte:</div>
                                    <div class="col-md-2 col-form-label">
                                    @if($resultat[0]->carte == 1)
                                        <label class="switch switch-primary">
                                            <span class="switch-label"style="font-size: 12pt;"><strong>Oui</strong></span>
                                            <input {{$champs_desactive}} onclick="decoche_carte_editee();" id="checkbox_carte_editee_beneficiaire" type="checkbox" class="switch-input" checked>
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
                                            <input id="checkbox_carte_editee_beneficiaire" type="checkbox" class="switch-input" disabled>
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
                                    <div class="col-md-3 col-form-label">
                                        <input {{$champs_desactive}} @if((($resultat[0]->carte == 1)||($resultat[0]->dateditioncarte))&&(!$champs_desactive)) @else disabled @endif autocomplete="off" style="font-weight: bold; width: 100%;" class="form-control-sm" max="{{date('Y-m-d')}}" type="date" id="date_edition_carte" placeholder="Date édition carte" value="{{$resultat[0]->dateditioncarte}}">
                                    </div>
                                    <div class="col-md-1 col-form-label">Remise:</div>
                                    <div class="col-md-2 col-form-label">
                                    @if($resultat[0]->dateremisecarte)
                                        <label class="switch switch-primary">
                                            <span class="switch-label"style="font-size: 12pt;"><strong>Oui</strong></span>
                                            <input id="" type="checkbox" class="switch-input" disabled checked="">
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
                                            <input id="" type="checkbox" class="switch-input" disabled>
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
                                    <div class="col-md-3 col-form-label">
                                        <input {{$champs_desactive}} @if((!$resultat[0]->dateremisecarte)&&(!$champs_desactive)) disabled @endif autocomplete="off" style="font-weight: bold; width: 100%;" class="form-control-sm" max="{{date('Y-m-d')}}" type="date" id="date_remise_carte" placeholder="Date remise carte" value="{{$resultat[0]->dateremisecarte}}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-form-label">
                                    @if($nbre_replik > 0)
                                        <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn btn-outline-success waves-effect">
                                            Cette famille était assurée avant de souscrire à SOGEMAD
                                        </button>
                                    @else
                                        <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;" type="button" class="btn btn-outline-dark waves-effect">
                                            Cette famille n'était pas assurée avant de souscrire à SOGEMAD
                                        </button>
                                    @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <br>
                                <center>
                                    <img @if($champs_desactive == '') onclick="selectionne_img_famille('photo_{{$resultat[0]->matricule}}');" id="div_photo_{{$resultat[0]->matricule}}" @endif class="photo-placeholder" style="border-bottom: 3px solid #58b8e5; border-top: 1px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 3px solid #58b8e5; border-radius: 10px; cursor: pointer; width: 200px; height: 210px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" src="{{photo_assure($resultat[0]->matricule)}}">
                                    @if($champs_desactive == '')
                                    <div class="mb-1"></div>
                                    <button onclick="supprime_la_photo('{{$resultat[0]->matricule ?? ''}}', '{{$matricule_confort_adherent}}');" title="Supprimer la photo de l'assuré" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" class="btn btn-sm rounded-pill btn-youtube waves-effect">
                                        <i class="tf-icons ti ti-trash ti-xs me-1"></i> Supprimer la photo
                                    </button>
                                    @endif
                                </center><br>
                                <input style="display: none;" onchange="upload_image_famille('{{$resultat[0]->matricule}}'); loadFile(event);" accept="image/png" name="photo_{{$resultat[0]->matricule}}" id="photo_{{$resultat[0]->matricule}}" type="file" />
                            </div>
                        </div>
                        <br>
                        {{-- Section Documents du bénéficiaire --}}
                    @php
                        $matricule_benef = $resultat[0]->matricule;
                        $numfam_benef = $resultat[0]->numfam;
                        $code_filiation_benef = (string)($resultat[0]->codefiliation ?? '0');
                        $dossier_docs = "../doc_archives/" . $numfam_benef . "/";
                        $url_docs = "https://sogemad.com/doc_archives/" . $numfam_benef . "/";

                        $trouver_document = function($prefixe) use ($dossier_docs, $matricule_benef) {
                            foreach (['PDF', 'JPG', 'JPEG', 'PNG'] as $ext) {
                                $nom_fichier = $prefixe . $matricule_benef . '.' . $ext;
                                if (File::exists($dossier_docs . $nom_fichier)) {
                                    return $nom_fichier;
                                }
                            }
                            return null;
                        };

                        $documents_disponibles = [];
                        $doc_cni_fichier = $trouver_document('CNI_');
                        $doc_extrait_fichier = $trouver_document('CERFEXT_');
                        $doc_certfreq_fichier = $trouver_document('CERTFREQ_');
                        $doc_rapport_medical_fichier = $trouver_document('RAPMED_');
                        $doc_tutelle_fichier = $trouver_document('CERTTUT_');

                        $doc_cni_existe = !empty($doc_cni_fichier);
                        $doc_extrait_existe = !empty($doc_extrait_fichier);
                        $doc_certfreq_existe = !empty($doc_certfreq_fichier);
                        $doc_rapport_medical_existe = !empty($doc_rapport_medical_fichier);
                        $doc_tutelle_existe = !empty($doc_tutelle_fichier);

                        if($doc_cni_existe) {
                            $documents_disponibles[] = [
                                'label' => 'CNI',
                                'fichier' => $doc_cni_fichier,
                                'icone' => 'ti-id',
                                'couleur' => 'btn-primary',
                            ];
                        }
                        if($doc_extrait_existe) {
                            $documents_disponibles[] = [
                                'label' => "Extrait de naissance",
                                'fichier' => $doc_extrait_fichier,
                                'icone' => 'ti-file-text',
                                'couleur' => 'btn-success',
                            ];
                        }
                        if($doc_certfreq_existe) {
                            $documents_disponibles[] = [
                                'label' => "Certificat de fréquentation",
                                'fichier' => $doc_certfreq_fichier,
                                'icone' => 'ti-school',
                                'couleur' => 'btn-info',
                            ];
                        }
                        if($doc_rapport_medical_existe) {
                            $documents_disponibles[] = [
                                'label' => "Rapport médical",
                                'fichier' => $doc_rapport_medical_fichier,
                                'icone' => 'ti-file-text',
                                'couleur' => 'btn-warning',
                            ];
                        }
                        if($doc_tutelle_existe) {
                            $documents_disponibles[] = [
                                'label' => "Certificat de tutelle",
                                'fichier' => $doc_tutelle_fichier,
                                'icone' => 'ti-file-certificate',
                                'couleur' => 'btn-dark',
                            ];
                        }

                        $documents_manquants = [];
                        if(in_array($code_filiation_benef, ['1', '2', '6']) && !$doc_cni_existe) {
                            $documents_manquants[] = 'CNI';
                        }
                        if(in_array($code_filiation_benef, ['1', '2', '3', '4', '5', '6']) && !$doc_rapport_medical_existe && !in_array($code_filiation_benef, ['0'])) {
                            if(in_array($code_filiation_benef, ['1', '2', '3', '4', '5', '6'])) {
                                $documents_manquants[] = 'Rapport médical';
                            }
                        }
                        if(in_array($code_filiation_benef, ['3', '4', '5']) && !$doc_extrait_existe) {
                            $documents_manquants[] = 'Extrait de naissance';
                        }
                        if(in_array($code_filiation_benef, ['3', '4', '5']) && !$doc_certfreq_existe) {
                            $documents_manquants[] = 'Certificat de fréquentation';
                        }
                        if($code_filiation_benef == '5' && !$doc_tutelle_existe) {
                            $documents_manquants[] = 'Certificat de tutelle';
                        }
                    @endphp

                    @if(count($documents_disponibles) > 0)
                    <br>
                    <div class="row info-panel" style="border-bottom: 1px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:102%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); font-size: 12pt; font-weight: bold;">
                        <div class="col-md-12 col-form-label">
                            <label class="form-label" style="font-size: 12pt;"><strong><i class="ti ti-folder me-1"></i> Documents du bénéficiaire :</strong></label>
                        </div>
                        @foreach($documents_disponibles as $doc)
                        <div class="col-md-3 col-form-label text-center">
                            <a href="{{ $url_docs . $doc['fichier'] }}" target="_blank" class="btn rounded-pill {{ $doc['couleur'] }} waves-effect waves-light" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); width: 100%;">
                                <i class="ti {{ $doc['icone'] }} ti-xs me-1"></i>
                                {{ $doc['label'] }}
                            </a>
                            <div style="margin-top:8px;">
                                @php
                                    // determine upload field key expected by server
                                    $file = $doc['fichier'];
                                    $fieldKey = 'doc_unknown';
                                    if(strpos($file, 'CNI_') === 0) $fieldKey = 'doc_cni';
                                    elseif(strpos($file, 'CERFEXT_') === 0) $fieldKey = 'doc_extrait_naissance';
                                    elseif(strpos($file, 'CERTFREQ_') === 0) $fieldKey = 'doc_certificat_frequentation';
                                    elseif(strpos($file, 'RAPMED_') === 0) $fieldKey = 'doc_rapport_medical';
                                    elseif(strpos($file, 'CERTTUT_') === 0) $fieldKey = 'doc_certificat_tutelle';
                                    $inputId = 'replace_' . $fieldKey . '_' . $matricule_benef;
                                @endphp
                                <input accept="application/pdf,image/jpeg,image/jpg,image/png" style="display:none;" id="{{ $inputId }}" type="file" onchange="upload_replace_document_beneficiaire('{{ $matricule_benef }}', '{{ $numfam_benef }}', '{{ $fieldKey }}', '{{ $inputId }}')">
                                <button type="button" class="btn btn-sm btn-outline-secondary" style="width:100%; margin-top:4px;" onclick="document.getElementById('{{ $inputId }}').click();">
                                    <i class="ti ti-refresh ti-xs me-1"></i> Remplacer
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    <br>
                    <div class="row info-panel" style="border-bottom: 1px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:102%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); font-size: 12pt; font-weight: bold;">
                        <div class="col-md-12 col-form-label">
                            <label class="form-label" style="font-size: 12pt;"><strong><i class="ti ti-alert-circle me-1"></i> Documents à importer selon la filiation :</strong></label>
                            <div id="documents_a_importer_list"></div>
                        </div>
                    </div>

                    <br>
                    <div class="row info-panel" id="section_upload_docs_beneficiaire" style="border-bottom: 1px solid #58b8e5; border-top: 3px solid #58b8e5; border-left: 1px solid #58b8e5; border-right: 1px solid #58b8e5; width:102%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8); font-size: 12pt; font-weight: bold;">
                        <div class="col-md-12 col-form-label">
                            <label class="form-label" style="font-size: 12pt;"><strong><i class="ti ti-upload me-1"></i> Upload des documents manquants (selon filiation)</strong></label>
                        </div>
                        <div class="col-md-12 col-form-label" id="bloc_message_docs_beneficiaire"></div>

                        <div class="col-md-4 col-form-label doc-manquant-field doc-manquant-cni" style="display:none;">
                            <label for="doc_cni_beneficiaire_edit" class="form-label" style="font-size: 12pt;"><strong>CNI (PDF/JPG/PNG) :</strong></label>
                            <input accept="application/pdf,image/jpeg,image/jpg,image/png" class="form-control" type="file" id="doc_cni_beneficiaire_edit" name="doc_cni_beneficiaire_edit">
                            <small class="text-muted">Nom final: CNI_{{$matricule_benef}}.(PDF/JPG/JPEG/PNG)</small>
                        </div>

                        <div class="col-md-4 col-form-label doc-manquant-field doc-manquant-rapport-medical" style="display:none;">
                            <label for="doc_rapport_medical_beneficiaire_edit" class="form-label" style="font-size: 12pt;"><strong>Rapport médical (PDF/JPG/PNG) :</strong></label>
                            <input accept="application/pdf,image/jpeg,image/jpg,image/png" class="form-control" type="file" id="doc_rapport_medical_beneficiaire_edit" name="doc_rapport_medical_beneficiaire_edit">
                            <small class="text-muted">Nom final: RAPMED_{{$matricule_benef}}.(PDF/JPG/JPEG/PNG)</small>
                        </div>

                        <div class="col-md-4 col-form-label doc-manquant-field doc-manquant-extrait" style="display:none;">
                            <label for="doc_extrait_naissance_beneficiaire_edit" class="form-label" style="font-size: 12pt;"><strong>Extrait de naissance (PDF/JPG/PNG) :</strong></label>
                            <input accept="application/pdf,image/jpeg,image/jpg,image/png" class="form-control" type="file" id="doc_extrait_naissance_beneficiaire_edit" name="doc_extrait_naissance_beneficiaire_edit">
                            <small class="text-muted">Nom final: CERFEXT_{{$matricule_benef}}.(PDF/JPG/JPEG/PNG)</small>
                        </div>

                        <div class="col-md-4 col-form-label doc-manquant-field doc-manquant-certfreq" style="display:none;">
                            <label for="doc_certificat_frequentation_beneficiaire_edit" class="form-label" style="font-size: 12pt;"><strong>Certificat de fréquentation (PDF/JPG/PNG) :</strong></label>
                            <input accept="application/pdf,image/jpeg,image/jpg,image/png" class="form-control" type="file" id="doc_certificat_frequentation_beneficiaire_edit" name="doc_certificat_frequentation_beneficiaire_edit">
                            <small class="text-muted">Nom final: CERTFREQ_{{$matricule_benef}}.(PDF/JPG/JPEG/PNG)</small>
                        </div>

                        <div class="col-md-4 col-form-label doc-manquant-field doc-manquant-tutelle" style="display:none;">
                            <label for="doc_certificat_tutelle_beneficiaire_edit" class="form-label" style="font-size: 12pt;"><strong>Certificat de tutelle (PDF/JPG/PNG) :</strong></label>
                            <input accept="application/pdf,image/jpeg,image/jpg,image/png" class="form-control" type="file" id="doc_certificat_tutelle_beneficiaire_edit" name="doc_certificat_tutelle_beneficiaire_edit">
                            <small class="text-muted">Nom final: CERTTUT_{{$matricule_benef}}.(PDF/JPG/JPEG/PNG)</small>
                        </div>

                        <div class="col-md-12 col-form-label text-center" id="zone_bouton_upload_docs_beneficiaire" style="display:none;">
                            <button onclick="upload_documents_manquants_beneficiaire('{{$matricule_benef}}', '{{$numfam_benef}}');" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" class="btn rounded-pill btn-primary waves-effect waves-light">
                                <i class="ti ti-upload ti-xs me-1"></i>
                                Uploader les documents manquants
                            </button>
                        </div>
                    </div>

                    @if($champs_desactive == '')
                    <br>
                    <div id="div_msg_erreur"></div>
                    <div id="boutons_beneficiaire">
                        <div class="form-actions-bar" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                            <br>
                            <center>
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="modifie_beneficiaire('{{$resultat[0]->matricule}}');" type="button" class="btn rounded-pill btn-warning waves-effect waves-light">
                                    <i class="tf-icons ti ti-edit ti-xs me-1"></i>
                                    Modifier les informations du membre
                                </button>
                                <button onclick="ajout_medicaments_declares_et_interdits('{{$resultat[0]->numfam}}', '{{$resultat[0]->matricule}}');" style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" type="button" class="btn rounded-pill btn-instagram waves-effect">
                                    <i class="tf-icons ti ti-plus ti-xs me-1"></i>
                                    Ajouter médicaments
                                </button>
                                @if((!$resultat[0]->matricule_confort)&&($confort == 1))
                                <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="genere_beneficiaire_confort('{{$resultat[0]->matricule}}', '{{$matricule_confort_adherent}}');" type="button" class="btn rounded-pill btn-primary active waves-effect waves-light">
                                    <i class="tf-icons ti ti-umbrella ti-xs me-1"></i> Générer confort
                                </button>
                                @endif
                            </center>
                            <br>
                        </div>
                    </div>
                    @endif


                    
                </div>
            </div>
        </div>
    </div>
</div>

<div id="div_retour_beneficiaire"></div>
<input type="hidden" id="numfam_beneficiaire" value="{{$resultat[0]->numfam}}">
<input type="hidden" id="matricule_confort_beneficiaire_selectionne" value="{{$resultat[0]->matricule_confort}}">
<input type="hidden" id="action_genere_beneficiaire_confort" value="{{('genere_beneficiaire_confort')}}">
<input type="hidden" id="action_supprime_la_photo" value="{{('supprime_la_photo')}}">
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $("#div_msg_erreur").hide();
</script>

<script>
    $(document).ready(function(){
        var docsExistantsBeneficiaire = {
            cni: @json($doc_cni_existe),
            extrait: @json($doc_extrait_existe),
            certfreq: @json($doc_certfreq_existe),
            rapport_medical: @json($doc_rapport_medical_existe),
            tutelle: @json($doc_tutelle_existe)
        };

        var libellesDocumentsBeneficiaire = {
            cni: 'CNI',
            extrait: 'Extrait de naissance',
            certfreq: 'Certificat de fréquentation',
            rapport_medical: 'Rapport médical',
            tutelle: 'Certificat de tutelle'
        };

        function documents_requis_selon_filiation(codeFiliation)
        {
            if(codeFiliation == '1' || codeFiliation == '2' || codeFiliation == '6') {
                return ['cni', 'rapport_medical'];
            }
            if(codeFiliation == '3' || codeFiliation == '4') {
                return ['extrait', 'certfreq', 'rapport_medical'];
            }
            if(codeFiliation == '5') {
                return ['extrait', 'certfreq', 'rapport_medical', 'tutelle'];
            }
            return [];
        }

        function rafraichir_section_documents_manquants()
        {
            var filiation = $('#filiation_beneficiaire').val() || @json($code_filiation_benef);
            var requis = documents_requis_selon_filiation(filiation);
            var manquants = [];

            $('.doc-manquant-field').hide();
            $('#zone_bouton_upload_docs_beneficiaire').hide();

            for(var i = 0; i < requis.length; i++) {
                if(!docsExistantsBeneficiaire[requis[i]]) {
                    manquants.push(requis[i]);
                }
            }

            if(requis.length === 0) {
                $('#bloc_message_docs_beneficiaire').html('<div class="doc-upload-note">Aucun document requis pour cette filiation.</div>');
                $('#documents_a_importer_list').html('<p>Aucun document requis pour cette filiation.</p>');
                return;
            }

            if(manquants.length === 0) {
                $('#bloc_message_docs_beneficiaire').html('<div class="doc-upload-note">Tous les documents requis pour cette filiation sont déjà uploadés.</div>');
                $('#documents_a_importer_list').html('<p>Tous les documents requis sont déjà présents.</p>');
                return;
            }

            var manquantsLibelles = manquants.map(function(cle) {
                return libellesDocumentsBeneficiaire[cle] || cle;
            });

            $('#bloc_message_docs_beneficiaire').html('<div class="doc-upload-note">Documents manquants: <strong>' + manquantsLibelles.join(', ') + '</strong>.</div>');

            var listHtml = '<ul>';
            manquantsLibelles.forEach(function(doc) {
                listHtml += '<li>' + doc + '</li>';
            });
            listHtml += '</ul>';
            $('#documents_a_importer_list').html(listHtml);

            if(manquants.indexOf('cni') !== -1) {
                $('.doc-manquant-cni').show();
            }
            if(manquants.indexOf('rapport_medical') !== -1) {
                $('.doc-manquant-rapport-medical').show();
            }
            if(manquants.indexOf('extrait') !== -1) {
                $('.doc-manquant-extrait').show();
            }
            if(manquants.indexOf('certfreq') !== -1) {
                $('.doc-manquant-certfreq').show();
            }
            if(manquants.indexOf('tutelle') !== -1) {
                $('.doc-manquant-tutelle').show();
            }

            $('#zone_bouton_upload_docs_beneficiaire').show();
        }

        var champ_numerique = $('.champ_positif');
        champ_numerique.on('input', function() {
            var valeur = $(this).val();
            var nombre = parseFloat(valeur);
            if((nombre < 0) || isNaN(nombre))
            {
                $(this).val('');
            }
        });

        $(document).on('change', '#filiation_beneficiaire', rafraichir_section_documents_manquants);
        $(document).on('select2:select', '#filiation_beneficiaire', rafraichir_section_documents_manquants);
        rafraichir_section_documents_manquants();

        window.upload_documents_manquants_beneficiaire = function(matricule, numfam)
        {
            var filiation = $('#filiation_beneficiaire').val() || @json($code_filiation_benef);
            var requis = documents_requis_selon_filiation(filiation);

            if(requis.length === 0) {
                Swal.fire({
                    icon: 'info',
                    title: '<font style="font-size: 12pt;">Aucun document requis pour cette filiation.</font>',
                    showConfirmButton: true,
                    timer: 7000,
                });
                return;
            }

            var formData = new FormData();
            var hasFile = false;
            formData.append('matricule', matricule);
            formData.append('filiation', filiation);
            formData.append('numfam', numfam);

            if(requis.indexOf('cni') !== -1 && !docsExistantsBeneficiaire.cni) {
                var cni = $('#doc_cni_beneficiaire_edit')[0];
                if(cni && cni.files.length > 0) {
                    formData.append('doc_cni', cni.files[0]);
                    hasFile = true;
                }
            }

            if(requis.indexOf('rapport_medical') !== -1 && !docsExistantsBeneficiaire.rapport_medical) {
                var rapportMedical = $('#doc_rapport_medical_beneficiaire_edit')[0];
                if(rapportMedical && rapportMedical.files.length > 0) {
                    formData.append('doc_rapport_medical', rapportMedical.files[0]);
                    hasFile = true;
                }
            }

            if(requis.indexOf('extrait') !== -1 && !docsExistantsBeneficiaire.extrait) {
                var extrait = $('#doc_extrait_naissance_beneficiaire_edit')[0];
                if(extrait && extrait.files.length > 0) {
                    formData.append('doc_extrait_naissance', extrait.files[0]);
                    hasFile = true;
                }
            }

            if(requis.indexOf('certfreq') !== -1 && !docsExistantsBeneficiaire.certfreq) {
                var certfreq = $('#doc_certificat_frequentation_beneficiaire_edit')[0];
                if(certfreq && certfreq.files.length > 0) {
                    formData.append('doc_certificat_frequentation', certfreq.files[0]);
                    hasFile = true;
                }
            }

            if(requis.indexOf('tutelle') !== -1 && !docsExistantsBeneficiaire.tutelle) {
                var certTutelle = $('#doc_certificat_tutelle_beneficiaire_edit')[0];
                if(certTutelle && certTutelle.files.length > 0) {
                    formData.append('doc_certificat_tutelle', certTutelle.files[0]);
                    hasFile = true;
                }
            }

            if(!hasFile) {
                Swal.fire({
                    icon: 'warning',
                    title: '<font style="font-size: 12pt;">Sélectionnez au moins un document (PDF/JPG/PNG) à uploader.</font>',
                    showConfirmButton: true,
                    timer: 7000,
                });
                return;
            }

            $.ajax({
                url: $('#action_upload_documents_beneficiaire').val(),
                data: formData,
                type: 'post',
                contentType: false,
                cache: false,
                processData: false,
                success: function(response) {
                    docsExistantsBeneficiaire.cni = docsExistantsBeneficiaire.cni || ($('#doc_cni_beneficiaire_edit')[0] && $('#doc_cni_beneficiaire_edit')[0].files.length > 0);
                    docsExistantsBeneficiaire.rapport_medical = docsExistantsBeneficiaire.rapport_medical || ($('#doc_rapport_medical_beneficiaire_edit')[0] && $('#doc_rapport_medical_beneficiaire_edit')[0].files.length > 0);
                    docsExistantsBeneficiaire.extrait = docsExistantsBeneficiaire.extrait || ($('#doc_extrait_naissance_beneficiaire_edit')[0] && $('#doc_extrait_naissance_beneficiaire_edit')[0].files.length > 0);
                    docsExistantsBeneficiaire.certfreq = docsExistantsBeneficiaire.certfreq || ($('#doc_certificat_frequentation_beneficiaire_edit')[0] && $('#doc_certificat_frequentation_beneficiaire_edit')[0].files.length > 0);
                    docsExistantsBeneficiaire.tutelle = docsExistantsBeneficiaire.tutelle || ($('#doc_certificat_tutelle_beneficiaire_edit')[0] && $('#doc_certificat_tutelle_beneficiaire_edit')[0].files.length > 0);

                    $('#doc_cni_beneficiaire_edit, #doc_rapport_medical_beneficiaire_edit, #doc_extrait_naissance_beneficiaire_edit, #doc_certificat_frequentation_beneficiaire_edit, #doc_certificat_tutelle_beneficiaire_edit').val('');
                    rafraichir_section_documents_manquants();

                    Swal.fire({
                        icon: 'success',
                        title: '<font style="font-size: 12pt;">' + response + '</font>',
                        showConfirmButton: true,
                        timer: 9000,
                    });

                    affiche_informations_beneficiaire(matricule, '1', $('#matricule_confort_beneficiaire_selectionne').val());
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: '<font style="font-size: 12pt;">Erreur lors de l\'upload des documents.</font>',
                        showConfirmButton: true,
                        timer: 9000,
                    });
                }
            });
        }
    });

    if($("#matricule_confort_beneficiaire_selectionne").val() == "")
    {
        $("#matricule_confort_beneficiaire").attr('disabled', '');
    }

    function vide_confort()
    {
        if($("#checkbox_confort").is(':checked'))
        {
            $('#matricule_confort_beneficiaire').removeAttr('disabled');
            $("#matricule_confort_beneficiaire").focus();
        }else
        {
            $("#matricule_confort_beneficiaire").focus();
            $("#matricule_confort_beneficiaire").val('');
            $("#matricule_confort_beneficiaire").attr('disabled', '');
        }
    }

    function decoche_carte_editee()
    {
        if($("#checkbox_carte_editee_beneficiaire").is(':checked'))
        {
            // RAS
        }else
        {
            $('#checkbox_carte_editee_beneficiaire').removeAttr('checked');
        }
    }

    function genere_beneficiaire_confort(matricule_membre, matricule_confort_adherent)
    {
        $("#btn_ferme_modal_historique")[0].click();
        Swal.fire({
        title: 'Confirmation',
        text: "Vous allez générer le matricule confort de ce bénéficiaire, voulez-vous confirmer ?",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#073454',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui je confirme',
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
                var url = $('#action_genere_beneficiaire_confort').val();

                $.ajax({
                    url: url,
                    data: { 'matricule_confort_adherent': matricule_confort_adherent, 'matricule_membre': matricule_membre },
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
                        affiche_informations_beneficiaire(matricule_membre, '1', matricule_confort_adherent);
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
            }else
            {
                affiche_informations_beneficiaire(matricule_membre, '1', matricule_confort_adherent);
            }
        })
    }

    function supprime_la_photo(matricule, matricule_confort_adherent)
    {
        $("#btn_ferme_modal_historique")[0].click();
        Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment supprimer la photo de ce membre ( " + matricule + " ) ?",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#073454',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui je veux supprimer',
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
                var url = $('#action_supprime_la_photo').val();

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
                            title: '<font style="font-size: 10pt; color: #073460">Photo supprimée avec succès.</font>'
                        })
                        affiche_informations_beneficiaire(matricule, '1', matricule_confort_adherent);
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
            }else
            {
                affiche_informations_beneficiaire(matricule, '1', matricule_confort_adherent);
            }
        })
    }

    function upload_replace_document_beneficiaire(matricule, numfam, fieldKey, inputId)
    {
        var input = document.getElementById(inputId);
        if(!input || !input.files || input.files.length === 0) return;

        var file = input.files[0];
        var formData = new FormData();
        formData.append('matricule', matricule);
        formData.append('numfam', numfam);
        var filiation = $('#filiation_beneficiaire').val() || '{{ $code_filiation_benef }}';
        formData.append('filiation', filiation);
        // attach file under the expected server key
        formData.append(fieldKey, file);
        formData.append('replace', 1);

        $.ajax({
            url: $('#action_upload_documents_beneficiaire').val(),
            data: formData,
            type: 'post',
            contentType: false,
            cache: false,
            processData: false,
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: '<font style="font-size: 12pt;">' + response + '</font>',
                    showConfirmButton: true,
                    timer: 9000,
                }).then(function(){
                    try { affiche_informations_beneficiaire(matricule, '1', $('#matricule_confort_beneficiaire_selectionne').val()); } catch(e) { location.reload(); }
                });
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: '<font style="font-size: 12pt;">Erreur lors de l\'upload du document.</font>',
                    showConfirmButton: true,
                    timer: 9000,
                });
            }
        });
    }
</script>
