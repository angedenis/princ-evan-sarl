<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Validation de la prise en charge</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f7f9fa;
            color: #222;
            margin: 0;
            padding: 20px;
        }
        .card {
            max-width: 520px;
            margin: 20px auto;
            background: #fff;
            border-radius: 10px;
            padding: 16px 18px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }
        h1 {
            font-size: 1.1rem;
            margin: 0 0 10px 0;
            text-align: center;
            color: #0a3d62;
        }
        .sub {
            text-align: center;
            font-size: 0.9rem;
            color: #555;
            margin-bottom: 12px;
        }
        .numpch {
            text-align: center;
            font-weight: 700;
            color: #0a3d62;
            margin-bottom: 14px;
        }
        .error {
            background: #ffecec;
            border-left: 4px solid #e74c3c;
            padding: 8px 10px;
            border-radius: 6px;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }
        label {
            font-weight: 600;
            display: block;
            margin-bottom: 6px;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d0d7de;
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box;
        }
        button {
            margin-top: 12px;
            width: 100%;
            padding: 10px 12px;
            background: #0a3d62;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Validation du code</h1>
        <div class="sub">Entrez le code de validation pour afficher la prise en charge.</div>
        <div class="numpch">N° prise en charge : {{ $numpch ?? '' }}</div>

        @if(!empty($error))
            <div class="error">{{ $error }}</div>
        @endif

        <form method="post" action="{{ url('impression_prise_en_charge_public/'.$radical.'/'.$numero.'/'.$token) }}">
            @csrf
            <label for="code_validation">Code de validation</label>
            <input id="code_validation" name="code_validation" type="text" value="{{ $code_validation ?? '' }}" placeholder="Saisir le code" required>
            <button type="submit">Valider</button>
        </form>
    </div>
</body>
</html>
