

<style>
    .modern-card-imprimer {
        border: none;
        border-radius: 18px;
        background: linear-gradient(120deg, #f8fbff 80%, #e3f0fa 100%);
        box-shadow: 0 4px 24px 0 rgba(88,184,229,0.13), 0 1.5px 8px 0 rgba(40,40,40,0.08);
        padding: 2.5rem 2.2rem 2.2rem 2.2rem;
        margin-bottom: 2rem;
        transition: box-shadow 0.2s;
    }
    .modern-card-imprimer:hover {
        box-shadow: 0 8px 32px 0 rgba(88,184,229,0.18), 0 2px 12px 0 rgba(40,40,40,0.12);
    }
    .modern-label-imprimer {
        font-size: 1.08rem;
        font-weight: 600;
        color: #2f1c9c;
        margin-bottom: 0.2rem;
    }
    .modern-section-imprimer {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.10);
        padding: 1.2rem 1.2rem 0.7rem 1.2rem;
        margin-bottom: 1.2rem;
        border: 1.5px solid #e3e8f7;
    }
    .modern-btn-row-imprimer {
        display: flex;
        gap: 1.2rem;
        justify-content: flex-end;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .modern-btn-imprimer {
        min-width: 160px;
        font-size: 1.08rem;
        font-weight: 600;
        border-radius: 8px;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.13);
        padding: 0.7rem 1.2rem;
        transition: background 0.18s, color 0.18s;
    }
    .modern-btn-imprimer-info {
        background: #58b8e5;
        color: #fff;
        border: none;
    }
    .modern-btn-imprimer-info:hover {
        background: #4ed19c;
        color: #fff;
    }
    .modern-badge-imprimer {
        display: block;
        width: 100%;
        background: #e55a58;
        color: #fff;
        font-size: 1.08rem;
        font-weight: 700;
        border-radius: 18px;
        padding: 0.7rem 0;
        margin-bottom: 1.2rem;
        text-align: center;
        box-shadow: 0 2px 8px 0 rgba(229,90,88,0.13);
    }
    @media (max-width: 900px) {
        .modern-card-imprimer { padding: 1.2rem 0.5rem; }
        .modern-section-imprimer { padding: 0.7rem 0.5rem; }
        .modern-btn-imprimer { min-width: 120px; font-size: 0.98rem; }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-2">
        <div class="col-md-8 mb-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background: none; padding: 0; margin-bottom: 0;">
                    <li class="breadcrumb-item"><a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #2f1c9c;">Accueil</a></li>
                    <li class="breadcrumb-item"><a onclick="appelle_page('parametrages_divers')" style="cursor: pointer; color: #2f1c9c;"><strong>Paramétrages divers</strong></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><i class='menu-icon tf-icons ti ti-plus'></i> {{@$bandeau}}</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="col-12">
        <span class="modern-badge-imprimer">
            Réseau de soins d'un client <i class="ti ti-pdf me-2 ti-sm"></i>
        </span>
        <div class="modern-card-imprimer">
            <form action="{{URL('reseau_soins')}}" method="post" target="_blank">
                @csrf
                <div class="modern-section-imprimer">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label for="client" class="modern-label-imprimer">Client *</label>
                            <select onchange="affiche_client_produit();" id="client" name="client" class="select2 form-select form-select-lg">
                                <option value="0">Sélectionnez</option>
                                @foreach($client as $value)
                                    <option value="{{$value->numcli}}|{{$value->nomcli}}">{{$value->nomcli}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label for="produit" class="modern-label-imprimer">Produit *</label>
                            <select id="produit" name="produit" class="select2 form-select form-select-lg"></select>
                        </div>
                        <div class="col-md-2">
                            <div class="modern-btn-row-imprimer">
                                <button type="submit" class="modern-btn-imprimer modern-btn-imprimer-info waves-effect waves-light">
                                    <i class='menu-icon tf-icons ti ti-search'></i> Afficher
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<input type="hidden" id="action_recherche_produit_tarification" value="{{('recherche_produit_tarification')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script>
    function affiche_client_produit()
    {
        var prestataire_ou_client = $('#client').val();
        var type_tarif = 'tarif_client';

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


        if(prestataire_ou_client == '0')
        {
            $("#produit").html('<option value=" ">Sélectionnez un produit</option>');
            Toast.fire({
                    icon: 'error',
                    title: '<font style="font-size: 10pt; color: #073460">Sélectionnez le client svp.</font>'
                })
            return;
        }

        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_recherche_produit_tarification").val(),
            data: {
                    'prestataire_ou_client': prestataire_ou_client,
                    'type_tarif': type_tarif
                },
            type: 'post',
            success: function(response) {
                $("#div_retour").html('');
                $("#produit").html(response);
            },
            statusCode: {
                404: function() {
                    alert('Erreur serveur.');
                    return;
                }
            },
            error: function(x, xs, xt) {
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
    }
</script>
