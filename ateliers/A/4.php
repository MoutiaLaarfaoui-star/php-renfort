<?php 

function formatPrix($num){
    return number_format($num / 100, 2, ',', '');
}

$centimes = 125050;

echo formatPrix($centimes) . " DH";