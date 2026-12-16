@php
  use App\Models\All_model; $all_model = new All_model();
@endphp

<title>Code de validation de l'attestation prise en charge : {{$numpch}}</title>

<style>
  body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f7f9fa;
    color: #222;
    margin: 0;
    padding: 0;
  }
  .code-container {
    background: #fff;
    max-width: 900px;
    margin: 10px auto 5px auto;
    border-radius: 10px;
    padding: 12px 16px 14px 16px;
  }
  .code-header {
    display: flex;
    /* justify-content: space-between; */
    /* align-items: center; */
    border-bottom: 1px solid #e0e0e0;
    padding-bottom: 6px;
    margin-bottom: 10px;
  }
  .code-header img {
    width: 90px;
    height: 34px;
    border-radius: 4px;
  }
  .code-title {
    text-align: center;
    color: #0a3d62;
    font-size: 1.05rem;
    font-weight: 700;
    background: #dfe6f3;
    letter-spacing: 0.4px;
    padding: 6px 10px;
    border-radius: 6px;
    margin: 0 0 10px 0;
  }
  .code-badge {
    text-align: center;
    border: 2px dashed #0a3d62;
    border-radius: 8px;
    padding: 10px;
    margin: 10px 0 12px 0;
    background: #f7fbff;
  }
  .code-badge strong {
    font-size: 1.1rem;
    color: #0a3d62;
  }
  .code-badge .code-value {
    display: block;
    font-size: 1.6rem;
    font-weight: 800;
    color: #e74c3c;
    margin-top: 6px;
    letter-spacing: 1px;
  }
  .code-message {
    font-size: 0.92rem;
    line-height: 1.45;
    background: #f1f8e9;
    border-left: 4px solid #7cb342;
    padding: 8px 10px;
    border-radius: 6px;
    margin-bottom: 12px;
  }
  .code-footer {
    display: grid;
    /* grid-template-columns: 1fr 1fr; */
    /* gap: 10px; */
    /* align-items: center; */
    margin-top: 12px;
    font-size: 0.9rem;
  }
  .code-footer .signature {
    text-align: center;
  }
  .signature img {
    width: 150px;
    height: 90px;
    border-radius: 5px;
    border: 1px solid #bfc9d1;
  }
  .code-divider {
    border: 1px dashed #000;
    margin: 16px 0;
  }
  @media (max-width: 700px) {
    .code-container {
      padding: 10px 12px;
    }
    .code-footer {
      /* grid-template-columns: 1fr; */
      text-align: center;
    }
  }
</style>

<div class="code-container">
  <div class="code-header">
    <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo">
    <div></div>
  </div>
  <div class="code-title">CODE DE VALIDATION DE L’ATTESTATION DE PRISE EN CHARGE</div>
  <div class="code-badge">
    <strong>Demande : {{$numpch}}</strong>
    <span class="code-value">{{$donnees_code[0]->codevalidation}}</span>
  </div>
  <div class="code-message">
    Prière remettre le code de validation <strong>{{$donnees_code[0]->codevalidation}}</strong> à
    <strong>{{$donnees_code[0]->nompresta}}</strong> pour la validation et l'impression de votre attestation de prise en charge.
  </div>
  <div class="code-footer">
    <div><strong>Fait à Abidjan le</strong> {{date_fr($donnees_code[0]->datepch)}}</div>
    <div class="signature">
      <div><strong><u>LE GESTIONNAIRE</u></strong></div>
      <img src="{{config('app.url')}}public/uploads/signature/{{$donnees_code[0]->login.'.jpg'}}" alt="Signature">
    </div>
  </div>

  <hr class="code-divider">

  <div class="code-header">
    <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo">
    <div></div>
  </div>
  <div class="code-title">CODE DE VALIDATION DE L’ATTESTATION DE PRISE EN CHARGE</div>
  <div class="code-badge">
    <strong>Demande : {{$numpch}}</strong>
    <span class="code-value">{{$donnees_code[0]->codevalidation}}</span>
  </div>
  <div class="code-message">
    Prière remettre le code de validation <strong>{{$donnees_code[0]->codevalidation}}</strong> à
    <strong>{{$donnees_code[0]->nompresta}}</strong> pour la validation et l'impression de votre attestation de prise en charge.
  </div>
  <div class="code-footer">
    <div><strong>Fait à Abidjan le</strong> {{date_fr($donnees_code[0]->datepch)}}</div>
    <div class="signature">
      <div><strong><u>LE GESTIONNAIRE</u></strong></div>
      <img src="{{config('app.url')}}public/uploads/signature/{{$donnees_code[0]->login.'.jpg'}}" alt="Signature">
    </div>
  </div>
</div>
