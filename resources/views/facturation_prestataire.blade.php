<style>
    .modern-presta-page {
        padding-top: 0.5rem;
    }

    .modern-presta-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
        color: #475569;
        font-size: 0.95rem;
    }

    .modern-presta-breadcrumb a {
        color: #2f5ec4;
        text-decoration: none;
        cursor: pointer;
        font-weight: 600;
    }

    .modern-presta-card {
        background: #f5f5f5;
        border: 1px solid rgba(148, 163, 184, 0.28);
        border-radius: 22px;
        box-shadow: none;
        overflow: visible;
    }

    .modern-presta-card .card-body {
        padding: 1.2rem 1.2rem 1.3rem;
    }

    .modern-presta-title {
        margin-bottom: 1.2rem;
        font-weight: 800;
        font-size: clamp(2.2rem, 3vw, 3rem);
        color: #1d2a5c;
        letter-spacing: -0.04em;
        line-height: 1.1;
    }

    .modern-field {
        position: relative;
        margin-bottom: 0.6rem;
    }

    .modern-field label {
        display: block;
        margin-bottom: 0.6rem;
        font-size: 0.76rem;
        font-weight: 700;
        color: #1d2a5c;
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }

    .modern-field .form-select,
    .modern-field .select2-container .select2-selection--single {
        height: 52px;
        border-radius: 12px;
        border: 1px solid rgba(148, 163, 184, 0.55);
        background: rgba(255,255,255,0.65);
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.02);
        transition: all 0.2s ease;
    }

    .modern-field .form-select:focus,
    .modern-field .select2-container .select2-selection--single:focus,
    .modern-field .select2-container--focus .select2-selection--single {
        border-color: #3a7df6;
        box-shadow: 0 0 0 2px rgba(58, 125, 246, 0.1);
        outline: none;
    }

    .modern-field select.form-select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: linear-gradient(45deg, transparent 50%, #3a7df6 50%), linear-gradient(135deg, #3a7df6 50%, transparent 50%);
        background-position: calc(100% - 20px) calc(50% - 2px), calc(100% - 14px) calc(50% - 2px);
        background-size: 6px 6px, 6px 6px;
        background-repeat: no-repeat;
        padding-right: 2.5rem;
    }

    #select_mois,
    #select_annee {
        color: #0f172a;
        font-weight: 600;
        font-size: 1.05rem;
    }

    #select_mois:focus,
    #select_annee:focus {
        border-color: #3a7df6;
        box-shadow: 0 0 0 2px rgba(58, 125, 246, 0.1);
        outline: none;
    }

    .modern-field .select2-container .select2-selection--single .select2-selection__rendered {
        line-height: 50px;
        padding-left: 0.9rem;
        color: #0f172a;
        font-weight: 600;
        font-size: 1.05rem;
    }

    .modern-field .select2-container .select2-selection--single .select2-selection__arrow {
        height: 50px;
    }

    .select2-dropdown {
        border: 1px solid rgba(58, 125, 246, 0.25) !important;
        border-radius: 12px !important;
        box-shadow: 0 18px 34px rgba(15, 23, 42, 0.14) !important;
        overflow: hidden;
        background: #fff;
        z-index: 9999 !important;
    }

    .select2-container--open .select2-selection--single {
        border-color: #3a7df6 !important;
        box-shadow: 0 0 0 2px rgba(58, 125, 246, 0.1) !important;
    }

    .select2-results__option {
        padding: 0.8rem 0.9rem !important;
        font-weight: 600;
        color: #1e293b;
    }

    .select2-results__option--highlighted {
        background: #eef4ff !important;
        color: #1d4ed8 !important;
    }

    .select2-results__option[aria-selected="true"] {
        background: #e8f0ff !important;
        color: #1d4ed8 !important;
    }

    .select2-search__field {
        border: 1px solid rgba(148, 163, 184, 0.35) !important;
        border-radius: 10px !important;
        padding: 0.7rem 0.8rem !important;
        font-size: 0.95rem !important;
        box-shadow: none !important;
    }

    .select2-search__field:focus {
        border-color: #3a7df6 !important;
        box-shadow: 0 0 0 2px rgba(58, 125, 246, 0.12) !important;
        outline: none !important;
    }

    .modern-presta-tabs {
        margin-bottom: 0.9rem;
    }

    .modern-presta-tabs .nav-tabs {
        border: none;
        background: rgba(148, 163, 184, 0.08);
        border-radius: 16px;
        padding: 0.4rem;
        gap: 0.35rem;
    }

    .modern-presta-tabs .nav-item {
        flex: 1 1 0;
    }

    .modern-presta-tabs .nav-link {
        border: none;
        border-radius: 12px;
        padding: 0.7rem 0.9rem;
        font-weight: 700;
        color: #475569;
        background: transparent;
        transition: all 0.2s ease;
    }

    .modern-presta-tabs .nav-link.active {
        background: linear-gradient(135deg, #3b82f6, #4f46e5);
        color: white;
        box-shadow: 0 10px 20px rgba(79, 70, 229, 0.22);
    }

    .modern-presta-btn {
        width: 100%;
        height: 52px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #2d63f4, #3348d0);
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        letter-spacing: 0.01em;
        box-shadow: none;
        transition: filter 0.2s ease;
    }

    .modern-presta-btn:hover {
        filter: brightness(1.03);
        box-shadow: none;
    }

    .modern-presta-result {
        margin-top: 1.1rem;
        min-height: 78px;
        padding: 1rem 1.1rem;
        border: 1px solid rgba(148, 163, 184, 0.25);
        border-radius: 14px;
        background: rgba(255,255,255,0.25);
        color: #334155;
        font-size: 1rem;
    }

    @media (max-width: 767.98px) {
        .modern-presta-card .card-body {
            padding: 1.25rem 1rem 1rem;
        }

        .modern-presta-tabs .nav-tabs {
            display: block;
        }

        .modern-presta-tabs .nav-item {
            width: 100%;
        }
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y modern-presta-page">
    <div class="modern-presta-breadcrumb">
        <a onclick="appelle_page('accueil')">Accueil</a> /
        <a onclick="appelle_page('facturation')"><strong>Facturation</strong></a> /
        <span style="color:#2f1c9c;"><i class="menu-icon tf-icons ti ti-file-earmark-text"></i> Bordereau prestataire</span>
    </div>

    <div class="col-12">
        <div class="card modern-presta-card">
            <div class="card-body">
                <h4 class="modern-presta-title">Bordereau mensuel — Prestataires</h4>
                <div class="row mb-3 g-3 align-items-end">
                    <div class="col-md-4 modern-field">
                        <label class="form-label">Prestataire</label>
                        <select id="select_presta" class="select2 form-select" data-placeholder="-- Sélectionner --" data-allow-clear="true">
                            <option value="">-- Sélectionner --</option>
                            @foreach($prestataires as $p)
                                <option value="{{ $p->codpresta }}" data-codtypets="{{ $p->codtypets }}">{{ $p->nompresta }} ({{ $p->codpresta }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 modern-field">
                        <label class="form-label">Mois</label>
                        <select id="select_mois" class="form-select">
                            @php
                                $currentMonth = (int) date('m');
                                $selectedMonth = $currentMonth > 1 ? $currentMonth - 1 : 12;
                                $selectedMonthKey = str_pad((string) $selectedMonth, 2, '0', STR_PAD_LEFT);
                                $mois_labels = [
                                    '01' => 'Janvier',
                                    '02' => 'Février',
                                    '03' => 'Mars',
                                    '04' => 'Avril',
                                    '05' => 'Mai',
                                    '06' => 'Juin',
                                    '07' => 'Juillet',
                                    '08' => 'Août',
                                    '09' => 'Septembre',
                                    '10' => 'Octobre',
                                    '11' => 'Novembre',
                                    '12' => 'Décembre',
                                ];
                            @endphp
                            @for($m=1;$m<=12;$m++)
                                @php $key = str_pad($m,2,'0',STR_PAD_LEFT); @endphp
                                <option value="{{ $key }}" {{ $key == $selectedMonthKey ? 'selected' : '' }}>{{ $mois_labels[$key] }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-2 modern-field">
                        <label class="form-label">Année</label>
                        <select id="select_annee" class="form-select">
                            @php $currentYear = date('Y'); @endphp
                            @for($y = 2023; $y <= date('Y'); $y++)
                                <option value="{{ $y }}" {{ $y == $currentYear ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="w-100">
                            <div id="tabs_container" class="modern-presta-tabs" style="display:none; margin-bottom:0.75rem;">
                                <ul id="tabs_list" class="nav nav-tabs"></ul>
                            </div>
                            <button id="btn_afficher_bordereau" class="btn modern-presta-btn">Afficher</button>
                        </div>
                    </div>
                </div>

                <div id="result_bordereau" class="modern-presta-result">Sélectionnez un prestataire, un mois et une année, puis cliquez sur Afficher.</div>
            </div>
        </div>
    </div>
</div>
<div id="div_retour" class="col-12"></div>

<script src="{{config('app.url')}}public/thm/assets/js/forms-selects.js"></script>


<script>
    (function(){
        const selectPresta = document.getElementById('select_presta');
        const tabsContainer = document.getElementById('tabs_container');
        const tabsList = document.getElementById('tabs_list');
        const btnAfficher = document.getElementById('btn_afficher_bordereau');
        let selectedType = '';

        if (window.jQuery && $.ajaxPrefilter) {
            $.ajaxPrefilter(function(options, originalOptions){
                if (!String(options.url || '').includes('valider_imprimer_facturation_mensuelle')) {
                    return;
                }

                const selectedData = {
                    codpresta: document.getElementById('codpresta_facturation_selectionne')?.value || selectPresta.value,
                    type_de_facturation: document.getElementById('type_facturation_selectionne')?.value || selectedType
                };
                const requestData = originalOptions.data || options.data || {};
                const payload = new URLSearchParams(
                    typeof requestData === 'string'
                        ? requestData
                        : (requestData instanceof URLSearchParams ? requestData.toString() : $.param(requestData))
                );
                Object.entries(selectedData).forEach(([key, value]) => payload.set(key, value));
                options.data = payload.toString();
                options.processData = true;
            });
        }

        if (window.jQuery && $.fn.select2) {
            $('#select_presta').select2({
                placeholder: '-- Sélectionner --',
                allowClear: true,
                width: '100%',
                language: {
                    noResults: function() { return 'Aucun prestataire trouvé'; },
                    searching: function() { return 'Recherche...'; }
                }
            });
        }

        function renderTabsForPresta(codpresta, codtypets){
            tabsList.innerHTML = '';
            const last = codpresta ? codpresta.trim().slice(-1).toUpperCase() : '';
            const isPharm = (last === 'P' || String(codtypets) === '5');
            if(isPharm){
                addTab('bon_complementaires', "Complémentaires");
                addTab('bon_non_complementaires', "Non complémentaires");
                selectedType = 'bon_complementaires';
            } else {
                addTab('facturation_externe', "Actes externes");
                addTab('facturation_interne', "Actes internes");
                selectedType = 'facturation_externe';
            }
            tabsContainer.style.display = '';
        }

        function addTab(value, label){
            const li = document.createElement('li');
            li.className = 'nav-item';
            li.innerHTML = `<a href="#" class="nav-link" data-value="${value}">${label}</a>`;
            tabsList.appendChild(li);
            li.querySelector('a').addEventListener('click', function(e){
                e.preventDefault();
                Array.from(tabsList.querySelectorAll('a')).forEach(a=>a.classList.remove('active'));
                this.classList.add('active');
                selectedType = this.getAttribute('data-value');
            });
        }

        function refreshTabsFromSelection(){
            const opt = selectPresta.options[selectPresta.selectedIndex];
            const codpresta = selectPresta.value;
            const codtypets = opt ? opt.dataset.codtypets : '';
            if(!codpresta){
                tabsContainer.style.display='none';
                tabsList.innerHTML='';
                selectedType = '';
                return;
            }
            renderTabsForPresta(codpresta, codtypets);
            const first = tabsList.querySelector('a');
            if(first){ first.classList.add('active'); }
        }

        selectPresta.addEventListener('change', refreshTabsFromSelection);
        if (window.jQuery && $.fn.select2) {
            $('#select_presta').on('select2:select select2:clear select2:unselect', refreshTabsFromSelection);
        }
        if (selectPresta.value) {
            refreshTabsFromSelection();
        }

        btnAfficher.addEventListener('click', function(){
            const codpresta = selectPresta.value;
            if(!codpresta){ alert('Sélectionnez un prestataire'); return; }
            const mois = document.getElementById('select_mois').value;
            const annee = document.getElementById('select_annee').value;
            const type = selectedType || '';
            const url = '{{ url('affiche_donnees_facturation_mensuelle') }}';
            const data = new URLSearchParams();
            data.append('_token', '{{ csrf_token() }}');
            data.append('codpresta', codpresta);
            data.append('mois', mois);
            data.append('annee', annee);
            data.append('type_de_facturation', type);

            document.getElementById('result_bordereau').innerHTML = 'Chargement...';
            fetch(url, { method: 'POST', body: data, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r=>r.text())
                .then(html=>{ document.getElementById('result_bordereau').innerHTML = html; })
                .catch(e=>{ document.getElementById('result_bordereau').innerHTML = 'Erreur'; console.error(e); });
        });

        window.reimprimer_bordereau_facture = function(id_facture) {
            const n = (id_facture || document.getElementById('premier_numrecep_hidden')?.value || '').toString();
            const target = document.getElementById('numrecep_reprint');
            if (target) {
                target.value = n;
                try { target.focus(); target.select(); } catch (e) {}
            }
            if (n) {
                const url = '{{ url('facturation/bordereau/pdf/numrecep') }}/' + encodeURIComponent(n);
                window.open(url, '_blank');
            } else {
                alert('Numéro de sinistre (numrecep) non disponible.');
            }
        };

        window.reimprimer_bordereau_par_numrecep = function() {
            const num = (document.getElementById('numrecep_reprint') || {}).value || '';
            if (!num) {
                alert('Veuillez saisir un N° de sinistre (numrecep).');
                return;
            }
            const url = '{{ url('facturation/bordereau/pdf/numrecep') }}/' + encodeURIComponent(num);
            window.open(url, '_blank');
        };
    })();
</script>

