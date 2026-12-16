<?php
  use App\Models\All_model;
  $all_model = new All_model();
?>

<button style="display: none;" type="button" id="btn_declenche_modal_universel_historique" data-bs-toggle="modal" data-bs-target="#modal_universel_historique"></button>
<div class="modal fade" id="modal_universel_historique" tabindex="-1" aria-hidden="true" aria-labelledby="titre_modal_historique" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered modal-historique-custom" role="document">
    <div class="modal-content modal-modern">
      <div class="modal-header modal-modern-header">
        <img class="modal-modern-logo" src="/thm/img/logope.png" alt="PRINC'EVAN">
        <h5 class="modal-title modal-modern-title" id="titre_modal_historique"></h5>
        <button id="btn_ferme_modal_historique" type="button" class="btn btn-icon rounded-pill btn-youtube waves-effect modal-modern-close" data-bs-dismiss="modal" aria-label="Fermer la fenêtre">
          <i class="tf-icons ti ti-x"></i>
        </button>
      </div>
      <div id="body_modal_historique" class="modal-body modal-modern-body"></div>
    </div>
  </div>
</div>

<!-- Offcanvas Universel -->
<style>
  .modal-historique-custom {
    width: calc(100% - 2rem) !important;
    max-width: 1500px !important;
    margin: 1rem auto !important;
  }
  .modal-modern {
    max-height: calc(100vh - 2rem) !important;
    background: #fff !important;
    border: 1px solid #dedfe3 !important;
    border-radius: 12px !important;
    box-shadow: 0 22px 60px rgba(32, 35, 42, 0.28) !important;
    animation: modalFadeIn 0.35s cubic-bezier(.4,0,.2,1);
    overflow: hidden;
  }
  .modal-modern-header {
    position: relative;
    z-index: 1;
    flex: 0 0 auto;
    min-height: 76px !important;
    border: 0 !important;
    border-bottom: 3px solid #d71920 !important;
    background: #20232a !important;
    display: flex;
    align-items: center;
    gap: clamp(0.75rem, 1.5vw, 1.25rem);
    padding: 0.75rem clamp(1rem, 2.5vw, 2rem);
  }
  .modal-modern-logo {
    flex: 0 0 auto;
    width: clamp(94px, 9vw, 124px);
    height: 48px;
    object-fit: contain;
    object-position: center;
    padding: 5px 8px;
    border: 1px solid rgba(255, 255, 255, 0.18) !important;
    border-radius: 9px !important;
    background: #fff !important;
    box-shadow: none !important;
  }
  .modal-modern-title {
    min-width: 0;
    display: flex;
    align-items: center;
    padding: 0;
    border: 0;
    background: transparent;
    box-shadow: none;
    font-size: clamp(1rem, 1.5vw, 1.2rem);
    font-weight: 700;
    line-height: 1.35;
    color: #fff !important;
    flex: 1;
    margin: 0;
    overflow-wrap: anywhere;
  }
  .modal-modern-title > .alert {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    width: 100%;
    min-height: 52px;
    margin: 0 !important;
    padding: 0.75rem clamp(0.85rem, 1.7vw, 1.35rem);
    border: 0 !important;
    border-left: 4px solid #d71920 !important;
    border-radius: 8px !important;
    background: #30343c !important;
    box-shadow: none !important;
    color: #fff !important;
    line-height: 1.4;
  }
  .modal-modern-title > .alert > i {
    flex: 0 0 auto;
    color: #ffd5d7;
    font-size: 1.1em;
  }
  .modal-modern-close {
    flex: 0 0 auto;
    width: 42px;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #50555e !important;
    background: #30343c !important;
    color: #fff !important;
    box-shadow: none;
    transition: background 0.18s ease, color 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
  }
  .modal-modern-close:hover {
    background: #d71920 !important;
    color: #fff !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(215, 25, 32, 0.20);
  }
  .modal-modern-body {
    flex: 1 1 auto;
    min-height: 80px;
    padding: clamp(1rem, 2vw, 1.75rem);
    overflow: auto;
    overscroll-behavior: contain;
    background: #f3f4f6 !important;
  }
  #modal_universel_historique :focus-visible {
    outline: 3px solid rgba(215, 25, 32, 0.45);
    outline-offset: 2px;
  }
  #modal_universel_historique {
    z-index: 1100;
  }
  /* Effet flou sur le fond lors de l'ouverture du modal */
  body.modal-blur {
    overflow: hidden;
  }
  body.modal-blur:before {
    content: '';
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    z-index: 1040;
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    background: rgba(32, 35, 42, 0.12);
    pointer-events: none;
    transition: backdrop-filter 0.3s, background-color 0.3s;
  }
  @keyframes modalFadeIn {
    from { opacity: 0; transform: translateY(30px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
  }
  @media (max-width: 767.98px) {
    .modal-historique-custom {
      width: calc(100% - 1rem);
      margin: 0.5rem auto;
    }

    .modal-modern {
      max-height: calc(100vh - 1rem);
      border-radius: 15px;
    }

    .modal-modern-header {
      min-height: 72px;
      gap: 0.6rem;
      padding: 0.65rem;
    }

    .modal-modern-logo {
      width: 78px;
      height: 40px;
      padding: 4px;
    }

    .modal-modern-title {
      font-size: 0.95rem;
    }

    .modal-modern-title > .alert {
      min-height: 42px;
      gap: 0.45rem;
      padding: 0.55rem 0.65rem;
      border-left-width: 3px !important;
    }

    .modal-modern-close {
      width: 36px;
      height: 36px;
    }

    .modal-modern-body {
      padding: 0.8rem;
    }
  }

  @media (prefers-reduced-motion: reduce) {
    .modal-modern,
    .modal-modern-close {
      animation: none;
      transition-duration: 0.01ms;
    }
  }
</style>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('modal_universel_historique');
    if (modal) {
      modal.addEventListener('show.bs.modal', function () {
        document.body.classList.add('modal-blur');
      });
      modal.addEventListener('hidden.bs.modal', function () {
        document.body.classList.remove('modal-blur');
      });
    }
  });
