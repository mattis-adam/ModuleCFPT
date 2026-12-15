/**
 * Fichier checkout.js
 *
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.1.0
 * Description : Contrôle du formulaire de paiement dans le navigateur, avant l'envoi au serveur
 * Date : 23.11.2026
 */

/**
 * Fonction validateCardForm
 *
 * Fonction pour contrôler la saisie de la carte de crédit avant l'envoi.
 *
 * @param {string} cardNumber Numéro de carte saisi
 * @param {string} month Mois d'expiration saisi
 * @param {string} year Année d'expiration saisie
 * @param {string} cvv Code de sécurité saisi
 *
 * @return {Array} [true, ""] si la saisie est acceptée, sinon [false, message]
 */
function validateCardForm(cardNumber, month, year, cvv) {
    // Vérification que les champs sont remplis
    if (cardNumber === "" || month === "" || year === "" || cvv === "") {
        return [false, "Champs non remplis correctement"];
    }

    // Vérification du numéro de carte
    if (cardNumber.length !== 16) {
        return [false, "Carte invalide"];
    }

    // Vérification du mois d'expiration
    if (Number(month) <= 1 || Number(month) > 12) {
        return [false, "Date d'expiration invalide"];
    }

    // Vérification du CVV
    if (cvv.length !== 3) {
        return [false, "CVV invalide"];
    }

    return [true, ""];
}

// Branchement du contrôle sur le formulaire de paiement
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("paymentForm");
    const message = document.getElementById("paymentFormError");

    if (form === null || message === null) {
        return;
    }

    form.addEventListener("submit", function (event) {
        const result = validateCardForm(
            document.getElementById("cardNumber").value,
            document.getElementById("expirationDateMM").value,
            document.getElementById("expirationDateYY").value,
            document.getElementById("cvv").value
        );

        if (!result[0]) {
            // La saisie est refusée : le formulaire n'est pas envoyé au serveur
            event.preventDefault();
            message.textContent = result[1];
            message.classList.remove("d-none");
        } else {
            message.classList.add("d-none");
        }
    });
});
