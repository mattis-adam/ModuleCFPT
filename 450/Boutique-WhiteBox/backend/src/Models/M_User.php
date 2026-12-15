<?php
/**
 * Page M_User.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Model Utilisateur
 * Date : 29.04.2024
 */

namespace Core\Models;
use Core\Models\Model;
use PDO;
use Core\Session;

/**
 * Class M_User
 * 
 * Model de la table Utilisateur
 */
class M_User extends Model
{
    // Propriétés
    protected int $idUser;
    protected string $email;
    protected string $password;

    // Constructeur
    public function __construct($idUser = 0, $email = "", $password = "")
    {
        $this->$idUser = $idUser;
        $this->$email = $email;
        $this->$password = $password;
    }

    #region getters/setters

    public function getIdUser()
    {
        return $this->idUser;
    }

    public function setIdUser(int $idUser)
    {
        $this->$idUser = $idUser;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail(string $email)
    {
        $this->$email = $email;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function setPassword(string $password)
    {
        $this->$password = $password;
    }

    #endregion getters/setters

    // Méthodes

    /**
     * Créer un utilisateur
     * 
     * @param array $data
     * @return int
     */
    public static function create(array $data)
    {
        $db = static::getDB();
        $req = $db->prepare("INSERT INTO user (idUser, email, password) values(default, :email, :password)");
        $req->bindParam(":email", $data["email"]);
        $req->bindParam(":password", $data["password"]);
        $req->execute();
        return $db->lastInsertId();  
    }

    /**
     * Lire un utilisateur
     * 
     * @param int $idUser
     * @return object
     */
    public static function read(int $idUser)
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT idUser, email, password FROM user WHERE idUser = :idUser");
        $req->bindParam(":idUser", $idUser);
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->execute();
        $user = $req->fetch();
        return $user;
    }

    /**
     * Rechercher un utilisateur par email
     * 
     * @param string $email
     * @return object
     */
    public static function searchEmail(string $email)
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT idUser FROM user WHERE email = :email");
        $req->bindParam(":email", $email);
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->execute();
        $user = $req->fetch();
        return $user;
    }

    /**
     * Rechercher un utilisateur
     * 
     * @param string $email
     * @return object
     */
    public static function searchUser(string $email)
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT idUser, password FROM user WHERE email = :email");
        $req->bindParam(":email", $email);
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->execute();
        $user = $req->fetch();
        return $user;
    }
    
    /**
     * Authentifier un utilisateur
     * 
     * @return bool
     */
    public static function authenticate() {
        // Vérifier si l'utilisateur est connecté
        if (Session::userIsLoggedIn() === false) {
            return false;
        } else {
            return true;
        }
        return false;
    }
}
