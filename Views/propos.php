<?php
ob_start();
?>
<form action="/propos" method="post">
    <div class="flex justify-around ">
        <div class="pl-4 items-start flex flex-col gap-1">
            <button class="bg-green-600 border rounded-lg ">A propos</button>

            <h1 class="text-2xl font-semibold">Plus qu'une boutique</h1>
            <h1 class="text-2xl font-semibold mb-4">une equipe passionée.</h1>
            <p>Avec Techno_Accces, nous croyons que chaque achat doit etre</p>
            <p>une expérience simple et sécurisée. Nous mettons tout en oeuvre </p>
            <p>pour vous offrir des produits de qualité, un service fiable et une </p>
            <p>relation de confiance.</p>
        </div>

        <div>
            <img src="/Public/Assets/wixel-image.png" alt="" width="500">
        </div>
    </div>
    <div class="flex justify-around gap-8 mb-4">
        <div class="flex flex-col items-center">
            <i class="fa-solid fa-motorcycle  bg-green-200 border rounded-lg"></i>
            <span class="font-semibold text-2xl ">Livraison rapide</span>
            <span>Recevez vos commandes</span>
            <span>partout au Sénégal.</span>
        </div>
        <div class="flex flex-col items-center">
            <i class="fa-brands fa-accessible-icon  bg-green-200 border rounded-lg"></i><span class="font-semibold text-2xl">Paiement sécurisés</span>
            <span>Vos transactions sont</span>
            <span>100% protégés</span>
        </div>
        <div class="flex flex-col items-center">
            <i class="fa-duotone fa-solid fa-headphones  bg-green-200 border rounded-lg"></i>
            <span class="font-semibold text-2xl ">Service client</span>
            <span>Notre équipe est a votre écoute</span>
            <span>6j/7</span>
        </div>

        <div class="flex flex-col items-center">
            <i class="fa-solid fa-heart  bg-green-200 border rounded-lg"></i>
            <span class="font-semibold text-2xl ">Produit de qualité</span>
            <span>Des marques fiables et des</span>
            <span>produits soigneusement séléctionnés</span>
        </div>
    </div>

    <div class="flex justify-around gap-4 bg-white-100 mb-4">
        <div>

            <img src="/Public/Assets/ordi.jpeg" alt="" width="600px">

        </div>

        <div>
            <h1 class="bg-transparent border-green-300 text-green-500 inline-block border rounded-lg text-2xl mb-4">Notre histoire</h1>
            <h1 class="text-2xl font-semibold mb-4">Comment tout a commencé ?</h1>
            <p class="mb-4">Techno_Access est née d'une simple idée de reve que qu'on a voulu digitalise.Passionnée par la technologie et le commerce. nous avons crée cette boutique pour répondre aux besoins quotidiens de nos clients avec des produits de qualité et un service irréprochable</p>
            <a href="/propos" class="bg-green-500 border rounded-lg mb-3">Découvrir la boutique →</a>
        </div>
    </div>

    <h1 class="flex justify-center bg-green-50 text-green-600 font-semibold text-2xl">Nos valeurs</h1>
    <div class="flex justify-around gap-8 bg-green-50 mb-4">
        <div class="flex flex-col items-center">
            <i class="fa-sharp-duotone fa-regular fa-gem  bg-green-200 border rounded-lg"></i>
            <span class="font-semibold text-2xl ">Qualité</span>
            <span>Des produits soigneusement</span>
            <span>sélectionés.</span>
        </div>
        <div class="flex flex-col items-center">
            <i class="fa-sharp-duotone fa-solid fa-handshake bg-green-200 border rounded-lg"></i><span class=" font-semibold text-2xl ">Confiance</span>
            <span>Une relation durable</span>
            <span>avec nos clients</span>
        </div>
        <div class="flex flex-col items-center">
            <i class="fa-regular fa-lightbulb bg-green-200 border rounded-lg"></i>
            <span class="font-semibold text-2xl ">Innovation</span>
            <span>Toujours á la recherche</span>
            <span>des meilleurs solutions</span>
        </div>

        <div class="flex flex-col items-center">
            <i class="fa-regular fa-face-smile-beam  bg-green-200 border rounded-lg"></i>
            <span class="font-semibold text-2xl ">Satiscation</span>
            <span>Des marques fiables et des</span>
            <span>produits soigneusement séléctionnés</span>
        </div>
    </div>

    <div class="flex justify-around gap-4 bg-white-100 mb-4 items-start">
        <div>
            <h1 class="bg-transparent border-green-300 text-green-500 inline-block border rounded-lg text-2xl mb-4">Notre equipe</h1>
            <h1 class="text-2xl font-semibold mb-4">Une equipe á votre service</h1>
            <p class="mb-4">DérrièreTechno_Access il ya une equipe dynamique et passionnée, prêt á vous accompagner á chaque étape de votre expérience.</p>

        </div>

        <div class="flex justify-around gap-4">
            <div class="flex flex-col">
                <img src="/Public/Assets/WhatsApp Image 2026-10-24 at 22.39.49.jpeg" alt="" class="w-[200px] h-[200px] object-cover rounded-lg">
                <span>Lalla diaite</span>
                <span>Fondatrice</span>
            </div>
            <div class="flex flex-col">
                <img src="/Public/Assets/WhatsApp Image 2026-10-24 at 22.50.25.jpeg" alt="" width="200px" class="w-[200px] h-[200px] object-cover rounded-lg">
                <span>Yaya dabo</span>
                <span>Chef de projet</span>
            </div>
        </div>

    </div>

    <div class="bg-green-800 pl-8 mb-3">
        <h1 class="text-2xl font-semibold">Rejoignez la communauté Techno_Access</h1>
        <p>Découvrez des offres exclusives, des nouveautés et bien plus encore</p>
    </div>
</form>
<?php
$content = ob_get_clean();
require_once __DIR__ . "/../Views/Layouts/layouts.php";
?>