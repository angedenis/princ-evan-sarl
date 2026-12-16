<label for="code_affection" class="form-label" style="font-size: 12pt;"><strong> Sélectionnez les codes d'affection</strong></label>
<div name="code_affection[]" id="code_affection" class="select2-primary">
    <select placeholder="Sélectionnez les codes" id="liste_codes_affection_saisie_bon" class="select2 form-select vid" multiple>
        @foreach($affections as $value)
            <option value="{{$value->codeaff}}">{{$value->codeaff}} - {{$value->libaff}}</option>
        @endforeach
    </select>
</div>
<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>