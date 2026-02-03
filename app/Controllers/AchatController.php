<?php
// app/Controllers/AchatController.php

require_once __DIR__ . '/../Models/Achat.php';
require_once __DIR__ . '/../Services/StatistiqueService.php';

class AchatController
{
    private StatistiqueService $statService;

    public function __construct()
    {
        $this->statService = new StatistiqueService();
    }

    public function index(): void
    {
        $achats = Achat::all();

        $topProduit = $this->statService->calculerTopProduit($achats);
        $totalDepenses = $this->statService->calculerTotalDepenses($achats);

        $title = "Historique des achats";
        require __DIR__ . '/../Views/achats_list.php';
    }

    public function create(): void
    {
        $title = "Ajouter un achat";
        $errors = [];
        require __DIR__ . '/../Views/achats_form.php';
    }

    public function store(): void
    {
        $errors = [];

        $nomProduit = trim($_POST['nomProduit'] ?? '');
        $prix = (float) ($_POST['prix'] ?? 0);
        $dateAchat = $_POST['dateAchat'] ?? date('Y-m-d');

        if ($nomProduit === '') {
            $errors[] = "Le nom du produit est obligatoire.";
        }
        if ($prix <= 0) {
            $errors[] = "Le prix doit être un nombre positif.";
        }
        if ($dateAchat === '') {
            $errors[] = "La date d'achat est obligatoire.";
        }

        if (!empty($errors)) {
            $title = "Ajouter un achat";
            require __DIR__ . '/../Views/achats_form.php';
            return;
        }

        $achat = new Achat($nomProduit, $prix, $dateAchat);
        $achat->save();

        // adapter l'URL si besoin selon ton virtualhost
        header('Location: /gestion_courses/public/?action=index');
        exit;
    }
}
