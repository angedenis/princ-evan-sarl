
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-white px-2 py-2 rounded shadow-sm mb-1">
                    <li class="breadcrumb-item">
                        <a onclick="appelle_page('accueil')" style="cursor: pointer; font-weight: bold;">
                            <i class="ti ti-home"></i> Accueil
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class='menu-icon tf-icons ti ti-file'></i> {{$bandeau}}
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div id="card_retour_succes" class="card-body">
                    <form enctype="multipart/form-data" onsubmit="return false;">
                        <div class="row g-4 align-items-end">
                            <div class="col-md-6">
                                <label for="banque" class="form-label fw-semibold">Lieu de traitement <span class="text-danger">*</span></label>
                                <select id="banque" class="select2 form-select form-select-lg">
                                    <option value="0">Sélectionnez une table *</option>
                                    @foreach($banque as $value)
                                        <option value="{{$value->codbanq}}">{{$value->libcourt}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="fichier" class="form-label fw-semibold">Charger le fichier retour <span class="text-danger">*</span></label>
                                <input class="form-control" type="file" id="fichier" placeholder="Fichier de prélèvement *">
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-12 text-center">
                                <button onclick="extrait_et_charge_donnees_prelevement_retour(); return false;" type="button" class="btn btn-linkedin btn-lg rounded-pill px-4 shadow">
                                    <i class='menu-icon tf-icons ti ti-list'></i> Extraire & lister les données
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div id="div_retour"></div>
</div>
<div class="modal fade" id="modalProgress" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        {{-- <h5 class="modal-title" id="exampleModalLabel">Modal title</h5> --}}
        {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button> --}}
      </div>
      <div class="modal-body">
        <strong>Enregistrement des retours prélèvements</strong>
            <div class="progress mt-4">
                <div id="progress" class="progress-bar" style="width: 0%;">0%</div>
            </div>
        <p class="mt-4">Nombre de ligne enrégistré <span id="nb_content"></span></p>
      </div>
      <div class="modal-footer">
        {{-- <button id="dismiss-modal" type="button" class="btn btn-danger" data-dismiss="modal">Annuler</button> --}}
        {{-- <button type="button" class="btn btn-primary">Save changes</button> --}}
      </div>
    </div>
  </div>
</div>
<input type="hidden" id="action_chargement_fichier_retour_prelevement" value="{{('chargement_fichier_retour_prelevement')}}">
<input type="hidden" id="action_enregistrement_donnees_retour_prelevement" value="{{('enregistrement_donnees_retour_prelevement')}}">

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.3.0/papaparse.min.js"></script>

<style>
#modalProgress {
  z-index: 20000;
}
</style>


