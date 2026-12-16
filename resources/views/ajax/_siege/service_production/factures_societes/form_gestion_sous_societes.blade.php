
<style>
    .modern-breadcrumb {
        font-size: 1.1rem;
        color: #073460;
        background: #f8fafc;
        border-radius: 8px;
        padding: 0.7em 1.2em;
        margin-bottom: 1.2em;
        box-shadow: 0 2px 8px rgba(91,204,246,0.10);
        font-weight: 500;
    }
    .modern-card-soussoc {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(91,204,246,0.10), 0 1.5px 6px rgba(0,0,0,0.08);
        border: 2px solid #5bccf6;
        padding: 2rem 1rem 1.5rem 1rem;
        margin-bottom: 1.5rem;
    }
    .modern-label-soussoc {
        font-size: 1rem;
        color: #073460;
        font-weight: 500;
        margin-bottom: 0.3em;
    }
    .modern-input-soussoc {
        font-weight: 500;
        border-radius: 8px;
        border: 1.5px solid #5bccf6;
        background: #f8fafc;
        transition: border-color 0.2s;
    }
    .modern-input-soussoc:focus {
        border-color: #073460;
        box-shadow: 0 0 0 2px #5bccf6;
    }
    @media (max-width: 768px) {
        .modern-card-soussoc {
            padding: 0.5rem 0.2rem;
            border-radius: 6px;
        }
        .modern-label-soussoc {
            font-size: 0.95rem;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8 mb-4 modern-breadcrumb">
            <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #073460; text-decoration: none;">
                <i class="tf-icons ti ti-home"></i> Accueil
            </a>
            <span style="color: #5bccf6; font-weight: bold;"> / </span>
            <i class='menu-icon tf-icons ti ti-shopping-cart'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="modern-card-soussoc">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-5 col-12">
                        <label for="societe" class="form-label modern-label-soussoc"><strong>Société privée * :</strong></label>
                        <select onchange="recherche_les_sous_societes_de_la_societe();" id="societe" class="select2 form-select form-select-lg modern-input-soussoc">
                            <option value="0">Sélectionnez une société</option>
                            @foreach($client_portefeuille as $value)
                                <option value="{{$value->numcli}}">{{$value->nomcli}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour" class="row"></div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
