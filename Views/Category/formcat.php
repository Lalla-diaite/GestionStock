<?php
ob_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>

<body>
    <div class="flex justify-center  items-center my-10  min-h-screen ">
        <form action="/formcat" method="post" class="w-full max-w-md max-auto p-6 bg-white shadow-md rounded">

            <div class="mb-3 ">
                <label for="exampleInputEmail1" class="mb-2 p-3">Libelle</label>
                <input type="text" class="border-2 rounded-lg" id="exampleInputEmail1" aria-describedby="emailHelp" name="nom">
            </div>

            <div class="mb-3 ">
                <label for="exampleInputPassword1" class="mb-2 p-3">Description</label>
                <input type="text" class="border-2 rounded-lg" id="exampleInputPassword1" name="description">
            </div>
            <button type="submit" class="btn-solid theme-primary" name="ajouter">Ajouter</button>
        </form>
    </div>
</body>

</html>

<?php
$content=ob_get_clean();
require_once __DIR__ . "/../Layouts/layouts.php";
?>