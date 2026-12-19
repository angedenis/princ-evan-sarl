<label for="code_affection" class="form-label">f. Codes d'affection <small style="font-weight: 600;">(obligatoires pour une consultation)</small></label>
<div name="code_affection[]" id="code_affection" class="select2-primary">
    <select placeholder="Sélectionnez les codes" id="liste_codes_affection_saisie_bon" class="select2 form-select vid" multiple>
        @foreach($affections as $value)
            <option value="{{$value->codeaff}}">{{$value->codeaff}} - {{$value->libaff}}</option>
        @endforeach
    </select>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