</script>
<style>
  #enableOTP .modal-content,
  #modal_motif_refus .modal-content,
  #modal_marquage_demande .modal-content,
  #modal_changement_mdp .modal-content {
    border: 1px solid #e5e7eb;
    border-top: 4px solid #d71920;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 24px 70px rgba(32, 35, 42, 0.22);
  }

  #enableOTP .modal-content,
  #modal_motif_refus .modal-content,
  #modal_marquage_demande .modal-content,
  #modal_changement_mdp .modal-content {
    padding: clamp(1rem, 2.5vw, 1.8rem) !important;
  }

  #enableOTP .modal-body,
  #modal_motif_refus .modal-body,
  #modal_marquage_demande .modal-body,
  #modal_changement_mdp .modal-body {
    padding: 1rem 0 0;
  }

  #enableOTP .form-control,
  #modal_motif_refus .form-control,
  #modal_marquage_demande .form-control,
  #modal_changement_mdp .form-control {
    border: 1px solid #dfe3e7;
    border-radius: 9px;
    box-shadow: none;
  }

  #enableOTP .form-control:focus,
  #modal_motif_refus .form-control:focus,
  #modal_marquage_demande .form-control:focus,
  #modal_changement_mdp .form-control:focus {
    border-color: #d71920;
    box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.10);
  }

  #enableOTP .btn-close,
  #modal_motif_refus .btn-close,
  #modal_marquage_demande .btn-close,
  #modal_changement_mdp .btn-close {
    border-radius: 50%;
    background-color: #f3f4f6;
  }

  #modal_motif_refus .btn-danger,
  #modal_marquage_demande .btn-warning,
  #modal_changement_mdp .btn-success {
    min-height: 46px;
    border: 0;
    border-radius: 9px;
  }
</style>
<div class="col-lg-3 col-md-6">
    <div class="mt-3">
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvas_universel" aria-labelledby="offcanvasEndLabel" data-bs-backdrop="static"></div>
    </div>
</div>

<!-- Enable OTP Modal -->
<div class="modal fade" id="enableOTP" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-simple modal-enable-otp modal-dialog-centered">
    <div class="modal-content p-3 p-md-5">
      <strong>Contactez-nous pour toute préoccupation :</strong>
      <div class="modal-body">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="col-12">
            <label class="form-label" for="date_relance">
              <span class="badge rounded-pill bg-label-primary"><center><strong>DIRECTION TECHNIQUE</strong></center></span> <strong>0172595318</strong>
            </label>
          </div>
          <div class="col-12">
            <label class="form-label" for="date_relance">
              <span class="badge rounded-pill bg-label-primary"><center><strong>SERVICE INFORMATIQUE</strong></center></span> <strong>0757359519</strong>
            </label>
          </div>
          <div class="col-12">
            <label class="form-label" for="date_relance">
              <span class="badge rounded-pill bg-label-primary"><center><strong>SERVICES REGLEMENT & SINISTRE</strong></center></span> <strong>0141253132</strong>
            </label>
          </div>
          <div class="col-12"><br>
              <div class="divider my-4">
                  <div class="divider-text"><strong>Ou</strong></div>
              </div>
            <center>
              {!! QrCode::size(120)->generate('tel:0757359519') !!} <br>
              <strong>Scannez pour passer l'appel <i class="menu-icon tf-icons ti ti-phone"></i></strong>
            </center>
          </div>
      </div>
    </div>
  </div>
</div>
<!--/ Enable OTP Modal -->

