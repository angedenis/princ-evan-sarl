<style>
    .centre-register {
        --centre-blue: #2563eb;
        --centre-ink: #14213d;
        --centre-muted: #64748b;
        --centre-line: #dce5f1;
        color: var(--centre-ink);
        padding: .5rem 0 1.5rem;
    }

    .centre-register__hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        overflow: hidden;
        padding: 1.75rem 2rem;
        margin-bottom: 1.25rem;
        border-radius: 20px;
        background: linear-gradient(115deg, #102b57 0%, #174e9e 58%, #2563eb 100%);
        color: #fff;
        box-shadow: 0 14px 32px rgba(24, 73, 150, .2);
    }

    .centre-register__hero::after {
        position: absolute;
        right: 7rem;
        bottom: -7rem;
        width: 18rem;
        height: 18rem;
        border: 1px solid rgba(255, 255, 255, .13);
        border-radius: 50%;
        box-shadow: 0 0 0 2rem rgba(255, 255, 255, .04), 0 0 0 4rem rgba(255, 255, 255, .03);
        content: "";
        pointer-events: none;
    }

    .centre-register__hero-copy,
    .centre-register__hero-icon {
        position: relative;
        z-index: 1;
    }

    .centre-register__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        margin: 0 0 .65rem;
        color: #cfe0ff;
        font-size: .75rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .centre-register__hero h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 800;
        letter-spacing: -.025em;
    }

    .centre-register__hero-copy > p {
        max-width: 42rem;
        margin: .55rem 0 0;
        color: #d8e6ff;
        line-height: 1.55;
    }

    .centre-register__hero-icon {
        display: grid;
        width: 5.2rem;
        height: 5.2rem;
        flex: 0 0 5.2rem;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 20px;
        background: rgba(255, 255, 255, .12);
        color: #fff;
        font-size: 2.4rem;
    }

    .centre-register__filter {
        padding: 1.3rem 1.4rem 1.15rem;
        margin-bottom: 1.25rem;
        border: 1px solid var(--centre-line);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(23, 36, 59, .055);
    }

    .centre-register__filter-heading,
    .centre-register__results-heading {
        display: flex;
        align-items: center;
        gap: .85rem;
        margin-bottom: 1.15rem;
    }

    .centre-register__step {
        display: grid;
        width: 2.2rem;
        height: 2.2rem;
        flex: 0 0 2.2rem;
        place-items: center;
        border-radius: 10px;
        background: #eaf1ff;
        color: var(--centre-blue);
        font-size: .8rem;
        font-weight: 900;
    }

    .centre-register__filter-heading h2,
    .centre-register__results-heading h2 {
        margin: 0;
        color: var(--centre-ink);
        font-size: 1rem;
        font-weight: 800;
    }

    .centre-register__filter-heading p,
    .centre-register__results-heading p {
        margin: .2rem 0 0;
        color: var(--centre-muted);
        font-size: .84rem;
    }

    .centre-register__filter .form-label {
        color: var(--centre-ink);
        font-size: .82rem;
        font-weight: 700;
    }

    .centre-register__filter .form-control,
    .centre-register__filter .form-select {
        min-height: 46px;
        border-color: var(--centre-line);
        border-radius: 11px;
        box-shadow: none;
    }

    .centre-register__filter .form-control:focus,
    .centre-register__filter .form-select:focus {
        border-color: #82aaff;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .12);
    }

    .centre-register__filter .btn-primary {
        min-height: 46px;
        border-radius: 11px;
        background: var(--centre-blue);
        font-weight: 700;
        box-shadow: 0 6px 13px rgba(37, 99, 235, .18);
    }

    .centre-register__filter .btn-primary:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .centre-register__or-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 46px;
    }

    .centre-register__or {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: .25rem;
        color: #8290a4;
        font-size: .68rem;
        font-weight: 900;
        letter-spacing: .08em;
    }

    .centre-register__or::before,
    .centre-register__or::after {
        width: 1px;
        height: 8px;
        background: #cdd8e7;
        content: "";
    }

    .centre-register__manual-label {
        margin-bottom: .5rem;
        color: var(--centre-ink);
        font-size: .82rem;
        font-weight: 700;
    }

    .centre-register__filter-note {
        display: flex;
        align-items: center;
        gap: .45rem;
        margin-top: 1rem;
        color: var(--centre-muted);
        font-size: .8rem;
    }

    .centre-register__filter-note i {
        color: var(--centre-blue);
    }

    .centre-register__initial-panel {
        overflow: hidden;
        border: 1px solid var(--centre-line);
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(23, 36, 59, .05);
    }

    .centre-register__initial-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.15rem 1.35rem;
        border-bottom: 1px solid #e8eef6;
    }

    .centre-register__initial-top .centre-register__results-heading {
        margin: 0;
    }

    .centre-register__ready {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .4rem .7rem;
        border: 1px solid #dce5f1;
        border-radius: 999px;
        background: #f7f9fc;
        color: #64748b;
        font-size: .75rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .centre-register__table-scroll {
        overflow-x: auto;
    }

    .centre-register__table {
        width: 100%;
        min-width: 760px;
        margin: 0;
        border-collapse: collapse;
    }

    .centre-register__table thead th {
        padding: .85rem 1rem;
        background: #f5f8fc;
        color: #52627a;
        font-size: .74rem;
        font-weight: 800;
        letter-spacing: .045em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .centre-register__table tbody td {
        padding: 1.5rem 1rem;
        border-top: 1px solid #edf1f6;
        color: var(--centre-muted);
        text-align: center;
    }

    .centre-register__empty-state {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .75rem;
        min-height: 4.5rem;
        color: #78879b;
        font-size: .86rem;
    }

    .centre-register__empty-state i {
        color: #9aabc2;
        font-size: 1.25rem;
    }

    .centre-register__error {
        display: none;
        padding: .8rem 1rem;
        margin-bottom: 1rem;
        border: 1px solid #fecaca;
        border-radius: 10px;
        background: #fff1f2;
        color: #b42318;
    }

    .centre-register__loading {
        padding: 1.5rem;
        color: var(--centre-muted);
        text-align: center;
    }

    @media (max-width: 767px) {
        .centre-register__or-wrap {
            min-height: 20px;
        }

        .centre-register__or {
            flex-direction: row;
            width: 100%;
            gap: .65rem;
        }

        .centre-register__or::before,
        .centre-register__or::after {
            width: min(32%, 8rem);
            height: 1px;
        }

        .centre-register__hero {
            padding: 1.35rem;
        }

        .centre-register__hero-icon {
            width: 3.8rem;
            height: 3.8rem;
            flex-basis: 3.8rem;
            border-radius: 15px;
            font-size: 1.8rem;
        }

        .centre-register__filter {
            padding: 1rem;
        }

        .centre-register__initial-top {
            align-items: flex-start;
            padding: 1rem;
        }

        .centre-register__ready {
            font-size: .68rem;
        }
    }

    @media (max-width: 520px) {
        .centre-register__hero {
            align-items: flex-start;
        }

        .centre-register__hero-icon {
            display: none;
        }

        .centre-register__initial-top {
            flex-direction: column;
        }

        .centre-register__filter-heading,
        .centre-register__results-heading {
            align-items: flex-start;
        }
    }
</style>

<section class="centre-register">
    <header class="centre-register__hero">
        <div class="centre-register__hero-copy">
            <p class="centre-register__eyebrow"><i class="ti ti-activity-heartbeat"></i> Registre du centre</p>
            <h1>Suivi des prises en charge</h1>
            <p>Retrouvez les demandes du centre dans une seule liste et repérez rapidement leur état de traitement.</p>
        </div>
        <div class="centre-register__hero-icon" aria-hidden="true">
            <i class="ti ti-clipboard-heart"></i>
        </div>
    </header>

    <form id="visualisationCentreForm" class="centre-register__filter">
        @csrf
        <div class="centre-register__filter-heading">
            <span class="centre-register__step">01</span>
            <div>
                <h2>Définir la période</h2>
                <p>Choisissez un raccourci rapide ou définissez vous-même les dates.</p>
            </div>
        </div>
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-3">
                <label for="periode_rapide" class="form-label">Raccourci rapide</label>
                <select id="periode_rapide" class="form-select" aria-describedby="periodeRapideHelp">
                    <option value="" selected>Choisir un raccourci</option>
                    <option value="aujourd_hui">Aujourd’hui</option>
                    <option value="hier">Hier</option>
                </select>
                <small id="periodeRapideHelp" class="text-muted">Sélectionnez une journée prédéfinie.</small>
            </div>
            <div class="col-12 col-md-1 centre-register__or-wrap" aria-hidden="true">
                <span class="centre-register__or">OU</span>
            </div>
            <div class="col-12 col-md-6">
                <div class="centre-register__manual-label">Choisir par période</div>
                <div class="row g-2">
                    <div class="col-6">
                        <label for="date_debut" class="form-label">Du</label>
                        <input id="date_debut" name="date_debut" type="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-6">
                        <label for="date_fin" class="form-label">Au</label>
                        <input id="date_fin" name="date_fin" type="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-2 d-grid">
                <button id="visualisationCentreSubmit" type="submit" class="btn btn-primary">
                    <i class="ti ti-search me-1" aria-hidden="true"></i>
                    <span class="button-label">Afficher les demandes</span>
                </button>
            </div>
        </div>
        <div class="centre-register__filter-note">
            <i class="ti ti-lock-check" aria-hidden="true"></i>
            <span>Les résultats restent limités au périmètre autorisé de votre profil.</span>
        </div>
    </form>

    <div id="visualisationCentreError" class="centre-register__error" role="alert"></div>
    <div id="visualisationCentreResults" aria-live="polite">
        <section class="centre-register__initial-panel" aria-labelledby="visualisationCentreResultsTitle">
            <div class="centre-register__initial-top">
                <div class="centre-register__results-heading">
                    <span class="centre-register__step">02</span>
                    <div>
                        <h2 id="visualisationCentreResultsTitle">Registre des demandes</h2>
                        <p>Les résultats de la période sélectionnée apparaîtront ici.</p>
                    </div>
                </div>
                <span class="centre-register__ready"><i class="ti ti-clock" aria-hidden="true"></i> En attente d’affichage</span>
            </div>
            <div class="centre-register__table-scroll">
                <table class="centre-register__table">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Type de demande</th>
                            <th>Bénéficiaire</th>
                            <th>Prestataire</th>
                            <th>Date</th>
                            <th>État</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6">
                                <div class="centre-register__empty-state">
                                    <i class="ti ti-table-off" aria-hidden="true"></i>
                                    <span>Aucune demande affichée. Cliquez sur « Afficher les demandes » pour charger le registre.</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</section>

<script>
    (function ($) {
        function localDate(date) {
            var year = date.getFullYear();
            var month = String(date.getMonth() + 1).padStart(2, '0');
            var day = String(date.getDate()).padStart(2, '0');
            return year + '-' + month + '-' + day;
        }

        $('#periode_rapide').on('change', function () {
            var preset = $(this).val();
            if (!preset) {
                return;
            }

            var selectedDate = new Date();
            if (preset === 'hier') {
                selectedDate.setDate(selectedDate.getDate() - 1);
            }

            var dateValue = localDate(selectedDate);
            $('#date_debut, #date_fin').val(dateValue);
        });

        $('#date_debut, #date_fin').on('change', function () {
            $('#periode_rapide').val('');
        });

        $('#visualisationCentreForm').on('submit', function (event) {
            event.preventDefault();

            var $button = $('#visualisationCentreSubmit');
            var $error = $('#visualisationCentreError');
            var previousResults = $('#visualisationCentreResults').html();
            $error.hide().text('');
            $button.prop('disabled', true).find('.button-label').text('Chargement…');
            $('#visualisationCentreResults').html('<div class="centre-register__loading">Chargement des demandes…</div>');

            var requestData = $(this).serializeArray();
            requestData.push({ name: 'status', value: 'toutes_demandes' });

            $.ajax({
                url: '{{ url('affiche_donnees_visualisation') }}',
                type: 'POST',
                data: $.param(requestData),
                success: function (html) {
                    $('#visualisationCentreResults').html(html);
                },
                error: function (response) {
                    var message = response.responseJSON && response.responseJSON.message
                        ? response.responseJSON.message
                        : 'Impossible de charger les demandes. Veuillez réessayer.';
                    $error.text(message).show();
                    $('#visualisationCentreResults').html(previousResults);
                },
                complete: function () {
                    $button.prop('disabled', false).find('.button-label').text('Afficher les demandes');
                }
            });
        });
    })(jQuery);
</script>
