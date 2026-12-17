<?php
// var_dump($_GET['id']);
// die("ici");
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

    <div class="flex justify-center min-h-screen items-center  my-10">
        <form action="/editprod" method="post" class="w-full max-w-md max-auto p-6 bg-white shadow-md rounded">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="mb-2 p-3">id produit a modifier</label><br>
                <input type="number" class="border-2 rounded-lg" id="exampleInputEmail1" aria-describedby="emailHelp" name="id">
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="mb-2 p-3">Nouvelle libelle</label><br>
                <input type="text" class="border-2 rounded-lg" id="exampleInputEmail1" aria-describedby="emailHelp" name="nom">
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="mb-2 p-3">Nouveau prix</label><br>
                <input type="number" class="border-2 rounded-lg" id="exampleInputEmail1" aria-describedby="emailHelp" name="prix">
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="mb-2 p-3">Nouvelle quantite</label><br>
                <input type="text" class="border-2 rounded-lg" id="exampleInputEmail1" aria-describedby="emailHelp" name="quantite">
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="mb-2 p-3">id categorie</label><br>
                <input type="number" class="border-2 rounded-lg" id="exampleInputEmail1" aria-describedby="emailHelp" name="idcat">
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="mb-2 p-3">Nouvelle description</label><br>
                <input type="text" class="border-2 rounded-lg" id="exampleInputPassword1" name="descript">
            </div>

            <!--  -->
            <button type="submit" class="btn-solid theme-primary" name="modifier">Modifier</button>
        </form>
    </div>
</body>

</html>
<?php
$content=ob_get_clean();
require_once __DIR__ . "/../Layouts/layouts.php";
?>