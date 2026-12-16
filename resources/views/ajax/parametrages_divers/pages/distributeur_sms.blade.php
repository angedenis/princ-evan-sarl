<div class="container-xxl flex-grow-1 container-p-y">
    <!-- En-tête moderne -->
    <div class="modern-header">
        <div class="modern-header__row">
            <div class="modern-header__left">
                <div class="header-icon-badge">
                    <i class="ti ti-message-circle" style="font-size: 1.9em;"></i>
                </div>
                <div>
                    <h3>Gestion des Distributeurs SMS</h3>
                    <div class="modern-breadcrumb">
                        <a href="javascript:void(0);" onclick="appelle_page('parametrages_generales')" class="breadcrumb-link">Paramétrages</a>
                        <span>/</span>
                        <span>Distributeur SMS</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="row">
        <div class="col-12">
            <div class="card" style="border-radius: 16px; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);">
                <div class="card-body p-4">
                    <div class="alert alert-info" style="border-radius: 8px; border-left: 4px solid #667eea;">
                        <i class="ti ti-info-circle"></i>
                        <strong>Information :</strong> Sélectionnez le distributeur SMS à utiliser pour l'envoi des messages.
                        Le distributeur actif sera utilisé par défaut pour tous les envois.
                    </div>
                    <div id="listeDistributeursSMS">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Chargement...</span>
                            </div>
                            <p class="mt-2">Chargement des distributeurs...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .modern-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        width: 96%;
        margin: 0 auto 2em auto;
        padding: 2em;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.25);
        color: white;
    }

    .modern-header__row {
        display: flex;
        align-items: center;
        gap: 1.4em;
    }

    .modern-header__left {
        display: flex;
        align-items: center;
        gap: 1em;
    }

    .modern-header h3 {
        font-size: 1.9em;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
    }

    .modern-breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5em;
        margin: 0.25em 0 0;
        font-size: 0.95em;
        color: rgba(255, 255, 255, 0.85);
    }

    .modern-breadcrumb span { opacity: 0.7; }

    .modern-header .breadcrumb-link {
        color: white;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }

    .modern-header .breadcrumb-link:hover {
        text-decoration: underline;
        opacity: 0.8;
    }

    .header-icon-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 0.8em;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
        color: #fff;
    }

    .distributeur-sms-card {
        transition: all 0.3s ease;
        cursor: pointer;
        border-radius: 12px;
        overflow: hidden;
    }

    .distributeur-sms-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
</style>

<script>
$(function(){
    chargerDistributeursSMS();
});

function chargerDistributeursSMS(){
    $.get('{{ route("distributeur-sms.list") }}', function(resp){
        var distributeurs = [];
        if(resp.success){
            distributeurs = resp.distributeurs || [];
        } else if(Array.isArray(resp)){
            distributeurs = resp;
        } else if(resp.data){
            distributeurs = resp.data;
        }

        if(!distributeurs || distributeurs.length === 0){
            $('#listeDistributeursSMS').html('<div class="alert alert-warning"><i class="ti ti-alert-circle"></i> Aucun distributeur configuré.</div>');
            return;
        }

        var html = '<div class="row g-3">';
        distributeurs.forEach(function(d){
            var isActive = d.actif == 1 || d.actif == '1' || d.is_active;
            var badgeClass = isActive ? 'bg-success' : 'bg-secondary';
            var badgeText = isActive ? 'Actif' : 'Inactif';

            html += '<div class="col-md-6">';
            html += '<div class="card distributeur-sms-card border '+(isActive?'border-success':'')+'" onclick="toggleDistributeurSMS('+(d.id||0)+')">';
            html += '<div class="card-body">';
            html += '<div class="d-flex justify-content-between align-items-start">';
            html += '<div>';
            html += '<h6 class="mb-2">'+(d.nom||d.name||'Distributeur')+'</h6>';
            html += '<p class="text-muted small mb-0">'+(d.description||'')+'</p>';
            html += '</div>';
            html += '<span class="badge '+badgeClass+'">'+badgeText+'</span>';
            html += '</div>';
            html += '</div>';
            html += '</div>';
            html += '</div>';
        });
        html += '</div>';

        $('#listeDistributeursSMS').html(html);
    }).fail(function(){
        $('#listeDistributeursSMS').html('<div class="alert alert-danger"><i class="ti ti-alert-triangle"></i> Erreur lors du chargement des distributeurs.</div>');
    });
}

function toggleDistributeurSMS(id){
    if(!id){
        return;
    }

    Swal.fire({
        title: 'Confirmer',
        text: 'Voulez-vous activer ce distributeur SMS ?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Oui, activer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if(result.isConfirmed){
            $.post('{{ route("distributeur-sms.switch") }}', {
                distributeur_id: id,
                _token: $('meta[name="csrf-token"]').attr('content')
            }, function(resp){
                if(resp.success){
                    Swal.fire('Succès', 'Distributeur activé', 'success');
                    chargerDistributeursSMS();
                } else {
                    Swal.fire('Erreur', resp.message || 'Erreur lors de l\'activation', 'error');
                }
            }).fail(function(){
                Swal.fire('Erreur', 'Erreur de connexion', 'error');
            });
        }
    });
}
</script>
