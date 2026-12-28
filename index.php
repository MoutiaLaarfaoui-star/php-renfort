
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

// DISPLAY ALL VELOS
$sql = "SELECT
    l.client,
    v.modele,
    l.prix_total
FROM locations l
INNER JOIN velos v
    ON l.velo_id = v.id";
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


    <table class="border border-gray-400 mt-6 w-full">

        <thead>
            <tr class="border-b border-gray-400">
                <th>client</th>
                <th>modele</th>
                <th>Prix</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($velos as $velo): ?>

                <tr class="border-b border-gray-300">

                    <td class="p-3">
                        <?= htmlspecialchars($velo['client']) ?>
                    </td>

                    <td class="p-3">
                        <?= htmlspecialchars($velo['modele']) ?>
                    </td>

                    <td class="p-3">
                        <?= htmlspecialchars($velo['prix_total']) ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</body>
</html>
