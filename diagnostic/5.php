<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body>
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

    echo "Database connected successfully!";

} catch (PDOException $e) {

    die("Connection failed: " . $e->getMessage());

}

$sql = "
select * from velos";

$stm = $pdo->query($sql);
$velos = $stm->fetchAll(PDO::FETCH_ASSOC)
    ?>
<table class="border border-gray-400">

    <thead>
        <tr class="border-b border-gray-400">
            <th>Modèle</th>
            <th>Prix</th>
        </tr>
    </thead>

    <tbody>
         <?php foreach ($velos as $velo): ?>

        <tr>
            <td><?= htmlspecialchars($velo['modele']) ?></td>
            <td><?= htmlspecialchars($velo['prix_jour']) ?></td>
        </tr>

    <?php endforeach; ?>
    </tbody>

</table>
</body>
</html>