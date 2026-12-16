<!DOCTYPE html>
<html>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            font-family: Arial, sans-serif;
        }

        thead th {
            background-color: #f2f2f2;
            border: 1px solid #ccc;
            padding: 10px;
            font-weight: bold;
        }

        tbody td {
            border: 1px solid #ccc;
            padding: 10px;
            font-weight: bold;
            color: #333;
        }

        tbody tr:hover {
            background-color: #f9f9f9;
        }
    </style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<body>
    @php
        $donnees1 = $donnees1 ?? 0;
        $donnees2 = $donnees2 ?? 0;
        $donnees3 = $donnees3 ?? 0;
        $donnees4 = $donnees4 ?? 0;
        $donnees5 = $donnees5 ?? 0;
        $donnees6 = $donnees6 ?? 0;
        $donnees7 = $donnees7 ?? 0;
        $donnees8 = $donnees8 ?? 0;
        $donnees9 = $donnees9 ?? 0;
        $donnees10 = $donnees10 ?? 0;
        $donnees11 = $donnees11 ?? 0;
        $donnees12 = $donnees12 ?? 0;
    @endphp
    <input type="hidden" id="donnees_graphe" value="[{{$donnees1}},{{$donnees2}},{{$donnees3}},{{$donnees4}},{{$donnees5}},{{$donnees6}},{{$donnees7}},{{$donnees8}},{{$donnees9}},{{$donnees10}},{{$donnees11}},{{$donnees12}}]">
    <div id="zone_imprime">
        <div id="page1-div" style="position:relative;">
            <img width="780" height="1010" src="stats-ma-idt001.png" alt="background image"/>
            <p style="position:absolute;top:967px;left:166px;white-space:nowrap" class="ft10">ASSURANCE MALADIE &#160; STATISTIQUES DE CONSOMMATION &#160; &#160;MA-IDT</p>
            <p style="position:absolute;top:963px;left:647px;white-space:nowrap" class="ft11">1</p>
            <p style="position:absolute;top:499px;left:117px;white-space:nowrap" class="ft12">ASSURANCE MALADIE</p>
            <p style="position:absolute;top:566px;left:117px;white-space:nowrap" class="ft13">STATISTIQUES DE CONSOMMATION</p>
            <p style="position:absolute;top:710px;left:291px;white-space:nowrap" class="ft14"><b>MA-IDT</b></p>
            <p style="position:absolute;top:602px;left:139px;white-space:nowrap" class="ft15"><b>01</b></p>
            <p style="position:absolute;top:604px;left:164px;white-space:nowrap" class="ft16"><b>ER</b></p>
            <p style="position:absolute;top:602px;left:182px;white-space:nowrap" class="ft15"><b>&#160;JUILLET 2024&#160;</b></p>
            <p style="position:absolute;top:607px;left:343px;white-space:nowrap" class="ft17">AU</p>
            <p style="position:absolute;top:602px;left:367px;white-space:nowrap" class="ft15"><b>&#160;31 DECEMBRE 2024</b></p>
            </div>
        <center><span style="font-size: 14pt; width: 100%;" class="badge bg-primary bg-glow">CONSOMMATION DE L'ANNEE {{$annee}} : {{number_format($cumul, 0, ',', '.')}} F.CFA</span></center>
        <canvas id="graphe" style="width:100%;max-width:100%"></canvas>
        <br><br>
        <strong>CONSOMMATIONS GLOBALES EN F.CFA</strong><br>
        <table width="100%">
            <thead>
                <th>JANVIER</th>
                <th>FEVRIER</th>
                <th>MARS</th>
                <th>AVRIL</th>
                <th>MAI</th>
                <th>JUIN</th>
                <th>JUILLET</th>
                <th>AOÛT</th>
                <th>SEPTEMBRE</th>
                <th>OCTOBRE</th>
                <th>NOVEMBRE</th>
                <th>DECEMBRE</th>
            </thead>
            <tbody>
                <tr>
                    <td>{{ number_format($donnees1, 0, ',', '.') }}</td>
                    <td>{{ number_format($donnees2, 0, ',', '.') }}</td>
                    <td>{{ number_format($donnees3, 0, ',', '.') }}</td>
                    <td>{{ number_format($donnees4, 0, ',', '.') }}</td>
                    <td>{{ number_format($donnees5, 0, ',', '.') }}</td>
                    <td>{{ number_format($donnees6, 0, ',', '.') }}</td>
                    <td>{{ number_format($donnees7, 0, ',', '.') }}</td>
                    <td>{{ number_format($donnees8, 0, ',', '.') }}</td>
                    <td>{{ number_format($donnees9, 0, ',', '.') }}</td>
                    <td>{{ number_format($donnees10, 0, ',', '.') }}</td>
                    <td>{{ number_format($donnees11, 0, ',', '.') }}</td>
                    <td>{{ number_format($donnees12, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
        @if($param == 'client')
            <br><br>
            <strong>CONSOMMATIONS PAR ACTES EN F.CFA</strong><br>
            <table width="100%">
                <thead>
                    <th>ACTES</th>
                    <th>JANVIER</th>
                    <th>FEVRIER</th>
                    <th>MARS</th>
                    <th>AVRIL</th>
                    <th>MAI</th>
                    <th>JUIN</th>
                    <th>JUILLET</th>
                    <th>AOÛT</th>
                    <th>SEPTEMBRE</th>
                    <th>OCTOBRE</th>
                    <th>NOVEMBRE</th>
                    <th>DECEMBRE</th>
                </thead>
                <tbody>
                    <tr>
                        <td>CONSULTATIONS</td>
                        @for($i=1; $i<=12; $i++)
                            <td>{{ number_format(${'donnees_cons' . $i}, 0, ',', '.') }}</td>
                        @endfor
                    </tr>
                    <tr>
                        <td>ANALYSES & RADIOS</td>
                        @for($i=1; $i<=12; $i++)
                            <td>{{ number_format(${'donnees_ana_rad' . $i}, 0, ',', '.') }}</td>
                        @endfor
                    </tr>
                    <tr>
                        <td>HOSPITALISATIONS</td>
                        @for($i=1; $i<=12; $i++)
                            <td>{{ number_format(${'donnees_ho' . $i}, 0, ',', '.') }}</td>
                        @endfor
                    </tr>
                    <tr>
                        <td>MATERNITES</td>
                        @for($i=1; $i<=12; $i++)
                            <td>{{ number_format(${'donnees_ma' . $i}, 0, ',', '.') }}</td>
                        @endfor
                    </tr>
                    <tr>
                        <td>CHIRURGIES</td>
                        @for($i=1; $i<=12; $i++)
                            <td>{{ number_format(${'donnees_ch' . $i}, 0, ',', '.') }}</td>
                        @endfor
                    </tr>
                    <tr>
                        <td>REEDUCATIONS</td>
                        @for($i=1; $i<=12; $i++)
                            <td>{{ number_format(${'donnees_re' . $i}, 0, ',', '.') }}</td>
                        @endfor
                    </tr>
                    <tr>
                        <td>MISES EN OBS.</td>
                        @for($i=1; $i<=12; $i++)
                            <td>{{ number_format(${'donnees_mo' . $i}, 0, ',', '.') }}</td>
                        @endfor
                    </tr>
                    <tr>
                        <td>SOINS INFIRMIERS</td>
                        @for($i=1; $i<=12; $i++)
                            <td>{{ number_format(${'donnees_si' . $i}, 0, ',', '.') }}</td>
                        @endfor
                    </tr>
                    <tr>
                        <td>SOINS DENTAIRES</td>
                        @for($i=1; $i<=12; $i++)
                            <td>{{ number_format(${'donnees_sd' . $i}, 0, ',', '.') }}</td>
                        @endfor
                    </tr>
                    <tr>
                        <td>OPTIQUE</td>
                        @for($i=1; $i<=12; $i++)
                            <td>{{ number_format(${'donnees_op' . $i}, 0, ',', '.') }}</td>
                        @endfor
                    </tr>
                    <tr>
                        <td>PHARMACIE</td>
                        @for($i=1; $i<=12; $i++)
                            <td>{{ number_format(${'donnees_pharm' . $i}, 0, ',', '.') }}</td>
                        @endfor
                    </tr>
                    <tr style="background-color: #f2f2f2; font-size: 14pt; font-weight: bold;">
                        <td>TOTAUX</td>
                        <td>{{ number_format($donnees1, 0, ',', '.') }}</td>
                        <td>{{ number_format($donnees2, 0, ',', '.') }}</td>
                        <td>{{ number_format($donnees3, 0, ',', '.') }}</td>
                        <td>{{ number_format($donnees4, 0, ',', '.') }}</td>
                        <td>{{ number_format($donnees5, 0, ',', '.') }}</td>
                        <td>{{ number_format($donnees6, 0, ',', '.') }}</td>
                        <td>{{ number_format($donnees7, 0, ',', '.') }}</td>
                        <td>{{ number_format($donnees8, 0, ',', '.') }}</td>
                        <td>{{ number_format($donnees9, 0, ',', '.') }}</td>
                        <td>{{ number_format($donnees10, 0, ',', '.') }}</td>
                        <td>{{ number_format($donnees11, 0, ',', '.') }}</td>
                        <td>{{ number_format($donnees12, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        @endif
    </div>
    <br>
    <br>
    <center>
        <button onclick="imprimer_exporter();" style="width: 100%; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="btn btn-info waves-effect waves-light">
            Imprimer / Exporter <i class='menu-icon tf-icons ti ti-printer'></i>
        </button>
    </center>
</body>
</html>

<script>
    function imprimer_exporter() {
        const contenu = document.getElementById("zone_imprime").innerHTML;
        const fenetreImpression = window.open('', '', 'height=800,width=1000');

        fenetreImpression.document.write('<html><head><title>Impression</title>');

        // Ajout de styles pour l'impression
        fenetreImpression.document.write(`
            <style>
                body { font-family: Arial, sans-serif; }
                table { width: 100%; border-collapse: collapse; text-align: center; }
                th, td { border: 1px solid #ccc; padding: 10px; }
                thead th { background-color: #f2f2f2; }
                canvas { width: 100% !important; max-width: 100% !important; }
            </style>
        `);

        fenetreImpression.document.write('</head><body>');
        fenetreImpression.document.write(contenu);
        fenetreImpression.document.write('</body></html>');

        fenetreImpression.document.close();

        // Attendre que le canvas soit cloné et affiché avant d'imprimer
        fenetreImpression.onload = function () {
            // Cloner le graphe (canvas)
            const originalCanvas = document.getElementById('graphe');
            const clonedCanvas = fenetreImpression.document.getElementById('graphe');
            if (originalCanvas && clonedCanvas) {
                const ctx = clonedCanvas.getContext('2d');
                ctx.drawImage(originalCanvas, 0, 0);
            }

            fenetreImpression.focus();
            fenetreImpression.print();
            fenetreImpression.close();
        };
    }
</script>
