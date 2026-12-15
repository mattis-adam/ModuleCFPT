<?php
/**
 * Page M_UserPrivateSales.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Model UserPrivateSales
 * Date : 08.05.2024
 */

namespace Core\Models;
use Core\Models\Model;
use PDO;
use Core\Session;
use DateTime;

/**
 * Class M_UserPrivateSales 
 * 
 * Model de la table User_private_sales
 */
class M_UserPrivateSales extends Model
{
    // Propriétés
    protected int $idUser;
    protected int $idPrivate_sales;

    // Constructeur
    public function __construct($idUser = 0, $idPrivate_sales = 0)
    {
        $this->$idUser = $idUser;
        $this->$idPrivate_sales = $idPrivate_sales;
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

    public function getIdPrivate_sales()
    {
        return $this->idPrivate_sales;
    }

    public function setIdPrivate_sales(int $idPrivate_sales)
    {
        $this->$idPrivate_sales = $idPrivate_sales;
    }

    #endregion getters/setters

    // Méthode

    /**
     * Créer une liaison entre un utilisateur et une vente privée
     * 
     * @param array $data
     * @return int
     */
    public static function create(array $data)
    {
        $db = static::getDB();
        $req = $db->prepare("INSERT INTO user_private_sales (idUser, idPrivate_sales) VALUES (:idUser, :idPrivate_sales)");
        $req->bindParam(":idUser", $data["idUser"]);
        $req->bindParam(":idPrivate_sales", $data["idPrivate_sales"]);
        $req->execute();
        return $db->lastInsertId();
    }
}
