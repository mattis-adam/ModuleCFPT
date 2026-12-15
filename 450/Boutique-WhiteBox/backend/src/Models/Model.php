<?php
/**
 * Page Model.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Modèle de base
 * Date     : 25.04.2024
 */

namespace Core\Models;

use PDO;
use Core\Config\ConfigDatabase;

/**
 * Class Model
 * 
 * Modèle de base
 */
abstract class Model
{

    /**
     * Méthode getDB
     * 
     * Méthode pour se connecter à la base de données
     * 
     * @return PDO
     */
    protected static function getDB()
    {
        static $db = null;

        if ($db === null) {
            $dsn = 'mysql:host=' . ConfigDatabase::DB_HOST . ';dbname=' . ConfigDatabase::DB_NAME . ';charset=utf8';
            $db = new PDO($dsn, ConfigDatabase::DB_USER, ConfigDatabase::DB_PASSWORD);

            // Throw an Exception when an error occurs
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }

        return $db;
    }
}