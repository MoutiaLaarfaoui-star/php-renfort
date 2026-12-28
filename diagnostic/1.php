<?php

$prixArr = [8000, 5000, 15000, 3000, 12000];
$lnegth = 0;
$total = 0;
foreach($prixArr as $price){
    $total = $total + $price;
    if ($price > 7000) {
        $lnegth++;
    }
}

echo $lnegth . '/' . $total;