<?php
// app/Views/achats_form.php

ob_start();
?>
<h1>Ajouter un achat</h1>

<?php if (!empty($errors)): ?>
    <div class="errors">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="/gestion_courses/public/?action=store" method="post">
    <div>
        <label>Nom du produit</label><br>
        <input type="text" name="nomProduit" required
               value="<?= htmlspecialchars($_POST['nomProduit'] ?? '') ?>">
    </div>

    <div>
        <label>Prix</label><br>
        <input type="number" name="prix" min="0.01" step="0.01" required
               value="<?= htmlspecialchars($_POST['prix'] ?? '') ?>">
    </div>

    <div>
        <label>Date d'achat</label><br>
        <input type="date" name="dateAchat"
               value="<?= htmlspecialchars($_POST['dateAchat'] ?? date('Y-m-d')) ?>"
               required>
    </div>

    <button type="submit">Ajouter l'achat</button>
</form>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
