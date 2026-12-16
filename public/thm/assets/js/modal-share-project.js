"use strict";

$(function () {
    const modal = document.getElementById("shareProject");
    if (!modal) return;

    const select = $(".share-project-select");
    modal.addEventListener("show.bs.modal", function () {
        function formatOption(option) {
            return option.id
                ? '<div class="d-flex align-items-center"><div class="avatar avatar-xs me-2 d-flex"><img src="' +
                    assetsPath + $(option.element).data("image") +
                    '" class="rounded-circle"></div><div class="name">' +
                    $(option.element).data("name") + "</div></div>"
                : option.text;
        }

        if (select.length) {
            select.wrap('<div class="position-relative"></div>').select2({
                dropdownParent: modal,
                templateResult: formatOption,
                templateSelection: formatOption,
                placeholder: "Add Project Members",
                escapeMarkup: function (markup) { return markup; }
            });
        }
    });
});