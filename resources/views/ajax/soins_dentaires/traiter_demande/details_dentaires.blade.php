@php
  use App\Models\All_model;
  $all_model = new All_model();
  $total = 0;
@endphp

<style>
:root {
    --primary: #849aff;
    --primary1: #141e4d;
    --primary-light: #dde8ff;
    --primary-dark: #4c63d2;
    --secondary: #764ba2;
    --success: #22c55e;
    --danger: #ef4444;
    --warning: #f59e0b;
    --info: #06b6d4;
    --dark: #1f2937;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --shadow-sm: 0 1px 2px rgba(102,126,234,0.05);
    --shadow-md: 0 4px 6px rgba(102,126,234,0.1);
    --shadow-lg: 0 10px 15px rgba(102,126,234,0.13);
    --shadow-xl: 0 20px 25px rgba(102,126,234,0.15);
    --transition: 0.3s cubic-bezier(0.4,0,0.2,1);
    --radius: 8px;
    --radius-lg: 12px;
}

@keyframes slideInUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeIn    { from { opacity:0; } to { opacity:1; } }

body { background:#f9fafb; }
.container-xxl { animation: fadeIn 0.5s ease-out; }

.breadcrumb-modern { display:flex; align-items:center; gap:.75rem; margin-bottom:1.5rem; padding:1rem 1.5rem; background:white; border-radius:var(--radius-lg); box-shadow:var(--shadow-md); animation:slideInUp .4s ease-out; }
.breadcrumb-modern a { color:var(--primary); text-decoration:none; font-weight:600; transition:var(--transition); display:flex; align-items:center; gap:.25rem; }
.breadcrumb-modern a:hover { color:var(--primary-dark); }
.breadcrumb-modern .separator { color:var(--gray-300); }
.breadcrumb-modern .badge { padding:.5rem 1rem; background:var(--info); color:white; border-radius:var(--radius); font-weight:600; box-shadow:var(--shadow-md); }

.card-modern { background:white; border-radius:var(--radius-lg); box-shadow:var(--shadow-md); overflow:hidden; animation:slideInUp .4s ease-out; margin-bottom:1.5rem; transition:var(--transition); border:none; }
.card-modern:hover { box-shadow:var(--shadow-lg); }

.card-header-gradient { background:var(--primary); color:white; padding:1.25rem 1.5rem; font-weight:700; font-size:16px; display:flex; align-items:center; justify-content:center; gap:.5rem; }
.card-header-light { background:var(--primary-light); border-bottom:2px solid var(--primary); padding:1.25rem 1.5rem; }
.card-header-light h3 { color:var(--primary); margin:0; font-weight:700; font-size:16px; display:flex; align-items:center; gap:.5rem; }

.table-modern { width:100%; border-collapse:separate; border-spacing:0; }
.table-modern thead th { background:var(--primary); color:white; padding:1rem; font-weight:700; font-size:13px; text-transform:uppercase; letter-spacing:.5px; border:none; }
.table-modern thead th:first-child { border-radius:var(--radius) 0 0 0; }
.table-modern thead th:last-child  { border-radius:0 var(--radius) 0 0; }
.table-modern tbody tr { transition:var(--transition); }
.table-modern tbody tr:hover { background:var(--gray-50); }
.table-modern tbody td { padding:1rem; border-bottom:1px solid var(--gray-200); color:black; }
.table-modern tfoot td { padding:1.25rem; font-weight:700; background:var(--primary-light); border-top:3px solid var(--primary); font-size:15px; }

.badge-tooth    { display:inline-flex; align-items:center; padding:.5rem 1rem; background:var(--primary1); color:white; border-radius:var(--radius); font-weight:600; font-size:12px; box-shadow:var(--shadow-sm); }
.badge-cotation { display:inline-flex; align-items:center; padding:.3rem .75rem; background:var(--info); color:white; border-radius:var(--radius); font-weight:600; font-size:11px; margin-left:.5rem; }
.badge-amount   { display:inline-flex; align-items:center; padding:.5rem 1rem; background:var(--success); color:white; border-radius:var(--radius); font-weight:700; font-size:13px; box-shadow:var(--shadow-sm); }
.badge-total    { display:inline-flex; align-items:center; padding:.75rem 1.5rem; background:var(--danger); color:white; border-radius:var(--radius); font-weight:700; font-size:18px; box-shadow:var(--shadow-md); }
.badge-doublon  { display:inline-flex; align-items:center; padding:.3rem .75rem; background:var(--warning); color:white; border-radius:var(--radius); font-weight:600; font-size:11px; margin-left:.5rem; }

.patient-photo { width:100%; max-width:180px; height:auto; box-shadow:var(--shadow-lg); border:3px solid var(--primary-light); transition:var(--transition); margin:1rem auto; display:block; }
.patient-photo:hover { transform:scale(1.05); box-shadow:var(--shadow-xl); }
.patient-info-header { text-align:center; padding:1rem; background:var(--primary-light); border-radius:var(--radius); margin:1rem; }
.patient-matricule { color:var(--danger); font-weight:700; font-size:16px; margin-bottom:.5rem; }
.patient-name { font-size:18px; font-weight:700; color:var(--dark); margin-bottom:.25rem; }
.patient-birth { font-size:13px; color:var(--gray-600); }

.info-list { list-style:none; padding:0; margin:0; }
.info-list li { padding:1rem 1.5rem; border-bottom:1px solid var(--gray-200); display:flex; justify-content:space-between; align-items:center; }
.info-list li:last-child { border-bottom:none; }
.info-label { font-weight:700; color:var(--dark); font-size:13px; }
.info-value { font-weight:600; color:var(--gray-700); }
.info-badge { padding:.4rem .75rem; background:var(--primary-light); color:var(--primary-dark); border-radius:var(--radius); font-weight:600; font-size:13px; }

.action-section { padding:1.5rem; background:var(--gray-50); border-radius:var(--radius-lg); margin-top:1rem; text-align:center; box-shadow:var(--shadow-sm); }
.btn-modern { padding:.875rem 2rem; border:none; border-radius:var(--radius); font-weight:700; font-size:14px; cursor:pointer; transition:var(--transition); display:inline-flex; align-items:center; gap:.5rem; box-shadow:var(--shadow-md); }
.btn-modern:hover { transform:translateY(-2px); box-shadow:var(--shadow-lg); }
.btn-success-modern { background:var(--success); color:white; }

@media (max-width:768px) { .breadcrumb-modern { flex-direction:column; align-items:flex-start; } }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="breadcrumb-modern">
        <a onclick="appelle_page('accueil')" title="Retour à l'accueil"><i class="ti ti-home"></i> Accueil</a>
        <span class="separator">/</span>
        <a onclick="appelle_page('traiter_demandes')" title="Retour aux demandes"><i class="ti ti-clipboard-list"></i> Traiter les demandes</a>
        <span class="separator">/</span>
        <i class='ti ti-tooth'></i>
        <strong>{{$bandeau}}</strong>
        <span class="badge">{{$donnees[0]->numdemandedent}}</span>
    </div>

    <div class="row">
        <div class="col-xl-8 col-lg-7 col-md-7 order-1 order-md-0">
            <div class="card-modern">
                <div class="card-header-gradient">
                    <i class="ti ti-building-hospital"></i> {{$donnees[0]->nompresta}}
                </div>
                <div style="padding:1.5rem;">
                    <div style="overflow-x:auto;">
                        <table id="tableau_details" class="table-modern">
                            <thead>
                                <tr>
                                    <th>Dent</th>
                                    <th>Traitement &amp; Cotation</th>
                                    <th style="text-align:right;">Montant</th>
                                    <th style="text-align:center;width:80px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($donnees as $value)
                                <tr id="row_{{$value->iddent}}">
                                    <td><span class="badge-tooth">{{$value->nomdent}}</span></td>
                                    <td>
                                        {{$all_model->get_field_by_id('liste_soins_dentaire','traitement','id',$value->traitementdent)}}
                                        <span class="badge-cotation">Cot. {{$value->cotation}}</span>
                                    </td>
                                    <td style="text-align:right;">
                                        <span class="badge-amount" id="montant_{{$value->iddent}}" style='font-size:12px;'>{{number_format($value->valeur_d_z,0,',',' ')}} F</span>
                                    </td>
                                    <td style="text-align:center;">
                                        <button type="button"
                                            class="btn btn-sm btn-danger waves-effect btn-suppr-dent"
                                            data-iddetail="{{$value->iddent}}"
                                            data-numdemande="{{$value->numdemandedent}}"
                                            data-montant="{{$value->valeur_d_z*$value->cotation}}"
                                            data-matricule="{{$value->matricule}}"
                                            data-nomdent="{{addslashes($value->nomdent)}}"
                                            data-traitement="{{$value->traitementdent}}"
                                            title="Supprimer ce traitement">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @php $total = $total + $value->valeur_d_z * $value->cotation; @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
    <tr id="tr_total_soins_dentaires">
        <td colspan="3" style="text-align:right; color:black; font-size:15px;">
            <strong>MONTANT TOTAL</strong>
        </td>
        <td style="text-align:right; white-space:nowrap; width:150px;">
            <span class="badge-total" style="font-size:15px; white-space:nowrap; padding: 6px 10px; display:inline-block;">
                {{number_format($total, 0, ',', ' ')}} FCFA
            </span>
        </td>
    </tr>
</tfoot>
                        </table>
                        <input type="hidden" value="{{$total}}" id="total_soins">
                    </div>
                </div>
            </div>

            <div class="action-section">
                <button type="button" class="btn-modern btn-success-modern"
                    id="btn_poursuivre_traitement"
                    data-numdemande="{{$donnees[0]->numdemandedent}}">
                    Poursuivre le traitement <i class="ti ti-arrow-right"></i>
                </button>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5 col-md-5 order-0 order-md-1">
            <div class="card-modern">
                <div class="card-header-light">
                    <h3><i class="ti ti-user-check"></i> Informations du Patient</h3>
                </div>
                <div style="padding:1rem;">
                    <img class="patient-photo" src="{{photo_assure($value->matricule)}}" alt="Photo {{$value->nomassure}}" />
                    <div class="patient-info-header">
                        <div class="patient-matricule">{{$value->matricule}}</div>
                        <div class="patient-name">{{$value->nomassure}}</div>
                        <div class="patient-birth"><i class="ti ti-calendar"></i> {{date_fr($value->datenais)}}</div>
                    </div>
                </div>
                <ul class="info-list">
                    <li><div class="info-label"><i class="ti ti-phone"></i> Contact</div><div class="info-value">{{$value->contactpatient}}</div></li>
                    <li><div class="info-label"><i class="ti ti-users"></i> Adhérent</div><div class="info-value">{{$all_model->recherche_adherent_principal($value->numfam)[0]->nomassure}}</div></li>
                    <li><div class="info-label"><i class="ti ti-phone"></i> Tél. Adhérent</div><div class="info-value">{{$all_model->recherche_adherent_principal($value->numfam)[0]->tel}}</div></li>
                    <li><div class="info-label"><i class="ti ti-building"></i> Client</div><div class="info-value">{{$all_model->recherche_adherent_principal($value->numfam)[0]->nomcli}}</div></li>
                </ul>
            </div>

            <div class="card-modern">
                <div class="card-header-light">
                    <h3><i class="ti ti-file-text"></i> Détails du Dossier</h3>
                </div>
                <ul class="info-list">
                    <li><div class="info-label">Famille</div><div><span class="info-badge">{{$value->numfam}}</span></div></li>
                    <li><div class="info-label">Membre</div><div><span class="info-badge">{{$value->numembr}}</span></div></li>
                    <li><div class="info-label">Police</div><div><span class="info-badge">{{$value->polrempl}}</span></div></li>
                    <li><div class="info-label">Produit</div><div><span class="info-badge">{{$value->codprod}}</span></div></li>
                    <li><div class="info-label">Taux Public</div><div><span class="info-badge">{{$all_model->get_garantieproduit_infos($value->codprod,'DENT')[0]->tauxpub}}%</span></div></li>
                    <li><div class="info-label">Taux Privé</div><div><span class="info-badge">{{$all_model->get_garantieproduit_infos($value->codprod,'DENT')[0]->tauxpol}}%</span></div></li>
                    <li><div class="info-label">Adhésion</div><div><span class="info-badge">{{date_fr($value->datadh)}}</span></div></li>
                    <li><div class="info-label">Incorporation</div><div><span class="info-badge">{{date_fr($value->dateincorp)}}</span></div></li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
// ─────────────────────────────────────────────────────────────
// ÉTAT GLOBAL
// ─────────────────────────────────────────────────────────────
window.pendingDeleteRequests = window.pendingDeleteRequests || 0;
window.deletedDentalItems   = window.deletedDentalItems   || [];

// ─────────────────────────────────────────────────────────────
// INITIALISATION DataTable  (pas de $(document).ready car la
// page est injectée via AJAX — on lance directement)
// ─────────────────────────────────────────────────────────────
(function initDentaires(){

    // Détruire une instance précédente si elle existe (rechargement AJAX)
    if ($.fn.DataTable.isDataTable('#tableau_details')) {
        $('#tableau_details').DataTable().destroy();
    }

    var dt = $('#tableau_details').DataTable({
        responsive : true,
        autoWidth  : false,
        columnDefs : [{ orderable: false, targets: 3 }]
    });

    // Vérification des doublons — uniquement visuelle, sans alerte intrusive
    function checkDoublons() {
        $('#tableau_details tbody .btn-suppr-dent').each(function(){
            var btn        = $(this);
            var row        = btn.closest('tr');
            var matricule  = btn.data('matricule');
            var nomdent    = String(btn.data('nomdent') || '').replace(/\\/g,'').trim();
            var traitement = String(btn.data('traitement') || '').trim();
            var numdemande = String(btn.data('numdemande') || '').trim();

            row.find('.badge-doublon').remove(); // réinitialise

            $.ajax({
                url     : "{{ url('check_traitement_dentaire') }}",
                type    : 'POST',
                dataType: 'json',
                headers : { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data    : { matricule: matricule, nomdent: nomdent, traitement: traitement, exclude_num: numdemande },
                success : function(res){
                    if(res && res.exists){
                        var dateText = res.datedemande_fr || res.datedemande || '';
                        var badgeText = '⚠ Dent déjà traitée' + (dateText ? ' le ' + dateText : '');
                        row.find('td').first().append('<span class="badge-doublon">' + badgeText + '</span>');
                    }
                }
            });
        });
    }

    checkDoublons();
    dt.on('draw.dt', checkDoublons);

})();


// ─────────────────────────────────────────────────────────────
// SUPPRESSION — listener natif (fiable quel que soit le contexte)
// ─────────────────────────────────────────────────────────────
document.getElementById('tableau_details').addEventListener('click', function(e){

    var btn = e.target.closest('.btn-suppr-dent');
    if (!btn) return;

    e.preventDefault();
    e.stopPropagation();

    var iddetail   = btn.dataset.iddetail;
    var numdemande = btn.dataset.numdemande;
    var matricule  = btn.dataset.matricule;
    var nomdent    = (btn.dataset.nomdent || '').replace(/\\/g,'').trim();
    var traitement = (btn.dataset.traitement || '').trim();

    // ── Étape 1 : vérifier doublon ──
    fetch("{{ url('check_traitement_dentaire') }}", {
        method  : 'POST',
        headers : {
            'Content-Type' : 'application/json',
            'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ matricule, nomdent, traitement, exclude_num: numdemande })
    })
    .then(function(r){ return r.json(); })
    .then(function(resCheck){

        var message = 'Confirmez-vous la suppression de ce traitement ?';
        var icon    = 'question';
        if(resCheck && resCheck.exists){
            var dateText = resCheck.datedemande_fr || resCheck.datedemande || '';
            message = 'Attention : un traitement identique existe déjà pour cet assuré' + (dateText ? ' (le ' + dateText + ')' : '') + '. Supprimer quand même ?';
            icon    = 'warning';
        }

        // ── Étape 2 : confirmation Swal ──
        Swal.fire({
            title             : 'Supprimer le traitement',
            text              : message,
            icon              : icon,
            showCancelButton  : true,
            confirmButtonText : 'Oui, supprimer',
            cancelButtonText  : 'Annuler',
            confirmButtonColor: '#ef4444'
        }).then(function(result){
            if(!result.isConfirmed) return;

            // ── Étape 3 : suppression ──
            window.pendingDeleteRequests++;
            document.getElementById('btn_poursuivre_traitement').disabled = true;

            fetch("{{ url('supprime') }}", {
                method  : 'POST',
                headers : {
                    'Content-Type' : 'application/json',
                    'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ table: 'detaildentaire', id: 'iddent', valeur_id: iddetail })
            })
            .then(function(r){ return r.json(); })
            .then(function(response){
                if(response.status === 'success'){
                    var row = document.getElementById('row_' + iddetail);
                    if(row) row.remove();

                    var nouveauTotal = parseInt(response.montant) || 0;
                    document.getElementById('total_soins').value = nouveauTotal;

                    var badgeTotal = document.querySelector('#tr_total_soins_dentaires .badge-total');
                    if(badgeTotal) badgeTotal.textContent = new Intl.NumberFormat('fr-FR').format(nouveauTotal) + ' FCFA';

                    window.deletedDentalItems.push(iddetail);

                    Swal.fire({ icon:'success', title:'Supprimé', text:'Traitement supprimé avec succès', timer:1500, showConfirmButton:false });
                } else {
                    Swal.fire({ icon:'error', title:'Erreur', text: response.message || 'Erreur lors de la suppression' });
                }
            })
            .catch(function(){
                Swal.fire({ icon:'error', title:'Erreur', text:'Erreur de communication avec le serveur' });
            })
            .finally(function(){
                window.pendingDeleteRequests = Math.max(0, window.pendingDeleteRequests - 1);
                if(window.pendingDeleteRequests === 0){
                    document.getElementById('btn_poursuivre_traitement').disabled = false;
                }
            });
        });
    })
    .catch(function(){
        // Si la vérif doublon échoue, on affiche quand même la confirmation
        Swal.fire({
            title             : 'Supprimer le traitement',
            text              : 'Confirmez-vous la suppression de ce traitement ?',
            icon              : 'question',
            showCancelButton  : true,
            confirmButtonText : 'Oui, supprimer',
            cancelButtonText  : 'Annuler',
            confirmButtonColor: '#ef4444'
        }).then(function(result){
            if(!result.isConfirmed) return;
            // fallback suppression directe
            fetch("{{ url('supprime') }}", {
                method  : 'POST',
                headers : {
                    'Content-Type' : 'application/json',
                    'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ table: 'detaildentaire', id: 'iddent', valeur_id: iddetail })
            })
            .then(function(r){ return r.json(); })
            .then(function(response){
                if(response.status === 'success'){
                    var row = document.getElementById('row_' + iddetail);
                    if(row) row.remove();
                    var nouveauTotal = parseInt(response.montant) || 0;
                    document.getElementById('total_soins').value = nouveauTotal;
                    var badgeTotal = document.querySelector('#tr_total_soins_dentaires .badge-total');
                    if(badgeTotal) badgeTotal.textContent = new Intl.NumberFormat('fr-FR').format(nouveauTotal) + ' FCFA';
                    window.deletedDentalItems.push(iddetail);
                    Swal.fire({ icon:'success', title:'Supprimé', timer:1500, showConfirmButton:false });
                } else {
                    Swal.fire({ icon:'error', title:'Erreur', text: response.message || 'Erreur' });
                }
            })
            .catch(function(){
                Swal.fire({ icon:'error', title:'Erreur', text:'Erreur de communication' });
            });
        });
    });
});


// ─────────────────────────────────────────────────────────────
// POURSUIVRE LE TRAITEMENT
// ─────────────────────────────────────────────────────────────
document.getElementById('btn_poursuivre_traitement').addEventListener('click', function(e){
    e.preventDefault();
    var numdemande = this.dataset.numdemande;

    if(window.pendingDeleteRequests > 0){
        Swal.fire({ title:'Opération en cours', text:'Des suppressions sont en cours. Veuillez patienter...', icon:'info', showConfirmButton:false, timer:1500 });
        return;
    }
    // Recalculer les doublons localement au clic (fiable même si check async n'a pas fini)
    try{
        console.log('[details_dentaires] poursuivre click - recalcul des doublons');
    }catch(_){}

    // Détecte doublons en DOM (badges créés) ou répétitions locales (même matricule|nomdent|traitement)
    var domDoublons = document.querySelectorAll('.badge-doublon').length > 0;
    var localKeyCounts = {};
    document.querySelectorAll('#tableau_details tbody tr').forEach(function(tr){
        var btn = tr.querySelector('.btn-suppr-dent');
        if(!btn) return;
        var matricule = String(btn.dataset.matricule||'').trim();
        var nomdent = String(btn.dataset.nomdent||'').replace(/\\/g,'').trim().toLowerCase();
        var traitement = String(btn.dataset.traitement||'').trim();
        var key = matricule + '|' + nomdent + '|' + traitement;
        localKeyCounts[key] = (localKeyCounts[key] || 0) + 1;
    });
    var hasLocalRepeat = Object.keys(localKeyCounts).some(function(k){ return localKeyCounts[k] > 1; });

    var hasDoublon = domDoublons || hasLocalRepeat;

    if(hasDoublon){
        Swal.fire({
            title             : 'Doublons détectés',
            text              : 'Des traitements similaires existent déjà pour cet assuré. Continuer quand même ?',
            icon              : 'warning',
            showCancelButton  : true,
            confirmButtonText : 'Oui, continuer',
            cancelButtonText  : 'Annuler',
            confirmButtonColor: '#16a34a'
        }).then(function(r){
            if(r.isConfirmed){
                var deleted = window.deletedDentalItems.join(',');
                traiter_demande('dentaire', numdemande, deleted);
            }
        });
    } else {
        var deleted = window.deletedDentalItems.join(',');
        traiter_demande('dentaire', numdemande, deleted);
    }
});
</script>
