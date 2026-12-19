{{-- Facture d'une société : liste des assurés à facturer, et tarifs de base des produits de la société --}}
<div class="col-12">
    <div class="rg-card fs-carte">
        <ul class="fs-onglets" role="tablist" aria-label="Facture de la société">
            <li role="presentation">
                <button type="button" class="fs-onglet active" role="tab" data-bs-toggle="tab" data-bs-target="#tab_validation_facture" aria-controls="tab_validation_facture" aria-selected="true" onclick="charge_donnees_validation_facture_societes_privees();">
                    <i class="ti ti-file-plus" aria-hidden="true"></i> Créer une facture
                </button>
            </li>
            <li role="presentation">
                <button type="button" class="fs-onglet" role="tab" data-bs-toggle="tab" data-bs-target="#tab_tarification" aria-controls="tab_tarification" aria-selected="false" onclick="affiche_la_tarification_base('{{ $numcli }}');">
                    <i class="ti ti-tags" aria-hidden="true"></i> Tarification de base
                </button>
            </li>
        </ul>
        <div class="tab-content fs-contenu">
            <div class="tab-pane fade show active" id="tab_validation_facture" role="tabpanel"></div>
            <div class="tab-pane fade" id="tab_tarification" role="tabpanel"></div>
        </div>
    </div>
</div>

<input type="hidden" id="numcli" value="{{ $numcli }}">
<input type="hidden" id="numsouscli" value="{{ $numsouscli }}">
<input type="hidden" id="action_affiche_la_tarification_base" value="{{('affiche_la_tarification_base')}}">

<script>
    // Premier onglet : la liste à facturer se charge tout de suite
    charge_donnees_validation_facture_societes_privees();

    function affiche_la_tarification_base(numcli)
    {
        $("#tab_tarification").html('<div class="rg-chargement"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: $("#action_affiche_la_tarification_base").val(),
            data: { 'numcli': numcli },
            type: 'post',
            success: function(response) { $("#tab_tarification").html(response); },
            error: function() {
                $("#tab_tarification").html('<div class="rg-vide"><i class="ti ti-alert-triangle"></i><strong>Les tarifs n\'ont pas pu être chargés</strong><span>Cliquez de nouveau sur l\'onglet pour réessayer.</span></div>');
            }
        });
    }
</script>
