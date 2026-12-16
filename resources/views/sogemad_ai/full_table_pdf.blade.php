<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size:12px }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
        .title { text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h3 class="title">{{ $title ?? 'Export' }}</h3>

    @if(empty($rows))
        <p>Aucune donnée à afficher.</p>
    @else
        <table>
            <thead>
                <tr>
                    @foreach(array_keys((array) $rows[0]) as $col)
                        <th>{{ $col }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $r)
                    <tr>
                        @foreach((array) $r as $v)
                            <td>{{ is_null($v) ? '' : $v }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
