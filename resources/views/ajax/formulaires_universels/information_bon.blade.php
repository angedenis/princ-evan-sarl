@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
.modern-tabs-info .nav-link {
  font-size: 1.1rem;
  font-weight: 600;
  color: #334155;
  border: none;
  border-radius: 12px 12px 0 0;
  background: #f8fafc;
  margin: 0 0.2rem;
  transition: background 0.2s, color 0.2s, box-shadow 0.2s;
  box-shadow: 0 2px 8px rgba(59, 130, 246, 0.08);
  position: relative;
  z-index: 1;
}
.modern-tabs-info .nav-link.active {
  background: linear-gradient(90deg, #3b82f6 0%, #1e40af 100%);
  color: #fff;
  box-shadow: 0 4px 16px rgba(59, 130, 246, 0.13);
  z-index: 2;
}
.modern-tabs-info .nav-link:hover:not(.active) {
  background: #dbeafe;
  color: #3b82f6;
}
.modern-card-info {
  background: #fff;
  border: none;
  border-radius: 18px;
  box-shadow: 0 10px 36px rgba(59, 130, 246, 0.13);
  padding: 2.5rem 2rem 2rem 2rem;
  margin-top: 2.5rem;
  margin-bottom: 2.5rem;
  transition: box-shadow 0.3s;
}
.modern-card-info:hover {
  box-shadow: 0 16px 48px rgba(59, 130, 246, 0.22);
}
.modern-badge-info {
  font-size: 1rem;
  border-radius: 12px;
  padding: 0.3rem 1rem;
  font-weight: 700;
  background: linear-gradient(90deg, #3b82f6 0%, #1e40af 100%);
  color: #fff;
  box-shadow: 0 2px 6px rgba(59, 130, 246, 0.13);
}
.modern-btn-info {
  border-radius: 12px;
  font-weight: 600;
  font-size: 1.05rem;
  box-shadow: 0 2px 8px rgba(59, 130, 246, 0.13);
  transition: background 0.2s, color 0.2s, box-shadow 0.2s;
}
.modern-btn-info:hover {
  background: linear-gradient(90deg, #3b82f6 0%, #1e40af 100%);
  color: #fff;
  box-shadow: 0 4px 16px rgba(59, 130, 246, 0.18);
}
.modern-input-info {
  border-radius: 10px;
  border: 1px solid #93c5fd;
  font-weight: 500;
  font-size: 1.05rem;
  box-shadow: 0 1px 4px rgba(59, 130, 246, 0.08);
  margin-bottom: 0.5rem;
}
.info-detail-card {
  background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
  border-left: 4px solid #3b82f6;
  border-radius: 10px;
  padding: 1.2rem;
  margin-bottom: 1rem;
  box-shadow: 0 2px 8px rgba(59, 130, 246, 0.10);
}
.info-label {
  font-weight: 700;
  color: #1e40af;
  font-size: 0.95rem;
  margin-bottom: 0.3rem;
}
.info-value {
  font-weight: 600;
  color: #334155;
  font-size: 1.05rem;
}
@media (max-width: 768px) {
  .modern-card-info {
    padding: 1.2rem 0.5rem 1.5rem 0.5rem;
  }
  .modern-tabs-info .nav-link {
    font-size: 0.97rem;
    padding: 0.5rem 0.2rem;
  }
}
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12 mb-4" style="font-size:16pt;">
            <span class="text-muted fw-light">
                <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                    Accueil
                </a> /
            </span>
            <i class='menu-icon tf-icons ti ti-info-circle'></i> {{$bandeau}}
        </div>
    </div>

    <div class="col-xl-12 modern-card-info">
    <div class="nav-align-top nav-tabs-shadow mb-4" style="overflow:auto; width:100%; border-radius:10px; box-shadow: 0 4px 16px rgba(59, 130, 246, 0.10); border: none;">
      <ul class="nav nav-tabs nav-fill modern-tabs-info" role="tablist">
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#rechercher_bon" aria-controls="rechercher_bon" aria-selected="true"><span class="modern-badge-info">&nbsp;<i class="ti ti-search ti-xs me-1"></i></span>&nbsp; <strong>RECHERCHER UN BON</strong></button>
        </li>
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#informations_assure" aria-controls="informations_assure" aria-selected="false" tabindex="-1"><span class="modern-badge-info" style="background: linear-gradient(90deg, #22c55e 0%, #16a34a 100%)">&nbsp;<i class="ti ti-user ti-xs me-1"></i></span>&nbsp; <strong>INFORMATIONS ASSURÉ</strong></button>
        </li>
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#historique_bons" aria-controls="historique_bons" aria-selected="false" tabindex="-1"><span class="modern-badge-info" style="background: linear-gradient(90deg, #f59e0b 0%, #d97706 100%)">&nbsp;<i class="ti ti-history ti-xs me-1"></i></span>&nbsp; <strong>HISTORIQUE</strong></button>
        </li>
      </ul>
      <div class="tab-content">

        <div class="tab-pane fade active show" id="rechercher_bon" role="tabpanel">
            <div class="alert alert-info d-flex align-items-center" role="alert" style="border-radius: 10px; box-shadow: 0 2px 8px rgba(59, 130, 246, 0.10);">
              <span class="alert-icon text-info me-2">
              <i class="ti ti-info-circle ti-xs"></i>
              </span>
              <span style="font-weight:600;">Consulter les informations détaillées d'un bon</span>
            </div>
            <span style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.5rem;">
              <i class="ti ti-exclamation-circle ti-xs" style="color:#f59e0b;"></i>
              <span style="font-size: 10.5pt; font-weight: 600; color:#444;">Pour consulter les informations d'un bon, saisissez le numéro du bon ou le matricule de l'assuré puis cliquez sur le bouton de recherche.</span>
            </span>
            <br>
            <div class="mb-4"></div>
            <div class="modern-card-info" style="padding:1.5rem 1rem 1.5rem 1rem; margin:0; box-shadow: 0 2px 8px rgba(59, 130, 246, 0.10); border-radius: 12px;">
              <div class="mb-1 row">
                <div class="col-md-4 col-sm-11 col-form-label">
                   <label for="numero_bon" class="form-label col-form-label" style="font-weight: bold; margin-left: 10px;"><strong>Numéro du bon :</strong></label>
                   <input autocomplete="off" style="font-weight: bold; margin-left: 10px;" class="form-control modern-input-info" type="text" id="numero_bon" placeholder="Saisir le numéro du bon">
                </div>
                <div class="col-md-4 col-sm-11 col-form-label">
                  <label for="matricule_assure" class="form-label col-form-label" style="font-weight: bold; margin-left: 10px;"><strong>Matricule de l'assuré :</strong></label>
                  <input autocomplete="off" style="font-weight: bold; margin-left: 10px;" class="form-control modern-input-info" type="text" id="matricule_assure" placeholder="Saisir le matricule">
                </div>
                <div id="div_boutons" class="col-md-4 col-form-label">
                  <label for="btn_recherche" class="form-label col-form-label" style="font-weight: bold;"><strong>&nbsp;</strong></label><br>
                  <button onclick="rechercher_information_bon();" type="button" class="btn btn-primary waves-effect waves-light modern-btn-info">Rechercher <i class="ti ti-search me-1"></i></button>
                </div>
              </div>
            </div>

            <div id="resultats_recherche" style="margin-top: 2rem;">
              <!-- Les résultats de la recherche seront affichés ici -->
            </div>
        </div>

        <div class="tab-pane fade" id="informations_assure" role="tabpanel">
            <div class="alert alert-success d-flex align-items-center" role="alert" style="border-radius: 10px; box-shadow: 0 2px 8px rgba(34, 197, 94, 0.10);">
              <span class="alert-icon text-success me-2">
              <i class="ti ti-user ti-xs"></i>
              </span>
              <span style="font-weight:600;">Informations complètes de l'assuré</span>
            </div>
            <div id="info_assure_content">
              <p class="text-center text-muted">Veuillez d'abord effectuer une recherche pour afficher les informations de l'assuré.</p>
            </div>
        </div>

        <div class="tab-pane fade" id="historique_bons" role="tabpanel">
            <div class="alert alert-warning d-flex align-items-center" role="alert" style="border-radius: 10px; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.10);">
              <span class="alert-icon text-warning me-2">
              <i class="ti ti-history ti-xs"></i>
              </span>
              <span style="font-weight:600;">Historique des bons de l'assuré</span>
            </div>
            <div id="historique_content">
              <p class="text-center text-muted">Veuillez d'abord effectuer une recherche pour afficher l'historique des bons.</p>
            </div>
        </div>

      </div>
    </div>
  </div>
<div id="div_retour" class="col-12"></div>
</div>

<script>
function rechercher_information_bon() {
    var numero_bon = $('#numero_bon').val();
    var matricule_assure = $('#matricule_assure').val();

    if(!numero_bon && !matricule_assure) {
        Swal.fire({
            icon: 'warning',
            title: 'Attention',
            text: 'Veuillez saisir au moins un critère de recherche (numéro de bon ou matricule)',
            confirmButtonColor: '#3b82f6'
        });
        return;
    }

    // Afficher un loader
    $('#resultats_recherche').html('<div class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div></div>');

    // Appel AJAX pour récupérer les informations
    $.ajax({
        url: '{{URL("rechercher_information_bon")}}',
        type: 'POST',
        data: {
            numero_bon: numero_bon,
            matricule_assure: matricule_assure,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            $('#resultats_recherche').html(response);
            // Mettre à jour les autres onglets
            $('#info_assure_content').html(response.info_assure || '');
            $('#historique_content').html(response.historique || '');
        },
        error: function() {
            $('#resultats_recherche').html('<div class="alert alert-danger">Une erreur est survenue lors de la recherche.</div>');
        }
    });
}

// Permettre la recherche avec la touche Entrée
$('#numero_bon, #matricule_assure').keypress(function(e) {
    if(e.which == 13) {
        rechercher_information_bon();
    }
});
</script>
