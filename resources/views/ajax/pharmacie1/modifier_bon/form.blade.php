<style>
    .card.mb-4 {
        border-radius: 18px !important;
        box-shadow: 0 6px 24px rgba(32, 72, 112, 0.10) !important;
        border: 1.5px solid #5bccf6 !important;
        max-width: 100%;
        margin: 0 auto;
        background: #fafdff;
        padding: 0.5em 0.5em 1.5em 0.5em;
    }
    .card-body {
        padding: 2em 1.5em 1.5em 1.5em;
    }
    .form-label {
        color: #204870;
        font-weight: 600;
        font-size: 1.08em;
        margin-bottom: 0.2em;
    }
    .form-control {
        border-radius: 8px !important;
        box-shadow: 0 2px 8px rgba(32, 72, 112, 0.07);
        font-size: 1.08em;
    }
    #numbon {
        color: #e74c3c !important;
        text-align: center;
        font-weight: bold;
        font-size: 1.1em !important;
    }
    .btn-success {
        border-radius: 22px !important;
        font-weight: 700;
        font-size: 1.08em;
        padding: 0.7em 2.1em;
        box-shadow: 0 2px 8px rgba(32, 72, 112, 0.10);
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        border: none;
    }
    .btn-success:hover {
        filter: brightness(1.10);
        box-shadow: 0 6px 18px rgba(91, 204, 246, 0.18);
        transform: translateY(-2px) scale(1.03);
    }
    .row { align-items: center; }
    @media (max-width: 900px) {
        .card-body { padding: 1em 0.3em; }
        .form-label { font-size: 1em; }
        .form-control { font-size: 1em; }
        .btn-success { font-size: 1em; padding: 0.5em 1.2em; }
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
            <i class='menu-icon tf-icons ti ti-edit'></i> {{@$bandeau}}
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div class="col-md-2 mb-2">
                            <label for="numbon" class="form-label">
                                <strong>Numéro du bon * :</strong>
                            </label>
                        </div>
                        <div class="col-md-3 mb-2">
                            <input class="form-control" type="text" value="" id="numbon" placeholder="Saisir le numéro du bon" onkeypress="return activate_number(event);" autocomplete="off">
                            <small id="numbonHelp" class="form-text text-muted"></small>
                        </div>
                        <div id="boutons" class="col-md-2 d-flex justify-content-center mb-2">
                            <button type="button" onclick="verification_bon_modification();" class="btn btn-success waves-effect waves-light">
                                <i class='menu-icon tf-icons ti ti-search'></i> Vérifier
                            </button>
                        </div>

                        <input type="hidden" id="codeTypeBon" class="form-control" value="" disabled>
                        <input type="hidden" id="rattrapageDeBon" class="form-control" value="{{ $rattrapageDeBon }}" disabled>
                    </div>
                    {{-- <p style="color: black;">Pour modifier un bon veuillez saisir le numéro du bon sans le <b>"A"</b> à la fin. Exemple : <b style="color: green;">049212P</b> ou <b style="color: green;">0985214</b> et non <b style="color: red;">049212PA</b> ou <b style="color: red;">0985214A</b> </p> --}}
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
