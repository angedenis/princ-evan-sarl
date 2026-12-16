/**
 * Effets globaux pour les modals
 * - Effet flou en arrière-plan lors de l'ouverture des modals
 * - Spinner de chargement moderne
 */

(function() {
    'use strict';

    // Initialisation au chargement du DOM
    $(document).ready(function() {
        // Créer l'overlay flou s'il n'existe pas déjà
        if ($('#modal-blur-overlay').length === 0) {
            $('body').append('<div id="modal-blur-overlay"></div>');
        }

        // Gestion de l'affichage de l'overlay lors de l'ouverture des modals
        $(document).on('show.bs.modal', '.modal', function() {
            $('#modal-blur-overlay').fadeIn(200);
        });

        // Gestion du masquage de l'overlay lors de la fermeture des modals
        $(document).on('hidden.bs.modal', '.modal', function() {
            // Vérifier si d'autres modals sont encore ouverts
            setTimeout(function() {
                if ($('.modal.show').length === 0) {
                    $('#modal-blur-overlay').fadeOut(200);
                }
            }, 50);
        });

        // Remplacer tous les loaders d'images par des spinners
        replaceImageLoadersWithSpinner();
    });

    /**
     * Remplace les loaders d'images par des spinners Bootstrap
     */
    function replaceImageLoadersWithSpinner() {
        // Remplacer dans #loader_logo si présent
        if ($('#loader_logo').length) {
            $('#loader_logo').html(getSpinnerHTML());
        }
    }

    /**
     * Retourne le HTML d'un spinner Bootstrap
     */
    function getSpinnerHTML(size = '3rem', color = 'primary') {
        return '<div class="spinner-border text-' + color + '" role="status" style="width:' + size + ';height:' + size + ';"><span class="visually-hidden">Chargement...</span></div>';
    }

    /**
     * Affiche un spinner de chargement dans un élément
     * @param {string} selector - Sélecteur jQuery de l'élément
     * @param {string} size - Taille du spinner (défaut: 3rem)
     * @param {string} color - Couleur du spinner (défaut: primary)
     */
    window.showSpinnerLoader = function(selector, size, color) {
        size = size || '3rem';
        color = color || 'primary';
        var spinnerContainer = '<div class="spinner-loader-container" style="display:flex;justify-content:center;align-items:center;min-height:200px;width:100%;">' +
                              getSpinnerHTML(size, color) +
                              '</div>';
        $(selector).html(spinnerContainer);
    };

    /**
     * Affiche l'overlay flou manuellement
     */
    window.showModalBlurOverlay = function() {
        $('#modal-blur-overlay').fadeIn(200);
    };

    /**
     * Masque l'overlay flou manuellement
     */
    window.hideModalBlurOverlay = function() {
        $('#modal-blur-overlay').fadeOut(200);
    };

})();
