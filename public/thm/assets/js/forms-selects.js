"use strict";
function initializeFormSelects(context) {
    var $context = context ? $(context) : $(document);
    var selectPickers = $context.find("select.selectpicker").addBack("select.selectpicker");
    var selects = $context.find("select.select2").addBack("select.select2");
    var iconSelects = $context.find("select.select2-icons").addBack("select.select2-icons");

    function iconTemplate(option) {
        return option.id ? "<i class='" + $(option.element).data("icon") + " me-2'></i>" + option.text : option.text;
    }

    function initializeSelect2($select, options) {
        if ($select.data("select2")) {
            return;
        }

        $select.removeClass("select2-hidden-accessible").removeAttr("data-select2-id aria-hidden");
        if ($select.attr("tabindex") === "-1") {
            $select.removeAttr("tabindex");
        }

        if (!$select.parent().hasClass("position-relative")) {
            $select.wrap('<div class="position-relative"></div>');
        }

        var $modal = $select.closest(".modal");
        options.dropdownParent = $modal.length ? $modal : $select.parent();
        $select.select2(options);
    }

    if (selectPickers.length) {
        selectPickers.selectpicker();
    }

    selects.each(function() {
        initializeSelect2($(this), {
            placeholder: "Select value",
            minimumResultsForSearch: 0,
            width: "100%",
            language: {
                noResults: function() {
                    return "Aucun résultat";
                },
                searching: function() {
                    return "Recherche...";
                }
            }
        });
    });

    iconSelects.each(function() {
        initializeSelect2($(this), {
            templateResult: iconTemplate,
            templateSelection: iconTemplate,
            escapeMarkup: function(markup) {
                return markup;
            },
            minimumResultsForSearch: 0,
            width: "100%"
        });
    });
}

$(function() {
    initializeFormSelects(document);
});