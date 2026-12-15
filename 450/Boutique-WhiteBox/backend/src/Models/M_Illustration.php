<?php
/**
 * Page M_Illustration.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Model Illustration
 * Date : 29.04.2024
 */

namespace Core\Models;
use Core\Models\Model;
use PDO;

/**
 * Class M_Illustration
 * 
 * Model de la table Illustration
 */
class M_Illustration extends Model
{
    // Propriétés
    protected int $idIllustration;
    protected string $image;
    protected int $idObject;

    // Constructeur
    public function __construct($idIllustration = 0, $image = "", $idObject = 0)
    {
        $this->$idIllustration = $idIllustration;
        $this->$image = $image;
        $this->$idObject = $idObject;
    }

    #region getters/setters

    public function getIdIllustration()
    {
        return $this->idIllustration;
    }

    public function setIdIllustration(int $idIllustration)
    {
        $this->$idIllustration = $idIllustration;
    }

    public function getImage()
    {
        return $this->image;
    }

    public function setImage(string $image)
    {
        $this->$image = $image;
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
     * Obtenir toutes les illustrations
     * 
     * @return array
     */
    public static function getAll()
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT idIllustration, image, idObject FROM illustration");
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->execute();
        $illustrations = $req->fetchAll();
        return $illustrations;
    }

    /**
     * Obtenir toutes les illustrations par objet
     * 
     * @param int $idObject
     * @return array
     */
    public static function getAllByObjet(int $idObject)
    {
        $db = static::getDB();
        $req = $db->prepare("SELECT idIllustration, image, idObject FROM illustration WHERE idObject = :idObject");
        $req->bindParam(":idObject", $idObject);
        $req->setFetchMode(PDO::FETCH_OBJ);
        $req->execute();
        $illustrations = $req->fetchAll();
        return $illustrations;
    }
}
