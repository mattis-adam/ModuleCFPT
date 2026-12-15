<?php
/**
 * Page C_Login.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Contrôleur de la page de login
 * Date : 25.04.2024
 */

namespace Core\Controllers;

use Core\Functions;
use Core\Views\View;
use Core\Session;
use Core\Models\M_User;

/**
 * Class C_Login
 * 
 * Contrôleur de la page de login
 */
class C_Login
{
    /**
     * Méthode index
     * 
     * Méthode pour afficher la page de login en mode connexion
     * 
     * @return void
     */
    public function index()
    {
        // Login = true, pour afficher le formulaire de connexion
        View::render("V_Login.php", ["login" => true]);
    }

    /**
     * Méthode login
     * 
     * Méthode pour se connecter
     * 
     * @return void
     */
    public function login()
    {
        // Validation des données
        $data = $this->validate(true);

        if ($data[0] != false) {

            // Initialiser la session avec l'authentification et l'id de l'utilisateur
            Session::init();
            Session::set("authenticated", true);
            Session::set("idUser", $data[1]);
            
            header("Location: /user/profile");
            exit;
        } else {
            // Afficher le formulaire de connexion avec un message d'erreur et le formulaire sticky
            View::render("V_Login.php", ["login" => true, "error" => true, "msgError" => $data[1], "sticky" => isset($data[2]) ? $data[2] : ""]);
        }
    }

    /**
     * Méthode logout
     * 
     * Méthode pour se déconnecter
     * 
     * @return void
     */
    public function logout()
    {
        // Initialiser la session et définir l'authentification à false
        Session::init();
        Session::set("authenticated", false);

        return "Formulaire authentification";
    }

    /**
     * Méthode add
     * 
     * Méthode pour afficher la page de login en mode inscription
     * 
     * @return void
     */
    public function add()
    {
        View::render("V_Login.php", ["login" => false]);
    }

    /**
     * Méthode apply_add
     * 
     * Méthode pour s'inscrire
     * 
     * @return void
     */
    public function apply_add()
    {
        // Validation des données
        $data = $this->validate(false);

        if ($data[0] !== false) {
            M_User::create($data[1]);

            header("Location: /login");
            exit;
        } else {
            // Afficher le formulaire d'inscription avec un message d'erreur et le formulaire sticky
            View::render("V_Login.php", ["login" => true, "error" => true, "msgError" => $data[1], "sticky" => isset($data[2]) ? $data[2] : ""]);
        }
    }

    /**
     * Méthode validate
     * 
     * Méthode pour valider les données du formulaire
     * 
     * @param bool $login
     * @return array
     */
    private function validate(bool $login = false)
    {
        // Récupération des données du formulaire et nettoyage
        $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL, FILTER_VALIDATE_EMAIL);
        $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $captcha = filter_input(INPUT_POST, 'g-recaptcha-response', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        // Vérifier si les champs sont vides ou nuls
        if (empty($email) || $email === null) {
            return [false, "Tous les champs doivent être remplis !"];
        }

        // Vérifier si les champs sont vides ou nuls
        if (empty($password) || $password === null) {
            return [false, "Tous les champs doivent être remplis !", $email];
        }

        // Si on est en mode inscription
        if (!$login) {

            // Vérifier si l'email existe déjà
            if ($this->emailExist($email)) {
                return [false, "L'email existe déjà !"];
            }

            $passwordConfirmation = filter_input(INPUT_POST, "passwordConfirmation", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            // Vérifier si les champs sont vides ou nuls
            if (empty($passwordConfirmation) || $passwordConfirmation === null) {
                return [false, "Tous les champs doivent être remplis !", $email];
            }

            // Vérifier si les mots de passe correspondent
            if ($password !== $passwordConfirmation) {
                return [false, "Les mots de passe ne correspondent pas !", $email];
            }

            // Vérifier la longueur du mot de passe
            if (strlen($password) < 8 && strlen($passwordConfirmation) < 8) {
                return [false, "Le mot de passe doit contenir au moins 8 caractères !", $email];
            }

            return [
                true,
                [
                    "email" => $email,
                    "password" => Functions::passwordHash($password)
                ]
            ];
        } else { // Si on est en mode login

            // Vérifier si l'utilisateur existe
            $user = $this->userExist($email);
            if ($user === false) {
                return [false, "L'utilisateur n'existe pas !"];
            }

            //Vérifier si le mot de passe est correct
            if (!password_verify($password, $user->password)) {
                return [false, "Le mot de passe est incorrect !", $email];
            }

            // Vérifier le captcha
            if (!$this->reCaptchaVerify($captcha)) {
                return [false, "Veuillez cocher la case captcha !", $email];
            }

            return [true, $user->idUser];
        }
    }

    /**
     * Méthode emailExist
     * 
     * Méthode pour vérifier si l'email existe
     * 
     * @param string $email
     * @return bool
     */
    private function emailExist(string $email)
    {
        $user = M_User::searchEmail($email);

        if ($user == null) {
            return false;
        } else {
            return true;
        }
    }

    /**
     * Méthode userExist
     * 
     * Méthode pour vérifier si l'utilisateur existe
     * 
     * @param string $email
     * @return mixed
     */
    private function userExist(string $email)
    {
        $user = M_User::searchUser($email);

        if ($user !== null) {
            return $user;
        } else {
            return false;
        }
    }

    /**
     * Méthode reCaptchaVerify
     * 
     * Méthode pour vérifier le captcha
     * 
     * @param string $captcha
     * @return bool
     */
    private function reCaptchaVerify(string $captcha)
    {
        // Création d'un objet recaptcha
        $recaptcha = new \ReCaptcha\ReCaptcha("6Lct81QpAAAAAGQDSiNIZ1Xy0xTMABjyLPnEJ2FT");

        // Récuperation de la réponse du captcha
        $gRecaptchaResponse = $captcha;

        // Vérification du captcha avec l'adresse ip et le hostname (localhost)
        $resp = $recaptcha->setExpectedHostname('localhost')->verify($gRecaptchaResponse, $_SERVER['REMOTE_ADDR']);

        // Si le captcha est valide
        if ($resp->isSuccess()) {
            return true;
        } else {
            echo $resp->getErrorCodes(); // Affiche les erreurs
            return false;
        }
        
        return false;
    }
}
