<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $modele = $_POST['modele'];
    $reference = $_POST['reference'];
    $prix_jour = $_POST['prix_jour'];

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire vélo</title>
</head>
<body>

    <form method="POST" action="">

        <label>Modèle :</label>
        <input type="text" name="modele" required>

        <br><br>

        <label>Référence :</label>
        <input type="text" name="reference" required>

        <br><br>

        <label>Prix par jour :</label>
        <input type="text" name="prix_jour" required>

        <br><br>

        <button type="submit">Envoyer</button>

    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>

        <h3>Résultat :</h3>

        <p>Modèle : <?= htmlspecialchars($modele) ?></p>

        <p>Référence : <?= htmlspecialchars($reference) ?></p>

        <p>Prix par jour : <?= htmlspecialchars($prix_jour) ?></p>

    <?php endif; ?>

</body>
</html>
