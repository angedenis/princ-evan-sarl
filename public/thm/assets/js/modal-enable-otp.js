"use strict";

document.addEventListener("DOMContentLoaded", function() {
    var phoneNumber = document.querySelector(".phone-number-otp-mask");
    if (typeof Cleave !== "undefined" && phoneNumber) {
        new Cleave(phoneNumber, {
            phone: true,
            phoneRegionCode: "US"
        });
    }

    var form = document.getElementById("enableOTPForm");
    if (!form) {
        return;
    }

    FormValidation.formValidation(form, {
        fields: {
            modalEnableOTPPhone: {
                validators: {
                    notEmpty: { message: "Please enter your mobile number" }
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
        },
        init: function(validation) {
            validation.on("plugins.message.placed", function(event) {
                if (event.element.parentElement.classList.contains("input-group")) {
                    event.element.parentElement.insertAdjacentElement("afterend", event.messageElement);
                }
            });
        }
    });
});
