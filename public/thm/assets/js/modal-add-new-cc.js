"use strict";

document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("addNewCCModal");
    const form = document.getElementById("addNewCCForm");
    if (!modal || !form) return;

    const cardNumber = document.querySelector(".credit-card-mask");
    const expiryDate = document.querySelector(".expiry-date-mask");
    const cvvCode = document.querySelector(".cvv-code-mask");
    const resetButton = document.querySelector(".btn-reset");
    let cardMask;

    modal.addEventListener("show.bs.modal", function () {
        if (!cardNumber) return;
        cardMask = new Cleave(cardNumber, {
            creditCard: true,
            onCreditCardTypeChanged: function (type) {
                const cardType = document.querySelector(".card-type");
                if (!cardType) return;
                cardType.innerHTML = type && type !== "unknown"
                    ? '<img src="' + assetsPath + "img/icons/payments/" + type + '-cc.png" class="cc-icon-image" height="28"/>'
                    : "";
            }
        });
    });

    if (expiryDate) new Cleave(expiryDate, { date: true, delimiter: "/", datePattern: ["m", "y"] });
    if (cvvCode) new Cleave(cvvCode, { numeral: true, numeralPositiveOnly: true });

    FormValidation.formValidation(form, {
        fields: {
            modalAddCard: {
                validators: {
                    notEmpty: { message: "Please enter your credit card number" }
                }
            }
        },
        plugins: {
            trigger: new FormValidation.plugins.Trigger(),
            bootstrap5: new FormValidation.plugins.Bootstrap5({ eleValidClass: "", rowSelector: ".col-12" }),
            submitButton: new FormValidation.plugins.SubmitButton(),
            autoFocus: new FormValidation.plugins.AutoFocus()
        },
        init: function (instance) {
            instance.on("plugins.message.placed", function (event) {
                if (event.element.parentElement.classList.contains("input-group")) {
                    event.element.parentElement.insertAdjacentElement("afterend", event.messageElement);
                }
            });
        }
    }).on("plugins.message.displayed", function (event) {
        if (event.element.parentElement.classList.contains("input-group")) {
            event.element.parentElement.insertAdjacentElement("afterend", event.messageElement.parentElement);
        }
    });

    if (resetButton) {
        resetButton.addEventListener("click", function () {
            const cardType = document.querySelector(".card-type");
            if (cardType) cardType.innerHTML = "";
            if (cardMask) cardMask.destroy();
        });
    }
});