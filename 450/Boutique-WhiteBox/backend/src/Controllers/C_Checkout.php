<?php

/**
 * Page C_Checkout.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Contrôleur de la page finalisation de commande
 * Date : 29.04.2024
 */

namespace Core\Controllers;

use Core\Functions;
use Core\Models\M_Object;
use Core\Models\M_Purchase;
use Core\Models\M_PrivateSales;
use Core\Session;
use Core\Views\View;
use Pecee\SimpleRouter\SimpleRouter;

/**
 * Class C_Checkout
 * 
 * Contrôleur de la page finalisation de commande
 */
class C_Checkout
{
    /**
     * Méthode index
     * 
     * Méthode pour afficher la page finalisation de commande
     * 
     * @return void
     */
    public function index($id)
    {
        // Vérifier si l'objet existe dans les ventes privées et si l'utilisateur n'a pas le droit de le voir et que la date de commencement de la vente n'est pas encore arrivée ou la vente est terminée
        if (M_PrivateSales::readByObject($id) && !M_PrivateSales::readByUser($id, Session::get("idUser")) || M_Object::read($id)->startDateTime > date("Y-m-d H:i:s") || M_Object::read($id)->endDateTime < date("Y-m-d H:i:s")){
            // Rediriger vers l'accueil
            header("Location: " . SimpleRouter::getUrl("/"));
            exit();
        }

        $object = M_Object::read($id);
        // Vérifier si l'objet a encore du stock disponible sinon rediriger vers l'accueil
        if ($object->remainingStock > 0) {
            View::render("V_Checkout.php", ["object" => $object]);
        } else {
            header("Location: " . SimpleRouter::getUrl("/"));
            exit();
        }
    }

    /**
     * Méthode purchase
     * 
     * Méthode pour effectuer un achat
     * 
     * @param int $id
     * 
     * @return void
     */
    public function purchase($id)
    {
        $validate = $this->validate(); // Validation des données de la carte de crédit
        if ($validate[0]) {
            $object = M_Object::read($id);
            $data = [
                "pricePurchase" => Functions::calculatePrice($object->basicPrice, $object->totalStock, $object->remainingStock),
                "deliver" => 0,
                "noted" => 0,
                "datePurchase" => date("Y-m-d H:i:s"),
                "dateDelivered" => null,
                "note" => 0,
                "idUser" => Session::get("idUser"),
                "idObject" => $id
            ];

            if (M_Purchase::create($data) !== null) {

                try {
                    $data = [
                        "remainingStock" => $object->remainingStock - 1,
                    ];

                    M_Object::update($id, $data);

                    header("Location: " . SimpleRouter::getUrl("user"));
                    exit();
                } catch (\Exception $e) {
                    echo $e->getMessage();
                }
            } else {
                View::render("V_Checkout.php", ["object" => M_Object::read($id), "error" => true, "msgError" => "Erreur lors de l'achat"]);
            }
        } else {
            View::render("V_Checkout.php", ["object" => M_Object::read($id), "error" => !$validate[0], "msgError" => $validate[1]]);
        }
    }

    /**
     * Méthode validate
     * 
     * Méthode pour valider les données de la carte de crédit
     * 
     * @return array
     */
    public function validate()
    {
        // Récupération des données de la carte de crédit
        $numberCard = filter_input(INPUT_POST, "cardNumber", FILTER_SANITIZE_NUMBER_INT);
        $dateExpirationMM = filter_input(INPUT_POST, "MM", FILTER_SANITIZE_NUMBER_INT);
        $dateExpirationYY = filter_input(INPUT_POST, "YYYY", FILTER_SANITIZE_NUMBER_INT);
        $cvv = filter_input(INPUT_POST, "cvv", FILTER_SANITIZE_NUMBER_INT);

        // Vérificcation que les champs sont remplis (non vide ou null)
        if ($numberCard != null && $dateExpirationMM != null && $dateExpirationYY != null && $cvv != null) {
            // Vérification de la validité de la carte
            if (strlen($numberCard) == 16 && strlen($dateExpirationMM) == 2 && strlen($dateExpirationYY) == 4 && strlen($cvv) == 3) {
                // Vérification de la validité de la date d'expiration
                if ($dateExpirationMM >= 1 && $dateExpirationMM <= 12 && $dateExpirationYY >= 2024 && $dateExpirationYY <= 2034) {
                    // Vérification de la validité du CVV
                    if ($cvv >= 100 && $cvv <= 999) {
                        return [true, "Paiement effectué"];
                    } else {
                        return [false, "CVV invalide"];
                    }
                } else {
                    return [false, "Date d'expiration invalide"];
                }
            } else {
                return [false, "Carte invalide"];
            }
        } else {
            return [false, "Champs non remplis correctement"];
        }
    }
}
