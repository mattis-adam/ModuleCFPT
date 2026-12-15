<?php

/**
 * Page C_Home.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Contrôleur de la page d'accueil
 * Date : 25.04.2024
 */

namespace Core\Controllers;

use Core\Functions;
use Core\Models\M_Object;
use Core\Models\M_Illustration;
use Core\Session;
use Core\Views\View;
use Pecee\SimpleRouter\SimpleRouter;

/**
 * Class C_Home
 * 
 * Contrôleur de la page d'accueil
 */
class C_Home
{
    /**
     * Méthode index
     * 
     * Méthode pour afficher la page d'accueil
     * 
     * @return void
     */
    public function index()
    {
        // Vérifier s'il y a un filtre de tri
        if (isset($_GET['sort'])) {
            $selectedSortOption = filter_input(INPUT_GET, 'sort', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $data = $this->sortObjects($selectedSortOption);
        } else {
            $data = $this->getObjects();
        }


        View::render("V_Home.php", ["dataSell" => $data]);
    }

    /**
     * Méthode sortObjects
     * 
     * Méthode pour trier les objets
     * 
     * usort sert à trier un tableau en utilisant une fonction de comparaison
     * ça veut dire que la fonction de comparaison va comparer deux éléments du tableau et retourner un entier négatif si le premier élément est plus petit que le deuxième, un entier positif si le premier élément est plus grand que le deuxième et 0 si les deux éléments sont égaux
     * 
     * @param string $selectedSortOption
     * 
     * @return array
     */
    public function sortObjects($selectedSortOption)
    {
        if ($this->validateRequestData($selectedSortOption)) {
            $dataSorted = $this->getObjects();

            if ($selectedSortOption == "endDateTime") {
                // Si le temps restant est égal à "", on ne l'affiche pas
                $dataSorted["objects"] = array_filter($dataSorted["objects"], function ($object) {
                    return Functions::getRemainingTime($object->endDateTime, false, $object->remainingStock) != "";
                });

                // Trier les objets par temps restant et les mettre dans un tableau
                $dataSorted["objects"] = array_map(function ($object) {
                    $object->remainingTime = Functions::getRemainingTime($object->endDateTime, false, $object->remainingStock);
                    return $object;
                }, $dataSorted["objects"]);

                // Supprimer les objets dont les ventes n'on pas encore commencé
                $dataSorted["objects"] = array_filter($dataSorted["objects"], function ($object) {
                    return strpos($object->remainingTime, "La vente débutera") === false;
                });
            } elseif ($selectedSortOption == "basicPrice") {
                // Trier les objets par prix calculé
                usort($dataSorted["objects"], function ($a, $b) {
                    return Functions::calculatePrice($a->basicPrice, $a->totalStock, $a->remainingStock) <=> Functions::calculatePrice($b->basicPrice, $b->totalStock, $b->remainingStock);
                });
            } elseif ($selectedSortOption == "remainingStock") {
                // Trier les objets dans l'ordre croissant de stock restant et enlever les objets sans stock
                $dataSorted["objects"] = array_filter($dataSorted["objects"], function ($object) {
                    return $object->remainingStock > 0;
                });

                usort($dataSorted["objects"], function ($a, $b) {
                    return $a->remainingStock <=> $b->remainingStock;
                });
                
            } elseif ($selectedSortOption == "privateSell") {
                // Filtrer les ventes privées
                $dataSorted["objects"] = array_filter($dataSorted["objects"], function ($object) {
                    return $object->privateSell == true;
                });

                return $dataSorted;
            }

            return $dataSorted;
        }

        SimpleRouter::response()->redirect('/404');
    }

    /**
     * Méthode validateRequestData
     * 
     * Méthode pour valider les données de la requête
     * 
     * @param string $selectedSortOption
     * 
     * @return bool
     */
    public function validateRequestData($selectedSortOption)
    {
        if (isset($selectedSortOption)) {
            // Vérifier qu'il s'agit bien l'un de mes donnees attendues
            if ($selectedSortOption == "endDateTime" || $selectedSortOption == "basicPrice" || $selectedSortOption == "remainingStock" || $selectedSortOption == "privateSell") {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    /**
     * Méthode getObjects
     * 
     * Méthode pour obtenir les objets
     * 
     * @return array
     */
    public function getObjects()
    {
        Session::init();

        $objectsPub = M_Object::getAllPublicsSales();
        $objectsPrv = M_Object::getAllPrivateSales(Session::get("idUser"));

        // Ajouter pour les vente privées un champs PrivateSell true
        if ($objectsPrv != null) {
            foreach ($objectsPrv as $object) {
                $object->privateSell = true;
            }
        }

        // Ajouter pour les vente public un champs PrivateSell false
        if ($objectsPub != null) {
            foreach ($objectsPub as $object) {
                $object->privateSell = false;
            }
        }

        if ($objectsPrv != null) {
            $objects = array_merge($objectsPub, $objectsPrv);
        } else {
            $objects = $objectsPub;
        }

        $illustrations = M_Illustration::getAll();

        return ["objects" => $objects, "illustrations" => $illustrations];
    }
}
