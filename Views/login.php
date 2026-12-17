<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
</head>

<body>
    <div class="flex justify-center min-h-screen items-center ">
        <form action="/login" method="post" class="w-full max-auto max-w-md p-6 justify-center bg-white shadow-md rounded-lg">
            <h1 class="text-2xl font-bold text-center mb-6">Connexion</h1>
            <div class="mb-4">
                <label for="exampleInputEmail1" class="block mb-1">Addresse Email</label>
                <input type="email" class="w-full border-2 p-2 rounded-lg" id="exampleInputEmail1" aria-describedby="emailHelp" name="email">
            </div>

            <div class="mb-4">
                <label for="exampleInputPassword1" class="block mb-1 p-2">Mot de passe</label>
                <input type="password" class="border-2 w-full p-2  rounded-lg" id="exampleInputPassword1" name="password">
            </div>
            <button type="submit" class="border rounded-lg hover:bg-red-700 p-1 bg-red-600" name="connect">Se connecter</button>
            <label for="">Pas de compte?</label>
            <a href="/register"><span class="bg-red-600 border rounded-lg hover:bg-red-700 p-1">S'inscrire</span></a>
        </form>
    </div>
</body>

</html>
<?php
$content = ob_get_clean();
require_once __DIR__ . "/Layouts/layouts.php";
?>