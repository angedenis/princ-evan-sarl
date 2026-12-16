@php
    $colonnes_bd = get_object_vars($donnees[0]);
    $noms_colonnes_bd = array_keys($colonnes_bd);
    // var_dump($donnees); exit;
@endphp
<div style="border-bottom: 2px solid #58b8e5; border-top: 6px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
    <div style=" overflow:auto; width:100%; border-radius:5px" class="card">
        <div class="card-datatable text-nowrap">
            <table id="tableau" class="table table-striped" style="width:100%;">
                <thead>
                    <tr>
                        <th></th>
                        @foreach($noms_colonnes_bd as $nom_colonne)
                        <th>{{$nom_colonne}}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody style="font-size: 10pt;">
                    @foreach($donnees as $value)
                        <tr>
                            <td>
                                <span class="btn_valide_modif">
                                    <button onclick="valide_modification();" title="Valider la modification de la ligne" type="button" class="btn btn-icon rounded-pill btn-success waves-effect">
                                        <i class="tf-icons ti ti-check"></i>
                                    </button>
                                </span>
                                <span class="btn_modification">
                                    <button onclick="modifier_ligne();" title="Modifier la ligne" type="button" class="btn btn-icon rounded-pill btn-warning waves-effect">
                                        <i class="tf-icons ti ti-edit"></i>
                                    </button>
                                </span> |
                                <button title="Supprimer la ligne" type="button" class="btn btn-icon rounded-pill btn-youtube waves-effect">
                                    <i class="tf-icons ti ti-trash"></i>
                                </button>
                            </td>
                            @foreach($noms_colonnes_bd as $nom_colonne)
                            <td>
                                <div class="affichage_par_defaut">{{$value->$nom_colonne}}</div>
                                <div class="affichage_pour_modification">
                                    <input style="width: 200px;" value="{{$value->$nom_colonne}}" class="form-control" type="text" placeholder="{{$nom_colonne}}">
                                </div>
                            </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tableau').DataTable();
    });

    $(".affichage_par_defaut").show();
    $(".btn_modification").show();
    $(".affichage_pour_modification").hide();
    $(".btn_valide_modif").hide();
    
    function modifier_ligne()
    {
        $(".affichage_par_defaut").hide(150);
        $(".btn_valide_modif").show(150);
        $(".affichage_pour_modification").show(150);
        $(".btn_modification").hide(150);
    }
    
    function valide_modification()
    {
        $(".affichage_par_defaut").show(150);
        $(".btn_valide_modif").hide(150);
        $(".affichage_pour_modification").hide(150);
        $(".btn_modification").show(150);
    }
</script>