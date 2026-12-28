<?php 

function formatPrix($num){
    return number_format($num / 100, 2, ',', '');
}

$centimes = 8000;

echo formatPrix($centimes) . " DH";