
<?php use App\Models\All_model; $all_model = new All_model(); $total_entree = 0; $total_sortie = 0; ?>
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tableau_donnees" class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        @if($critere_etats_comptables_selectionnee == 'recherche_recu_compta')
                        <th></th>
                        @endif
                        <th>DATE</th>
                        <th>OPÉRATION</th>
                        <th>DESTINATAIRE</th>
                        <th>ENTRÉE</th>
                        <th>SORTIE</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees as $value)
                    @php
                        if($value->action == 'enc'){
                            $montant_entree = number_format($value->mtpreleve, 0, ',', '.');
                            $total_entree += $value->mtpreleve;
                            $montant_sortie = "";
                        }
                        if($value->action == 'sortie'){
                            $montant_entree = "";
                            $montant_sortie = number_format($value->mtpreleve, 0, ',', '.');
                            $total_sortie += $value->mtpreleve;
                        }
                        if($montant_entree == ""){}else{
                            $montant_entree = "<span class='badge bg-success fs-6 px-3 py-2'><strong>+".$montant_entree."</strong></span>";
                        }
                        if($montant_sortie == ""){}else{
                            $montant_sortie = "<span class='badge bg-danger fs-6 px-3 py-2'><strong>-".$montant_sortie."</strong></span>";
                        }
                    @endphp
                    <tr>
                        @if($critere_etats_comptables_selectionnee == 'recherche_recu_compta')
                        <td>
                            @if($value->codoper != '99')
                            <a target="_blank" href="{{URL('impression_recu_caisse')}}/{{$value->numenreg}}">
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill shadow-sm">
                                    <i class="ti ti-printer"></i>
                                </button>
                            </a>
                            @endif
                        </td>
                        @endif
                        <td>
                            <span class="fw-semibold">{{date_fr($value->datenregistre)}}</span>
                        </td>
                        <td>
                            <span class="badge bg-primary me-1">{{$value->numenreg}}</span> {{$value->libel}}
                        </td>
                        <td>
                            <span class="badge bg-info text-dark me-1">{{$value->ndest}}</span>
                        </td>
                        <td>
                            {!! $montant_entree !!}
                        </td>
                        <td>
                            {!! $montant_sortie !!}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th></th>
                        <th></th>
                        <th class="text-end">TOTAL</th>
                        <th>
                            <span class="badge bg-success fs-5 px-4 py-2"><strong>+{{number_format($total_entree, 0, ',', '.')}} F.CFA</strong></span>
                        </th>
                        <th>
                            <span class="badge bg-danger fs-5 px-4 py-2"><strong>-{{number_format($total_sortie, 0, ',', '.')}} F.CFA</strong></span>
                        </th>
                    </tr>
                    <tr>
                        <th></th>
                        <th></th>
                        <th class="text-end">BALANCE</th>
                        <th colspan="3">
                            <span class="badge bg-primary fs-5 px-4 py-2"><strong>{{number_format($total_entree - $total_sortie, 0, ',', '.')}} F.CFA</strong></span>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
        @if($critere_etats_comptables_selectionnee == 'entrees_sorties_globales')
        <div class="d-flex justify-content-end align-items-center py-3 pe-4">
            <a target="_blank" href="{{config('app.url')}}impression_etat_comptable">
                <button type="button" class="btn btn-outline-primary btn-lg rounded-pill shadow-sm">
                    <i class="ti ti-printer"></i> Imprimer l'état
                </button>
            </a>
        </div>
        @endif
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#tableau_donnees').DataTable();
    });
</script>
