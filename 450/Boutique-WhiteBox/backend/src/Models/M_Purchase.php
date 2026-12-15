<?php
/**
 * Page M_Purchase.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Model Illustration
 * Date : 06.05.2024
 */

namespace Core\Models;
use Core\Models\Model;
use PDO;
use DateTime;

/**
 * Class M_Purchase
 * 
 * Model de la table Purchase
 */
class M_Purchase extends Model
{
    // Propriétés
    protected int $idPurchase;
    protected int $pricePurchase;
    protected bool $deliver;
    protected bool $noted;
    protected DateTime $datePurchase;
    protected DateTime $dateDelivered;
    protected int $note;
    protected int $idUser;
    protected int $idObject;

    // Constructeur
    public function __construct($idPurchase = 0, $pricePurchase = 0, $deliver = false, $noted = false, $datePurchase = null, $dateDelivered = null, $note = 0, $idUser = 0, $idObject = 0)
    {
        $this->$idPurchase = $idPurchase;
        $this->$pricePurchase = $pricePurchase;
        $this->$deliver = $deliver;
        $this->$noted = $noted;
        $this->$datePurchase = $datePurchase;
        $this->$dateDelivered = $dateDelivered;
        $this->$note = $note;
        $this->$idUser = $idUser;
        $this->$idObject = $idObject;
    }

    #region getters/setters

    public function getIdPurchase()
    {
        return $this->idPurchase;
    }

    public function setIdPurchase(int $idPurchase)
    {
        $this->$idPurchase = $idPurchase;
    }

    public function getPricePurchase()
    {
        return $this->pricePurchase;
    }

    public function setPricePurchase(int $pricePurchase)
    {
        $this->$pricePurchase = $pricePurchase;
    }

    public function getDeliver()
    {
        return $this->deliver;
    }

    public function setDeliver(bool $deliver)
    {
        $this->$deliver = $deliver;
    }

    public function getNoted()
    {
        return $this->noted;
    }

    public function setNoted(bool $noted)
    {
        $this->$noted = $noted;
    }

    public function getDatePurchase()
    {
        return $this->datePurchase;
    }

    public function setDatePurchase(DateTime $datePurchase)
    {
        $this->$datePurchase = $datePurchase;
    }

    public function getDateDelivered()
    {
        return $this->dateDelivered;
    }

    public function setDateDelivered(DateTime $dateDelivered)
    {
        $this->$dateDelivered = $dateDelivered;
    }

    public function getNote()
    {
        return $this->note;
    }

    public function setNote(int $note)
    {
        $this->$note = $note;
    }

    public function getIdUser()
    {
        return $this->idUser;
    }

    public function setIdUser(int $idUser)
    {
        $this->$idUser = $idUser;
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
     * Créer un achat
     * 
     * @param array $data
     * @return int
     */
    public static function create(array $data)
    {
        $db = static::getDB();
        $req = $db->prepare("INSERT INTO purchase (idPurchase, pricePurchase, deliver, noted, datePurchase, dateDelivered, note, idUser, idObject) values(default, :pricePurchase, :deliver, :noted, :datePurchase, :dateDelivered, :note, :idUser, :idObject)");
        $req->bindParam(":pricePurchase", $data["pricePurchase"]);
        $req->bindParam(":deliver", $data["deliver"]);
        $req->bindParam(":noted", $data["noted"]);
        $req->bindParam(":datePurchase", $data["datePurchase"]);
        $req->bindParam(":dateDelivered", $data["dateDelivered"]);
        $req->bindParam(":note", $data["note"]);
        $req->bindParam(":idUser", $data["idUser"]);
        $req->bindParam(":idObject", $data["idObject"]);
        $req->execute();
        return $db->lastInsertId();  
    }

    /**
     * Lire un achat
     * 
     * @param int $idPurchase
     * @return object
     */
    public static function read(int $idPurchase)
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT idPurchase, pricePurchase, deliver, noted, datePurchase, dateDelivered, note, idUser, idObject FROM purchase WHERE idPurchase = :idPurchase");
        $req->bindParam(":idPurchase", $idPurchase);
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->execute();
        $purchase = $req->fetch();
        return $purchase;
    }

    /**
     * Mettre à jour un achat
     * 
     * @param int $idPurchase
     * @param array $data
     */
    public static function update(int $idPurchase, array $data)
    {
        $db = static::getDB();
        $req = $db->prepare("UPDATE purchase SET pricePurchase = :pricePurchase, deliver = :deliver, noted = :noted, datePurchase = :datePurchase, dateDelivered = :dateDelivered, note = :note, idUser = :idUser, idObject = :idObject WHERE idPurchase = :idPurchase");
        $req->bindParam(":pricePurchase", $data["pricePurchase"]);
        $req->bindParam(":deliver", $data["deliver"]);
        $req->bindParam(":noted", $data["noted"]);
        $req->bindParam(":datePurchase", $data["datePurchase"]);
        $req->bindParam(":dateDelivered", $data["dateDelivered"]);
        $req->bindParam(":note", $data["note"]);
        $req->bindParam(":idUser", $data["idUser"]);
        $req->bindParam(":idObject", $data["idObject"]);
        $req->bindParam(":idPurchase", $idPurchase);
        $req->execute();
    }

    /**
     * Obtenir tous les achats
     * 
     * @return array
     */
    public static function getAllHistoryByUser($id)
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT p.idPurchase, p.pricePurchase, p.deliver, p.noted, p.datePurchase, p.dateDelivered, p.note, p.idUser, p.idObject, o.title, o.basicPrice FROM purchase as p JOIN object as o ON p.idObject = o.idObject WHERE p.idUser = :idUser  ORDER BY p.datePurchase DESC");
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->bindParam(":idUser", $id);
        $req->execute();
        $purchases = $req->fetchAll();
        return $purchases;
    }
}
