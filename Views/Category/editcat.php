<?php
// var_dump($_GET['id']);
// die("ici");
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
        <form action="/edit" method="post" class="w-full max-w-md max-auto p-6 bg-white shadow-md rounded">

            <div class="mb-3">
                <label for="exampleInputEmail1" class="mb-2 p-3">Nouvelle libelle</label><br>
                <input type="text" class="border-2 rounded-lg" id="exampleInputEmail1" aria-describedby="emailHelp" name="nom">
            </div>

            <div class="mb-3">
                <label for="exampleInputPassword1" class="mb-2 p-3">Nouvelle description</label><br>
                <input type="text" class="border-2 rounded-lg" id="exampleInputPassword1" name="description">
            </div>
            <input type="hidden" name="id" value="<?= $_GET['id'] ?? "" ?>">
            <button type="submit" class="btn-solid theme-primary" name="modifier">Modifier</button>
        </form>
    </div>
</body>

</html>

<?php
$content=ob_get_clean();
require_once __DIR__ . "/../../Views/Layouts/layouts.php";
?>