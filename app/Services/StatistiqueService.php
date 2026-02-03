<?php
// app/Services/StatistiqueService.php

require_once __DIR__ . '/../Models/Achat.php';

class StatistiqueService
{
    /**
     * Top produit à partir d'une liste d'objets Achat.
     * @param Achat[] $achats
     */
    public function calculerTopProduit(array $achats): ?string
    {
        if (empty($achats)) {
            return null;
        }

        $compteur = [];

        foreach ($achats as $achat) {
            $nom = $achat->nomProduit;
            if (!isset($compteur[$nom])) {
                $compteur[$nom] = 0;
            }
            $compteur[$nom]++;
        }

        $topProduit = null;
        $max = 0;

        foreach ($compteur as $produit => $count) {
            if ($count > $max) {
                $max = $count;
                $topProduit = $produit;
            }
        }

        return $topProduit;
    }

    /**
     * Bilan financier sur une liste d'achats.
     * @param Achat[] $achats
     */
    public function calculerTotalDepenses(array $achats): float
    {
        $total = 0.0;
        foreach ($achats as $achat) {
            $total += $achat->prix;
        }
        return $total;
    }

    /**
     * Variante pour les tests : top produit à partir d'une liste de noms de produits.
     * @param string[] $produits
     */
    public function calculerTopProduitDepuisListeProduits(array $produits): ?string
    {
        if (empty($produits)) {
            return null;
        }

        $compteur = [];

        foreach ($produits as $p) {
            if (!isset($compteur[$p])) {
                $compteur[$p] = 0;
            }
            $compteur[$p]++;
        }

        $topProduit = null;
        $max = 0;

        foreach ($compteur as $produit => $count) {
            if ($count > $max) {
                $max = $count;
                $topProduit = $produit;
            }
        }

        return $topProduit;
    }
}
