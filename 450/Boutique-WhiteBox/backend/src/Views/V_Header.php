<?php

/**
 * Page V_Header.php
 * 
 * Projet : TPI - Parankoka
 * @author : Bob Eponge
 * @version : 1.0.0
 * Description : Header de l'application
 * Date : 25.04.2024
 */

if (isset($_SESSION['authenticated'])) {
    $authenticated = $_SESSION['authenticated'];
} else {
    $authenticated = false;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <link rel="stylesheet" href="/css/style.css">
    <title>Parankoka</title>
</head>

<body class="d-flex flex-column min-vh-100">
    <?php
    // Si le chemin est différent de '/login' je met le header
    if ($_SERVER['REQUEST_URI'] != '/login' && $_SERVER['REQUEST_URI'] != '/login/add') {
    ?>
        <header>
            <nav class="navbar navbar-expand-lg bg-dark fixed">
                <div class="container-fluid ms-2 me-2">
                    <a class="navbar-brand text-white" href="/">Parankoka</a>
                    <button class="navbar-toggler text-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                        <i class="bi bi-list text-light"></i>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarScroll">
                        <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;"></ul>
                        <ul class="navbar-nav">
                            <li class="nav-item dropstart">

                                <?php
                                if ($authenticated) {
                                ?>
                                    <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-person-circle"></i>
                                    </a>
                                    <ul class="dropdown-menu bg-light dropdown-menu-start">
                                        <li><a class="dropdown-item text-dark" href="/user">Mon compte</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item text-dark" href="/logout"><i class="bi bi-door-closed-fill"></i></a></li>
                                    </ul>
                                <?php
                                } else {
                                ?>
                                    <a href="/login" class="btn btn-outline-primary">Se connecter</a>
                                <?php
                                }
                                ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

    <?php
    }
    ?>