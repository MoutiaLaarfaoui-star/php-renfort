<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <input type="text" placeholder="nom..." class="p-2 m-6 border-gray-300" name="nom">
        <button type="submit" name="submit">submit</button>
    </form>

    <?php 
    if (isset($_POST['submit'])) {

        $nom = $_POST['nom'];

        if (is_numeric($nom)) {

            $num = (float) $nom;

            if ($num > 1000 && $num < 50000) {

                echo "Bonjour " . $num;

            } else {

                echo "Error !!!!!";

            }

        } else {

            echo "Please enter a valid number";

        }

    }

    ?>
</body>
</html>