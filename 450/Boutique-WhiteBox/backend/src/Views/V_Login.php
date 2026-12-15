<?php

/**
 * Page login.php
 * 
 * Projet : TPI - Parankoka
 * @author : Bob Eponge
 * @version : 1.0.0
 * Description : Page de connexion & inscription
 * Date : 25.04.2024
 */

use Core\Session;

$error = "";
$sticky  = "";
if (isset($args["login"])) {
    $mode = $args["login"];
}
if (isset($args["error"])) {
    $error = $args["error"];
}
if (isset($args["msgError"])) {
    $msgError = $args["msgError"];
    $sticky = $args["sticky"];
}   

?>

<!-- Importation du header -->
<?php include_once "V_Header.php" ?>
<h1 class="text-center bg-light mt-5">
    Bienvenue sur <br><strong>Parankoka</strong>
</h1>
<main class="m-5">
    <table class="table table-striped table-hover table-bordered">
        <?php
        if ($error) {
        ?>
            <tr>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong><i class="bi bi-exclamation-triangle-fill"></i><?= $msgError ?></strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </tr>
        <?php
        }
        ?>
        <tr>
            <th class="text-center bg-dark text-light">
                <h1>Login</h1>
            </th>
        </tr>
        <tr>
            <td>
                <form method="post" action="<?= $mode ? "/login" : "/login/add" ?>">
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email</label>
                        <input name="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?= $sticky ?>">
                        <div id="emailHelp" class="form-text">Nous ne partagerons jamais votre email avec quelqu’un d’autre.</div>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Mot de passe</label>
                        <input name="password" type="password" class="form-control" id="exampleInputPassword1" aria-describedby="exampleInputPassword1" value="Super2019">
                        <div id="exampleInputPassword1" class="form-text">8 caractères minimum.</div>
                    </div>
                    <?php
                    if ($mode) {
                    ?>
                        <div class="mb-3">
                            <div class="g-recaptcha" data-sitekey="6Lct81QpAAAAAK3vcu0lcZjP31yI8TVVbZi0IJ2R"></div>
                        </div>
                    <?php
                    }
                    if (!$mode) {
                    ?>
                        <div class="mb-3">
                            <label for="exampleInputPassword2" class="form-label">Confirmer mot de passe</label>
                            <input name="passwordConfirmation" type="password" class="form-control" id="exampleInputPassword2" aria-describedby="exampleInputPassword2">
                            <div id="exampleInputPassword2" class="form-text">8 caractères minimum.</div>
                        </div>
                    <?php
                    }
                    ?>
                    <button type="submit" class="btn btn-primary"><?= $mode ? "Me connecter" : "S'inscrire" ?></i></button>
                    <a href="<?= $mode ? "/login/add" : "/login" ?>" class="ms-5 text-decoration-none"><?= $mode ? "S'inscrire ?" : "Me connecter ?" ?></a>
                </form>
            </td>
        </tr>
    </table>
</main>

<!-- Importation du footer -->
<?php include_once "V_Footer.php" ?>