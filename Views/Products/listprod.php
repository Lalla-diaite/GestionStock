<?php
ob_start();
use App\Utils\Session;
$produits = Session::get('produits');
$tittle = "Produits";
$currentpage = "listprod";
?>
<!DOCTYPE html
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
    <!-- <link rel="stylesheet" href="../../src/Assets/style.css"> -->

</head>

<body>

    <div class="flex justify-center items-center min-h-screen ">
        <div class="w-full max-w-l table-auto p-4 bg-white text-left  shadow-md rounded-lg ">
           
                    <?php
                    foreach ($produits as $prod):?> 
                    <div class="flex flex-wrap items-start gap-8 border p-4 rounded-lg mb-3">
                            <div class="flex flex-col ">
                            <span class="underline underline-offset-1">Nom</span>
                            <span class="valeur"><?=htmlspecialchars($prod['nom'])?></span>
                            </div>
                            <div class="flex flex-col ">
                            <span class="underline underline-offset-1">Description</span>
                            <span class="valeur"><?=htmlspecialchars($prod['descript'])?></span>
                            </div><div class="flex flex-col ">
                            <span class="underline underline-offset-1">Prix</span>
                            <span class="valeur"><?=htmlspecialchars($prod['prix'])?>fcfa</span>
                            </div><div class="flex flex-col ">
                            <span class="underline underline-offset-1">Quantite</span>
                            <span class="valeur"><?=htmlspecialchars($prod['quantite'])?></span>
                            </div>
                            <form action="/deleteprod" method="post">
                                <input type="hidden" name="id" value="<?= $produits[0]['id'] ?>">
                                <button type="submit" class="bg-red-600">Supprimer</button>
                            </form>
                            <form action="/editprod" method="get">
                                <input type="hidden" name="id" value="<?= $produits[0]['id'] ?>">
                                <button type="submit" class="bg-green-600">Modifier</button>
                            </form>
                        </div>

            <?php
                    endforeach;
            ?>
    </div>
    </div>
</body>

</html>

<?php
$content=ob_get_clean();
require_once __DIR__ . "/../Layouts/layouts.php";
?>