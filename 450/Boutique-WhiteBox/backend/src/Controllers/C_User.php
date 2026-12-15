<?php

/**
 * Page C_User.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Contrôleur de la page utilisateur
 * Date : 29.04.2024
 */

namespace Core\Controllers;

use Core\Models\M_Purchase;
use Core\Models\M_User;
use Core\Models\M_PrivateSales;
use Core\Models\M_UserPrivateSales;
use Core\Session;
use Core\Views\View;
use Pecee\SimpleRouter\SimpleRouter;

/**
 * Class C_User
 * 
 * Contrôleur de la page utilisateur
 */
class C_User
{
    /**
     * Méthode index
     * 
     * Méthode pour afficher la page utilisateur
     * 
     * @return void
     */
    public function index()
    {
        $userData = M_User::read(Session::get("idUser"));
        $purchaseHistory = M_Purchase::getAllHistoryByUser(Session::get("idUser"));
        View::render("V_User.php", ["modePrivateSales" => false, "userData" => $userData, "purchaseHistory" => $purchaseHistory]);
    }

    /**
     * Méthode ventePrivées
     * 
     * Méthode pour afficher la page utilisateur en mode vente privée
     * 
     * @return void
     */
    public function private_sales()
    {
        $userData = M_User::read(Session::get("idUser"));
        $privateSales = M_PrivateSales::getAllPrivateSalesByUser(Session::get("idUser"));
        View::render("V_User.php", ["modePrivateSales" => true, "userData" => $userData, "privateSales" => $privateSales]);
    }

    /**
     * Méthode purchaseDelivered
     * 
     * Méthode pour marquer un achat comme livré
     * 
     * @param int $id
     * @return void
     */
    public function purchaseDelivered($id)
    {
        try {
            $purchase = M_Purchase::read($id);

            $data = [
                "pricePurchase" => $purchase->pricePurchase,
                "deliver" => 1,
                "noted" => $purchase->noted,
                "datePurchase" => $purchase->datePurchase,
                "dateDelivered" => date("Y-m-d H:i:s"),
                "note" => $purchase->note,
                "idUser" => $purchase->idUser,
                "idObject" => $purchase->idObject
            ];
            
            M_Purchase::update($id, $data);
            header("Location: " . SimpleRouter::getUrl("/user"));
            exit(); 
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }

    /**
     * Méthode purchaseNoted
     * 
     * Méthode pour marquer un achat comme noté
     * 
     * @param int $id
     * @return void
     */
    public function purchaseNoted($id)
    {
        try {
            $data = explode("_", $id);
            $id = $data[0];
            $note = $data[1] ? $data[1] : 0;

            $purchase = M_Purchase::read($id);

            $data = [
                "pricePurchase" => $purchase->pricePurchase,
                "deliver" => $purchase->deliver,
                "noted" => 1,
                "datePurchase" => $purchase->datePurchase,
                "dateDelivered" => $purchase->dateDelivered,
                "note" => $note,
                "idUser" => $purchase->idUser,
                "idObject" => $purchase->idObject
            ];
            
            M_Purchase::update($id, $data);
            header("Location: " . SimpleRouter::getUrl("/user"));
            exit(); 
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }

    /**
     * Méthode addCodePrivateSales
     * 
     * Méthode pour ajouter un code de vente privée
     * 
     * @return void
     */
    public function addCodePrivateSales()
    {
        $validation = $this->validate();

        if ($validation[0]) {
            $data = [
                "idUser" => Session::get("idUser"),
                "idPrivate_sales" => M_PrivateSales::readeByCode($validation[1])->idPrivate_sales,
            ];

            try {
                M_UserPrivateSales::create($data);

                header("Location: " . SimpleRouter::getUrl("/private_sales/codeAdded"));
                exit();
            } catch (\Exception $e) {
                header("Location: " . SimpleRouter::getUrl("/private_sales/codeAlreadyUsed"));
                exit();
            }
        } else {
            header("Location: " . SimpleRouter::getUrl("/private_sales/codeNotFound"));
            exit();
        }
    }

    /**
     * Méthode codeNotFound
     * 
     * Méthode pour afficher un message d'erreur si le code n'existe pas
     * 
     * @return void
     */
    public function codeNotFound()
    {
        $privateSales = M_PrivateSales::getAllPrivateSalesByUser(Session::get("idUser"));
        View::render("V_User.php", ["modePrivateSales" => true, "error" => true, "msgError" => "Ce code n'existe pas.", "userData" => M_User::read(Session::get("idUser")), "privateSales" => $privateSales]);
    }

    /**
     * Méthode codeAlreadyUsed
     * 
     * Méthode pour afficher un message d'erreur si le code a déjà été utilisé
     * 
     * @return void
     */
    public function codeAlreadyUsed()
    {
        $privateSales = M_PrivateSales::getAllPrivateSalesByUser(Session::get("idUser"));
        View::render("V_User.php", ["modePrivateSales" => true, "error" => true, "msgError" => "Ce code a déjà été utilisé.", "userData" => M_User::read(Session::get("idUser")), "privateSales" => $privateSales]);
    }

    /**
     * Méthode codeAdded
     * 
     * Méthode pour afficher un message de succès si le code a bien été ajouté
     * 
     * @return void
     */
    public function codeAdded()
    {
        $privateSales = M_PrivateSales::getAllPrivateSalesByUser(Session::get("idUser"));
        View::render("V_User.php", ["modePrivateSales" => true, "success" => true, "msgSuccess" => "Le code a bien été ajouté.", "userData" => M_User::read(Session::get("idUser")), "privateSales" => $privateSales]);
    }

    /**
     * Méthode validate
     * 
     * Méthode pour valider le code de vente privée
     * 
     * @return array
     */
    public function validate()
    {
        // Récupérer le code de vente privée
        $addCodePrivateSales = filter_input(INPUT_POST, "codePrivateSales", FILTER_SANITIZE_FULL_SPECIAL_CHARS); 

        // Vérifier si les champs sont vides ou nuls
        if (empty($addCodePrivateSales) || $addCodePrivateSales === null) {
            return [false];
        }

        // Vérifier si le code correspond au code haser dans la base
        $allCodePrivateSales = M_PrivateSales::getAllCode();
        
        foreach ($allCodePrivateSales as $code) {
            if (password_verify($addCodePrivateSales, $code->code)) {
                return [true, $code->code, $addCodePrivateSales];
            }
        } 

        return [false];
    }
}