<!--Modal refuser demande -->
<button style="display: none;" id="btn_modal_traitement" data-bs-target="#modal_motif_refus" data-bs-toggle="modal"></button>
<div class="modal fade" id="modal_motif_refus" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-simple modal-enable-otp modal-dialog-centered">
    <div class="modal-content p-3 p-md-5">
      <span id="dent_selectionnee" class="badge rounded-pill bg-primary"></span>
      <div id="body_modal_motif_refus" class="modal-body">
          <button id="btn_ferme_modal_motif_refus0" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div id="div_traitement" class="col-md-12 mb-4">
              <label for="traitement" class="form-label" style="font-size: 12pt;"><strong>Saisir le motif du refus *</strong></label><br>
              <textarea class="form-control" id="motif_refus" rows="3" placeholder="Motif du refus"></textarea>
              <span id="erreur_motif_refus"></span>
              <br>
              <button onclick="refuser_demande();" type="button" style="width: 100%;" class="btn btn-danger waves-effect waves-light"><i class="ti ti-x me-1"></i> Valider le refus</button>
          </div>
      </div>
      <button style="display: none;" id="btn_ferme_modal_motif_refus" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
  </div>
</div>
<!--/ Modal refuser demande -->

<!--Modal marquage -->
<div class="modal fade" id="modal_marquage_demande" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-simple modal-enable-otp modal-dialog-centered">
    <div class="modal-content p-3 p-md-5">
      <span id="dent_selectionnee" class="badge rounded-pill bg-primary"></span>
      <div id="body_modal_marquage" class="modal-body">
          <button id="btn_ferme_modal_marquage0" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div id="div_obs_marquage" class="col-md-12 mb-4">
              <label for="obs_marquage" class="form-label" style="font-size: 12pt;"><strong>Saisir une observation (<i>Facultatif</i>)</strong></label><br>
              <textarea class="form-control" id="obs_marquage" rows="3" placeholder="Observation..."></textarea>
              <span id="erreur_obs_marquage"></span>
              <br>
              <button onclick="enregistre_marquage();" type="button" style="width: 100%;" class="btn btn-warning waves-effect"><span class="ti ti-flag"></span> Marquer la demande</button>
          </div>
      </div>
      <button style="display: none;" id="btn_ferme_modal_marquage" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
  </div>
</div>
<!--/ Modal refuser demande -->

<!--Modal première connexion (chagement du mot de passe par defaut) -->
<button style="display: none;" id="btn_lance_modal_changement_mdp" data-bs-target="#modal_changement_mdp" data-bs-toggle="modal"></button>
<div class="modal fade" id="modal_changement_mdp" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-simple modal-enable-otp modal-dialog-centered">
    <div class="modal-content p-3 p-md-5">
      <strong>
        <span class="badge rounded-pill bg-primary" style="width: 100%; font-size: 13pt;"><center>Modification du mot de passe par défaut</center></span>
      </strong>
      <div id="body_modal_changement_mdp" class="modal-body">
          <div class="col-md-12">
                <div class="col-md-12 mb-4">
                    <label for="nouveau_mdp" class="form-label" style="font-size: 12pt;"><strong>Nouveau mot de passe * :</strong></label>
                    <input autocomplete="off" class="form-control" type="text" id="nouveau_mdp" placeholder="Saisissez votre nouveau mot de passe ici">
                </div>
          </div>
          <div class="col-md-12">
                <div class="col-md-12 mb-4">
                    <label for="confirmation_nouveau_mdp" class="form-label" style="font-size: 12pt;"><strong>Confirmation du mot de passe * :</strong></label>
                    <input autocomplete="off" class="form-control" type="text" id="confirmation_nouveau_mdp" placeholder="Ressaisissez le nouveau mot de passe ici">
                </div>
          </div>
          <div class="col-md-12 mb-4">
              <button onclick="verifier_et_modifier_mdp();" type="button" style="width: 100%;" class="btn btn-success waves-effect waves-light"><i class="ti ti-edit me-1"></i> Modifier le mot de passe</button>
          </div>
          <script>
          function verifier_et_modifier_mdp() {
            var mdp = document.getElementById('nouveau_mdp').value;
            var mdp2 = document.getElementById('confirmation_nouveau_mdp').value;
            // Nettoyage d'un éventuel message d'erreur précédent
            var err = document.getElementById('erreur_mdp_identique');
            if (err) err.remove();
            if (mdp !== mdp2) {
              var div = document.createElement('div');
              div.id = 'erreur_mdp_identique';
              div.style.color = 'red';
              div.style.marginBottom = '10px';
              div.innerHTML = '<b>Les deux mots de passe ne sont pas identiques.</b>';
              var parent = document.getElementById('body_modal_changement_mdp');
              parent.insertBefore(div, parent.firstChild);
              return;
            }
            modifier_mot_de_passe_par_defaut();
          }
          </script>
          </div>
      </div>
      <button style="display: none;" id="btn_ferme_modal_changement_mdp" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
  </div>
</div>
<!--/ Modal première connexion (chagement du mot de passe par defaut) -->

<button id="btn_modal_push_courrier_pharmacie" type="button" class="btn btn-primary d-none" data-bs-toggle="modal" data-bs-target="#fullscreenModal" style="display: none;"></button>
<!-- Modal -->

