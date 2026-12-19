
<style>
    .modern-card-result {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(25,28,34,0.05), 0 1.5px 6px rgba(0,0,0,0.08);
        border: 1px solid #e5e7eb;
        padding: 2rem 1rem 1.5rem 1rem;
        margin-bottom: 1.5rem;
    }
    .modern-table-result th, .modern-table-result td {
        vertical-align: middle !important;
        font-size: 1rem;
    }
    .modern-table-result thead th {
        background: #fafafb;
        color: #20232a;
        font-weight: 700;
        border-bottom: 1px solid #e5e7eb;
    }
    .modern-table-result .badge {
        font-size: 1em;
        padding: 0.5em 1em;
        border-radius: 8px;
        font-weight: 500;
    }
    .modern-table-result .btn {
        margin-bottom: 2px;
    }
    @media (max-width: 768px) {
        .modern-card-result {
            padding: 0.5rem 0.2rem;
            border-radius: 6px;
        }
        .modern-table-result th, .modern-table-result td {
            font-size: 0.95rem;
        }
    }
</style>
<div class="col-xl-12">
    <div class="modern-card-result nav-align-top mb-4">
        <div class="tab-content">
            <div class="table-responsive">
                <table id="tableau" class="table table-striped modern-table-result align-middle" style="width:100%;">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Numéro facture</th>
                            <th>Date facture</th>
                            <th>Nombre d'assuré</th>
                            <th>Montant facture (F.CFA)</th>
                            <th>Mois</th>
                            <th>Période</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($donnees_factures as $value)
                            @php
                                $libelle_periode = "";
                                if($value->periode == 1){$libelle_periode = "MENSUELLE";}
                                if($value->periode == 3){$libelle_periode = "TRIMESTRIELLE";}
                                if($value->periode == 6){$libelle_periode = "SEMESTRIELLE";}
                                if($value->periode == 12){$libelle_periode = "ANNUELLE";}

                                if($value->pmois == 1){$libelle_mois = "JANVIER";}
                                if($value->pmois == 2){$libelle_mois = "FEVRIER";}
                                if($value->pmois == 3){$libelle_mois = "MARS";}
                                if($value->pmois == 4){$libelle_mois = "AVRIL";}
                                if($value->pmois == 5){$libelle_mois = "MAI";}
                                if($value->pmois == 6){$libelle_mois = "JUIN";}
                                if($value->pmois == 7){$libelle_mois = "JUILLET";}
                                if($value->pmois == 8){$libelle_mois = "AOUT";}
                                if($value->pmois == 9){$libelle_mois = "SEPTEMBRE";}
                                if($value->pmois == 10){$libelle_mois = "OCTOBRE";}
                                if($value->pmois == 11){$libelle_mois = "NOVEMBRE";}
                                if($value->pmois == 12){$libelle_mois = "DECEMBRE";}

                                $decoup_date_facture = explode('-', $value->datefact);
                            @endphp
                        <tr>
                            <td>
                                @if((int) $value->regle === 1 || (int) $value->montant_regle > 0)
                                    <span title="Facture réglée, en totalité ou en partie : suppression impossible">
                                        <button type="button" class="btn btn-icon rounded-pill btn-label-secondary" disabled aria-label="Facture réglée, suppression impossible">
                                            <i class="tf-icons ti ti-lock"></i>
                                        </button>
                                    </span>
                                @elseif((string) (session()->get('userdata')['user_profil'] ?? '') === '7')
                                    <button onclick="supprime_facture_societe_privee('{{$value->numfacture}}');" title="Supprimer la facture" type="button" class="btn btn-icon rounded-pill btn-youtube shadow-sm">
                                        <i class="tf-icons ti ti-trash"></i>
                                    </button>
                                @endif
                                @if($value->datefact <= '2025-01-07')
                                    <a href="{{config('app.url')}}impression_facture_client_ancien/{{$value->numfacture}}" target="_blank">
                                        <button title="Imprimer la facture" type="button" class="btn btn-icon rounded-pill btn-info shadow-sm">
                                            <i class="tf-icons ti ti-printer"></i>
                                        </button>
                                    </a>
                                    <a href="{{config('app.url')}}impression_details_facture_client_ancien/{{$value->numfacture}}" target="_blank">
                                        <button title="Imprimer les détails de la facture" type="button" class="btn btn-icon rounded-pill btn-warning shadow-sm">
                                            <i class="tf-icons ti ti-list"></i>
                                        </button>
                                    </a>
                                @else
                                    <a href="{{config('app.url')}}impression_facture_client/{{$value->numfacture}}" target="_blank">
                                        <button title="Imprimer la facture" type="button" class="btn btn-icon rounded-pill btn-info shadow-sm">
                                            <i class="tf-icons ti ti-printer"></i>
                                        </button>
                                    </a>
                                    <a href="{{config('app.url')}}impression_details_facture_client/{{$value->numfacture}}" target="_blank">
                                        <button title="Imprimer les détails de la facture" type="button" class="btn btn-icon rounded-pill btn-warning shadow-sm">
                                            <i class="tf-icons ti ti-list"></i>
                                        </button>
                                    </a>
                                @endif
                            </td>
                            <td><span class="badge bg-label-primary">{{$value->numfacture}}</span></td>
                            <td><span class="badge bg-label-primary">{{date_fr($value->datefact)}}</span></td>
                            <td><span class="badge bg-label-primary">{{number_format($value->assurecouvert, 0, ',', '.')}}</span></td>
                            <td><span class="badge bg-label-primary">{{number_format($value->montfacture, 0, ',', '.')}}</span></td>
                            <td><span class="badge bg-label-primary">{{$libelle_mois}} {{$decoup_date_facture[0]}}</span></td>
                            <td><span class="badge bg-label-primary">{{$libelle_periode}}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="action_supprime_facture_societe_privee" value="{{('supprime_facture_societe_privee')}}">

