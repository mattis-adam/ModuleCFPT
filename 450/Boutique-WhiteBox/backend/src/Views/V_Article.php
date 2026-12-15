<?php

/**
 * Page V_Article.php
 * 
 * Projet : TPI - Parankoka
 * @author : Bob Eponge
 * @version : 1.0.0
 * Description : Page article
 * Date : 25.04.2024
 */

use Core\Functions;

if (isset($args["object"])) {
    $object = $args["object"];
}
if (isset($args["illustrations"])) {
    $illustrations = $args["illustrations"];
}
if (isset($args["otherSales"])) {
    $otherSales = $args["otherSales"];
}

?>

<!-- Importation du header -->
<?php include 'V_Header.php' ?>

<main>
    <div class="m-5 d-flex flex-column justify-content-center align-items-center">
        <h1><?= $object->title ?></h1>
    </div>
    <div class="d-flex flex-column justify-content-center align-items-center">
        <div id="carouselExampleAutoplaying" class="carousel slide w-25" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php
                foreach ($illustrations as $index => $illustration) {
                ?>
                    <div class="carousel-item <?php echo $index == 0 ? "active" : "" ?>">
                        <img src="<?= $illustration->image ?>" class="d-block w-100" alt="Image product">
                    </div>
                <?php
                }
                ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <div class="m-5 d-flex flex-column justify-content-center align-items-center fs-5">
        <?= Functions::getStockInfo($object->remainingStock, $object->totalStock) ?>
        <div class="progress w-50" style="width: 50%;" id="progressbar">
            <div class="progress-bar" style="width: <?= $object->remainingStock / $object->totalStock * 100 ?>%;"></div>
        </div>
    </div>
    <div class="m-3 d-flex flex-column justify-content-center align-items-center fs-5 text-center">
        <p><i class="bi bi-truck"></i> Expédié en 48h après la fin de la vente</p>
    </div>
    <div class="m-5 d-flex flex-column justify-content-center align-items-center">
        <?php
        if ($object->startDateTime < date("Y-m-d H:i:s")) {
            echo Functions::getRemainingTime($object->endDateTime, true, $object->remainingStock);
        } else {
            echo "<p class='fw-bold text-info'>La vente débutera le " . date("d.m.Y", strtotime($object->startDateTime)) . " à " . date("H:i", strtotime($object->startDateTime)) . "</p>";
        }
        ?>
    </div>
    <div class="m-5 d-flex flex-column justify-content-center align-items-center">
        <div style="width: 50%; text-align: justify;" id="DescriptionArticle" class="mb-5">
            <?= $object->longDescription ?>
        </div>
    </div>
    <div class="m-5 d-flex flex-column justify-content-center align-items-center">
        <?php
        // Si le temps n'est expiré ou que le stock est supérieur à 0 et que la date de début est supérieure à la date actuelle
        if (Functions::verifyDiffTime($object->endDateTime) && $object->remainingStock > 0 && $object->startDateTime < date("Y-m-d H:i:s")) {
        ?>
            <a href="/checkout/<?= $object->idObject ?>" class="btn btn-outline-info mb-5 align-text-center">Commandez tout de suite</a>
        <?php
        }
        ?>
        <div style="width: 50%; text-align: justify;" class="card border-dark fs-5 text-center pt-2 ps-2 pe-2 d-flex flex-row  justify-content-around align-items-center flex-wrap" id="hourglass">
            <p class="fs-5"><strong><i class="bi bi-currency-dollar text-dark me-2 fw-bold"></i><?= Functions::calculatePrice($object->basicPrice, $object->totalStock, $object->remainingStock) ?> CHF</strong></p>
        </div>
    </div>
    <div class="d-flex flex-column justify-content-center align-items-center">
        <p class="text-center fs-5 fw-bold">Autres ventes</p>
        <div style="width: 50%;" class="d-flex flex-row justify-content-center align-items-center flex-wrap">
            <?php foreach ($otherSales as $index => $object) { ?>
                <a href="/article/<?= $object->idObject ?>" onclick="setArticleId(<?= $object->idObject ?>)" class="text-decoration-none">
                    <div class="card m-4" style="width: 19rem;">
                        <img src="<?= $object->illustrations[0]->image ?>" class="card-img-top p-2" alt="Image product">
                        <div class="card-body">
                            <h5 class="card-title"><?= $object->title ?></h5>
                            <p class="card-text"><?= $object->shortDescription ?></p>
                            <p>Prix actuel: <strong><?= Functions::calculatePrice($object->basicPrice, $object->totalStock, $object->remainingStock) ?> CHF</strong></p>
                            <div class="progress" role="progressbar" aria-label="Basic example">
                                <div class="progress-bar" style="width: <?= $object->remainingStock / $object->totalStock * 100 ?>%;"></div>
                            </div>
                            <?= Functions::getStockInfo($object->remainingStock, $object->totalStock) ?>
                            <hr>
                            <div class="d-flex justify-content-end">
                                <?php
                                if ($object->startDateTime < date("Y-m-d H:i:s")) {
                                    echo Functions::getRemainingTime($object->endDateTime, false, $object->remainingStock);
                                } else {
                                    echo "<p class='fw-bold text-info'>La vente débutera le " . date("d.m.Y", strtotime($object->startDateTime)) . " à " . date("H:i", strtotime($object->startDateTime)) . "</p>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </a>
            <?php } ?>
        </div>
    </div>
</main>




<!-- Importation du footer -->
<?php include 'V_Footer.php' ?>