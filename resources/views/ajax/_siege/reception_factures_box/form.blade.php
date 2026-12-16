<style>
    .modern-card-recep {
        background: #f8fafc;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(60, 72, 88, 0.10);
        border: none;
        padding: 1.5rem 1.2rem 1.2rem 1.2rem;
        margin-bottom: 1.2rem;
        margin-top: 0.5rem;
        transition: box-shadow 0.3s;
        position: relative;
    }
    .modern-card-recep label {
        font-size: 1.05rem;
        color: #2d2d44;
        font-weight: 600;
        margin-bottom: 0.2rem;
    }
    .modern-card-recep .form-select,
    .modern-card-recep .select2-selection--single {
        border-radius: 8px !important;
        border: 1px solid #d0d8ee !important;
        font-size: 1.01rem;
        box-shadow: 0 1px 3px rgba(60, 72, 88, 0.06);
        background: #fff;
        color: #22223b;
        transition: border 0.2s, box-shadow 0.2s;
    }
    .modern-card-recep .form-select:focus {
        border: 1.5px solid #58b8e5 !important;
        box-shadow: 0 2px 8px rgba(88, 184, 229, 0.13);
        background: #fff;
        color: #22223b;
    }
    .modern-card-recep .modern-btn-recep {
        border-radius: 10px;
        font-weight: 600;
        font-size: 1.05rem;
        box-shadow: 0 2px 8px rgba(60, 72, 88, 0.10);
        background: linear-gradient(90deg, #56ab2f 0%, #a8e063 100%);
        color: #fff;
        border: none;
        padding: 0.6rem 2rem;
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        letter-spacing: 0.2px;
        width: 100%;
    }
    .modern-card-recep .modern-btn-recep:hover {
        background: linear-gradient(90deg, #a8e063 0%, #56ab2f 100%);
        color: #fff;
        box-shadow: 0 4px 16px rgba(60, 72, 88, 0.13);
    }
    @media (max-width: 900px) {
        .modern-card-recep {
            padding: 1.1rem 0.5rem 1.1rem 0.5rem;
        }
        .modern-card-recep .modern-btn-recep {
            padding: 0.7rem 0;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12 mb-4" style="font-size: 1.1rem;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-plus'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="modern-card-recep">
            <div class="card-body p-0">
                <form onsubmit="event.preventDefault(); rechercher_factures_prestataire();">
                    <div class="row align-items-end">
                        <div class="mb-3 col-md-4">
                            <label for="prestataire" class="form-label"><strong>Prestataire *</strong></label>
                            <select id="prestataire" class="select2 form-select form-select-lg">
                                <option value="0">Prestataire</option>
                                @foreach($presta as $value)
                                <option value="{{$value->codpresta}}">{{$value->codpresta}} - {{$value->nompresta}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 col-md-3">
                            <label for="mois" class="form-label"><strong>Mois *</strong></label>
                            <select id="mois" class="select2 form-select form-select-lg">
                                <option value="0">Mois</option>
                                <option value="01">JANVIER</option>
                                <option value="02">FEVRIER</option>
                                <option value="03">MARS</option>
                                <option value="04">AVRIL</option>
                                <option value="05">MAI</option>
                                <option value="06">JUIN</option>
                                <option value="07">JUILLET</option>
                                <option value="08">AOÛT</option>
                                <option value="09">SEPTEMBRE</option>
                                <option value="10">OCTOBRE</option>
                                <option value="11">NOVEMBRE</option>
                                <option value="12">DECEMBRE</option>
                            </select>
                        </div>
                        <div class="mb-3 col-md-2">
                            <label for="annee" class="form-label"><strong>Année *</strong></label>
                            <select id="annee" class="select2 form-select form-select-lg">
                                <option value="0">Année</option>
                                @for($i=0; $i<=1; $i++)
                                <option value="{{date('Y')-$i}}">{{date('Y')-$i}}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-3 col-md-3">
                            <label class="form-label" style="opacity:0;">&nbsp;</label>
                            <button type="submit" class="modern-btn-recep">
                                <i class='menu-icon tf-icons ti ti-search'></i> Rechercher
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    $('#div_matricule').hide();
    $('#div_codpresta').hide();
</script>
