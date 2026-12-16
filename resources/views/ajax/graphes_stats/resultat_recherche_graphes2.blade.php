<!DOCTYPE html>
<html>
		<head>
			<meta http-equiv='Content-Type' content='text/html; charset=utf-8'>
			<meta name='viewport' content='width=device-,initial-scale=1.0'>
			<style>
			* {font-size: 100%; font-family: 'Avenir Next', 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif; line-height: 1.65; }

				img { max-width: 100%; margin: 0 auto; display: block; }

				body, .body-wrap { width: 100%; height: 100vh; background: #f8f8f8; position: relative; }

				a { color: #2980b9; text-decoration: none; }
				td{
                    text-align: center;
                    vertical-align: middle;
                    font-size: 12px;
                }
                th, td {
                border: 1px solid #2980b9 ;
                padding: 8px;
            }
				a:hover { text-decoration: underline; }

				.text-center { text-align: center; }

				.text-right { text-align: right; }

				.text-left { text-align: left; }

				.button { display: inline-block; color: white; background: #2980b9; border: solid #2980b9; border-width: 10px 20px 8px; font-weight: bold; border-radius: 4px; }

				.button:hover { text-decoration: none; }
				thead tr th { background-color: #2f75b5 !important; color: white !important; font-size: 12px; text-align: center; vertical-align: middle;}
				h1, h2, h3, h4, h5, h6 { margin-bottom: 20px; line-height: 1.25; }

				h1 { font-size: 32px; }

				h2 { font-size: 28px; }

				h3 { font-size: 24px; }

				h4 { font-size: 20px; }

				h5 { font-size: 16px; }
				.background_image{
                    width: 100%;
                    border-bottom: 3px solid #2f75b5;
                }
                .background_image img {
                    width: 100%;
                    height: 250px;
                    object-fit: cover;
                }
				p, ul, ol { font-size: 16px; font-weight: normal; margin-bottom: 20px; }

				.containers { display: block !important; clear: both !important; margin: 0 auto !important; width: 800px; position: relative; height: 100%; }

				.containers table { width: 100% !important; border-collapse: collapse; }

				.containers .masthead { padding: 40px 0; background: #2f75b5;; color: white; }

				.containers .masthead h1 { margin: 0 auto !important; max-width: 90%; text-transform: uppercase; }

				.containers .content { background: white; padding: 30px 35px; }

				.containers .content.footer { background: none; }

				.containers .content.footer p { margin-bottom: 0; color: #888; text-align: center; font-size: 14px; }

				.containers .content.footer a { color: #888; text-decoration: none; font-weight: bold; }

				.containers .content.footer a:hover { text-decoration: underline; }
                .primary-color {
                    color: #2f75b5;
                }
                .footer-columns {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 10px;
                    font-size: 12px;
                    color: #555;
                    border-top: 3px solid #2f75b5
                }
                .footer-columns img {
                    height: 40px;
                    width: auto;
                }
                .footer-columns span {
                    flex: 1;
                    text-align: center;
                    font-size: 14px;
                    color: #333;
                }
                #pspdfkit-footer {
                display: flow-root;
                position: absolute;
                left: 0;
                right: 0;
                bottom: 0;
                box-sizing: border-box;
                width: inherit;
            }
            .header_page {
                background-color: #2f75b5;
                color: white;
                padding: 10px 20px;
                border-radius: 20px;
                font-size: 14px;
                font-weight: bold;
            }
            .content_type{
                margin: auto;
                background-color: #2f75b5;
                border-radius: 20px;
                padding: 10px 20px;
                width: 80%;
            }
            .mychart{
                outline: 8px solid rgba(13, 110, 253, 0.25);
                padding: 15px;
                height: 150px;
                width: 150px;
                border-radius: 50%;
                border: 5px solid #0b82d1d8;
                display: flex;
                align-items: center;
            }
            .mychart span {
                font-size: 12px;
                font-weight: 800;
                color: #0b83d1;
                margin: auto;
            }
            @media print {
            .containers {
                width: 210mm;
                height: 297mm !important;
                box-shadow: none;
                margin: 0;
            }
        }
        .mychart2{
background-color: #0d6efd40;border-radius: 8px;padding: 10px 15px;display: flex;justify-content: space-between;align-items: center;
        }
			</style>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.3/chart.umd.min.js"></script>
            <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script> -->
		</head>
		<body >
		<div id="document" class='body-wrap'>
			<div class='containers'>
				{{-- <div class="background_image">
                    <img   src="AdobeStock_1542840030_Preview.jpeg" alt="background image"/>
                </div> --}}
                <div style="flex:1; display: flex; justify-content: center; align-items: center; flex-direction: column;">
                    <h1 class="text-center primary-color mt-3 mb-3 fw-bolder">ASSURANCE MALADIE </h1>
                <h3 class="text-center mt-3 mb-3 primary-color">STATISTIQUE DE CONSOMMATION</h3>
                <div class="content_type text-center text-white fw-bold">
                    01 JUILLET 2025 - 31 DECEMBRE 2025
                </div>
                <h3 class="text-center mt-3 mb-3" style="color: #d50000; font-weight: 800; width: max-content; margin: auto;">
                    <span class="pb-3" style="display: block; border-bottom:2px solid #d50000 ;">SONAM CI</span>
                </h3>
                <div id="pspdfkit-footer">
                    <div class="footer-columns">
                       <img src="https://www.caresogemad.net/sogemadsante/public/thm/img/logoweb.png" alt="" srcset="">
                        <span style="display: inline-block; text-align:end; width:60%" >STATISTIQUE CONSOMMATION 2025 - SONAM CI</span>
                    </div>
                </div>
                </div>
			</div>
            <div class='containers mt-5'>
				<span class="header_page" style="display: inline-block; padding: 5px 5px 5px 30px;  background-color: #2980b9; border-top-right-radius: 50px; border-bottom-right-radius: 50px; font-size: 12px;">ASSURANCE DE BENEFICIAIRES ET DE CONSOMMATION PAR FILIATION</span>
                <table class="table table-bordered mt-3 border-primary mb-5 mt-5" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>FILIATION</th>
                            <th>NOMBRE</th>
                            <th>NBREBENEF</th>
                            <th>MONTANT</th>
                        </tr>
                    </thead>
                    <tbody>
                       <tr>
                        <td>Adhérent(e)</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                       </tr>
                          <tr>
                            <td>Conjoint(e)</td>
                            <td>0</td>
                            <td>0</td>
                            <td>0</td>
                        </tr>
                        <tr>
                            <td>Enfant mineur</td>
                            <td>0</td>
                            <td>0</td>
                            <td>0</td>
                        </tr>
                        <tr>
                            <td>Enfant majeur scolarisé</td>
                            <td>0</td>
                            <td>0</td>
                            <td>0</td>
                        </tr>
                    </tbody>
                </table>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>


                <table class="table table-bordered mt-3 border-primary mb-5 mt-5" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Collège</th>
                            <th>Famille</th>
                            <th>Frais payés</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>1</td><td>BIEN ETRE</td><td>SYLLA MOUSSA</td><td>2 375 008</td></tr>
                        <tr><td>2</td><td>BIEN ETRE</td><td>BAMBA ZOUMANA</td><td>702 176</td></tr>
                        <tr><td>3</td><td>BIEN ETRE</td><td>KOUADIO IGNACE AGORWLATOU</td><td>667 932</td></tr>
                        <tr><td>4</td><td>BIEN ETRE</td><td>GBANE MOHAMED ALY</td><td>658 320</td></tr>
                        <tr><td>5</td><td>BIEN ETRE</td><td>GABRA ALBERT BERNARD NOEL</td><td>635 346</td></tr>
                        <tr><td>6</td><td>BIEN ETRE</td><td>BINI YAO TAKI ALEXANDRE</td><td>606 528</td></tr>
                        <tr><td>7</td><td>BIEN ETRE</td><td>COULIBALY FADOUGA ISSOUF</td><td>546 644</td></tr>
                        <tr><td>8</td><td>BIEN ETRE</td><td>N'DEHOU KOUANDI OSCAR VERLAIN</td><td>538 548</td></tr>
                        <tr><td>9</td><td>BIEN ETRE</td><td>KOUASSI KONAN JUDICAEL</td><td>528 520</td></tr>
                        <tr><td>10</td><td>BIEN ETRE</td><td>SERIFOU INZA</td><td>519 452</td></tr>
                        <tr><td>11</td><td>BIEN ETRE</td><td>YOBOUET AFFOUE BETTINA SABINE</td><td>517 127</td></tr>
                        <tr><td>12</td><td>BIEN ETRE</td><td>DOUGBA N'BROH HERVE BLANCHARD</td><td>464 896</td></tr>
                        <tr><td>13</td><td>BIEN ETRE</td><td>COULIBALY DJELISSO FATIME</td><td>438 632</td></tr>
                        <tr><td>14</td><td>BIEN ETRE</td><td>COULIBALY NANGNAMBIEN CATHERINE</td><td>429 776</td></tr>
                        <tr><td>15</td><td>BIEN ETRE</td><td>SORO DOGAFOLO</td><td>426 170</td></tr>
                        <tr><td>16</td><td>BIEN ETRE</td><td>ANI BAH MATT</td><td>406 136</td></tr>
                        <tr><td>17</td><td>BIEN ETRE</td><td>ODO BITTI AMENAN</td><td>405 812</td></tr>
                        <tr><td>18</td><td>BIEN ETRE</td><td>KOFFI AFFOUE MICHELLE</td><td>398 556</td></tr>
                        <tr><td>19</td><td>BIEN ETRE</td><td>ESSAIN KOUADIO GATIN</td><td>363 444</td></tr>
                        <tr><td>20</td><td>BIEN ETRE</td><td>YAO KONAN NOEL</td><td>351 470</td></tr>
                    </tbody>
                </table>

                <!-- <div class="row justify-content-center mt-3" style="justify-content: center; display: flex;">
                    <div class="col-md-4">
                        <div class="mychart">
                            <span>127.0000 FCFA</span>
                        </div>
                        <p class="text-primary mt-2">Consomation conjointe</p>
                    </div>
                    <div class="col-md-4">
                        <div class="mychart">

                        </div>

                    </div>
                    <div class="col-md-4">

                        <div class="mychart">
                            <span>127.0000 FCFA</span>
                        </div>
                        <p class="text-primary mt-2">Consomation conjointe</p>
                    </div>
                </div> -->

                <div id="pspdfkit-footer">
                    <div class="footer-columns">
                        <img src="https://www.caresogemad.net/sogemadsante/public/thm/img/logoweb.png" alt="" srcset="">
                        <span>STATISTIQUE CONSOMMATION 2025 - SONAM CI</span>
                    </div>
                </div>
            </div>
            {{-- <div class='containers mt-5'>
				<span class="text-white fw-bolder header_page" style="display: inline-block; padding: 5px 5px 5px 30px;  background-color: #2980b9; border-top-right-radius: 50px; border-bottom-right-radius: 50px; font-size: 12px;">ASSURANCE DE BENEFICIAIRES ET DE CONSOMMATION PAR FILIATION</span>


                 <canvas id="myChart" style="width:100%;max-width:100%"></canvas>
                <div id="pspdfkit-footer">
                    <div class="footer-columns">
                        <img src="https://www.caresogemad.net/sogemadsante/public/thm/img/logoweb.png" alt="" srcset="">
                        <span>STATISTIQUE CONSOMMATION 2025 - SONAM CI</span>
                    </div>
                </div>
            </div> --}}
		</div>
		</body>
		</html>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        const ctx = document.getElementById('myChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
            labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
            datasets: [{
                label: '# of Votes',
                data: [12, 19, 3, 5, 2, 3],
                borderWidth: 2
            }]
            },
            options: {
            scales: {
                y: {
                beginAtZero: true
                }
            }
            }
        });

    </script>
