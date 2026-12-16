<?php use App\Models\All_model; $all_model = new All_model(); ?>

@if(!empty($donnees))
<title>Liste globale des assurés</title>

<div class="wrap">
    <div class="header">
        <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo">
        <div class="header-info">
            <h1>Liste globale des assurés</h1>
            <p>
                <span>{{ $infos_compagnie[0]->libcomp ?? '' }}</span>
                &nbsp;·&nbsp;
                <span>{{ $infos_client[0]->nomcli ?? '' }}</span>
                @if(isset($donnee->polrempl) && $donnee->polrempl)
                    &nbsp;·&nbsp; Police <strong>{{ $donnee->polrempl }}</strong>
                @endif
            </p>
        </div>
    </div>

    <?php
    $numfam1 = 0; $i = 0; $j = 0;
    foreach ($donnees as $donnee) {
        $numfam2 = $donnee->numfam;
        if ($numfam1 !== $numfam2) {
            $j++;
            $numfam1 = $numfam2;
            if ($j > 1) echo "</tbody></table>";
            echo "<div class='fam-label'>Famille $j &mdash; <span>$numfam2</span></div>
            <table><thead><tr>
                <th>Matricule</th>
                <th>Famille</th>
                <th>Assuré</th>
                <th>Naissance</th>
                <th>Adhésion</th>
                <th>Retrait</th>
                <th>Filiation</th>
                <th>Produit</th>
            </tr></thead><tbody>";
        }
        echo "<tr>
            <td>{$donnee->matricule}</td>
            <td>{$donnee->numfam}</td>
            <td><strong>{$donnee->nomassure}</strong></td>
            <td>" . date_fr($donnee->datenais) . "</td>
            <td>" . date_fr($donnee->datadh) . "</td>
            <td>" . date_fr($donnee->datret) . "</td>
            <td>{$donnee->libfiliation}</td>
            <td>{$donnee->codprod}</td>
        </tr>";
        $i++;
    }
    ?>
    </tbody></table>

    <div class="footer">
        <span><?php echo $j; ?> famille(s)</span>
        &nbsp;&nbsp;|&nbsp;&nbsp;
        <span><?php echo $i; ?> membre(s)</span>
    </div>
</div>

@else
<div class="wrap">
    <div class="header">
        <img src="{{config('app.url')}}public/thm/img/logoweb.png" alt="Logo">
        <div class="header-info">
            <h1>Liste globale des assurés</h1>
        </div>
    </div>
    <p class="empty">Aucune donnée pour les critères sélectionnés.</p>
</div>
@endif

<style>
.wrap {
    max-width: 100%;
    margin: 0;
    font-family: Arial, sans-serif;
    font-size: 12px;
    color: #000;
}

.header {
    border-bottom: 2px solid #073460;
    padding-bottom: 8px;
    margin-bottom: 14px;
    overflow: hidden;
}
.header img {
    width: 90px;
    float: left;
    margin-right: 14px;
    border-radius: 4px;
}
.header-info {
    overflow: hidden;
}
.header h1 {
    font-size: 15px;
    font-weight: bold;
    color: #073460;
    margin: 4px 0 3px 0;
}
.header p {
    font-size: 11px;
    color: #444;
    margin: 0;
}

.fam-label {
    margin: 14px 0 4px 0;
    font-weight: bold;
    color: #073460;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.fam-label span {
    font-weight: normal;
    color: #555;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 4px;
    page-break-inside: auto;
}
thead {
    display: table-header-group;
}
thead th {
    background: #073460;
    color: #fff;
    font-weight: bold;
    font-size: 10px;
    text-transform: uppercase;
    padding: 6px 5px;
    text-align: left;
    border: 1px solid #073460;
}
tbody td {
    padding: 5px 5px;
    border: 1px solid #ddd;
    color: #111;
    vertical-align: middle;
}
tbody tr:nth-child(even) td {
    background: #f5f8fc;
}
tbody tr {
    page-break-inside: avoid;
}

.footer {
    margin-top: 12px;
    padding-top: 7px;
    border-top: 1px solid #ccc;
    color: #444;
    font-size: 11px;
    font-weight: bold;
}

.empty {
    text-align: center;
    color: #999;
    padding: 40px 0;
    font-size: 12px;
}

@media print {
    .wrap {
        margin: 0;
        padding: 0;
    }
    table {
        page-break-inside: auto;
    }
    tbody tr {
        page-break-inside: avoid;
    }
    .fam-label {
        page-break-after: avoid;
    }
}
</style>