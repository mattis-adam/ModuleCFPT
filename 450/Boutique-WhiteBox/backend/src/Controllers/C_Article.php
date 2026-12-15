<?php

/**
 * Page C_Article.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Contrôleur de la page article
 * Date : 25.04.2024
 */

namespace Core\Controllers;

use Core\Session;
use Core\Models\M_Object;
use Core\Models\M_Illustration;
use Core\Models\M_PrivateSales;
use Core\Views\View;
use Pecee\SimpleRouter\SimpleRouter;

/**
 * Class C_Article
 * 
 * Contrôleur de la page article
 */
class C_Article
{
    /**
     * Méthode index
     * 
     * Méthode pour afficher la page article
     * 
     * @return void
     */
    public function index($id)
    {
        // Vérifier si l'objet existe dans les ventes privées et si l'utilisateur n'a pas le droit de le voir
        if (M_PrivateSales::readByObject($id) && !M_PrivateSales::readByUser($id, Session::get("idUser"))){
            // Rediriger vers l'accueil
            header("Location: " . SimpleRouter::getUrl("/"));
            exit();
        }

        $object = M_Object::read($id);
        $illustrations = M_Illustration::getAllByObjet($id);
        View::render("V_Article.php", ["object" => $object, "illustrations" => $illustrations, "otherSales" => $this->otherSales()]);
    }

    /**
     * Méthode setIdArticleSession
     * 
     * Méthode pour définir l'ID de l'article dans la session
     * 
     * @param int $id ID de l'article
     * 
     * @return void
     */
    public function setIdArticleSession($id)
    {
        Session::init();
        Session::set("article_id", $id);
    }

    /**
     * Méthode otherSales
     * 
     * Méthode pour obtenir les autres ventes
     * 
     * @return array
     */
    public function otherSales()
    {
        $objects = M_Object::getAllPublicsSales();
        $illustrations = M_Illustration::getAll();

        $randomObjects = [];
        $cmpt = 0;

        // Vérifier si les objets sont différents
        while ($cmpt < 3) {
            $items = rand(0, count($objects) - 1);
            if (!in_array($objects[$items], $randomObjects)) {
                $randomObjects[] = $objects[$items];
                $cmpt++;
            }
        }

        // Ajouter les illustrations des objets respective dans le tableau
        foreach ($randomObjects as $indexObject => $object) {
            $oldId = "";
            foreach ($illustrations as $indexIllustration => $illustration) {
                if ($illustration->idObject != $oldId && $object->idObject == $illustration->idObject) {
                    $randomObjects[$indexObject]->illustrations[] = $illustration;
                    $oldId = $illustration->idObject;
                }
            }
        }

        return $randomObjects;
    }
}
