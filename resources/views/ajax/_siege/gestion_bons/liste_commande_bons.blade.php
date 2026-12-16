
<?php use App\Models\All_model; $all_model = new All_model(); ?>
<div class="card mb-4" style="border-bottom: 2px solid #5bccf6; border-top: 2px solid #5bccf6; border-left: 2px solid #5bccf6; border-right: 2px solid #5bccf6; width:100%; border-radius:5px">
    <div style=" overflow:auto; width:100%; border-radius:5px" class="card">
        <div class="card-datatable text-nowrap">
            <div class="col-xl-12">
                <div class="nav-align-top mb-4">
                    <div style=" overflow:auto; width:100%; border-radius:5px" class="row card-header">
                        <table id="tableau" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>N° de commande</th>
                                    <th>Date commande</th>
                                    <th>Statut</th>
                                    <th>Nom du fournisseur</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($infos_commande as $value)
                                @php
                                    if($value->etat == 1){
                                        $paid_status = 'Totalement livrée';
                                        $buttons = 'non';
                                    }else{
                                        $paid_status = 'Non livrée ou partiellement livrée';
                                        $buttons = 'oui';
                                    }

                                    $nom_fournisseur = $all_model->get_field_by_id('fournisseurbon', 'nomfrs', 'numfrs', $value->numfrs);
                                @endphp
                                <tr>
                                    @if(session()->get('userdata')['user_profil'] != 19)
                                        @if ($buttons == 'non')
                                        <td>
                                            <a href="{{ url('impression_bon_de_commande/'.$value->codecmde) }}" target="_blank">
                                                <button title="Imprimer le bordereau de commande"  type="button" class="btn btn-icon rounded-pill btn-info waves-effect">
                                                    <i class="tf-icons ti ti-printer"></i>
                                                </button>
                                            </a>
                                        </td>
                                        @else
                                        <td>
                                            <a href="{{ url('impression_bon_de_commande/'.$value->codecmde) }}" target="_blank">
                                                <button title="Imprimer le bordereau de commande"  type="button" class="btn btn-icon rounded-pill btn-info waves-effect">
                                                    <i class="tf-icons ti ti-printer"></i>
                                                </button>
                                            </a>
                                            | <button title="Modifier la commande"  onclick="appelle_page('commande_bons', '{{$value->codecmde}}', 'oui');"  type="button" class="btn btn-icon rounded-pill btn-warning waves-effect">
                                                <i class="tf-icons ti ti-pencil"></i>
                                            </button>
                                            | <button title="Voulez-vous vraiment supprimer la commande {{$value->codecmde}} ?" onclick="supprime_commande_bon('{{$value->codecmde}}');" type="button" class="btn btn-icon rounded-pill btn-outline-youtube waves-effect">
                                                <i class="tf-icons ti ti-trash"></i>
                                            </button>
                                        </td>
                                        @endif
                                    @else
                                    <td>
                                        <a href="{{ url('impression_bon_de_commande/'.$value->codecmde) }}" target="_blank">
                                            <button title="Imprimer le bordereau de commande"  type="button" class="btn btn-icon rounded-pill btn-info waves-effect">
                                                <i class="tf-icons ti ti-printer"></i>
                                            </button>
                                        </a>
                                    </td>
                                    @endif
                                    <td><span class="badge bg-label-primary me-1">{{$value->codecmde}}</span></td>
                                    <td><span class="badge bg-label-primary me-1">{{date_fr($value->datecmde)}}</span></td>
                                    @if ($value->etat == 1)
                                    <td><span class="badge bg-label-success me-1">{{$paid_status}}</span></td>
                                    @else
                                    <td><span class="badge bg-label-warning me-1">{{$paid_status}}</span></td>
                                    @endif
                                    <td><span class="badge bg-label-primary me-1">{{$nom_fournisseur}}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>

<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });
</script>
