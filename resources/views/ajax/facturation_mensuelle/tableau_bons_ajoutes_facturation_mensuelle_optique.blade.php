<style>
    .custom-card-bons {
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #e3f2fd 0%, #f8fafc 100%);
        box-shadow: 0 4px 24px 0 rgba(88, 184, 229, 0.15), 0 1.5px 6px 0 rgba(0,0,0,0.08);
        width: 100%;
        margin-bottom: 24px;
        padding: 24px 32px 18px 32px;
    }
    .custom-table-bons {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 1px 8px 0 rgba(88, 184, 229, 0.07);
        overflow: hidden;
    }
    .custom-table-bons th, .custom-table-bons td {
        vertical-align: middle;
        text-align: center;
    }
    .custom-badge-total {
        font-size: 1rem;
        background: linear-gradient(90deg, #58b8e5 0%, #00c6fb 100%);
        color: #fff;
        border-radius: 8px;
        padding: 7px 16px;
        box-shadow: 0 2px 8px 0 rgba(88, 184, 229, 0.10);
        margin-bottom: 8px;
        display: inline-block;
    }
    .custom-badge-client {
        font-size: 1.1rem;
        background: #e3f2fd;
        color: #1976d2;
        border-radius: 8px;
        padding: 7px 16px;
        margin-bottom: 8px;
        display: inline-block;
        font-weight: bold;
    }
    .custom-badge-montant {
        font-size: 1.1rem;
        background: #58b8e5;
        color: #fff;
        border-radius: 8px;
        padding: 7px 16px;
        font-weight: bold;
    }
    .custom-badge-facture {
        font-size: 1.2rem;
        background: #ff5252;
        color: #fff;
        border-radius: 8px;
        padding: 10px 20px;
        margin-bottom: 8px;
        display: inline-block;
        font-weight: bold;
    }
    .custom-btn-main {
        box-shadow: 0 2px 8px 0 rgba(88, 184, 229, 0.10);
        border-radius: 8px;
        font-size: 1.1rem;
        padding: 10px 24px;
        margin: 0 8px 8px 0;
    }
    .custom-btn-cancel {
        background: #ff5252;
        color: #fff;
        border-radius: 8px;
        font-size: 1.1rem;
        padding: 10px 24px;
        margin: 0 8px 8px 0;
        border: none;
    }
    @media (max-width: 600px) {
        .custom-card-bons {
            padding: 12px 6px;
        }
    }
</style>

@if(count($numbons) > 0)
<!-- Bouton pour voir les OP traités non imprimés -->
<!--<div style="margin-bottom: 18px; text-align: right;">-->
<!--    <button type="button" class="btn btn-info custom-btn-main" onclick="afficherOPNonImprimes()">-->
<!--        <i class="ti ti-eye"></i> Voir les OP traités non imprimés-->
<!--    </button>-->
<!--</div>-->
<div class="custom-card-bons">
    <div class="card-datatable text-nowrap">
        <table id="tableau" class="table custom-table-bons table-striped" style="width:100%;">
            <thead>
                <tr>
                    <th><strong>Numéro de bon</strong></th>
                    <th><strong>Montant (F.CFA)</strong></th>
                    <th><strong>Assuré</strong></th>
                    <th><strong>Date</strong></th>
                </tr>
            </thead>
            <tbody style="font-size: 10pt;">
                        <!-- AFFICHAGE DES BONS DE CONSULTATION -->
                        @php
                            $numcli = "";
                            $nomcli1 = "";
                            $total = 0;
                            $total_cumul = 0;
                            $un_bon_sans_montant = 'non';
                            $tous_factures = true;
                            $liste_numreceps = [];
                            $total_a_facturer = 0;   // seuls les bons pas encore facturés sont envoyés à la validation
                        @endphp
                        @foreach($numbons as $value)
                            @php
                                $decoup_numbons = explode('|', $value);
                                $numbon_donnees = $decoup_numbons[0];
                                $montant_donnees = $decoup_numbons[1];
                                $numcli_donnees = $decoup_numbons[2];
                                $nomcli_donnees = $decoup_numbons[3];
                                $matricule_donnees = $decoup_numbons[4];
                                $nomassure_donnees = $decoup_numbons[5];
                                $datebon_donnees = $decoup_numbons[6];
                                $facture_donnees = intval($decoup_numbons[8] ?? 0);
                                $numrecep_donnees = $decoup_numbons[9] ?? '';
                                if ($facture_donnees != 1) { $tous_factures = false; }
                                if ($facture_donnees == 1 && !empty($numrecep_donnees) && !in_array($numrecep_donnees, $liste_numreceps)) { $liste_numreceps[] = $numrecep_donnees; }
                            @endphp

                            @if(($numcli != $numcli_donnees)&&($numcli != ""))
                                <tr>
                                    <td colspan="1"></td>
                                    <td colspan="2"><center><span class="custom-badge-total">TOTAL {{$nomcli1}} : <strong>{{number_format($total ?? "0", 0, ',', '.')}} F.CFA</strong></span></center></td>
                                    <td colspan="1"></td>
                                </tr>
                                @php
                                    $numcli = "";
                                    $nomcli1 = "";
                                    $total_cumul = $total_cumul + $total;
                                    $total = 0;
                                @endphp
                            @endif
                            @if($numcli != $numcli_donnees)
                                <tr>
                                    <td colspan="5"><center><span class="custom-badge-client">{{$nomcli_donnees}}</span></center></td>
                                </tr>
                            @endif
                            <tr @if($facture_donnees != 1) class="invoice-bon-row" data-bon-source="prischar" data-bon-numbon="{{ $numbon_donnees }}" @endif>
                                <td>
                                    <span style="width: 100%; font-size: 11pt;">{{$numbon_donnees}}</span>
                                    @if($facture_donnees == 1)
                                        <br><span style="background:#ff9800; color:#fff; font-size:9pt; border-radius:5px; padding:3px 8px; display:inline-block; margin-top:3px;">Déjà facturé</span>
                                    @endif
                                </td>
                                <td><span class="custom-badge-montant">{{number_format($montant_donnees ?? "0", 0, ',', '.')}}</span></td>
                                <td><span style="width: 100%; font-size: 11pt;">{{$matricule_donnees}}</span><br> {{$nomassure_donnees}}</td>
                                <td style="font-size: 11pt;">{{date_fr($datebon_donnees ?? '0000-00-00')}}</td>
                            </tr>
                            @php if($montant_donnees == 0){$un_bon_sans_montant = 'oui';} @endphp

                            @php
                                $numcli = $numcli_donnees;
                                $nomcli1 = $nomcli_donnees;
                                $total = $total + $montant_donnees;
                                if ($facture_donnees != 1) { $total_a_facturer += (float) $montant_donnees; }
                            @endphp
                        @endforeach
                        @php $total_a_facturer = (int) round($total_a_facturer); @endphp
                        @php $total_cumul = $total_cumul + $total; @endphp
                        <tr>
                            <td colspan="1"></td>
                            <td colspan="2"><center><span class="custom-badge-total">TOTAL {{$nomcli1}} : <strong>{{number_format($total ?? "0", 0, ',', '.')}} F.CFA</strong></span></center></td>
                            <td colspan="1"></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5"><center><span class="custom-badge-facture">MONTANT TOTAL DE LA FACTURE : <strong>{{number_format($total_cumul ?? "0", 0, ',', '.')}} F.CFA</strong></span></center></td>
                        </tr>
                    </tfoot>
                </table>
            </tbody>
        </table>
    </div>
</div>
@if(!$tous_factures)
<div class="alert alert-success d-flex align-items-center" role="alert" style="border-radius: 10px;">
    <span class="alert-icon text-success me-2">
        <i class="ti ti-printer ti-xs"></i>
    </span>
    <strong>
        <span style="font-size: 13pt;">
            Saisissez le montant de votre facture puis validez.<br> (<strong>Le montant de votre facture doit être le même que celui du bordereau.
            Si ce n'est pas le cas, veuillez nous contacter aux contacts suivants : 27 20 22 09 71 / 01 53 43 44 45 / 07 57 35 95 19</strong>).
        </span>
    </strong>
</div>
<br>
<div class="custom-card-bons">
    <div id="div_form_historique" class="row">
        <div style="margin-bottom: 5px; font-size: 13pt;" class="fw-medium col-md-3">
            <label for="numero_facture_presta" class="form-label" style="font-size: 12pt; margin-left: 5px;"><strong style="font-size: 12pt;">NUMERO DE VOTRE FACTURE * :</strong></label>
        </div>
        <div style="margin-bottom: 5px;" class="fw-medium col-md-3">
            <input style="color: red; font-weight: bold; font-size: 12pt;" maxlength="30" class="form-control" type="text" id="numero_facture_presta" placeholder="Saisir le numéro de la facture ici" value="">
        </div>
        <div style="margin-bottom: 5px; font-size: 13pt;" class="fw-medium col-md-3">
            <label for="montant_facture_presta" class="form-label" style="font-size: 12pt;"><strong style="font-size: 12pt;">MONTANT DE VOTRE FACTURE * :</strong></label>
        </div>
        <div style="margin-bottom: 5px;" class="fw-medium col-md-3">
            <input style="color: red; font-weight: bold; font-size: 12pt; margin-right: 5px;" class="form-control champ_positif" type="number" id="montant_facture_presta" placeholder="Saisir le montant de la facture ici" value="{{$total_a_facturer}}">
        </div>
        <div class="mb-3"></div>
        <div class="card-body">
        <div id="" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
            <br>
            <center>
                <button onclick="valider_imprimer_facture_mensuelle('{{$total_a_facturer}}');" type="button" class="btn btn-success custom-btn-main waves-effect">
                    <i class="ti ti-printer ti-xs"></i>
                    &nbsp; Valider & imprimer la facture
                </button>
                <button onclick="appelle_page('facturation_mensuelle');" type="button" class="custom-btn-cancel waves-effect waves-light">
                    <i class="ti ti-x me-1"></i>
                    Annuler l'opération
                </button>
            </center>
            <br>
        </div>
        </div>
    </div>
</div>
@endif
@if(count($liste_numreceps) > 0)
<div class="custom-card-bons" style="margin-top: 16px;">
    <div style="text-align:center; padding: 10px 0;">
        <div class="alert alert-info d-flex align-items-center" role="alert" style="border-radius: 10px; margin-bottom: 16px;">
            <span class="alert-icon text-info me-2"><i class="ti ti-info-circle ti-xs"></i></span>
            <strong><span style="font-size: 13pt;">Ces prises en charge ont déjà été facturées. Vous pouvez réimprimer le bordereau correspondant.</span></strong>
        </div>
        @foreach($liste_numreceps as $nr)
            @php $url_reimprimer = url('facturation/bordereau/pdf/numrecep/' . $nr); @endphp
            <a href="{{ $url_reimprimer }}" target="_blank" class="btn btn-warning custom-btn-main waves-effect" style="text-decoration:none;">
                <i class="ti ti-printer ti-xs"></i>
                &nbsp; Réimprimer le bordereau ({{ $nr }})
            </a>
        @endforeach
        <button onclick="appelle_page('facturation_mensuelle');" type="button" class="custom-btn-cancel waves-effect waves-light">
            <i class="ti ti-x me-1"></i>
            Fermer
        </button>
    </div>
</div>
@endif
@else
<div class="alert alert-danger d-flex align-items-center" role="alert" style="border-radius: 10px;">
    <span class="alert-icon text-danger me-2">
        <i class="ti ti-x ti-xs"></i>
    </span>
    <strong>
        Il semble que certains bons n'aient pas de montants. Veuillez facturer ces bons s'il s'agit d'actes internes ou vous assurer du renseignement des montants de ces bons
        en contactant SOGEMAD aux contacts suivant : 27 20 22 09 71 / 01 53 43 44 45 / 07 57 35 95 19.
    </strong>
</div>
@endif

<input type="hidden" id="periode_facture" value="{{$periode_facture ?? ''}}">

<!-- Modale ou section pour afficher les OP non imprimés -->
<div class="modal fade" id="modalOPNonImprimes" tabindex="-1" aria-labelledby="modalOPNonImprimesLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalOPNonImprimesLabel">OP traités non imprimés</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body" id="contenuOPNonImprimes">
                <div class="text-center text-muted">Chargement en cours...</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // $('#tableau').DataTable();
        // Préremplir le montant de la facture avec le montant total
        $("#montant_facture_presta").val({{$total_cumul}});
    });

    // Fonction pour afficher la modale des OP non imprimés
    function afficherOPNonImprimes() {
        // Affiche la modale
        $('#modalOPNonImprimes').modal('show');
        // Récupérer le mois et l'année courants (ou à partir d'un champ caché si besoin)
        let date = new Date();
        let mois = (date.getMonth() + 1).toString().padStart(2, '0');
        let annee = date.getFullYear();
        // Si vous avez des champs pour sélectionner mois/année, utilisez leur valeur ici à la place
        // let mois = $('#mois_selectionne').val();
        // let annee = $('#annee_selectionnee').val();
        $('#contenuOPNonImprimes').html('<div class="text-center text-muted">Chargement en cours...</div>');
        $.ajax({
            url: 'facturation_mensuelle_op_non_imprimes',
            type: 'GET',
            data: { mois: mois, annee: annee },
            success: function(data) {
                $('#contenuOPNonImprimes').html(data);
            },
            error: function() {
                $('#contenuOPNonImprimes').html('<div class="alert alert-danger">Erreur lors du chargement des OP non imprimés.</div>');
            }
        });
    }
</script>

@include('ajax.facturation_mensuelle._script_validation_facture')
