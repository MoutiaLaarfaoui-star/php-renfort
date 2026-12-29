
<?php

require_once __DIR__ . '/ateliers/C/db.php';

$erreur = "";

if (isset($_POST['submit'])) {

    $modele = trim($_POST['modele'] ?? '');
    $reference = trim($_POST['reference'] ?? '');
    $prix = trim($_POST['prix'] ?? '');
    

    if ($modele === '' || $reference === '' || $prix === '') {

        $erreur = "Tous les champs sont obligatoires.";

    } elseif (!is_numeric($prix) || $prix <= 0) {

        $erreur = "Le prix doit être un nombre positif.";

    } else {

        $sql = "SELECT COUNT(*) from velos where reference = :reference";

        

        $stm = $pdo->prepare($sql);

        $stm->execute([
            ':reference' => $reference
        ]);
        
        $total = $stm->fetchColumn();

        if ($total > 0) {
             $erreur = "This reference already exists.";
        } else {
            $sql = "INSERT INTO velos (modele, reference, prix_jour)
                VALUES (:modele, :reference, :prix)";

        $stm = $pdo->prepare($sql);

        $stm->execute([
            ':modele' => $modele,
            ':reference' => $reference,
            ':prix' => (int)$prix
        ]);

         header("Location: index.php");
        exit;

        }

       
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un vélo</title>
</head>
<body>

    <?php if ($erreur !== ''): ?>
        <p style="color:red;">
            <?= htmlspecialchars($erreur) ?>
        </p>
    <?php endif; ?>

    <form action="" method="POST">

        <label>
            Modèle :
            <input type="text" name="modele" required>
        </label>

        <br><br>

        <label>
            Référence :
            <input type="text" name="reference" required>
        </label>

        <br><br>

        <label>
            Prix :
            <input type="number" name="prix" min="1" step="1" required>
        </label>

        <br><br>

        <button type="submit" name="submit">Ajouter</button>

    </form>

</body>
</html>
