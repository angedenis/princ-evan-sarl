{{-- Thème des résultats affichés dans les onglets « Factures des sociétés » (limité à #page_factures_societes) --}}
<style>
    #page_factures_societes #div_retour .badge.bg-label-primary { padding: 0; background: transparent !important; color: #20232a !important; font-size: .85rem; font-weight: 600; box-shadow: none; }
    #page_factures_societes #div_retour .text-primary { color: #b3141a !important; }
    #page_factures_societes #div_retour .nav-pills .nav-link { color: #4a505b; }
    #page_factures_societes #div_retour .nav-pills .nav-link.active { background: #d71920 !important; color: #fff !important; box-shadow: none; }
    #page_factures_societes #div_retour .col-lg-10 { flex: 0 0 100%; width: 100%; max-width: 100%; }
    #page_factures_societes #div_retour thead, #page_factures_societes #div_retour thead th { background: #d71920 !important; color: #fff !important; }
    #page_factures_societes #div_retour thead th { font-size: .74rem; white-space: nowrap; }
    #page_factures_societes #div_retour tbody td { padding-top: 8px; padding-bottom: 8px; }
    #page_factures_societes #div_retour table .btn-icon { width: 32px; height: 32px; box-shadow: none !important; }
    #page_factures_societes #div_retour table td:first-child { white-space: nowrap; }
    #page_factures_societes #div_retour > .container-fluid { padding-right: 24px !important; padding-left: 24px !important; }
    #page_factures_societes #div_retour > .container-fluid > .row > [class*="col-"] { padding-right: 0; padding-left: 0; }

    /* Onglets internes : créer une facture / tarification de base */
    #page_factures_societes .fs-carte { overflow: visible; }
    #page_factures_societes .fs-onglets { display: flex; gap: 4px; margin: 0; padding: 0 22px; overflow-x: auto; border-bottom: 1px solid #e5e7eb; list-style: none; }
    #page_factures_societes .fs-onglet { display: inline-flex; align-items: center; gap: 8px; min-height: 50px; padding: 0 14px; border: 0; border-bottom: 3px solid transparent; background: transparent; color: #4a505b; font-size: .86rem; font-weight: 700; white-space: nowrap; }
    #page_factures_societes .fs-onglet:hover { color: #20232a; }
    #page_factures_societes .fs-onglet:focus-visible { outline: 2px solid #d71920; outline-offset: -3px; }
    #page_factures_societes .fs-onglet.active { border-bottom-color: #d71920; color: #d71920; }
    #page_factures_societes .fs-contenu { padding: 22px; border-radius: 0 0 18px 18px; background: #fff; box-shadow: none; }

    #page_factures_societes .fs-recap { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px 36px; padding-bottom: 18px; }
    #page_factures_societes .fs-recap-total small { display: block; color: #666d78; font-size: .78rem; font-weight: 600; }
    #page_factures_societes .fs-recap-total strong { font-size: 1.9rem; font-weight: 800; line-height: 1.2; font-variant-numeric: tabular-nums; }
    #page_factures_societes .fs-recap-total strong span { color: #666d78; font-size: .9rem; font-weight: 700; }
    #page_factures_societes .fs-recap-detail { display: flex; flex-wrap: wrap; gap: 12px 32px; margin: 0; }
    #page_factures_societes .fs-recap-detail dt { color: #666d78; font-size: .76rem; font-weight: 600; }
    #page_factures_societes .fs-recap-detail dd { margin: 2px 0 0; font-size: 1.02rem; font-weight: 700; text-align: right; font-variant-numeric: tabular-nums; }
    #page_factures_societes .fs-validation { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px; padding: 16px; border-radius: 12px; background: #f6f7f9; }
    #page_factures_societes .fs-validation .rg-field { flex: 0 1 320px; }
    #page_factures_societes .fs-note { padding: 12px 16px; border-radius: 10px; background: #fff7e6; color: #7a4b00; font-size: .82rem; }
    #page_factures_societes .fs-outils { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin: 22px 0 12px; }
    #page_factures_societes .fs-outils .form-control { flex: 0 1 300px; width: auto; }
    #page_factures_societes .fs-filtres { display: flex; flex-wrap: wrap; gap: 6px; }
    #page_factures_societes .fs-filtre { min-height: 40px; padding: 0 14px; border: 0; border-radius: 999px; background: #f1f2f4; color: #4a505b; font-size: .8rem; font-weight: 700; }
    #page_factures_societes .fs-filtre b { margin-left: 4px; font-weight: 600; }
    #page_factures_societes .fs-filtre.active { background: #20232a; color: #fff; }
    #page_factures_societes .fs-filtre:focus-visible { outline: 2px solid #d71920; outline-offset: 2px; }
    #page_factures_societes #tableau_facture tbody tr.fs-retire td, #page_factures_societes #tableau_facture tbody tr.fs-retire strong { color: #b3141a; }
    #page_factures_societes #div_retour #tableau_facture th { padding: 14px 16px; }
    #page_factures_societes #div_retour #tableau_facture tbody td { padding: 14px 16px; }
    #page_factures_societes .fs-aucun { padding: 28px; color: #666d78; font-size: .84rem; text-align: center; }
    #page_factures_societes .fs-aucun[hidden] { display: none; }

    #page_factures_societes .fs-intro h3 { margin: 0 0 4px; font-size: 1rem; font-weight: 800; }
    #page_factures_societes .fs-intro p { max-width: 70ch; margin: 0 0 16px; color: #666d78; font-size: .84rem; line-height: 1.5; }
    #page_factures_societes .fs-tarif { display: inline-block; width: 150px; text-align: right; font-variant-numeric: tabular-nums; }
    #page_factures_societes .fs-ecart { min-width: 90px; }
    #page_factures_societes .fs-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 12px 18px; margin-top: 16px; }
    #page_factures_societes .fs-actions span { color: #666d78; font-size: .82rem; }
    @media (max-width: 767.98px) {
        #page_factures_societes .fs-contenu { padding: 14px; }
        #page_factures_societes .fs-validation .rg-field, #page_factures_societes .fs-validation .rg-btn, #page_factures_societes .fs-outils .form-control { flex: 1 1 100%; }
    }

    /* Select2 : flèche visible, menu détaché du fond */
    #page_factures_societes .select2-selection--single { position: relative; }
    #page_factures_societes .select2-selection--single .select2-selection__rendered { padding-left: 14px; padding-right: 38px; }
    #page_factures_societes .select2-selection--single .select2-selection__arrow { display: none; }
    #page_factures_societes .select2-selection--single::after { position: absolute; top: 50%; right: 16px; width: 8px; height: 8px; margin-top: -6px; border-right: 2px solid #707783; border-bottom: 2px solid #707783; transform: rotate(45deg); content: ""; pointer-events: none; }
    #page_factures_societes .select2-container--open .select2-selection--single::after { margin-top: -2px; transform: rotate(225deg); }
    #page_factures_societes .select2-dropdown { border: 1px solid #dfe1e5; border-radius: 10px; box-shadow: 0 12px 28px rgba(25, 28, 34, .16); font-size: .84rem; overflow: hidden; }
    #page_factures_societes .select2-search--dropdown .select2-search__field { min-height: 38px; padding: 0 10px; border: 1px solid #dfe1e5; border-radius: 8px; outline: none; }
    #page_factures_societes .select2-search--dropdown .select2-search__field:focus { border-color: #d71920; box-shadow: 0 0 0 3px rgba(215, 25, 32, .11); }
</style>

<script>
    // Select2 des pages « Factures des sociétés » : appelé par la page, puis par chaque résultat qui contient une liste.
    // Placé ici et non dans un fichier externe : pas de dépendance à l'adresse /public/thm/..., absente avec « artisan serve ».
    window.fs_init_select2 = function (portee) {
        $(portee || '#page_factures_societes').find('select.select2').each(function () {
            var $s = $(this);
            if ($s.data('fs-s2')) { return; }
            if ($s.data('select2')) { $s.select2('destroy'); }
            if (!$s.parent().hasClass('position-relative')) { $s.wrap('<div class="position-relative"></div>'); }
            $s.select2({
                width: '100%',
                minimumResultsForSearch: $s.find('option').length > 13 ? 0 : Infinity,
                dropdownParent: $s.parent(),
                language: {
                    noResults: function () { return 'Aucun résultat'; },
                    searching: function () { return 'Recherche...'; }
                }
            }).data('fs-s2', true);
        });
    };
</script>
