
<div class="mb-3">
    <label for="societe" class="form-label fw-bold">Société <span class="text-danger">*</span></label>
    <select id="societe" class="select2 form-select form-select-lg shadow-sm border-primary" style="width:100%" aria-label="Sélectionnez une société">
        <option value="0" disabled selected hidden>🔎 Sélectionnez une société...</option>
        @foreach($clients as $value)
            <option value="{{$value->numcli}}">{{$value->numcli}} - {{$value->nomcli}}</option>
        @endforeach
    </select>
</div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<style>
    #societe.select2 {
        min-width: 250px;
    }
    .select2-container--default .select2-selection--single {
        border: 2px solid #0d6efd;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        font-size: 1.1rem;
        background: #f8f9fa;
        transition: box-shadow 0.2s;
    }
    .select2-container--default .select2-selection--single:focus {
        box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
    }
    label.form-label {
        font-size: 1.1rem;
    }
</style>