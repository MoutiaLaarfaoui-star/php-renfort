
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

// DEFAULT VALUES
$id = "";
$nom = "";
$ref = "";
$prix = "";

// CLICK MODIFIER: GET DATA
if (isset($_POST['edit'])) {

    $id = $_POST['id'];

    $sql = "SELECT * FROM velos WHERE id = :id";
    $stm = $pdo->prepare($sql);
    $stm->execute([':id' => $id]);

    $velo = $stm->fetch(PDO::FETCH_ASSOC);

    if ($velo) {
        $nom = $velo['modele'];
        $ref = $velo['reference'];
        $prix = $velo['prix_jour'];
    }
}

// UPDATE DATA
if (isset($_POST['modifier'])) {

    $id = $_POST['id'];
    $nom = trim($_POST['nom']);
    $ref = trim($_POST['ref']);
    $prix = $_POST['prix'];

    $sql = "UPDATE velos
            SET modele = :nom,
                reference = :ref,
                prix_jour = :prix
            WHERE id = :id";

    $stm = $pdo->prepare($sql);

    $stm->execute([
        ':nom' => $nom,
        ':ref' => $ref,
        ':prix' => $prix,
        ':id' => $id
    ]);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// DISPLAY ALL VELOS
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

    <!-- FORM UPDATE -->

    <form action="" method="POST"
          class="border border-gray-300 p-4 flex gap-3">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars($id) ?>">

        <input type="text"
               class="border border-gray-300 p-4"
               name="nom"
               placeholder="Nom..."
               required
               value="<?= htmlspecialchars($nom) ?>">

        <input type="text"
               class="border border-gray-300 p-4"
               name="ref"
               placeholder="Référence..."
               required
               value="<?= htmlspecialchars($ref) ?>">

        <input type="number"
               step="0.01"
               min="0"
               class="border border-gray-300 p-4"
               name="prix"
               placeholder="Prix..."
               required
               value="<?= htmlspecialchars($prix) ?>">

        <button type="submit" name="modifier"
                class="bg-green-600 text-white p-4 rounded">
            Modifier
        </button>

    </form>


    <!-- TABLE -->

    <table class="border border-gray-400 mt-6 w-full">

        <thead>
            <tr class="border-b border-gray-400">
                <th>Modèle</th>
                <th>Référence</th>
                <th>Prix</th>
                <th>Action</th>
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
                        <?= htmlspecialchars($velo['prix_jour']) ?>
                    </td>

                    <td class="p-3">

                        <form method="POST">

                            <input type="hidden" name="id"
                                   value="<?= htmlspecialchars($velo['id']) ?>">

                            <button type="submit" name="edit"
                                    class="bg-red-300 p-3 rounded">
                                Modifier
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</body>
</html>
