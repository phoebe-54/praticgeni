<?php
// app/Models/Achat.php

class Achat
{
    public string $nomProduit;
    public float $prix;
    public string $dateAchat; // format 'Y-m-d'

    public function __construct(string $nomProduit, float $prix, string $dateAchat)
    {
        $this->nomProduit = $nomProduit;
        $this->prix = $prix;
        $this->dateAchat = $dateAchat;
    }

    private static function getStorageFile(): string
    {
        return __DIR__ . '/../../storage_achats.json';
    }

    /**
     * Retourne tous les achats triés par date décroissante.
     * @return Achat[]
     */
    public static function all(): array
    {
        $file = self::getStorageFile();
        if (!file_exists($file)) {
            return [];
        }
        $data = json_decode(file_get_contents($file), true) ?? [];

        $achats = [];
        foreach ($data as $row) {
            $achats[] = new Achat(
                $row['nomProduit'],
                (float) $row['prix'],
                $row['dateAchat']
            );
        }

        // tri du plus récent au plus ancien
        usort($achats, function (Achat $a, Achat $b) {
            return strcmp($b->dateAchat, $a->dateAchat) * -1;
        });

        return $achats;
    }

    public function save(): void
    {
        $file = self::getStorageFile();
        $data = [];

        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true) ?? [];
        }

        $data[] = [
            'nomProduit' => $this->nomProduit,
            'prix' => $this->prix,
            'dateAchat' => $this->dateAchat,
        ];

        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
