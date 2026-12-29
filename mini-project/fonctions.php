<?php

function validerAccessoire($data) {

    $erreurs = [];

    $nom = trim($data['nom'] ?? '');
    $prix = $data['prix_jour'] ?? '';
    $stock = $data['stock'] ?? '';


    $longueurNom = strlen($nom);

    if ($longueurNom < 2 || $longueurNom > 40) {
        $erreurs[] = "Le nom doit contenir entre 2 et 40 caractères.";
    }

    if (
        filter_var($prix, FILTER_VALIDATE_INT) === false ||
        $prix < 500 ||
        $prix > 10000
    ) {
        $erreurs[] = "Le prix doit être un nombre entier entre 500 et 10000 DH.";
    }

    if (
        filter_var($stock, FILTER_VALIDATE_INT) === false ||
        $stock < 0
    ) {
        $erreurs[] = "Le stock doit être un nombre entier positif ou égal à 0.";
    }

    return $erreurs;
}

