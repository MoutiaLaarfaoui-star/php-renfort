<?php

require_once __DIR__ . '/db.php';


$sql = "SELECT count(*) from velos";
$stm = $pdo->query($sql);

$total = $stm->fetchColumn();

echo $total;

require_once __DIR__ . '/ateliers/C/db.php';


$sql = "SELECT * from velos";
$stm = $pdo->query($sql);

$tota = $stm->fetchAll();

foreach($tota as $velo){

    echo $velo['modele'] . ' - ' . $velo['prix_jour'] . ' - ' . $velo['reference'];
    echo '<br>';
}