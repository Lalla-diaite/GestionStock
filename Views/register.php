<div class="flex justify-center  items-center min-h-screen ">
    <form action="/register" method="post" class="w-full  max-w-md max-auto p-6 bg-white shadow-md rounded-lg ">
        <h1 class="text-2xl font-bold text-center mb-6">Inscription</h1>
        <div class="mb-4">
            <label class="block mb-1 ">Nom</label>
            <input type="text" class=" w-full p-2 border-2 rounded-lg " name="nom">
        </div>

        <div class="mb-4 ">
            <label class="block mb-1">Prenom</label>
            <input type="text" class="w-full p-2 border-2 rounded-lg" name="prenom">
        </div>

        <div class="mb-4">

            <label class="block mb-1">Addresse Email</label>
            <input type="email" class=" w-full p-2 border-2  rounded-lg" aria-describedby="emailHelp" name="email">
        </div>

        <div class="mb-4 ">
            <label for="exampleInputPassword1" class="block mb-1">Mot de passe</label>
            <input type="password" class="border-2 w-full p-2 rounded-lg" name="password">
        </div>
        <div class="mb-6">
            <label class="block mb-1 ">Role</label>
            <select name="role" id="">
                <option value="">---select role---</option>
                <option value="Admin">Admin</option>
                <option value="User">User</option>
            </select>
        </div>
        <button type="submit" class="border rounded-lg bg-red-600 p-1 hover:bg-red-700" name="inscrire">S'inscrire</button>
        <label for="">Deja un compte?</label>
        <a href="/login"><span class="p-1 bg-red-600 border rounded-lg hover:bg-red-700">Se connecter</span></a>
    </form>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . "/Layouts/layouts.php";
?>