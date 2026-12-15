<?php
/**
 * Page web.php
 * 
 * Projet : TPI - Parankoka
 * @author : Bob Eponge
 * @version : 1.0.0
 * Description : Page de routage de l'application
 * Date : 25.04.2024
 */

use Pecee\SimpleRouter\SimpleRouter;
use Core\Controllers\C_Home;
use Core\Controllers\C_Login;
use Core\Controllers\C_Article;
use Core\Controllers\C_Checkout;
use Core\Controllers\C_User;
use Core\Controllers\C_Error;
use Core\Session;

// Définition du fuseau horaire pour la date et l'heure
date_default_timezone_set('Europe/Zurich');

// Page publique
SimpleRouter::get('/', [C_Home::class, 'index']);
SimpleRouter::post('/sortObjects', [C_Home::class, 'sortObjects']);
SimpleRouter::get('/login', [C_Login::class, 'index']);
SimpleRouter::post('/login', [C_Login::class, 'login']);
SimpleRouter::get('/login/add', [C_Login::class, 'add']);
SimpleRouter::post('/login/add', [C_Login::class, 'apply_add']);
SimpleRouter::post('/setIdArticleSession/{i}', [C_Article::class, 'setIdArticleSession']);
SimpleRouter::get('/404', [C_Error::class, 'index']);

// Page necessitant une authentification
SimpleRouter::group(
    ['middleware' => \Core\Middlewares\AuthMiddleware::class],
    function () {
        SimpleRouter::get('/user', [C_User::class, 'index']);
        SimpleRouter::get('/private_sales', [C_User::class, 'private_sales']);
        SimpleRouter::get('/article/{i}', [C_Article::class, 'index']);
        SimpleRouter::get('/checkout/{i}', [C_Checkout::class, 'index']);
        SimpleRouter::post('/checkout/{i}', [C_Checkout::class, 'purchase']);
        SimpleRouter::get('/purchaseDelivered/{i}', [C_User::class, 'purchaseDelivered']);
        SimpleRouter::get('/purchaseNoted/{i}', [C_User::class, 'purchaseNoted']);
        SimpleRouter::post('/addCodePrivateSales', [C_User::class, 'addCodePrivateSales']);
        SimpleRouter::get('/private_sales/codeNotFound', [C_User::class, 'codeNotFound']);
        SimpleRouter::get('/private_sales/codeAlreadyUsed', [C_User::class, 'codeAlreadyUsed']);
        SimpleRouter::get('/private_sales/codeAdded', [C_User::class, 'codeAdded']);

        // Lorsque le login redirgie vers la page de profil c'est afin de rediriger l'utilisateur vers la page de l'article ou la page d'accueil en fonction de s'il est connecté ou non et s'il a une session contenant l'ID de l'article
        SimpleRouter::get('/user/profile', function () {
            if (SimpleRouter::request()->authenticated) {
                if (Session::get("article_id") != "") {
                    SimpleRouter::response()->redirect('/article/' . Session::get("article_id"));
                } else {
                    // Si dans la session aucune ID de l'article n'existe, redirige l'utilisateur vers la page d'accueil
                    SimpleRouter::response()->redirect('/');
                }
            } else {
                SimpleRouter::response()->redirect('/login');    
            }
        });

        // Déconnexion
        SimpleRouter::get('/logout', function () {
            Session::destroy();
            SimpleRouter::response()->redirect('/login');
        });
    }
);

// En cas d'erreur affiche la page 404
SimpleRouter::error(function() {
    SimpleRouter::response()->redirect('/404');
});

