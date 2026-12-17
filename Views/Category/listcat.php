<?php
ob_start();

use App\Utils\Session;

$categorie = Session::get('categories');

$tittle = "List";
$currentpage = "listcat";
?>
<div class="flex justify-center min-h-screen">
    <div class="w-full max-w-l table-auto p-4 bg-white text-left  shadow-md rounded ">
        <?php
        foreach ($categorie as $cat): ?>
            <div class="flex flex-wrap items-start gap-8 border p-4 rounded-lg mb-3 ">
                <div class="flex flex-col ">
                    <span class="underline underline-offset-1">Nom</span>
                    <span><?= htmlspecialchars($cat['nom']) ?> </span>
                </div>
                <div class="flex flex-col ">
                    <span class="underline underline-offset-1">Description</span>
                    <span><?= htmlspecialchars($cat['description']) ?> </span>
                </div>


                <form action="/delete" method="post">
                    <input type="hidden" name="id" value="<?= $categorie[0]['id'] ?>">
                    <button type="submit" class="bg-red-600">Supprimer</button>
                </form>

                <form action="/edit" method="get">
                    <input type="hidden" name="id" value="<?= $categorie[0]['id'] ?>">
                    <button type="submit" class="bg-green-600">Modifier</button>
                </form>
            </div>
        <?php
        endforeach;
        ?>

    </div>
</div>
<?php
$content = ob_get_clean();
require_once __DIR__ . "/../Layouts/layouts.php";
?>