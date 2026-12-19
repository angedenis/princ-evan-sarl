"use strict";

$(function() {
    $(".select2").each(function() {
        var element = $(this);
        element.wrap('<div class="position-relative"></div>').select2({
            placeholder: "Select value",
            dropdownParent: element.parent()
        });
    });
});

document.addEventListener("DOMContentLoaded", function() {
    var taxId = document.querySelector(".modal-edit-tax-id");
    var phoneNumber = document.querySelector(".phone-number-mask");

    if (typeof Cleave !== "undefined" && taxId) {
        new Cleave(taxId, {
            prefix: "TIN",
            blocks: [3, 3, 3, 4],
            uppercase: true
        });
    }

    if (typeof Cleave !== "undefined" && phoneNumber) {
        new Cleave(phoneNumber, {
            phone: true,
            phoneRegionCode: "US"
        });
    }

    var form = document.getElementById("editUserForm");
    if (!form) {
        return;
    }

    FormValidation.formValidation(form, {
        fields: {
            modalEditUserFirstName: {
                validators: {
                    notEmpty: { message: "Please enter your first name" },
                    regexp: {
                        regexp: /^[a-zA-Zs]+$/,
                        message: "The first name can only consist of alphabetical"
                    }
                }
            },
            modalEditUserLastName: {
                validators: {
                    notEmpty: { message: "Please enter your last name" },
                    regexp: {
                        regexp: /^[a-zA-Zs]+$/,
                        message: "The last name can only consist of alphabetical"
                    }
                }
            },
            modalEditUserName: {
                validators: {
                    notEmpty: { message: "Please enter your username" },
                    stringLength: {
                        min: 6,
                        max: 30,
                        message: "The name must be more than 6 and less than 30 characters long"
                    },
                    regexp: {
                        regexp: /^[a-zA-Z0-9 ]+$/,
                        message: "The name can only consist of alphabetical, number and space"
                    }
                }
            }
        },
        plugins: {
            trigger: new FormValidation.plugins.Trigger(),
            bootstrap5: new FormValidation.plugins.Bootstrap5({
                eleValidClass: "",
                rowSelector: ".col-12"
            }),
            submitButton: new FormValidation.plugins.SubmitButton(),
            autoFocus: new FormValidation.plugins.AutoFocus()
        }
    });
});
