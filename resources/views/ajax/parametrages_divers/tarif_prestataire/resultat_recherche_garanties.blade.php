<style>
    .modern-card-garantie {
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.5em 1.5em 1.5em 1.5em;
        border-top: 5px solid #58b8e5;
        border-bottom: 2px solid #58b8e5;
        border-left: 2px solid #58b8e5;
        border-right: 2px solid #58b8e5;
        transition: box-shadow 0.18s;
    }
    .modern-card-garantie:hover {
        box-shadow: 0 12px 36px 0 rgba(44, 62, 80, 0.18);
    }
    .modern-table-garantie {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
    }
    .modern-table-garantie thead {
        background: linear-gradient(90deg, #58b8e5 0%, #38bdf8 100%);
        color: #fff;
    }
    .modern-table-garantie th, .modern-table-garantie td {
        border: none;
        padding: 12px;
        font-size: 1em;
        text-align: center;
    }
    .modern-badge-garantie {
        font-size: 1.08em;
        width: 100%;
        text-align: left;
        border-radius: 8px;
        background: linear-gradient(90deg, #58b8e5 0%, #38bdf8 100%);
        color: #fff;
        padding: 0.4em 1em;
        font-weight: 600;
        margin-bottom: 0.2em;
        display: inline-block;
    }
    .modern-btn-garantie-success {
        background: linear-gradient(90deg, #22c55e 0%, #2563eb 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.08em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.65em 1.5em;
        margin-right: 0.5em;
    }
    .modern-btn-garantie-success:hover {
        background: linear-gradient(90deg, #2563eb 0%, #22c55e 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    .modern-btn-garantie-cancel {
        background: linear-gradient(90deg, #e11d48 0%, #fbbf24 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.08em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.65em 1.5em;
    }
    .modern-btn-garantie-cancel:hover {
        background: linear-gradient(90deg, #fbbf24 0%, #e11d48 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    #div_btn_enregistre {
        background: #f1f5f9;
        border-radius: 14px;
        width: 100%;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        margin-top: 1.2em;
        margin-bottom: 1.2em;
        padding: 1.2em 0;
    }
    @media (max-width: 700px) {
        .modern-card-garantie {
            padding: 0.5em 0.2em 0.5em 0.2em;
        }
        .modern-btn-garantie-success, .modern-btn-garantie-cancel {
            min-width: 100%;
            width: 100%;
            padding: 0.75em 0.5em;
        }
    }
</style>
@php use App\Models\All_model; $all_model = new All_model(); $n = 0; @endphp

@if(count($donnees_garantie) > 0)
    <div class="mb-3"></div>
    <div class="row">
        <div class="modern-card-garantie">
            <div style="overflow:auto; width:100%; max-height:52vh; min-height:250px; border-radius:12px">
                <div class="card-datatable text-nowrap">
                    <div class="alert alert-info align-items-center" role="alert">
                        <div class="row">
                            <div class="col-md-4">
                                <span class="alert-icon text-info me-2">
                                    <i class="ti ti-plus ti-xs"></i>
                                </span>
                                <strong>Renseignez les montants des garanties concernées svp.</strong>
                            </div>
                        </div>
                    </div>
                    <table id="tableau_garanties" class="table modern-table-garantie" style="width:100%;">
                        <thead>
                            @if(trim($donnees_garantie[0]->codtypgar) == 'CONS')
                            <tr>
                                <th colspan="2">
                                    <center>
                                        <button type="button" class="btn rounded-pill btn-outline-info waves-effect">
                                            <label class="switch switch-primary">
                                                <span class="switch-label"><strong>Toutes les consultations en spécialité ont le même tarif</strong></span>
                                                <input onclick="renseigne_les_autres_montants_consultation();" type="checkbox" class="switch-input" id="specialite_idem">
                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on">
                                                        <i class="ti ti-check"></i>
                                                    </span>
                                                    <span class="switch-off">
                                                        <i class="ti ti-x"></i>
                                                    </span>
                                                </span>
                                            </label>
                                            &nbsp;&nbsp;&nbsp;
                                        </button>
                                    </center>
                                </th>
                            </tr>
                            @endif
                            <tr>
                                <th><strong><center>MONTANT</center></strong></th>
                                <th><strong><center>GARANTIE</center></strong></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($donnees_garantie as $value)
                            @php $n++; @endphp
                            <tr>
                                <td>
                                    <input id="montant_garantie_{{$n}}" class="form-control @if(($value->codgaran != 'CG')&&(trim($donnees_garantie[0]->codtypgar) == 'CONS')) champ_consultation_specialite @endif" type="text" placeholder="Montant {{$value->codgaran}}" style="font-size: 13pt; text-align: center; color: red; font-weight: bold;" autocomplete="off">
                                </td>
                                <td width="70%">
                                    <span class="modern-badge-garantie"><strong>{{$value->codgaran}} - {{$value->libgaran}}</strong></span>
                                    <input type="hidden" id="codgaran_{{$n}}" value="{{trim($value->codgaran) ?? ''}}">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mb-3"></div>
            <div class="col-md-12 col-form-label">
                <div class="btn_afficher" id="div_btn_enregistre">
                    <center>
                        <button onclick="enregistrer_les_tarifs();" type="button" class="modern-btn-garantie-success">
                            <i class="ti ti-plus me-1"></i>
                            Enregistrer les tarifs
                        </button>
                        <button onclick="appelle_page('parametrages_divers');" type="button" class="modern-btn-garantie-cancel">
                            <i class="ti ti-x  me-1"></i>
                            Annuler
                        </button>
                    <center>
                </div>
            </div>
        </div>
    </div>
@else
<br>
<div class="alert alert-warning" role="alert">
    Aucun produit trouvé pour les critères renseignés.
</div>
@endif

<div id="div_retour_enregistre_tarif" class="col-12"></div>
<input type="hidden" id="codtypgar" value="{{trim($donnees_garantie[0]->codtypgar) ?? ''}}">
<input type="hidden" id="n_ligne" value="{{$n ?? '0'}}">

<input type="hidden" id="action_detachement_facture" value="{{('detachement_facture')}}">
<input type="hidden" id="action_enregistrer_les_tarifs" value="{{('enregistrer_les_tarifs')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>

    $(document).ready(function() {
        $('#tableau_garanties').DataTable({
            "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "Tout afficher"] ],
            "pageLength": -1
        });
    });

    function renseigne_les_autres_montants_consultation()
    {
        if($('#codtypgar').val() == 'CONS')
        {
            if($('#specialite_idem').is(':checked'))
            {
                renseigne_les_champs();
            }else
            {
                $('.champ_consultation_specialite').val('');
            }
        }
    }

    function renseigne_les_champs()
    {
        var champ_consultation_specialite = $('.champ_consultation_specialite');
        champ_consultation_specialite.each(function() {
            var montant = $(this).val();
            if (montant > 0)
            {
                $('.champ_consultation_specialite').val(montant);
                return;
            }
        });
    }

    function enregistrer_les_tarifs()
    {
        var n_ligne = parseInt($('#n_ligne').val() || 0);
        var tarif_presta_ou_client = typeof param !== 'undefined' ? param : '';
        var type_tarif = $('#type_tarif').val();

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

        if(type_tarif == '0')
        {
            $('#type_tarif').focus();
            $('#modalGarantiesTarification .modal-body').animate({ scrollTop: 0 }, 250);
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le type de tarif (Tarif appliqué) svp.</font>'
                })
            return;
        }

        if(typeof tous_les_produits_selectionnes === 'undefined' || tous_les_produits_selectionnes == '')
        {
            $('#modalGarantiesTarification .modal-body').animate({ scrollTop: 0 }, 250);
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Aucun produit à tarifer.<br>Cochez au moins un produit svp.</font>'
                })
            return;
        }

        if(n_ligne == 0)
        {
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Aucune garantie trouvée.</font>'
                })
            return;
        }

        var codgaran_montant = [];
        for(i = 1; i <= n_ligne; i++)
        {
            var valeur = $('#codgaran_'+i).val()+'|'+$('#montant_garantie_'+i).val();
            codgaran_montant.push(valeur);
        }

        // Afficher le modal de progression
        $('#tarifProgressModal').modal({backdrop: 'static', keyboard: false});
        $('#tarifProgressBar').css('width', '0%').attr('aria-valuenow', 0).text('0%');
        $('#tarifProgressText').text('Initialisation...');

        // Estimation simple pour animer la barre
        var totalSteps = Math.max(1, codgaran_montant.length * 10);
        var processed = 0;
        var increment = Math.max(1, Math.floor(totalSteps / 100));

        var progressTimer = setInterval(function() {
            if (processed < totalSteps) {
                processed = Math.min(totalSteps - 1, processed + increment);
                var pct = Math.round((processed / totalSteps) * 100);
                pct = Math.min(99, pct);
                $('#tarifProgressBar').css('width', pct + '%').attr('aria-valuenow', pct).text(pct + '%');
                $('#tarifProgressText').text('Traitement estimé : ' + processed + ' / ' + totalSteps);
            }
        }, 400);

        $('#div_btn_enregistre').hide(80);
        $("#div_retour_enregistre_tarif").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: $("#action_enregistrer_les_tarifs").val(),
            data: {
                    'tarif_presta_ou_client': tarif_presta_ou_client,
                    'type_tarif': type_tarif,
                    'prestataire_ou_client': prestataire_ou_client,
                    'tous_les_produits_selectionnes': tous_les_produits_selectionnes,
                    'codgaran_montant': codgaran_montant,
                  },
            type: 'post',
            success: function(response) {
                clearInterval(progressTimer);
                $('#tarifProgressBar').css('width', '100%').attr('aria-valuenow', 100).text('100%');
                $('#tarifProgressText').text('Terminé');
                setTimeout(function() {
                    $('#tarifProgressModal').modal('hide');
                    $("#div_retour_enregistre_tarif").html(response);
                    $('#div_btn_enregistre').show(80);
                    $('#modalGarantiesTarification .modal-body').animate({ scrollTop: 0 }, 250);

                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Les tarifs ont été enregistrés avec succès.</font>'
                    })
                }, 600);
            },
            statusCode: {
                404: function() {
                    clearInterval(progressTimer);
                    $('#tarifProgressModal').modal('hide');
                    alert('Erreur serveur.');
                    $('#div_btn_enregistre').show(80);
                    return;
                }
            },
            error: function(x, xs, xt) {
                clearInterval(progressTimer);
                $('#tarifProgressModal').modal('hide');
                alert('Erreur serveur, veuillez recharger la page svp.');
                $('#div_btn_enregistre').show(80);
                return;
            }
        });
    }
</script>