<script>
   $("#fichier").on('change', function(e) {
    const file = e.target.files[0]; // directement le fichier
    if (!file) return; // sécurité si aucun fichier choisi

    const fileReader = new FileReader();

    fileReader.addEventListener('load', () => {
        const buffer = fileReader.result;

        Papa.parse(buffer, {
            header: false, // passe à true si tu veux utiliser la 1ère ligne comme en-tête
            skipEmptyLines: true, // évite les lignes vides
            complete: function(results) {
                console.log("Résultats du CSV:", results.data);

                // stockage dans localStorage
                localStorage.setItem('solde_datas', JSON.stringify(results.data));
            },
            error: function(error) {
                console.error("Erreur d'analyse:", error);
            }
        });
    });

    fileReader.readAsText(file);
});
    $(document).ready(function() {
        // Empêche la fermeture accidentelle du modal
        $('#modalProgress').modal({
            backdrop: 'static',
            keyboard: false
        });
    });

    $("#dismiss-modal").on('click', function(e){
        e.preventDefault();
        stopRequested = true;
        // Annule toutes les requêtes AJAX en cours
        ajaxRequests.forEach(function(jqXHR) {
            if (jqXHR && jqXHR.readyState !== 4) {
                jqXHR.abort();
            }
        });
        ajaxRequests = [];
        $("#modalProgress").modal('hide');
        window.location.reload();
    })

    // $("#dismiss-modal").on('click', function(e){
    //     e.preventDefault();
    //     window.location.reload();
    // })

    function extrait_et_charge_donnees_prelevement_retour()
    {

        var banque = $("#banque").val();
        var fichier = $("#fichier").val();

        const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: true,
            timer: 15000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        if (banque.replace(/\s+/g, '') == '17'){
            $("#div_btn_charger_fichier").hide(150);
            table_data();
            return
        }

        if (banque.replace(/\s+/g, '') == '0')
        {
            $('#banque').focus();
            $('html, body').animate({ scrollTop: $('#banque').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la banque svp.</font>'
            })
            return;
        }

        if (fichier.replace(/\s+/g, '') == '')
        {
            $('#fichier').focus();
            $('html, body').animate({ scrollTop: $('#fichier').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Chargez le fichier retour svp.</font>'
            })
            return;
        }

        // Créer un objet FormData
        var formData = new FormData();
        // Récupérer le fichier
        var fichier = $('#fichier')[0].files[0];
        // Ajouter le fichier au FormData
        formData.append('fichier', fichier);
        formData.append('banque', banque);

        $("#div_btn_charger_fichier").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_chargement_fichier_retour_prelevement").val(),
            data: formData,
            type: 'POST',
            contentType: false,
            cache: false,
            processData: false,
            success: function(response) {
                console.log(response);
                $("#div_retour").html(response);
                $("#div_btn_charger_fichier").show(150);
            },
            statusCode: {
                404: function() {
                    alert('Erreur serveur.');
                    return;
                }
            },
            error: function(x, xs, xt) {
                // alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
    }

    async function enregistrer_retour_prelevement() {
    const data_solde = JSON.parse(localStorage.getItem('solde_datas')) ?? [];
    var banque = $("#banque").val();
    var fichier = $("#fichier").val();

    const Toast = Swal.mixin({
        toast: true,
        position: 'center-center',
        showConfirmButton: true,
        timer: 15000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });


    if(banque.replace(/\s+/g, '') == '0') {
        $('#banque').focus();
        $('html, body').animate({ scrollTop: $('#banque').position().top }, 500);
        Toast.fire({
            icon: 'error',
            title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la banque svp.</font>'
        });
        return;
    }



    // Découpage en lots de 300 lignes
    function chunkArray(array, size) {
        const result = [];
        for (let i = 0; i < array.length; i += size) {
            if(array.slice(i, i + size).length > 0){
                result.push(array.slice(i, i + size));
            }
        }
        return result;
    }



    const datas = data_solde;
    const dataChunks = chunkArray(datas.slice(1), 500); // slice(1) pour ignorer l'en-tête si présent


    if(banque.replace(/\s+/g, '') === '17'){

        $("#modalProgress").modal('show');
         $("#nb_content").text(0);
        let lignesEnregistrees = 0;

        for (let i = 0; i < dataChunks.length; i++) {
            let formData = new FormData();
            console.log(dataChunks[i]);

            formData.append('banque', banque);
            formData.append('datas', JSON.stringify(dataChunks[i]));

            // Attendre la fin de chaque requête avant d'envoyer la suivante
            await $.ajax({
                url: $("#action_enregistrement_donnees_retour_prelevement").val(),
                data: formData,
                type: 'POST',
                contentType: false,
                cache: false,
                processData: false,
                timeout: false,
                success: function(response) {
                    console.log(response);

                    lignesEnregistrees += dataChunks[i].length;
                    $("#nb_content").text(lignesEnregistrees);
                    let pourcent = Math.round((lignesEnregistrees * 100) / datas.length);

                    $("#progress").css('width', `${pourcent}%`);
                    $("#progress").html(`${pourcent}%`);
                },
                error: function(x, xs, xt) {
                    Toast.fire({
                        icon: 'error',
                        title: 'Erreur serveur, veuillez recharger la page svp.'
                    });
                }
            });
        }
            Toast.fire({
            icon: 'success',
            title: 'Opération effectuée avec succès !'
        });
        $("#modalProgress").modal('hide');
        $("#div_btn_charger_fichier").show(150);
        localStorage.clear()
    }



        if (fichier.replace(/\s+/g, '') == '')
        {
            $('#fichier').focus();
            $('html, body').animate({ scrollTop: $('#fichier').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Chargez le fichier retour svp.</font>'
            })
            return;
        }

        // Créer un objet FormData
        var formData = new FormData();
        // Récupérer le fichier
        var fichier = $('#fichier')[0].files[0];
        // Ajouter le fichier au FormData
        formData.append('fichier', fichier);
        formData.append('banque', banque);

        $("#div_btn_charger_fichier").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_enregistrement_donnees_retour_prelevement").val(),
            data: formData,
            type: 'POST',
            contentType: false,
            cache: false,
            processData: false,
            success: function(response) {
                $("#div_retour").html(response);
                $("#div_btn_charger_fichier").show(150);
                Toast.fire({
                        icon: 'success',
                        title: 'Opération effectuée avec succès !'
                    })
            },
            statusCode: {
                404: function() {
                    alert('Erreur serveur.');
                    return;
                }
            },
            error: function(x, xs, xt) {
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
}



    function table_data(){

        let datas = [];
        const data_solde = JSON.parse(localStorage.getItem('solde_datas'));

        $("#div_retour").html('<div class="d-flex justify-content-center align-items-center" style="min-height: 300px;"><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></div>');

        let content = `
            <div class="row justify-content-center mb-3">
                <div class="col-12 col-lg-10">
                    <span class="badge bg-warning fs-5 px-4 py-3 w-100 mb-3">Retour prélèvement SOLDE</span>
                    <div class="card shadow-sm border-0 rounded-4 mb-4">
                        <div class="card-body p-0">
                            <div class="table-responsive" style="max-height: 500px;">
                                <table class="table table-striped align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th><strong>POSTE</strong></th>
                                            <th><strong>REFERENCE</strong></th>
                                            <th><strong>ORGANISATION</strong></th>
                                            <th><strong>MATRICULE</strong></th>
                                            <th><strong>NOM</strong></th>
                                            <th><strong>MONTANT</strong></th>
                                            <th><strong>Début</strong></th>
                                        </tr>
                                    </thead>
                                    <tbody>`;

        let tbody = Array.isArray(data_solde) ? data_solde.map((el, index) => {
            if(index !== 0 && el !== undefined){
                return `<tr${index % 2 === 0 ? ' class="table-info"' : ''}>
                            <td>${el[0]}</td>
                            <td>${el[1]}</td>
                            <td>${el[2]}</td>
                            <td>${el[3]}</td>
                            <td>${el[4]}</td>
                            <td><strong>${el[5]}</strong></td>
                            <td>${el[6]}</td>
                        </tr>`;
            }
            return '';
        }) : [];

        content += `${tbody.join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3"></div>
                    <span class="badge bg-info fs-6 px-4 py-2 mb-3">Nombre de ligne(s) : ${data_solde ? data_solde.length : 0}.</span>
                    <div class="card bg-light border-0 rounded-4 shadow-sm mb-0">
                        <div class="card-body text-center py-4">
                            <button onclick="enregistrer_retour_prelevement();" type="button" class="btn btn-success btn-lg rounded-pill px-4 shadow me-2">
                                <i class='menu-icon tf-icons ti ti-upload'></i> Enregistrer les données
                            </button>
                            <button onclick="appelle_page('retour_prelevement');" type="button" class="btn btn-danger btn-lg rounded-pill px-4 shadow">
                                <i class='menu-icon tf-icons ti ti-x'></i> Annuler l'opération
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        $("#div_retour").html(content);

    }

function post_data(data) {
    return $.ajax({
        url: $("#action_enregistrement_donnees_retour_prelevement").val(),
        data: data,
        type: 'POST',
        contentType: false,
        cache: false,
        processData: false,
        success: function(response) {
            console.log(response);

        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            // alert('Erreur serveur, veuillez recharger la page svp.');

            return;
        }
        });
  }
</script>

<!-- <script>
var ajaxRequests = [];
var stopRequested = false;
   $("#fichier").on('change', function(e){
            const file = e.target.files;
            const fileReader = new FileReader()
                fileReader.addEventListener('load', () => {
                    var buffer = fileReader.result
                    Papa.parse(buffer, {
                complete: function(results) {
                    console.log(results);

                    localStorage.setItem('solde_datas', JSON.stringify(results));
                },
                error: function(error) {
                    console.error("Erreur d'analyse:", error);
                }
                });
                })
                fileReader.readAsText(file[0])
    });

    $(document).ready(function() {
        // Empêche la fermeture accidentelle du modal
        $('#modalProgress').modal({
            backdrop: 'static',
            keyboard: false
        });
    });

    $("#dismiss-modal").on('click', function(e){
        e.preventDefault();
        stopRequested = true;
        // Annule toutes les requêtes AJAX en cours
        ajaxRequests.forEach(function(jqXHR) {
            if (jqXHR && jqXHR.readyState !== 4) {
                jqXHR.abort();
            }
        });
        ajaxRequests = [];
        $("#modalProgress").modal('hide');
        window.location.reload();
    })

    function extrait_et_charge_donnees_prelevement_retour()
    {

        var banque = $("#banque").val();
        var fichier = $("#fichier").val();

        const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: true,
            timer: 15000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })

        if (banque.replace(/\s+/g, '') == '17'){
            $("#div_btn_charger_fichier").hide(150);
            table_data();
            return
        }

        if (banque.replace(/\s+/g, '') == '0')
        {
            $('#banque').focus();
            $('html, body').animate({ scrollTop: $('#banque').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la banque svp.</font>'
            })
            return;
        }

        if (fichier.replace(/\s+/g, '') == '')
        {
            $('#fichier').focus();
            $('html, body').animate({ scrollTop: $('#fichier').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Chargez le fichier retour svp.</font>'
            })
            return;
        }

        // Créer un objet FormData
        var formData = new FormData();
        // Récupérer le fichier
        var fichier = $('#fichier')[0].files[0];
        // Ajouter le fichier au FormData
        formData.append('fichier', fichier);
        formData.append('banque', banque);

        $("#div_btn_charger_fichier").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        $.ajax({
            url: $("#action_chargement_fichier_retour_prelevement").val(),
            data: formData,
            type: 'POST',
            contentType: false,
            cache: false,
            processData: false,
            success: function(response) {
                console.log(response);
                $("#div_retour").html(response);
                $("#div_btn_charger_fichier").show(150);
            },
            statusCode: {
                404: function() {
                    alert('Erreur serveur.');
                    return;
                }
            },
            error: function(x, xs, xt) {
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
    }

    async function enregistrer_retour_prelevement()
    {
        const data_solde = JSON.parse(localStorage.getItem('solde_datas')) ?? [];
        var banque = $("#banque").val();
        var fichier = $("#fichier").val();

        const Toast = Swal.mixin({
            toast: true,
            position: 'center-center',
            showConfirmButton: true,
            timer: 15000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        })



        if (banque.replace(/\s+/g, '') == '0')
        {
            $('#banque').focus();
            $('html, body').animate({ scrollTop: $('#banque').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Sélectionnez la banque svp.</font>'
            })
            return;
        }




            let part = 1;

        $("#modalProgress").modal('show');

        for (let i = 0; i < data_part.length; i++) {
            if (stopRequested) break;
            formData = new FormData();
            formData.append('banque', banque);
            formData.append('datas', JSON.stringify(data_part[i]));
            console.log(i);
            var jqXHR = $.ajax({
        url: $("#action_enregistrement_donnees_retour_prelevement").val(),
                    data: formData,
                    type: 'POST',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(response) {
                         let pourcent = Math.round((part*100)/datas.length);
                        console.log(response);

                        $("#progress").css('width', `${pourcent}%`);
                        $("#progress").html(`${pourcent}%`);
                        $("#nb_content").html(`${part}/${datas.length}`);
                        part = part + 1;
                        if(part===datas.length){
                            $("#dismiss-modal").css("visibility", "visible");
                        }
                    },
                    statusCode: {
                        404: function() {
                            alert('Erreur serveur.');
                            return;
                        }
                    },
                    error: function(x, xs, xt) {
                        if (xs === 'abort') return; // Ignore abort errors
                        alert('Erreur serveur, veuillez recharger la page svp.');
                        return;
                    }
                    });
            ajaxRequests.push(jqXHR);
        }

        if (fichier.replace(/\s+/g, '') == '')
        {
            $('#fichier').focus();
            $('html, body').animate({ scrollTop: $('#fichier').position().top }, 500);
            Toast.fire({
                icon: 'error',
                title: '<font style="font-size: 10pt; color: #073460">Chargez le fichier retour svp.</font>'
            })
            return;
        }



        // Créer un objet FormData
        var formData = new FormData();
        // Récupérer le fichier
        var fichier = $('#fichier')[0].files[0];
        // Ajouter le fichier au FormData
        formData.append('fichier', fichier);
        formData.append('banque', banque);

        $("#div_btn_charger_fichier").hide(150);
        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');

        var jqXHR = $.ajax({
            url: $("#action_enregistrement_donnees_retour_prelevement").val(),
            data: formData,
            type: 'POST',
            contentType: false,
            cache: false,
            processData: false,
            success: function(response) {
                console.log(response);

                $("#div_retour").html(response);
                $("#div_btn_charger_fichier").show(150);
                Toast.fire({
                        icon: 'success',
                        title: 'Opération effectuée avec succès !'
                    })
            },
            statusCode: {
                404: function() {
                    alert('Erreur serveur.');
                    return;
                }
            },
            error: function(x, xs, xt) {
                if (xs === 'abort') return; // Ignore abort errors
                alert('Erreur serveur, veuillez recharger la page svp.');
                return;
            }
        });
        ajaxRequests.push(jqXHR);
    }

    function table_data(){

        let datas = [];
        const data_solde = JSON.parse(localStorage.getItem('solde_datas'))

        $("#div_retour").html('<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"><center><div class="sk-wave sk-primary"><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div><div class="sk-wave-rect"></div></div></center></div>');
        let content = ` <span style="width: 100%; font-size: 14pt; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" class="badge bg-warning bg-glow">Retour prélèvement SOLDE</strong></span>
                <div class="mb-3"></div>
                <div style="border-bottom: 2px solid #58b8e5; border-top: 6px solid #58b8e5; border-left: 2px solid #58b8e5; border-right: 2px solid #58b8e5; width:100%; border-radius:5px; box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);">
                    <div style="overflow:auto; width:100%; border-radius:5px" class="card">
                        <div class="card-datatable text-nowrap" style="border-radius:5px; overflow:auto; height: 500px; width:100%; border-radius:5px" >
                            <table id="" class="table ">
                            <thead>
                        <th><strong>POSTE</strong></th>
                        <th><strong>REFERENCE</strong></th>
                        <th><strong>ORGANISATION</strong></th>
                        <th><strong>MATRICULE</strong></th>
                        <th><strong>NOM</strong></th>
                        <th><strong>MONTANT</strong></th>
                        <th><strong>Debut</strong></th>
                    </thead>
                <tbody>`;

        // let tbody = '';
       let tbody = [...data_solde.data].map((el,index)=>{

        if(index!=0 && el!=undefined){
            let color = index % 2 == 0 ? "info" :"default";
                 return `<tr class=${color}>
                            <td>${el[0]}</td>
                            <td>${el[1]}</td>
                            <td>${el[2]}</td>
                            <td>${el[3]}</td>
                            <td>${el[4]}</td>
                            <td><strong>${el[5]}</strong></td>
                            <td>${el[6]}</td>
                        </tr>`
        }
        });

        content = content +  `${tbody.join(',').replaceAll(',', '')}</table>
                    </div>
                </div>
            </div>
            <div class="mb-3"></div>
            <strong>Nombre de ligne(s) : ${data_solde.data.length}.</strong>
            <div class="mb-3"></div>
            <div id="div_btn_charger_fichier" style="background: #d9d9d9; border-radius: 10px; width: 100%;">
                <br>
                <center>
                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="enregistrer_retour_prelevement();" type="button" class="btn btn-success waves-effect waves-light">
                        <i class=\'menu-icon tf-icons ti ti-upload\'></i> Enregistrer les données
                    </button>
                    <button style="box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.8);" onclick="appelle_page(\'retour_prelevement\');" type="button" class="btn btn-youtube waves-effect waves-light">
                        <i class=\'menu-icon tf-icons ti ti-x\'></i> Annuler l\'opération
                    </button>
                </center>
                <br>
            </div>`;
            $("#div_retour").html(content);

    }

    function post_data(data) {
    return $.ajax({
        url: $("#action_enregistrement_donnees_retour_prelevement").val(),
        data: data,
        type: 'POST',
        contentType: false,
        cache: false,
        processData: false,
        success: function(response) {
            console.log(response);

        },
        statusCode: {
            404: function() {
                alert('Erreur serveur.');
                return;
            }
        },
        error: function(x, xs, xt) {
            alert('Erreur serveur, veuillez recharger la page svp.');

            return;
        }
        });
  }
</script> -->