<script>
    $('#contact_patient').focus();
    $(document).ready(function() {
        $('#tableau').DataTable();
    });

    function supprime_facture_societe_privee(numfacture)
    {
        Swal.fire({
        title: 'Confirmation',
        text: "Voulez-vous vraiment supprimer la facture n° "+numfacture+" ?",
        icon: 'question',
        showCancelButton: true,
        showCancelButton: true,
        confirmButtonColor: '#008700',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui',
        cancelButtonText: 'Non',
        }).then((result) => {
            if (result.isConfirmed) {

                const Toast = Swal.mixin({
                    toast: true,
                    position: 'center-center',
                    showConfirmButton: false,
                    timer: 30000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                })

                Toast.fire({
                    icon: 'info',
                    title: '<font style="font-size: 10pt; color: #20232a">Suppression en cours...</font>'
                })

                $.ajax({
                    url: $("#action_supprime_facture_societe_privee").val(),
                    data: { 'numfacture': numfacture },
                    type: 'post',
                    success: function(response) {

                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'center-center',
                            showConfirmButton: true,
                            timer: 30000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.addEventListener('mouseenter', Swal.stopTimer)
                                toast.addEventListener('mouseleave', Swal.resumeTimer)
                            }
                        })

                        Toast.fire({
                            icon: 'success',
                            title: '<font style="font-size: 10pt; color: #20232a">Suppression effectuée avec succès.</font>'
                        })

                        recherche_facture_societe();
                    },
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
                        // Refus du serveur (profil non autorisé, facture réglée...) : on affiche son message
                        var refus = [403, 409, 422].indexOf(x.status) !== -1 && x.responseJSON && x.responseJSON.message;
                        Swal.fire({
                            position: 'top-center',
                            icon: refus ? 'warning' : 'error',
                            title: '<font style="font-size: 13pt;"><center>' + (refus ? $('<i>').text(refus).html() : 'Erreur serveur, actualisez la page svp.') + '</center></font>',
                            showConfirmButton: true,

                            timer: 15000,
                        })
                        return;
                    }
                });
            }
        })
    }
</script>
