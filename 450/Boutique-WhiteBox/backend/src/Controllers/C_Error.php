<?php
/**
 * Page C_Error.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Contrôleur de la page d'erreur
 * Date : 08.05.2024
 */

namespace Core\Controllers;

use Core\Views\View;

/**
 * Class C_Error
 * 
 * Contrôleur de la page d'erreur
 */
class C_Error
{
    /**
     * Méthode index
     * 
     * Méthode pour afficher la page d'accueil
     * 
     * @return void
     */
    public function index()
    {
        View::render("V_Err404.php");
    }
}
