<?php
// tests/StatistiqueServiceTest.php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/Services/StatistiqueService.php';

class StatistiqueServiceTest extends TestCase
{
    public function testTopProduitRetournePommePourListePommePoirePomme(): void
    {
        $service = new StatistiqueService();

        $produits = ['pomme', 'poire', 'pomme'];

        $resultat = $service->calculerTopProduitDepuisListeProduits($produits);

        $this->assertEquals('pomme', $resultat);
    }
}
