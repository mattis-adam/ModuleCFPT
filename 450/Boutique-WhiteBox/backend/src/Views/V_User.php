<?php

/**
 * Page V_User.php
 * 
 * Projet : TPI - Parankoka
 * @author : Bob Eponge
 * @version : 1.0.0
 * Description : Page de finalisation de commande
 * Date : 29.04.2024
 */


$error = "";
$success = "";

if (isset($args['modePrivateSales'])) {
    $modePrivateSales = $args['modePrivateSales'];
} else {
    $modePrivateSales = false;
}
if (isset($args['userData'])) {
    $userData = $args['userData'];
}
if (isset($args['purchaseHistory'])) {
    $purchaseHistory = $args['purchaseHistory'];
}
if (isset($args['privateSales'])) {
    $privateSales = $args['privateSales'];
}
if (isset($args["error"])) {
    $error = $args["error"];
}
if (isset($args["success"])) {
    $success = $args["success"];
}
if (isset($args["msgError"])) {
    $msgError = $args["msgError"];
}

?>

<!-- Importation du header -->
<?php include 'V_Header.php' ?>

<main>
    <div class="boorder border-dark m-5 d-flex flex-column justify-content-center align-items-center">
        <img class="d-block rounded-circle" style="height: 10rem; width: 10rem;" src="data:image/jpeg;base64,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" alt="...">
    </div>
    <div class="m-5 d-flex flex-column justify-content-center align-items-center fs-5 text-center">
        <!-- Insérer ici l'objet en cours d'achat -->
        <p><?= $userData->email ?></p>
    </div>
    <div class="m-5 d-flex flex-column justify-content-center align-items-center fs-5 text-center">
        <ul class="nav nav-underline">
            <li class="nav-item">
                <a class="nav-link" onclick="navUser(this)" href="/user">Achats</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" onclick="navUser(this)" href="/private_sales">Vente privées</a>
            </li>
        </ul>
    </div>
    <hr>
    <?php
    if (!$modePrivateSales) {
    ?>
        <p class="text-center fs-1 fw-bold m-4">Historique de vos achats</p>
        <?php
        if (count($purchaseHistory) > 0) {
        ?>
            <div class="table-responsive p-5">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Article</th>
                            <th scope="col">Prix</th>
                            <th scope="col">Etat</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($purchaseHistory as $purchase) {
                        ?>
                            <tr>
                                <th scope="row">
                                    <?php
                                    $date = new DateTime($purchase->datePurchase);
                                    echo $date->format('d/m/Y');
                                    ?>
                                </th>
                                <td><?= $purchase->title ?></td>
                                <td><?= $purchase->pricePurchase ?> CHF</td>
                                <td>
                                    <?php
                                    if ($purchase->deliver == 0) {
                                        $date = new DateTime($purchase->datePurchase);
                                        $date->add(new DateInterval('P2D'));
                                        echo "Livraison prévue le " . $date->format('d/m/Y');
                                    } else {
                                        $date = new DateTime($purchase->dateDelivered);
                                        echo "Livré le " . $date->format('d/m/Y');
                                    }
                                    ?>
                                </td>
                                <td class="fs-5" id="action1" style="width: 15%;">
                                    <?php
                                    if ($purchase->noted == 0) {
                                        if ($purchase->deliver == 0) {
                                    ?>
                                            <button class="btn text-success border border-success" data-bs-toggle="modal" data-bs-target="#livreModal" onclick="setIdPurchaseForModalDeliver(<?= $purchase->idPurchase ?>)">Valider la livraison ?</button>
                                        <?php
                                        } else {
                                        ?>
                                            <button class="btn text-info border border-info" data-bs-toggle="modal" data-bs-target="#notezModal" onclick="setIdPurchaseForModalNoted(<?= $purchase->idPurchase ?>)">Merci de noter votre achat ici.</button>
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <div class="d-flex">
                                            <?php
                                            if ($purchase->note > 0) {
                                                for ($i = 0; $i < $purchase->note; $i++) {
                                            ?>
                                                    <i class="bi bi-star-fill text-warning m-1"></i>
                                                <?php
                                                }
                                            } else {
                                                ?>
                                                <button class="btn text-info border border-info" data-bs-toggle="modal" data-bs-target="#notezModal" onclick="setIdPurchaseForModalNoted(<?= $purchase->idPurchase ?>)">Merci de noter votre achat ici.</button>
                                            <?php
                                            }

                                            ?>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        <?php
        } else {
        ?>
            <div class="alert alert-info alert-dismissible fade show text-center m-5" role="alert">
                <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Vous n'avez pas encore effectué d'achat</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php
        }
        ?>
        <?php
    } else {
        if ($error) {
        ?>
            <div class="alert alert-warning alert-dismissible fade show text-center m-5" role="alert">
                <strong><i class="bi bi-exclamation-triangle-fill me-2"></i><?= $msgError ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php
        } elseif ($success) {
        ?>
            <div class="alert alert-success alert-dismissible fade show text-center m-5" role="alert">
                <strong><i class="bi bi-check-circle-fill me-2"></i><?= $msgSuccess ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php
        }
        ?>
        <p class="text-center fs-1 fw-bold m-4">Vente privées</p>
        <div class="d-flex justify-content-center">
            <button class="btn btn-outline-dark m-3" data-bs-toggle="modal" data-bs-target="#codeModal">Ajouter un code</button>
        </div>
        <div class="d-flex justify-content-center flex-wrap mb-5">
            <?php
            if (isset($args['privateSales'])) {
                if (count($privateSales) > 0) {
                    foreach ($privateSales as $privateSale) {
            ?>
                        <div class="card m-3" style="width: 23rem;">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-3" style="height: 15%;">
                                    <h5 class="card-title"><?= $privateSale->title ?></h5>
                                </div>
                                <div class="mb-3" style="height: 55%;">
                                    <p class="card-text">
                                        <?php
                                        $dateTime = new DateTime($privateSale->startDateTime);
                                        echo "La vente commence à " . date_format($dateTime, 'H:i') . " le " . date_format($dateTime, 'd/m/Y') . ".<br>";
                                        ?>
                                    </p>
                                </div>
                                <div class="d-flex justify-content-around" style="height: 30%;">
                                    <?php
                                    // Si la vente est accessible au moment indiqué (startDateTime) on affiche le bouton pour y accéder sinnon on affiche un message il reste x jours x heures x minutes avant le début de la vente
                                    if ($privateSale->startDateTime <= date("Y-m-d H:i:s")) {
                                    ?>
                                        <a href="/article/<?= $privateSale->idObject ?>" style="width: 80%;" class="text-white me-1 btn btn-primary">Détails</a>
                                        <a href="/checkout/<?= $privateSale->idObject ?>" style="width: 80%;" class="text-white ms-1 btn btn-info">Lien vers la vente</a>
                                    <?php
                                    } else {
                                        $dateTime = new DateTime($privateSale->startDateTime);
                                        $now = new DateTime();
                                        $interval = $dateTime->diff($now);
                                        echo "<a href='/article/" . $privateSale->idObject . "' class='text-primary text-decoration-none'>La vente est fermée et sera ouverte à la date prévue. (Cliqué pour voir plus)</a>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                } else {
                    ?>
                    <div class="alert alert-info alert-dismissible fade show text-center m-5" role="alert">
                        <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Vous n'avez pas encore de code de vente privée</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    <?php
    }
    ?>
</main>

<!-- Modal pour valider la livraison -->
<div class="modal fade" id="livreModal" tabindex="-1" aria-labelledby="livreModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <i class="bi bi-truck me-2"></i>
                <h5 class="modal-title" id="livreModalLabel">Livré ?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Confirmez-vous la livraison de votre article le <?= date("d/m/Y") ?> ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <a type="button" class="btn btn-primary">Confirmer</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour noter la livraison -->
<div class="modal fade" id="notezModal" tabindex="-1" aria-labelledby="notezModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <i class="bi bi-stars me-2"></i>
                <h5 class="modal-title" id="notezModalLabel">Notez votre achat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Sur une échelle de 1 à 5, notez votre achat.</p>
                <input type="hidden" id="idPurchase" value="">
                <button class="btn text-warning" id="star1" onclick="changeStarDesign(this)"><i class="bi bi-star"></i></button>
                <button class="btn text-warning" id="star2" onclick="cha
                ngeStarDesign(this)"><i class="bi bi-star"></i></button>
                <button class="btn text-warning" id="star3" onclick="changeStarDesign(this)"><i class="bi bi-star"></i></button>
                <button class="btn text-warning" id="star4" onclick="changeStarDesign(this)"><i class="bi bi-star"></i></button>
                <button class="btn text-warning" id="star5" onclick="changeStarDesign(this)"><i class="bi bi-star"></i></button>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <a type="button" class="btn btn-primary" onclick="setNoteOfProduct(this)">Confirmer</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour ajouter une vente privée -->
<div class="modal fade" id="codeModal" tabindex="-1" aria-labelledby="codeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <i class="bi bi-unlock-fill me-2"></i>
                <h5 class="modal-title" id="codeModalLabel">Ajouter un code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="/addCodePrivateSales" method="post">
                    <div class="mb-3">
                        <label for="code" class="form-label">Code</label>
                        <input type="text" name="codePrivateSales" class="form-control" id="code" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <a type="button" class="btn btn-primary" onclick="addCodePrivateSales()">Confirmer</a>
            </div>
        </div>
    </div>
</div>

<script>
    function navUser(element) {
        let navs = document.querySelectorAll('.nav-link');
        navs.forEach(nav => {
            nav.classList.remove('active');
        });
        element.classList.add('active');
    }

    function changeStarDesign(element) {
        let stars = document.querySelectorAll('.btn.text-warning');
        stars.forEach(star => {
            star.innerHTML = '<i class="bi bi-star"></i>';
        });
        let index = Array.from(stars).indexOf(element);
        for (let i = 0; i <= index; i++) {
            stars[i].innerHTML = '<i class="bi bi-star-fill"></i>';
        }
    }

    function setIdPurchaseForModalDeliver(id) {
        let link = document.querySelector('#livreModal .modal-footer a');
        link.href = '/purchaseDelivered/' + id;
    }

    function setIdPurchaseForModalNoted(id) {
        let link = document.querySelector('#notezModal .modal-footer a');
        link.href = '/purchaseNoted/' + id;
    }

    function setNoteOfProduct() {
        let star1 = document.getElementById('star1');
        let star2 = document.getElementById('star2');
        let star3 = document.getElementById('star3');
        let star4 = document.getElementById('star4');
        let star5 = document.getElementById('star5');

        let stars = [star1, star2, star3, star4, star5];

        stars = stars.filter(star => star.innerHTML.includes('bi-star-fill'));

        let link = document.querySelector('#notezModal .modal-footer a');

        if (stars.length !== 0) {
            link.href += "_" + stars.length;
        }
    }

    function addCodePrivateSales() {
        let form = document.querySelector('#codeModal form');
        form.submit();
        let tbx = document.querySelector('#codeModal input');
        tbx.value = "";
    }
</script>

<!-- Importation du footer -->
<?php include 'V_Footer.php' ?>