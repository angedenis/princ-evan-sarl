<style>
    .modern-breadcrumb-session {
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
    .modern-breadcrumb-session a {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.18s;
        cursor: pointer;
    }
    .modern-breadcrumb-session a:hover {
        color: #2f1c9c;
        text-decoration: underline;
    }
    .modern-card-session {
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
        border: none;
        margin-bottom: 2em;
        padding: 1.2em 1.2em 1.2em 1.2em;
        border-top: 4px solid #58b8e5;
        border-bottom: 2px solid #58b8e5;
        border-left: 2px solid #58b8e5;
        border-right: 2px solid #58b8e5;
        transition: box-shadow 0.18s;
    }
    .modern-card-session:hover {
        box-shadow: 0 12px 36px 0 rgba(44, 62, 80, 0.18);
    }
    .modern-alert-session {
        background: #e0f2fe;
        color: #2563eb;
        border-radius: 12px;
        padding: 1.1em 1.2em;
        font-size: 1.08em;
        font-weight: 500;
        margin-bottom: 1.2em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        border-left: 5px solid #38bdf8;
        display: flex;
        align-items: center;
        gap: 0.7em;
    }
    .modern-table-session {
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
        background: #f8fafc;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        margin-bottom: 0;
    }
    .modern-table-session th {
        background-color: #38bdf8;
        color: #fff;
        font-weight: 700;
        font-size: 1.05em;
        border: none;
        padding: 0.7em 0.5em;
    }
    .modern-table-session td {
        background: #fff;
        color: #334155;
        font-size: 1.03em;
        border: none;
        padding: 0.7em 0.5em;
        vertical-align: middle;
    }
    .modern-table-session tr {
        border-bottom: 1px solid #e2e8f0;
    }
    .modern-badge-session {
        background: linear-gradient(90deg, #38bdf8 0%, #2563eb 100%);
        color: #fff;
        font-size: 1em;
        font-weight: 600;
        border-radius: 20px;
        padding: 0.3em 1em;
        display: inline-block;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        letter-spacing: 0.01em;
    }
    .modern-btn-session-close {
        background-color: #e11d48;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1em;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.10);
        transition: background 0.2s, box-shadow 0.2s;
        padding: 0.5em 1.1em;
        margin-bottom: 0.2em;
    }
    .modern-btn-session-close:hover {
        background: linear-gradient(90deg, #fbbf24 0%, #e11d48 100%);
        color: #fff;
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
    }
    @media (max-width: 700px) {
        .modern-breadcrumb-session {
            font-size: 0.98em;
            padding: 0.7em 0.7em 0.7em 0.7em;
        }
        .modern-card-session {
            padding: 0.5em 0.2em 0.5em 0.2em;
        }
        .modern-alert-session {
            font-size: 0.98em;
            padding: 0.7em 0.7em;
        }
        .modern-table-session th, .modern-table-session td {
            font-size: 0.98em;
            padding: 0.4em 0.2em;
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="modern-breadcrumb-session">
        <a onclick="appelle_page('accueil')">Accueil</a> /
        <a onclick="appelle_page('parametrages_divers')"><strong>Paramétrages divers</strong></a> /
        <span style="color:#2f1c9c;"><i class="menu-icon tf-icons ti ti-clock"></i> {{@$bandeau}}</span>
    </div>
    <div class="col-12">
        <div class="modern-card-session">
            <div class="modern-alert-session">
                <i class="ti ti-info-circle" style="color:#2563eb; font-size:1.2em;"></i>
                <span>Cliquez sur la corbeille pour fermer la session d'un utilisateur.</span>
            </div>
            <div style="overflow:auto; width:100%; border-radius:10px;">
                <table id="tableau_presta" class="modern-table-session">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Utilisateur</th>
                            <th>Prestataire</th>
                            <th>Date & Heure</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($donnees_sessions as $value)
                        <tr>
                            <td>
                                <button type="button" class="modern-btn-session-close" title="Fermer la session de {{$value->nomutilisateur}}" onclick="supprime_la_ligne('session_utilisa', 'login', '{{$value->login}}', 'sessions_utilisateurs')">
                                    <i class="tf-icons ti ti-trash ti-xs me-1"></i>
                                </button>
                            </td>
                            <td>
                                <span class="modern-badge-session">{{$value->login}} - {{$value->nomutilisateur}}</span>
                            </td>
                            <td>
                                <strong>{{$value->codpresta}} - {{$value->nompresta}}</strong>
                            </td>
                            <td>
                                <strong>Le {{date_fr($value->date)}} à {{$value->heure}}</strong>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div id="div_retour" class="col-12"></div>
</div>
<a id="declenche_offcanvas_universel" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_universel" aria-controls="offcanvasEnd"></a>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<input type="hidden" id="action_recherche_les_produits" value="{{('recherche_les_produits')}}">
<input type="hidden" id="action_enregistrer_reseau_dedie" value="{{('enregistrer_reseau_dedie')}}">
<script>
    $(document).ready(function() {
        $('#tableau_presta').DataTable({
            "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "Tout afficher"] ],
        });
    });
    // ...existing code...
</script>
