<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</head>

<body>
    <form action="/register" method="post">

        <div class="mb-3" >

            <label  class="form-label">Nom</label>
            <input type="text" class="form-control"   name="nom">
        </div>
      
        <div class="mb-3">
            <label  class="form-label">Prenom</label>
            <input type="text" class="form-control"   name="prenom">
        </div>
        <div class="mb-3"></div>
        <div class="mb-3">

            <label  class="form-label">Addresse Email</label>
            <input type="email" class="form-control"  aria-describedby="emailHelp" name="email">
        </div>

        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Mot de passe</label>
            <input type="password" class="form-control" name="password">
        </div>
        <button type="submit" class="btn-solid theme-primary" name="inscrire">S'inscrire</button>
        <label for="">Deja un compte</label>
        <a href="login.php">Se connecter</a>
    </form>
</body>

</html>