<?php

/**
 * Page V_Checkout.php
 * 
 * Projet : TPI - Parankoka
 * @author : Bob Eponge
 * @version : 1.0.0
 * Description : Page de finalisation de commande
 * Date : 29.04.2024
 */

 use Core\Functions;

$error = false;

if (isset($args["object"])) {
    $object = $args["object"];
}
if (isset($args["error"])) {
    $error = $args["error"];
}
if (isset($args["msgError"])) {
    $msgError = $args["msgError"];
}
?>

<!-- Importation du header -->
<?php include 'V_Header.php' ?>

<main>
    <?php
    if ($error) {
    ?>
        <div class="m-5 d-flex flex-column justify-content-center align-items-center">
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong><i class="bi bi-exclamation-triangle-fill"></i><?= $msgError ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <div>
    <?php
        }
            ?>
            <div class="m-5 d-flex flex-column justify-content-center align-items-center">
                <h1>Récapitulatif de commande</h1>
            </div>
            <div class="m-5 d-flex flex-column justify-content-center align-items-center fs-5 text-center">
                <!-- Insérer ici l'objet en cours d'achat -->
                <p>Objet en cours d'achat : <?= $object->title ?></p>
            </div>
            <div class="m-5 d-flex flex-column justify-content-center align-items-center fs-5 text-center">
                <!-- Insérer ici le moyen de paiement simulé -->
                <p>Moyen de paiement : Carte bancaire</p>
            </div>
            <div class="m-5 d-flex flex-column justify-content-center align-items-center">
                <button class="btn btn-outline-info mb-5" style="height: 50px;" data-bs-toggle="modal" data-bs-target="#paymentModal">Payer</button>
                <div style="width: 50%; text-align: justify;" class="card border-dark fs-5 text-center pt-2 ps-2 pe-2 d-flex flex-row  justify-content-around align-items-center flex-wrap" id="hourglass">
                    <p class="fs-5"><i class="bi bi-currency-dollar text-dark me-2 fw-bold"></i><?= Functions::calculatePrice($object->basicPrice, $object->totalStock, $object->remainingStock) ?> CHF</p>
                </div>
            </div>
</main>

<!-- Modal pour le système de paiement -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentModalLabel">Paiement sécurisé</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Formulaire pour les coordonnées bancaires -->
                <form id="paymentForm" method="post" action="/checkout/<?= $object->idObject ?>">
                    <!-- Message du contrôle fait dans le navigateur (js/checkout.js) -->
                    <div id="paymentFormError" class="alert alert-warning d-none" role="alert"></div>
                    <div class="mb-3">
                        <label for="cardNumber" class="form-label">Numéro de carte</label>
                        <input name="cardNumber" type="number" class="form-control" id="cardNumber" placeholder="XXXX XXXX XXXX XXXX">
                    </div>
                    <div class="mb-3">
                        <label for="expirationDate" class="form-label">Date d'expiration</label>
                        <div class="d-flex justify-content-center align-items-center">
                            <input name="MM" type="number" class="form-control me-3" id="expirationDateMM" placeholder="MM" min="1" max="12">
                            /
                            <input name="YYYY" type="number" class="form-control ms-3" id="expirationDateYY" placeholder="YYYY" min="2024" max="2034">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="cvv" class="form-label">CVV</label>
                        <input name="cvv" type="number" class="form-control" id="cvv" placeholder="XXX" min="100" max="999">
                    </div>
                    <button type="submit" class="btn btn-primary">Payer</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Contrôle du formulaire de paiement dans le navigateur -->
<script src="/js/checkout.js"></script>

<!-- Importation du footer -->
<?php include 'V_Footer.php' ?>