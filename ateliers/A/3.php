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

};

function filtrerParPrixMax($velos, $max){
    $arr = [];
     foreach($velos as $velo){
          if ($velo['prix_jour'] < $max) {
            array_push($arr, $velo);
          }
     }

     return $arr;
}

$sql = "SELECT * FROM velos";

$stm = $pdo->query($sql);
$velos = $stm->fetchAll(PDO::FETCH_ASSOC);

filtrerParPrixMax($velos, 8000);