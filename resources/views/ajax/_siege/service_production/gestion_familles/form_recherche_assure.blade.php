<style>
    .modern-card-search {
        background: linear-gradient(120deg, #e3f2fd 0%, #f8fafc 100%);
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(88,184,229,0.10), 0 1.5px 6px rgba(0,0,0,0.07);
        padding: 28px 18px 18px 18px;
        margin-bottom: 32px;
        border: 2px solid #58b8e5;
    }
    .modern-label-search {
        font-size: 13px;
        font-weight: 600;
        color: #58b8e5;
        margin-bottom: 4px;
    }
    .modern-input-search {
        border-radius: 8px;
        border: 1.5px solid #b3e0f7;
        font-size: 1.08rem;
        font-weight: 500;
        background: #fff;
        transition: border-color 0.2s, box-shadow 0.2s;
        box-shadow: none;
    }
    .modern-input-search:focus {
        border-color: #58b8e5;
        box-shadow: 0 0 0 2px #b3e0f7;
        outline: none;
    }
    .modern-btn-search {
        border-radius: 20px;
        font-weight: 600;
        font-size: 1.08rem;
        padding: 10px 28px;
        box-shadow: 0 2px 8px rgba(88,184,229,0.15);
        margin: 0 8px 8px 0;
        background: linear-gradient(90deg, #58b8e5 0%, #6dd5ed 100%);
        color: #fff;
        border: none;
        transition: background 0.2s, color 0.2s;
    }
    .modern-btn-search:hover {
        background: #1a3557;
        color: #fff;
    }
    .modern-divider-search {
        border-left: 2.5px dashed #58b8e5;
        height: 100%;
        margin: 0 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .modern-divider-search strong {
        color: #58b8e5;
        font-size: 1.1rem;
        font-weight: 700;
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6 mb-4" style="font-size: 16pt;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-search'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="modern-card-search">
            <div class="card-body">
                <form onsubmit="recherche_assure('{{$page}}', 'recherche_famille'); return false;">
                    <div class="row align-items-center">
                        <div class="col-md-3 col-form-label">
                            <label for="numfam_recherche" class="modern-label-search"><strong>Numéro de famille</strong></label>
                            <input autocomplete="off" class="modern-input-search form-control champ_positif" type="text" id="numfam_recherche" placeholder="Saisir un numéro de famille">
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12 d-flex justify-content-center">
                            <div class="modern-divider-search">
                                <strong>OU</strong>
                            </div>
                        </div>
                        <div class="col-md-3 col-form-label">
                            <label for="nom" class="modern-label-search"><strong>Nom</strong></label>
                            <input autocomplete="off" class="modern-input-search form-control" type="text" id="nom" placeholder="Saisir un nom">
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12 d-flex justify-content-center">
                            <div class="modern-divider-search">
                                <strong>OU</strong>
                            </div>
                        </div>
                        <div class="col-md-3 col-form-label">
                            <label for="matricule" class="modern-label-search"><strong>Matricule</strong></label>
                            <input autocomplete="off" class="modern-input-search form-control" type="text" id="matricule" placeholder="Saisir un matricule">
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12 text-center">
                            <button type="submit" class="modern-btn-search">
                                <i class='menu-icon tf-icons ti ti-search'></i> Rechercher
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>
<a id="ouvre_canvas_recherche" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<input type="hidden" id="action_autocomplete_assure" value="{{('autocomplete_famille_assure')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
    $(function () {
        $('#nom').autocomplete({
            source: $('#action_autocomplete_assure').val(),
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
