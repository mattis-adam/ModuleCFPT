<?php
/**
 * Page ConfigDatabase.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Page de configuration de la base de données
 * Date : 25.04.2024
 */

namespace Core\Config;

/**
 * Class ConfigDatabase
 * 
 * Contient les informations de connexion à la base de données
 */
class ConfigDatabase
{

    /**
     * L'hôte de la base de données
     * @var string
     */
    const DB_HOST = 'mariadb';

    /**
     * Port de la base de données
     * @var int
     */
    const DB_PORT = 3306;

    /**
     * Nom de la base de données
     * @var string
     */
    const DB_NAME = 'tpi_parankoka';

    /**
     * Nom d'utilisateur de la base de données
     * @var string
     */
    const DB_USER = 'root';

    /**
     * Mot de passe de la base de données
     * @var string
     */
    const DB_PASSWORD = 'super';

    /**
     * Afficher les erreurs
     * @var boolean
     */
    const SHOW_ERRORS = true;
}










