<?php 

$host = 'localhost';
$user = 'root';
$dataBase = 'velo_nador';
$pass = 'MLaa201963$/';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dataBase;charset=utf8mb4",$user,$pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Database connected successfully!";
} catch (PDOException $e) {

    die("Connection failed: " . $e->getMessage());

}