
@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<style>
    .clients-card-header {
        background: linear-gradient(135deg, #f5f6f8 0%, #ffffff 100%);
        border-radius: 8px;
        box-shadow: 0 6px 16px rgba(30, 41, 59, 0.08);
        padding: 0.75rem 1rem;
        margin-bottom: 0.75rem;
    }

    .clients-title-badge {
        width: 100%;
        font-weight: 700;
        font-size: 13pt;
        letter-spacing: 0.3px;
        background: linear-gradient(135deg, #191c22 0%, #df1010 100%);
        color: #fff;
        border-radius: 10px;
        padding: 0.4rem 1rem;
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.25);
    }

    .clients-table-wrap {
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
        padding: 0.75rem;
        border: 1px solid #e2e8f0;
    }

    .table-modern thead th {
        background: #111827;
        color: #fff;
        font-weight: 700;
        border: none;
        font-size: 12px;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }

    .table-modern tbody tr {
        transition: background-color 0.2s ease;
    }

    .table-modern tbody tr:hover {
        background-color: #f8fafc;
    }

    .btn-icon-modern {
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
        border: none;
    }

    .badge-client {
        font-weight: 700;
        background: #fff1f1;
        color: #b42323;
    }

    .clients-table-wrap .bg-label-primary {
        border: 1px solid #ffd1d1;
        background: #fff3f3 !important;
        color: #b42323 !important;
    }
</style>

@if(count($donnees) > 0)
<div class="row clients-card-header">
    <div style="margin-bottom: 5px;" class="col-md-12">
        <center><span class="badge clients-title-badge">LISTE DES CLIENTS</span></center>
    </div>
</div>
<div style="overflow:auto; width:100%;" class="row clients-table-wrap">
    <table id="tableau" class="table table-striped table-hover table-modern">
        <thead>
            <tr>
                <th></th>
                <th>CLIENT</th>
                <th>CONTACT</th>
                <th>COMPAGNIE</th>
                <th>STATUT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($donnees as $value)
            <tr>
                <td>
                    <button onclick="supprime_la_ligne('client', 'numcli', '{{$value->numcli}}', 'modal_liste_client');" title="Supprimer le client" type="button" class="btn btn-icon rounded-pill btn-youtube waves-effect btn-icon-modern">
                        <i class="tf-icons ti ti-trash"></i>
                    </button>
                    <button
                        title="Modifier le client"
                        type="button"
                        class="btn btn-icon rounded-pill btn-warning waves-effect btn-icon-modern btn-modifier-client"
                        data-codcomp="{{ $value->codcomp }}"
                        data-libcomp="{{ e($value->libcomp) }}"
                        data-nomcli="{{ e($value->nomcli) }}"
                        data-raisocial="{{ e($value->raisocial) }}"
                        data-telcli="{{ $value->telcli }}"
                        data-codcom="{{ $value->codcom }}"
                        data-mtprime="{{ $value->mtprime }}"
                        data-tauxcom="{{ $value->tauxcom }}"
                        data-tauxgest="{{ $value->tauxgest }}"
                        data-adresse="{{ e($value->adresse) }}"
                        data-email="{{ e($value->email) }}"
                        data-numcli="{{ $value->numcli }}"
                    >
                        <i class="tf-icons ti ti-edit"></i>
                    </button>
                </td>
                <td>{{$value->numcli}} <span class="badge badge-client me-1">{{$value->nomcli}}</span></td>
                <td>
                    {{$value->telcli}}
                </td>
                <td>
                    <span class="badge bg-label-primary me-1">{{$value->libcomp}}</span>
                </td>
                <td>
                    @if($value->portefeuil == 1)<span class="badge bg-label-success me-1">En portefeuille</span>@else<span class="badge bg-label-youtube me-1">Hors portefeuille</span>@endif
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th></th>
                <th>CLIENT</th>
                <th>CONTACT</th>
                <th>COMPAGNIE</th>
                <th>STATUT</th>
            </tr>
        </tfoot>
    </table>
</div>

<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
</script>
@else
<div class="alert alert-info d-flex align-items-center" role="alert">
    <span class="alert-icon text-info me-2">
    <i class="ti ti-info-circle ti-xs"></i>
    </span>
    Aucune donnée trouvée.
</div>
@endif

<input type="hidden" id="action_url_client_en_session" value="{{('url_client_en_session')}}">
<script>
    function modifier_client(btn)
    {
        var $btn = $(btn);
        var codcomp = $btn.data('codcomp') || '';
        var libcomp = $btn.data('libcomp') || $btn.attr('data-libcomp') || '';
        var nomcli = $btn.data('nomcli') || '';
        var raisonsocial = $btn.data('raisocial') || '';
        var telcli = $btn.data('telcli') || '';
        var codcom = $btn.data('codcom') || '';
        var mtprime = $btn.data('mtprime') || '';
        var tauxcom = $btn.data('tauxcom') || '';
        var tauxgest = $btn.data('tauxgest') || '';
        var rawAdresse = $btn.attr('data-adresse') || '';
        var rawEmail = $btn.attr('data-email') || '';
        var adresse = $('<textarea/>').html(rawAdresse).text();
        var email = $('<textarea/>').html(rawEmail).text();
        var numcli_modif = $btn.data('numcli') || '';

        var compagnieValue = libcomp ? (codcomp + '|' + libcomp) : codcomp;

        var prefillData = {
            compagnieValue: compagnieValue,
            nomcli: nomcli,
            raisonsocial: raisonsocial,
            telcli: telcli,
            codcom: codcom,
            mtprime: mtprime,
            tauxcom: tauxcom,
            tauxgest: tauxgest,
            adresse: adresse,
            email: email,
            numcli_modif: numcli_modif
        };

        function applyPrefill(data) {
            $('#compagnie').val(data.compagnieValue).trigger('change');
            $('#nomcli').val(data.nomcli);
            $('#raison_sociale').val(data.raisonsocial);
            $('#contact').val(data.telcli);
            $('#commercial').val(data.codcom).trigger('change');
            $('#prime').val(data.mtprime);
            $('#taux_commission').val(data.tauxcom).trigger('change');
            $('#taux_gestion').val(data.tauxgest).trigger('change');
            $('#adresse').val(data.adresse || '').trigger('input');
            $('#email_client').val(data.email || '').trigger('input');
            $('#numcli_modif').val(data.numcli_modif);
        }

        applyPrefill(prefillData);

        $('#div_btn_enregistre_client').hide();
        $('#div_btn_modifie_client').show();
        $('#btn_ferme_modal_historique')[0].click();
        setTimeout(function() { applyPrefill(prefillData); }, 200);

        $.ajax({
            url: $('#action_url_client_en_session').val(),
            data: {'codcomp': codcomp, 'libcomp': libcomp, 'nomcli': nomcli, 'raisonsocial': raisonsocial, 'telcli': telcli, 'codcom': codcom, 'mtprime': mtprime, 'tauxcom': tauxcom, 'tauxgest': tauxgest, 'adresse': adresse, 'email': email, 'numcli_modif': numcli_modif},
            type: 'post',
            success: function(response) {},
            statusCode: {
                404: function() {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'error',
                        title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                        showConfirmButton: true,
                        timer: 15000,
                    })
                    return;
                }
            },
            error: function(x, xs, xt) {
                Swal.fire({
                    position: 'top-center',
                    icon: 'error',
                    title: '<font style="font-size: 13pt;"><center>Erreur serveur, actualisez la page svp.</center></font>',
                    showConfirmButton: true,
                    timer: 15000,
                })
                return;
            }
        });
    }

    $(document).on('click', '.btn-modifier-client', function() {
        modifier_client(this);
    });
</script>
