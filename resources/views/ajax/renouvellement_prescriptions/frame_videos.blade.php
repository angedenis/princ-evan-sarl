<style>
    /* STYLE DE BASE DES RUBRIQUE */
    .rubriques_accueil {
        transition: transform 0.1s ease-in-out;
    }

    /* AJOUT D'UN EFFET ZOOM AU SURVOL DE LA SOURIS */
    .rubriques_accueil:hover
    {
        transform: scale(1.1);
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12 mb-4" style="font-size: 16pt;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
                <a onclick="appelle_page('videos_tutoriels')" style="cursor: pointer; font-weight: bold;">
                    Vidéos de formation.
                </a>
            </span>
        </div>
    </div>
    <div class="col-12">
        <div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 4px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
            <div id="card_retour_succes" class="card-body">
                <div class="row">
                    <div class="mb-3 row">
                        <div class="col-md-12">
                            <iframe src="{{URL('public/video_formations/'.$id.'.mp4')}}" height="700px" style="border: none; width: 100%;"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour"></div>
</div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>