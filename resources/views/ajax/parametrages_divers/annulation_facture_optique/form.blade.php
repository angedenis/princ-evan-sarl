<style>
	.modern-breadcrumb-annulopt {
		background: #f8fafc;
		border-radius: 12px;
		padding: 1.1em 1.5em 1.1em 1.2em;
		margin-bottom: 1.2em;
		box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
		display: flex;
		align-items: center;
		gap: 0.7em;
		font-size: 1.08em;
	}
	.modern-breadcrumb-annulopt a {
		color: #bc3434;
		font-weight: 600;
		text-decoration: none;
		transition: color 0.18s;
		cursor: pointer;
	}
	.modern-breadcrumb-annulopt a:hover {
		color: #bc3434;
		text-decoration: underline;
	}
	.modern-card-annulopt {
		border-radius: 16px;
		background: #fff;
		box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
		border: none;
		margin-bottom: 2em;
		padding: 1.2em 1.2em 1.2em 1.2em;
		border-top: 4px solid #bc3434;
		border-bottom: 2px solid #bc3434;
		border-left: 2px solid #bc3434;
		border-right: 2px solid #bc3434;
		transition: box-shadow 0.18s;
	}
	.modern-card-annulopt:hover {
		box-shadow: 0 12px 36px 0 rgba(44, 62, 80, 0.18);
	}
	.modern-card-annulopt .form-label {
		font-weight: 600;
		color: #334155;
		font-size: 1em;
		margin-bottom: 0.2em;
	}
	.modern-card-annulopt input.form-control {
		border-radius: 8px;
		border: 1px solid #cbd5e1;
		background: #f8fafc;
		font-size: 1.08em;
		box-shadow: none;
		transition: border-color 0.2s;
	}
	.modern-card-annulopt input.form-control:focus {
		border-color: #bc3434;
		box-shadow: 0 0 0 2px #bc343433;
	}
	.modern-card-annulopt .modern-btn-annulopt {
		width: 100%;
		background: linear-gradient(90deg, #bc3434 0%, #ef4444 100%);
		color: #fff;
		border: none;
		border-radius: 8px;
		font-weight: 600;
		font-size: 1.08em;
		box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
		transition: background 0.2s, box-shadow 0.2s;
		padding: 0.65em 0;
	}
	.modern-card-annulopt .modern-btn-annulopt:hover {
		background:  #bc3434;
		color: #fff;
		box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
	}
	@media (max-width: 700px) {
		.modern-breadcrumb-annulopt {
			font-size: 0.98em;
			padding: 0.7em 0.7em 0.7em 0.7em;
		}
		.modern-card-annulopt {
			padding: 0.5em 0.2em 0.5em 0.2em;
		}
	}
</style>
<div class="container-xxl flex-grow-1 container-p-y">
	<div class="modern-breadcrumb-annulopt">
		<a onclick="appelle_page('accueil')">Accueil</a> /
		<a onclick="appelle_page('parametrages_divers')"><strong>Parametrages divers</strong></a> /
		<span style="color:#bc3434;"><i class="menu-icon tf-icons ti ti-eye-off"></i> {{@$bandeau}}</span>
	</div>
	<div class="col-12">
		<div class="modern-card-annulopt">
			<div class="card-body">
				<form onsubmit="event.preventDefault(); executer_annulation_facture_optique(); return false;">
					<div class="row align-items-end g-2 mb-2">
						<div class="col-md-6 col-12 mb-2">
							<label for="numfacture" class="form-label">Numéro de la facture optique <span style="color:#ef4444">*</span></label>
							<input class="form-control" type="text" id="numfacture" placeholder="Saisir le numéro de la facture optique ici" autocomplete="off">
						</div>
						<div class="col-md-4 col-12 mb-2" id="boutons">
							<button type="submit" class="modern-btn-annulopt">
								<i class="menu-icon tf-icons ti ti-eye-off"></i> Annuler la facture optique
							</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
	<div id="div_retour_annulopt" class="col-12"></div>
</div>
<input type="hidden" id="action_annulation_facture_optique" value="{{('annulation_facture_optique')}}">
<script>
function executer_annulation_facture_optique() {
	var numfacture = document.getElementById('numfacture').value.trim();
	if(numfacture === '') {
		showToast('Veuillez saisir le numéro de la facture optique.', 'danger');
		return;
	}
	showToast('Traitement en cours...', 'info');
	fetch('annuler_facture_optique', {
		method: 'POST',
		headers: {
			'Content-Type': 'application/json',
			'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
		},
		body: JSON.stringify({ numfacture: numfacture })
	})
	.then(response => response.json())
	.then(data => {
		if(data.success) {
			showToast('Facture optique <b>'+numfacture+'</b> annulée avec succès.', 'success');
		} else {
			showToast(data.message || 'Erreur lors de l\'annulation.', 'danger');
		}
	})
	.catch(() => {
		showToast('Erreur technique lors de l\'annulation.', 'danger');
	});
	/* Pour le token CSRF si pas déjà présent dans le layout */
	/* <meta name="csrf-token" content="{{ csrf_token() }}"> */
}

function showToast(message, type) {
	var toast = document.createElement('div');
	toast.className = 'toast-annulopt toast-'+type;
	toast.innerHTML = message;
	document.body.appendChild(toast);
	setTimeout(function(){ toast.classList.add('show'); }, 10);
	setTimeout(function(){ toast.classList.remove('show'); }, 3200);
	setTimeout(function(){ if(toast.parentNode) toast.parentNode.removeChild(toast); }, 3500);
}
</script>
<style>
	.toast-annulopt {
		position: fixed;
		left: 50%;
		top: 2.5em;
		transform: translateX(-50%);
		min-width: 260px;
		max-width: 90vw;
		z-index: 9999;
		padding: 0.9em 1.3em;
		border-radius: 8px;
		font-size: 1.08em;
		font-weight: 600;
		color: #fff;
		opacity: 0;
		pointer-events: none;
		box-shadow: 0 4px 16px 0 rgba(44,62,80,0.13);
		transition: opacity 0.25s, top 0.25s;
	}
	.toast-annulopt.show {
		opacity: 1;
		top: 4.5em;
		pointer-events: auto;
	}
	.toast-success {
		background: linear-gradient(90deg, #22c55e 0%, #16a34a 100%);
	}
	.toast-danger {
		background: linear-gradient(90deg, #ef4444 0%, #b91c1c 100%);
	}
	.toast-info {
		background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);
	}
</style>
