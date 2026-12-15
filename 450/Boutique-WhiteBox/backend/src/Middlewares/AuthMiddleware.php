<?php 
/**
 * Page AuthMiddleware.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge (Fourni par Christian Zanardi)
 * @version : 1.0.0
 * Description : Middleware d'authentification 
 * Date     : 25.04.2024
 */

namespace Core\Middlewares;

use Pecee\Http\Middleware\IMiddleware;
use Pecee\Http\Request;
use Core\Session;

/**
 * Class AuthMiddleware
 * 
 * Middleware d'authentification
 */
class AuthMiddleware implements IMiddleware
{
	/**
	 * Fonction handle
	 * 
	 * Vérifie si l'utilisateur est authentifié
	 * 
	 * @param Request $request
	 * @return void
	 */
	public function handle(Request $request) : void
	{
		Session::init();
		
		// Vérifiez si l'utilisateur est authentifié
        if (!Session::userIsLoggedIn()) {
            // Si l'utilisateur n'est pas authentifié, redirigez-le vers la page de connexion
            header('Location: /login');
            exit();
        }

		// Récupérer l'authentification de la session
		$request->authenticated = Session::get("authenticated");
	}
}