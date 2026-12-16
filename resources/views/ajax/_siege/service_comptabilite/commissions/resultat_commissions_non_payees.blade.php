@if(count($donnees) > 0)
<style>
    /* Appliquer un style aux lignes paires */
    tr:nth-child(even)
    {
        background-color: #d6f5ff;
    }

    /* Appliquer un style aux lignes impaires */
    tr:nth-child(odd)
    {
        background-color: #fff;
    }
</style>
<div style="">
    <div class="text-nowrap">
        <div class="mb-3 row" style="overflow:auto; width:100%; height: 400px; border-radius:5px">
            <div class="col-md-12 col-xl-12 div_a_cacher_apres_validation">
                <div class="nav-align-top mb-4">
                    <div style="overflow:auto; width:100%; border-radius:5px" class="row">
                        <table id="tableau_commissions_paie" class="table table-striped" style="width:100%;">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th><strong>Code</strong></th>
                                    <th><strong>Montant</strong></th>
                                    <th><strong>Date validation</strong></th>
                                    <th><strong>Code branche</strong></th>
                                    <th><strong>Type client</strong></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($donnees as $value)
                                <tr>
                                    <td>
                                        <label class="switch">
                                            <input onclick="ajoute_commission_pour_paiement('{{$value->numcomvalid}}', '{{$value->montcom}}', '{{$value->pub}}');" type="radio" class="switch-input coche_reglement" id="{{$value->numcomvalid}}" value="{{$value->numcomvalid}}|{{$value->montcom}}" name="commission_validee">
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on">
                                                <i class="ti ti-check"></i>
                                                </span>
                                                <span class="switch-off">
                                                <i class="ti ti-x"></i>
                                                </span>
                                            </span>
                                        </label>
                                    </td>
                                    <td>{{$value->numcomvalid}}</td>
                                    <td>{{$value->montcom}}</td>
                                    <td>{{date_fr($value->datevalid)}}</td>
                                    <td>{{$value->codbranche}}</td>
                                    <td>{{$value->pub}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div id="div_affiche_details_reglement" class="col-md-12 col-xl-12"></div>
            <div id="div_scroll" class="col-md-12 col-xl-12"></div>
        </div>
    </div>
</div>
<div id="div_retour_montant_regler"></div>

<input type="hidden" id="action_ajoute_commission_pour_paiement" value="{{('ajoute_commission_pour_paiement')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $('html, body').animate({ scrollTop: $('#tableau_commissions_paie').position().top }, 250);
    $(".commissions_du_commercial").show(150);

    function ajoute_commission_pour_paiement(numero_commission, montant_commission, pub)
    {
        $('.formulaire_paiement_commissions').show(150);
        $('#code_commission').val(numero_commission);
        $('#montant_commission').val(montant_commission);
        $('#nap').val(montant_commission);
        $('#pub').val(pub);
        $('html, body').animate({ scrollTop: $('#formulaire_paiement_commissions').position().top }, 250);
    }
</script>
@else
<div class="mb-3"></div>
<div class="mb-3 col-12">
    <span class="badge rounded-pill bg-warning bg-glow" style="width: 100%; font-size: 14pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
        Aucune commission validée et non payée n'a été trouvée pour ce commercial.
    </span>
</div>
@endif