<?php

function validerVelo($data) {

    $erreurs = [];

    // Validate modele
    if (strlen(trim($data['modele'])) < 3) {
        $erreurs[] = "Le modèle doit contenir au moins 3 caractères.";
    }

    // Validate reference
    if (!preg_match('/^VEL-[0-9]{3}$/', $data['reference'])) {
        $erreurs[] = "La référence doit respecter le format VEL-000.";
    }

    // Validate prix_jour
    if (!is_numeric($data['prix_jour']) || $data['prix_jour'] <= 0) {
        $erreurs[] = "Le prix doit être un nombre positif.";
    }

    return $erreurs;
}

// Default values
$modele = "";
$reference = "";
$prix_jour = "";
$erreurs = [];
$valide = false;

// Form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $modele = trim($_POST['modele'] ?? '');
    $reference = trim($_POST['reference'] ?? '');
    $prix_jour = trim($_POST['prix_jour'] ?? '');

    $erreurs = validerVelo($_POST);

    if (empty($erreurs)) {
        $valide = true;
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Validation vélo</title>
</head>
<body>

    <?php if (!empty($erreurs)): ?>

        <ul style="color: red;">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach; ?>
        </ul>

    <?php endif; ?>

    <?php if ($valide): ?>

        <p style="color: green;">Valid bike</p>

    <?php endif; ?>

    <form method="POST" action="">

        <label>Modèle :</label>
        <input
            type="text"
            name="modele"
            value="<?= htmlspecialchars($modele) ?>"
        >

        <br><br>

        <label>Référence :</label>
        <input
            type="text"
            name="reference"
            value="<?= htmlspecialchars($reference) ?>"
        >

        <br><br>

        <label>Prix par jour :</label>
        <input
            type="text"
            name="prix_jour"
            value="<?= htmlspecialchars($prix_jour) ?>"
        >

        <br><br>

        <button type="submit">Valider</button>

    </form>

</body>
</html>