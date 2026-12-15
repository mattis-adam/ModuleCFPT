<?php

/**
 * Page Functions.php
 * 
 * Projet  : TPI - Parankoka
 * @author  : Bob Eponge
 * @version : 1.0.0
 * Description : Fonctions utiles
 * Date : 30.04.2024
 */

namespace Core;

use DateTime;

/**
 * Class Functions
 *
 * Classe contenant des fonctions utiles
 */
class Functions
{
    /**
     * Fonction getRemainingTime
     * 
     * Fonction pour obtenir le temps restant
     * 
     * @param string $time
     * @param bool $longString
     * @param int $remainingStock
     * 
     * @return string
     */
    public static function getRemainingTime($time, $longString, $remainingStock = 1)
    {
        if ($remainingStock >= 1) {
            $endDateTime = new DateTime($time);
            $now = new DateTime();
            if ($endDateTime > $now) {
                $diff = $endDateTime->diff($now);
                $remainingTime = "";
                $colorTime = "";
                if ($diff->days > 0) {
                    $remainingTime .= $diff->days . " jours ";
                    if ($colorTime == "") {
                        $colorTime = "primary";
                    }
                }
                if ($diff->h > 0) {
                    $remainingTime .= $diff->h . " heures ";
                    if ($colorTime == "") {
                        $colorTime = "warning";
                    }
                }
                if ($diff->i > 0) {
                    $remainingTime .= $diff->i . " minutes ";
                    if ($colorTime == "") {
                        $colorTime = "danger";
                    }
                }
                if ($longString) {
                    return "<div style='width: 50%; text-align: justify;' class='card border-" . $colorTime . " fs-5 text-center pt-2 ps-2 pe-2' id='hourglass'><p class='text-dark '><i class='bi bi-hourglass-split text-" . $colorTime . "'></i> Vous avez approximativement <strong class='text-" . $colorTime . "'>" . $remainingTime . "</strong> avant la fin de la vente</p></div>";
                } else {
                    return "<p class='fw-bold text-" . $colorTime . "'>" . $remainingTime . "</p>";
                }
            } else {
                if ($longString) {
                    return "<p class='fs-5 text-danger'>Temps expiré</p>";
                } else {
                    return "<p class='fw-bold text-danger'>Temps expiré</p>";
                }
            }
        }
    }

    /**
     * Fonction verifyDiffTime
     * 
     * Fonction pour vérifier le temps restant
     * 
     * @param string $time
     * 
     * @return bool
     */
    public static function verifyDiffTime($time)
    {
        $endDateTime = new DateTime($time);
        $now = new DateTime();
        if ($endDateTime > $now) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Fonction getStockInfo
     * 
     * Fonction pour obtenir les informations sur le stock
     * 
     * @param int $remainingStock
     * @param int $totalStock
     * 
     * @return string
     */
    public static function getStockInfo($remainingStock, $totalStock)
    {
        if ($remainingStock == 0) { // Si le stock est épuisé
            return "<p class='text-danger'>Stock épuisé</p>";
        } elseif ($remainingStock == 1) { // Si il reste 1 article
            return "<p class='text-danger'>1 pièce restante</p>";
        } elseif ($remainingStock / $totalStock <= 0.2) { // Si il reste moins de 20% du stock
            return "<p class='text-warning'>moins de " . $remainingStock . " pièces restantes</p>";
        } elseif ($remainingStock / $totalStock == 1) { // Si il reste 100% du stock
            return "<p class='text-success'>Stock complet</p><p class='text-center text-success'>(" . $remainingStock . " pièces)</p>";
        } else {
            return "<p class='text-success'>plus de " . round($remainingStock / $totalStock * 100) . "% du stock restant</p>";
        }
    }

    /**
     * Fonction calculatePrice
     * 
     * Fonction pour calculer le prix
     * 
     * @param float $basicPrice
     * @param int $totalStock
     * @param int $remainingStock
     * 
     * @return float
     */
    public static function calculatePrice($basicPrice, $totalStock, $remainingStock)
    {
        if ($totalStock != 0) {

            $nombreVentes = $totalStock - $remainingStock;
            // Calculer du ratio de ventes par rapport au stock total
            $ratioVentes = $nombreVentes / $totalStock;

            $discountMax = 0.5; // Réduction max 50%

            if ($ratioVentes <= 0.6) {
                // De 0% à 60% du stock total vendu => réduction de 50%
                $discount = $discountMax;
            } elseif ($ratioVentes <= 0.8) {
                // De 60% à 80% du stock total vendu => réduction de 40%
                $discount = 0.4;
            } elseif ($ratioVentes <= 0.9) {
                // De 80% à 90% du stock total vendu => réduction de 20%
                $discount = 0.2;
            } else {
                // De 90% à 100% du stock total vendu => pas réduction
                $discount = 0;
            }

            // Calculer le prix final en appliquant la réduction
            $prixFinal = $basicPrice * (1 - $discount);

            // Si il reste 1 article en stock => mettre le plein tarif
            if ($remainingStock == 1) {
                $prixFinal = $basicPrice;
            }

            return $prixFinal;
        } else {
            return 0;
        }
    }

    /**
     * Fonction passwordHash
     * 
     * Fonction pour hacher le mot de passe
     * 
     * @param string $password
     * 
     * @return string
     */
    public static function passwordHash(string $password)
    {
        // Générer un sel aléatoire
        $options = [
            'memory_cost' => 1 << 17,  // 128 MB
            'time_cost'   => 4,      // 4 iterations
            'threads'     => 2,      // Utilize 2 threads
        ];

        // Hacher le mot de passe avec option de base
        return password_hash($password, PASSWORD_DEFAULT, $options);
    }
}

