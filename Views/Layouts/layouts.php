<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen">
    <nav class="sticky top-0 left-0 w-full bg-white shadow-md z-50 mb-2">
    <div class="flex justify-between p-6 items-center">
        <h1 class="font-semibold"><i class="fa-vellum fa-solid fa-shop text-gray-600"></i><span class="bg-green-200">Techno</span>_Access</h1>
        <a href="/">Acceuil</a>
        <a href="/propos">A propos</a>
        <a href="/listcat">Categories</a>
        <a href="/listprod">Produits</a>
        <a href="/login" class="bg-red-600">Connexion</a>

        <!-- class="bg-[#0d3b2e] -->
    </div>
    </nav>
    <?= $content ?? "" ?>

    <footer class="bg-sky-950 p-6 ">
        <section class="sticky bottom-0 w-full">
        <div class="flex justify-around mb-2">
            <div>
                <h3 class="font-semibold">Infos Pratiques</h3>
                <p>Ventes tout genre d'habits</p>
                <p>Informations sur la livraison</p>
                <p>Paiement securise</p>
            </div>
            <div>
                <h3 class="font-semibold">A propos</h3>
                <p>Conditions générales de ventes</p>
                <p>Contactez-nous</p>
                <p>Qui sommes-nous</p>
            </div>
        </div>
        <div>
            <h3 class="flex justify-center mb-2 font-semibold">Contacts</h3>
            <div class="flex justify-around items-center p-6">
                <a href=""><i class="fa-solid fa-phone"></i>7645352239</a>
                <a href=""><i class="fa-regular fa-envelope"></i>fatoumatalalla23@gmail.com</a>
                <a href=""><i class="fa-regular fa-address-card"></i>Sénégal,Dakar,Sedhiou</a>
            </div>
        </div>
    </footer>
</body>
</head>