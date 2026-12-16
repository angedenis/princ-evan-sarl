
<style>
    .modern-card-liaison {
        border: none;
        border-radius: 18px;
        background: linear-gradient(120deg, #f8fbff 80%, #e3f0fa 100%);
        box-shadow: 0 4px 24px 0 rgba(88,184,229,0.13), 0 1.5px 8px 0 rgba(40,40,40,0.08);
        padding: 2.5rem 2.2rem 2.2rem 2.2rem;
        margin-bottom: 2rem;
        transition: box-shadow 0.2s;
    }
    .modern-card-liaison:hover {
        box-shadow: 0 8px 32px 0 rgba(88,184,229,0.18), 0 2px 12px 0 rgba(40,40,40,0.12);
    }
    .modern-label-liaison {
        font-size: 1.08rem;
        font-weight: 600;
        color: #2f1c9c;
        margin-bottom: 0.2rem;
    }
    .modern-section-liaison {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.10);
        padding: 1.2rem 1.2rem 0.7rem 1.2rem;
        margin-bottom: 1.2rem;
        border: 1.5px solid #e3e8f7;
    }
    .modern-btn-row-liaison {
        display: flex;
        gap: 1.2rem;
        justify-content: center;
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .modern-btn-liaison {
        min-width: 180px;
        font-size: 1.08rem;
        font-weight: 600;
        border-radius: 8px;
        box-shadow: 0 2px 8px 0 rgba(88,184,229,0.13);
        padding: 0.7rem 1.2rem;
        transition: background 0.18s, color 0.18s;
    }
    .modern-btn-liaison-success {
        background: linear-gradient(90deg, #58b8e5 60%, #4ed19c 100%);
        color: #fff;
        border: none;
    }
    .modern-btn-liaison-success:hover {
        background: linear-gradient(90deg, #4ed19c 60%, #58b8e5 100%);
        color: #fff;
    }
    .modern-btn-liaison-cancel {
        background: linear-gradient(90deg, #e55a58 60%, #f7b267 100%);
        color: #fff;
        border: none;
    }
    .modern-btn-liaison-cancel:hover {
        background: linear-gradient(90deg, #f7b267 60%, #e55a58 100%);
        color: #fff;
    }
    @media (max-width: 900px) {
        .modern-card-liaison { padding: 1.2rem 0.5rem; }
        .modern-section-liaison { padding: 0.7rem 0.5rem; }
        .modern-btn-liaison { min-width: 120px; font-size: 0.98rem; }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-2">
        <div class="col-md-8 mb-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="background: none; padding: 0; margin-bottom: 0;">
                    <li class="breadcrumb-item"><a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold; color: #2f1c9c;">Accueil</a></li>
                    <li class="breadcrumb-item"><a onclick="appelle_page('parametrages_divers')" style="cursor: pointer; color: #2f1c9c;"><strong>Paramétrages divers</strong></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><i class='menu-icon tf-icons ti ti-link'></i> {{@$bandeau}}</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="col-12">
        <div class="modern-card-liaison">
            <div class="modern-section-liaison">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="medicament" class="modern-label-liaison">Médicaments *</label>
                        <select onchange="recherche_les_pathologies();" id="medicament" class="select2 form-select form-select-lg" multiple>
                            @foreach($medicaments as $value)
                            <option value="{{$value->pr_code}}">{{$value->pr_code}} - {{$value->pr_nom}} - @if($value->rembourse_en_comp == 1) Non remboursé @else Remboursé @endif</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="pathologies" class="modern-label-liaison">Pathologies *</label>
                        <div class="select2-primary">
                            <div class="position-relative">
                                <select id="pathologies" class="select2 form-select select2-hidden-accessible" multiple=""></select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modern-section-liaison" style="background: #f3f3f3;">
                <div class="modern-btn-row-liaison">
                    <button onclick="enregistrer_liaison_medicament_pathologie();" type="button" class="modern-btn-liaison modern-btn-liaison-success waves-effect waves-light">
                        Lier le médicament aux pathologies <i class="ti ti-link me-1"></i>
                    </button>
                    <button onclick="appelle_page('parametrages_divers');" type="button" class="modern-btn-liaison modern-btn-liaison-cancel waves-effect waves-light">
                        Annuler <i class="ti ti-x me-1"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_recherche_les_pathologies" value="{{('recherche_les_pathologies')}}">
<input type="hidden" id="action_enregistrer_liaison_medicament_pathologie" value="{{('enregistrer_liaison_medicament_pathologie')}}">

<script>
    $('.btn_afficher').hide();
	function recherche_les_pathologies()
	{
		var medicaments = $('#medicament').val() || [];
		$("#pathologies").html('');
		$('.btn_afficher').hide(80);
		if(medicaments.length === 1)
		{
			$("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
			$.ajax({
				url: $("#action_recherche_les_pathologies").val(),
				data: {'medicament': medicaments[0]},
				type: 'post',
				success: function(response) {
					$("#pathologies").html(response);
					$("#div_retour").html('');
					$('.btn_afficher').show(80);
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
		else
		{
			// Pour une sélection multiple de médicaments, charger toutes les pathologies sans présélection
			if(medicaments.length > 0)
			{
				$("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
				$.ajax({
					url: $("#action_recherche_les_pathologies").val(),
					data: {'medicament': 0},
					type: 'post',
					success: function(response) {
						$("#pathologies").html(response);
						$("#div_retour").html('');
						$('.btn_afficher').show(80);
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
			else
			{
				$("#div_retour").html('');
			}
		}
	}

    function enregistrer_liaison_medicament_pathologie()
    {
		var medicaments = $('#medicament').val() || [];
		var pathologies = $('#pathologies').val() || [];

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

		if(medicaments.length === 0)
        {
            Toast.fire({
                    icon: 'error',
					title: '<font style="font-size: 10pt; color: #073460">Sélectionnez au moins un médicament puis les pathologies svp.</font>'
                })
			$("#medicament").focus();
            return;
        }

        $(".btn_afficher").hide(80);
        $("#div_retour").show();
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        $.ajax({
            url: $("#action_enregistrer_liaison_medicament_pathologie").val(),
			data: {
					'medicament': medicaments,
					'pathologies': pathologies
				},
            type: 'post',
            success: function(response) {
                $("#div_retour").hide();
                $("#div_retour").html(response);
                $(".btn_afficher").show(80);

                if(response == 'liaison_succes')
                {
                    Toast.fire({
                        icon: 'success',
                        title: '<font style="font-size: 10pt; color: #073460">Opération effectuée avec succès.</font>'
                    })
                }else
                {
                    Toast.fire({
                        icon: 'error',
                        title: '<font style="font-size: 10pt; color: #073460">Aucune liaison effectuée / Ancienne liaison annulée.</font>'
                    })
                }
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

    // donnees_tableau_presta = [];

    // function ajoute_presta()
    // {
    //     var coche_presta = $('.coche_presta');
    //     var prestataires_selectionnes = "";
    //     donnees_tableau_presta = [];
    //     coche_presta.each(function() {
    //         if ($(this).is(':checked'))
    //         {
    //             prestataires_selectionnes = $(this).val();
    //             donnees_tableau_presta.push(prestataires_selectionnes);
    //         }
    //     });
    // }
</script>
