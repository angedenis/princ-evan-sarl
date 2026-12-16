@php use App\Models\All_model; $all_model = new All_model(); @endphp
@foreach(($medicaments ?? []) as $medicament)
<tr>
    <td>{{$medicament->pr_code}}</td>
    <td>{{$medicament->pr_nom}}</td>
    <td>
        @if(($medicament->rembourse_en_comp ?? 0) == 1)
            <span class="badge bg-label-danger">Non remboursé</span>
        @else
            <span class="badge bg-label-success">Remboursé</span>
        @endif
    </td>
    <td>
        @php $next = ($medicament->rembourse_en_comp ?? 0) == 1 ? 0 : 1; @endphp
        <button type="button" class="btn btn-sm @if($next==1) btn-warning @else btn-success @endif" onclick="toggle_remboursement('{{$medicament->pr_code}}', {{$next}})">
            @if($next==1) Bloquer @else Débloquer @endif
        </button>
    </td>
</tr>
@endforeach
