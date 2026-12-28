
<?php

$host = "localhost";
$dbname = "velo_nador";
$username = "root";
$password = "MLaa201963$/";

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Connection failed: " . $e->getMessage());

}

if (isset($_POST['ajouter'])) {

    $nom = trim($_POST['nom']);
    $ref = trim($_POST['ref']);
    $prix = $_POST['prix'];

    $check = $pdo->prepare(
        "SELECT COUNT(*) FROM velos WHERE reference = :ref"
    );

    $check->execute([
        ':ref' => $ref
    ]);

    $exists = $check->fetchColumn();

    if ($exists > 0) {

        echo "Erreur : Cette référence existe déjà !";

    } else {

        $sql = "INSERT INTO velos (modele, reference, prix_jour)
                VALUES (:nom, :ref, :prix)";

        $stm = $pdo->prepare($sql);

        $stm->execute([
            ':nom' => $nom,
            ':ref' => $ref,
            ':prix' => $prix
        ]);

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;

    }
}


$sql = "SELECT * FROM velos";

$stm = $pdo->query($sql);

$velos = $stm->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Velo Nador</title>
</head>

<body class="p-6">

    <form action="" method="POST" class="border border-gray-300 p-4 flex gap-3">

        <input type="text"
               class="border border-gray-300 p-4"
               name="nom"
               placeholder="Nom..."
               required>

        <input type="text"
               class="border border-gray-300 p-4"
               name="ref"
               placeholder="Référence..."
               required>

        <input type="number"
               step="0.01"
               min="0"
               class="border border-gray-300 p-4"
               name="prix"
               placeholder="Prix..."
               required>

        <button type="submit" name="ajouter"
                class="bg-green-600 text-white p-4 rounded">
            Ajouter
        </button>

    </form>

    <?php if (isset($error)): ?>
        <p class="text-red-500 mt-3">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <table class="border border-gray-400 mt-6 w-full">

        <thead>
            <tr class="border-b border-gray-400">
                <th class="p-3">Modèle</th>
                <th class="p-3">Référence</th>
                <th class="p-3">Prix</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($velos as $velo): ?>

                <tr class="border-b border-gray-300">

                    <td class="p-3">
                        <?= htmlspecialchars($velo['modele']) ?>
                    </td>

                    <td class="p-3">
                        <?= htmlspecialchars($velo['reference']) ?>
                    </td>

                    <td class="p-3">
                        <?= htmlspecialchars($velo['prix_jour']) ?> DH
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</body>
</html>
