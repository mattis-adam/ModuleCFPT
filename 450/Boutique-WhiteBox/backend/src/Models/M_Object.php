<?php

/**
 * Page M_Object.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Model Objet
 * Date : 29.04.2024
 */

namespace Core\Models;

use Core\Models\Model;
use PDO;
use DateTime;

/**
 * Class M_Object
 * 
 * Model de la table Objet
 */
class M_Object extends Model
{
    // Propriétés
    protected int $idObject;
    protected string $title;
    protected string $shortDescription;
    protected string $longDescription;
    protected DateTime $startDateTime;
    protected DateTime $endDateTime;
    protected float $basicPrice;
    protected int $totalStock;
    protected int $remainingStock;

    // Constructeur
    public function __construct($idObject = 0, $title = "", $shortDescription = "", $longDescription = "", $startDateTime = "", $endDateTime = "", $basicPrice = 0, $totalStock = 0, $remainingStock = 0)
    {
        $this->$idObject = $idObject;
        $this->$title = $title;
        $this->$shortDescription = $shortDescription;
        $this->$longDescription = $longDescription;
        $this->$startDateTime = $startDateTime;
        $this->$endDateTime = $endDateTime;
        $this->$basicPrice = $basicPrice;
        $this->$totalStock = $totalStock;
        $this->$remainingStock = $remainingStock;
    }

    #region getters/setters

    public function getIdObject()
    {
        return $this->idObject;
    }

    public function setIdObject(int $idObject)
    {
        $this->$idObject = $idObject;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function setTitle(string $title)
    {
        $this->$title = $title;
    }

    public function getShortDescription()
    {
        return $this->shortDescription;
    }

    public function setShortDescription(string $shortDescription)
    {
        $this->$shortDescription = $shortDescription;
    }

    public function getLongDescription()
    {
        return $this->longDescription;
    }

    public function setLongDescription(string $longDescription)
    {
        $this->$longDescription = $longDescription;
    }

    public function getStartDateTime()
    {
        return $this->startDateTime;
    }

    public function setStartDateTime(DateTime $startDateTime)
    {
        $this->$startDateTime = $startDateTime;
    }

    public function getEndDateTime()
    {
        return $this->endDateTime;
    }

    public function setEndDateTime(DateTime $endDateTime)
    {
        $this->$endDateTime = $endDateTime;
    }

    public function getBasicPrice()
    {
        return $this->basicPrice;
    }

    public function setBasicPrice(float $basicPrice)
    {
        $this->$basicPrice = $basicPrice;
    }

    public function getTotalStock()
    {
        return $this->totalStock;
    }

    public function setTotalStock(int $totalStock)
    {
        $this->$totalStock = $totalStock;
    }

    public function getRemainingStock()
    {
        return $this->remainingStock;
    }

    public function setRemainingStock(int $remainingStock)
    {
        $this->$remainingStock = $remainingStock;
    }

    #endregion getters/setters

    // Méthodes

    /**
     * Lire un objet
     * 
     * @param int $idObject
     * @return object
     */
    public static function read(int $idObject)
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT idObject, title, shortDescription, longDescription, startDateTime, endDateTime, basicPrice, totalStock, remainingStock FROM object WHERE idObject = :idObject");
        $req->bindParam(":idObject", $idObject);
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->execute();
        $object = $req->fetch();
        return $object;
    }

    /**
     * Mettre à jour un objet
     * 
     * @param int $idObject
     * @param array $data
     */
    public static function update(int $idObject, array $data)
    {
        $db = static::getDB();
        $req = $db->prepare("UPDATE object SET remainingStock = :remainingStock WHERE idObject = :idObject");
        $req->bindParam(":idObject", $idObject);
        $req->bindParam(":remainingStock", $data["remainingStock"]);
        $req->execute();
    }

    /**
     * Lire tous les objets pour les ventes publics
     * 
     * @return array
     */
    public static function getAllPublicsSales()
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT o.idObject, o.title, o.shortDescription, o.longDescription, o.startDateTime, o.endDateTime, o.basicPrice, o.totalStock, o.remainingStock FROM object AS o LEFT JOIN private_sales AS p ON o.idObject = p.idObject WHERE p.idObject IS NULL;");
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->execute();
        $objects = $req->fetchAll();
        return $objects;
    }

    /**
     * Lire tous les objets pour les ventes privées accessibles à l'utilisateur
     * 
     * @return array
     */
    public static function getAllPrivateSales($id)
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT o.idObject, o.title, o.shortDescription, o.longDescription, o.startDateTime, o.endDateTime, o.basicPrice, o.totalStock, o.remainingStock FROM object AS o JOIN private_sales AS p ON o.idObject = p.idObject JOIN user_private_sales as up ON p.idPrivate_sales = up.idPrivate_sales WHERE up.idUser = :idUser");
        $req->bindParam(":idUser", $id);
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->execute();
        $objects = $req->fetchAll();
        return $objects;
    }
}
