<?php
/**
 * Page V_404.php
 * 
 * Projet : TPI - Parankoka
 * @author : Bob Eponge
 * @version : 1.0.0
 * Description : Page d'erreur 404
 * Date : 08.05.2024
 */

use Core\Session;

if (!isset($_SESSION)) {
    Session::init();
}

?>

<!-- Importation du header -->
<?php include 'V_Header.php'; ?>

<main>
    <section class="error-section text-center bg-light py-5">
        <div class="container">
            <h1 class="mb-4">Erreur 404</h1>
            <p class="lead mb-4">La page que vous recherchez est introuvable.</p>
            <a href="/" class="btn btn-primary btn-lg">Retourner à la page d'accueil</a>
        </div>
    </section>
</main>

<!-- Importation du footer -->
<?php include 'V_Footer.php'; ?>
