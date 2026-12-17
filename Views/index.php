<?php

use App\Utils\Session;

$tittle = "Accueil";
$currentpage = "home";
$categories = Session::get("categories");
$produits = Session::get("produits");
?>

<main class="flex-1">
    <?php if (empty($categories)) : ?>
        <p>Aucune categorie</p>
    <?php else: ?>
        <?php foreach ($categories as $cat): ?>
            <div class="text-xl gap-4 ">

            <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="flex justify-around ">
            <div class="pl-4 items-start flex flex-col gap-1">
                <button class="bg-green-600 border rounded-lg ">Nouveautés</button>

                <h1 class="text-2xl font-semibold">Votre boutique en ligne</h1>
                <h1 class="text-2xl font-semibold">pour tout vos besoins.</h1>
                <p>Produits de qualite, prix accessibles et livraisons rapides.</p>
                <p>Tout ce qu'il vous faut au même endroit</p>
                <a href="/propos" class="bg-green-600 border rounded-lg mb-3">Découvrir la boutique →</a>
                <div class="flex justify-around gap-8">
                    <div class="flex flex-col">
                        <i class="fa-solid fa-motorcycle "></i>
                        <span class="font-normal text-sm">Livraison rapide</span>
                    </div>
                    <div class="flex flex-col">
                        <i class="fa-brands fa-accessible-icon"></i><span class="font-normal text-sm">Accés sécurisés</span>
                    </div>
                    <div class="flex flex-col">
                        <i class="fa-sharp-duotone fa-regular fa-circle-check"></i>
                        <span class="font-normal text-sm">Service client</span>
                    </div>
                </div>

            </div>
            <div>
                <img src="/Public/Assets/wixel-image.png" alt="" width="500">
            </div>
        </div>

        <h1 class="text-2xll font-semibold">Nos Categories</h1>
        <div class="grid grid-flow-col gap-4 bg-green-50">
            <div class="flex flex-col border items-center mb-3 rounded-lg shadow-md p-4">
                <img class="object-cover w-48 h-48 bg-transparent" src="/Public/Assets/portable1.png" alt="">
                <span class="">Teléphones </span>
                <span>& Accessoires</span>
            </div>

            <div class="flex flex-col border items-center mb-3 rounded-lg shadow-md p-4">
                <img src="/Public/Assets/khantayyab98-laptop-4892244_1920.jpg" alt="" width="150px" class="object-cover w-48 h-48">
                <span class="">Ordinateurs</span>
            </div>

            <div class="flex flex-col border items-center mb-3 rounded-lg shadow-md p-4">
                <img src="/Public/Assets/vetement.jpg" alt="" width="150px" class="object-cover w-48 h-48">
                <span class="">Mode</span>
            </div>

            <div class="flex flex-col border items-center mb-3 rounded-lg shadow-md p-4">
                <img src="/Public/Assets/ecouteurs.jpg" alt="" width="150px" class="object-cover w-48 h-48">
                <span class="">Casques </span>
            </div>

            <div class="flex flex-col border items-center mb-3 rounded-lg shadow-md p-4">
                <img src="/Public/Assets/soins.jpg" alt="" width="150px" class="object-cover w-48 h-48">
                <span class="">Soins</span>
                <span>& Beauté</span>
            </div>
        </div>


</main>
<?php
$content = ob_get_clean();
require_once __DIR__ . "/Layouts/layouts.php";
?>