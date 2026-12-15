<?php
/**
 * Page M_PrivateSales.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Model Private Sales
 * Date : 08.05.2024
 */

namespace Core\Models;
use Core\Models\Model;
use PDO;

/**
 * Class M_PrivateSales 
 * 
 * Model de la table Private_sales
 */
class M_PrivateSales extends Model
{
    // Propriétés
    protected int $idPrivate_sales;
    protected string $title;
    protected string $code;
    protected int $idObject;

    // Constructeur
    public function __construct($idPrivate_sales = 0, $title = "", $code = "", $idObject = 0)
    {
        $this->$idPrivate_sales = $idPrivate_sales;
        $this->$title = $title;
        $this->$code = $code;
        $this->$idObject = $idObject;
    }

    #region getters/setters

    public function getIdPrivate_sales()
    {
        return $this->idPrivate_sales;
    }

    public function setIdPrivate_sales(int $idPrivate_sales)
    {
        $this->$idPrivate_sales = $idPrivate_sales;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function setTitle(string $title)
    {
        $this->$title = $title;
    }

    public function getCode()
    {
        return $this->code;
    }

    public function setCode(string $code)
    {
        $this->$code = $code;
    }

    public function getIdObject()
    {
        return $this->idObject;
    }

    public function setIdObject(int $idObject)
    {
        $this->$idObject = $idObject;
    }

    #endregion getters/setters

    // Méthodes

    /**
     * Lire une vente privée par l'id de l'objet
     * 
     * @param int $idObject
     * @return object
     */
    public static function readByObject(int $idObject)
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT idPrivate_sales, title, code, idObject FROM private_sales WHERE idObject = :idObject");
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->bindParam(":idObject", $idObject);
        $req->execute();
        $private_sales = $req->fetch();
        return $private_sales;
    }

    /**
     * Lire une vente privée par son code
     * 
     * @param string $code
     * @return object
     */
    public static function readeByCode(string $code)
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT idPrivate_sales, title, code, idObject FROM private_sales WHERE code = :code");
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->bindParam(":code", $code);
        $req->execute();
        $private_sales = $req->fetch();
        return $private_sales;
    }

    /**
     * Lire une vente privée d'un utilisateur par son ID
     * 
     * @param int $idObject
     * @return object
     */
    public static function readByUser(string $idObject, $idUser)
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT p.idPrivate_sales, p.title, p.code, p.idObject FROM private_sales AS p JOIN user_private_sales AS up ON p.idPrivate_sales = up.idPrivate_sales  WHERE idObject = :idObject AND idUser = :idUser");
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->bindParam(":idObject", $idObject);
        $req->bindParam(":idUser", $idUser);
        $req->execute();
        $private_sales = $req->fetch();
        return $private_sales;
    }

    /**
     * Récupérer toutes les ventes privées d'un utilisateur
     * 
     * @param int $idUser
     * @return array
     */
    public static function getAllPrivateSalesByUser($idUser)
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT o.idObject, o.title, o.shortDescription, o.startDateTime, o.endDateTime, p.title, p.code FROM object AS o JOIN private_sales AS p ON o.idObject = p.idObject JOIN user_private_sales AS up ON p.idPrivate_sales = up.idPrivate_sales WHERE up.idUser = :idUser");
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->bindParam(":idUser", $idUser);
        $req->execute();
        $private_sales = $req->fetchAll();
        return $private_sales;
    }

    /**
     * Récupérer tous les codes de ventes privées
     * 
     * @return array
     */
    public static function getAllCode()
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT code FROM private_sales");
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->execute();
        $codes = $req->fetchAll();
        return $codes;
    }
}
