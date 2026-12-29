<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/index.php';

$error = "";

if (isset($_POST['submit'])) {
    $nom = trim($_POST['nom'] ?? '');
    $prix = trim($_POST['prix_jour'] ?? '');
    $stock = trim($_POST['stock'] ?? '');

    
    $sql = "INSERT INTO accessoires (nom, prix_jour, stock) 
    VALUES (:nom, :prix, :stock)";

    $stm = $pdo->prepare($sql);
    $stm->execute([
        ':nom' => $nom,
        ':prix' => $prix,
        ':stock' => $stock
    ]);

    header('location: index.php');
    exit();
    

    
    
}

