<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/index.php';
require_once __DIR__ . '/fonctions.php';

$erreurs = [];

if (isset($_POST['submit'])) {
    $nom = trim($_POST['nom'] ?? '');
    $prix = trim($_POST['prix_jour'] ?? '');
    $stock = trim($_POST['stock'] ?? '');

    $erreurs = validerAccessoire($_POST);

    if (empty($erreurs)) {
        $sql = "INSERT INTO accessoires (nom, prix_jour, stock) 
        VALUES (:nom, :prix, :stock)";
    
        $stm = $pdo->prepare($sql);
        $stm->execute([
            ':nom' => $nom,
            ':prix' => $prix,
            ':stock' => $stock
        ]);

        $erreurs = [];
    
        header('location: index.php');
        exit();
    }
    

    
    
}

