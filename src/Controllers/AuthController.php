<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Repositries\UserRepositorie;
use App\Utils\Auth;
use App\Utils\Session;

class AuthController
{
    private UserRepositorie $userRepositories;
    private Auth $auth;

    public function __construct()
    {
        $this->userRepositories = new UserRepositorie();
        $this->auth = new auth();
    }
    public function register(): void
    {
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

        if (empty($_POST['nom']) || empty($_POST['email']) || empty($_POST['password'])) {
            Session::flash('erreur', "veuillez remplir les champs");
            $this->redirect("/register");
        }
        if ($this->userRepositories->findByEmail($_POST['email'])) {
            Session::flash('erreur', "email existe deja");
            $this->redirect("/register");
        }
        $users = new UserModel();

        $users->setNom($_POST['nom']);
        $users->setPrenom($_POST['prenom']);
        $users->setMail($_POST['email']);
        $users->setpassword($hash);
        $users->setRole($_POST['role']);
        // var_dump($users);
        // die("c'est ici");
        if ($this->userRepositories->create($users)) {
            Session::flash('succes', "inscription reussie");
            $this->redirect("/login");
        } else {
            Session::flash('erreur', "inscription echoue");
            $this->redirect("/register");
        }
    }
    private function redirect(string $path): void
    {
        header("Location: " . $path);
        exit();
    }

    public function login(): void
    {
        if (empty($_POST['email']) || empty($_POST['password'])) {
            Session::flash("erreur", "veuillez saisir les champs");
            $this->redirect("/login");
        }
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (auth::attempt($email, $password)) {
            Session::flash("succes", "connexion reussi");
            $this->redirect("/");
        } else {
            Session::flash("erreur", 'identifiant incorrect');
            $this->redirect("/login");
        }
    }
    public function showRegisterForm(): void
    {
        require __DIR__ . '/../../Views/register.php';
    }
    public function showLoginForm(): void
    {
        require __DIR__ . '/../../Views/login.php';
    }

    public function showProposForm(): void
    {
        require __DIR__ . '/../../Views/propos.php';
    }
}
