<?php
// app/Views/achats_list.php

ob_start();
?>
<h1>Historique des achats</h1>

<?php if (empty($achats)): ?>
    <p>Aucun achat enregistré pour le moment.</p>
<?php else: ?>
    <table>
        <thead>
        <tr>
            <th>Date</th>
            <th>Produit</th>
            <th>Prix</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($achats as $achat): ?>
            <tr>
                <td><?= htmlspecialchars($achat->dateAchat) ?></td>
                <td><?= htmlspecialchars($achat->nomProduit) ?></td>
                <td><?= number_format($achat->prix, 2, ',', ' ') ?> FCFA</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Top produit</h2>
    <p>
        <?php if ($topProduit === null): ?>
            Aucun produit.
        <?php else: ?>
            Produit le plus acheté :
            <strong><?= htmlspecialchars($topProduit) ?></strong>
        <?php endif; ?>
    </p>

    <h2>Bilan financier</h2>
    <p>Total dépensé :
        <strong><?= number_format($totalDepenses, 2, ',', ' ') ?> FCFA</strong>
    </p>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
