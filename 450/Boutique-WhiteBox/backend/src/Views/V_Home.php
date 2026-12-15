<?php

/**
 * Page V_Home.php
 * 
 * Projet : TPI - Parankoka
 * @author : Bob Eponge
 * @version : 1.0.0
 * Description : Page d'accueil
 * Date : 25.04.2024
 */

use Core\Session;
use Core\Functions;

if (isset($args["dataSell"])) {
    $objects = $args["dataSell"]["objects"];
    $illustrations = $args["dataSell"]["illustrations"];
}

if (!isset($_SESSION)) {
    Session::init();
}

?>

<!-- Importation du header -->
<?php include 'V_Header.php'; ?>

<main>
    <!-- Hero section -->

    <section class="hero-section text-center bg-dark text-white">
        <div class="container">
            <h1 class="mb-4">Bienvenue sur ParanKoKa</h1>
            <p class="lead mb-4">Votre destination pour les ventes exclusives de produits technologiques</p>
            <a href="#trier" class="btn btn-primary btn-lg">Découvrir nos offres</a>
        </div>
    </section>

    <div class="d-flex flex-row" id="trier">
        <div class="dropdown d-flex flex-row m-5" id="dropdownTrier">
            <a class="btn btn-primary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Trier</a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="/?sort=endDateTime">Temps restantes</a></li>
                <li><a class="dropdown-item" href="/?sort=basicPrice">Prix</a></li>
                <li><a class="dropdown-item" href="/?sort=remainingStock">Pièces restantes</a></li>
                <li><a class="dropdown-item" href="/?sort=privateSell">Ventes privées</a></li>
            </ul>
        </div>
    </div>

    <div id="selectedSortOptions" class="d-flex flex-wrap m-5"></div>

    <h4 class="m-5 pt-1">Ventes</h4>
    <div class="d-flex flex-row flex-wrap text-center m-5">
        <div class="container text-center">
            <div class="row">
                <?php
                foreach ($objects as $indexObject => $object) {
                    $oldId = "";
                    foreach ($illustrations as $indexIllustration => $illustration) {
                        if ($illustration->idObject != $oldId && $object->idObject == $illustration->idObject) {
                ?>
                            <a href="/article/<?= $object->idObject ?>" onclick="setArticleId(<?= $object->idObject ?>)" class="text-decoration-none col-lg-3 col-md-6 col-12">
                                <div class="card mb-5" style="width: 19rem;" id="card">
                                    <img src="<?= $illustration->image ?>" class="card-img-top p-2" alt="Image product">
                                    <div class="card-body">
                                        <h5 class="card-title"><?= $object->title ?></h5>
                                        <p class="card-text"><?= $object->shortDescription ?></p>
                                        <p>Prix actuel: <strong><?= Functions::calculatePrice($object->basicPrice, $object->totalStock, $object->remainingStock) ?> CHF</strong></p>
                                        <p>
                                        <div class="progress" role="progressbar" aria-label="Basic example">
                                            <div class="progress-bar" style="width: <?= $object->remainingStock / $object->totalStock * 100 ?>%;"></div>
                                        </div>
                                        </p>
                                        <?= Functions::getStockInfo($object->remainingStock, $object->totalStock) ?>
                                        <hr>
                                        <div class="d-flex flex-row-reverse">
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
                <?php
                        }

                        $oldId = $illustration->idObject;
                    }
                }
                ?>
            </div>
        </div>
    </div>
</main>

<!-- Importation du footer -->
<?php include 'V_Footer.php'; ?>

<!-- Modifiez le script JavaScript pour empêcher l'ajout de filtres de tri en double -->
<script>
    function setArticleId(articleId) {
        fetch('/setIdArticleSession/' + articleId, { // Ajoutez l'ID de l'article à l'URL
                method: 'POST', // Utilisez la méthode POST
                headers: {
                    'Content-Type': 'application/json' // Utilisez le type de contenu JSON
                },
                body: JSON.stringify({
                    articleId: articleId
                }) // Envoyez l'ID de l'article dans le corps de la requête
            })
            .then(response => {
                if (response.ok) {
                    console.log('ID de l\'article stocké avec succès dans la session.');
                } else {
                    console.error('Erreur lors du stockage de l\'ID de l\'article dans la session.');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
            });
    }
</script>