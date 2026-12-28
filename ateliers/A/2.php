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

$sql = "SELECT * FROM velos";

$stm = $pdo->query($sql);
$velos = $stm->fetchAll(PDO::FETCH_ASSOC);

$plusCher = 0;
$veloCher = null;

foreach ($velos as $velo) {

    if ($plusCher < $velo['prix_jour']) {

        $plusCher = $velo['prix_jour'];
        $veloCher = $velo;

    }

}

if ($veloCher !== null) {

    echo "Modèle : " . htmlspecialchars($veloCher['modele']);
    echo "<br>";

    echo "Prix : " . htmlspecialchars($plusCher) . " DH";

}