"use strict";

$(function () {
    const select2Elements = $(".select2");
    select2Elements.each(function () {
        const element = $(this);
        element.wrap('<div class="position-relative"></div>').select2({
            placeholder: "Select value",
            dropdownParent: element.parent()
        });
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("addNewAddress");
    const form = document.getElementById("addNewAddressForm");
    if (!modal || !form) return;

    modal.addEventListener("show.bs.modal", function () {
        window.Helpers.initCustomOptionCheck();
    });

    FormValidation.formValidation(form, {
        fields: {
            modalAddressFirstName: {
                validators: {
                    notEmpty: { message: "Please enter your first name" },
                    regexp: { regexp: /^[a-zA-Zs]+$/, message: "The first name can only consist of alphabetical" }
                }
            },
            modalAddressLastName: {
                validators: {
                    notEmpty: { message: "Please enter your last name" },
                    regexp: { regexp: /^[a-zA-Zs]+$/, message: "The last name can only consist of alphabetical" }
                }
            }
        },
        plugins: {
            trigger: new FormValidation.plugins.Trigger(),
            bootstrap5: new FormValidation.plugins.Bootstrap5({ eleValidClass: "", rowSelector: ".col-12" }),
            submitButton: new FormValidation.plugins.SubmitButton(),
            autoFocus: new FormValidation.plugins.AutoFocus()
        }
    });
});