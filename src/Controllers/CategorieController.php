<?php

namespace App\Controllers;

use App\Repositries\CategorieRepositorie;
use App\Models\CategorieModel;
use App\Utils\Session;
use App\Repositries\UserRepositorie;

class CategorieController
{
    private CategorieRepositorie
        $categorieRepositorie;
    private UserRepositorie $userRepositorie;
    public function __construct()
    {
        $this->categorieRepositorie = new CategorieRepositorie();
        $this->userRepositorie = new UserRepositorie();
    }
    public function create(): void
    {
        $iduser = Session::get("users");
        $currentUser = $this->userRepositorie->findById($iduser);
        if ($currentUser && $currentUser['role'] !== "Admin") {
            Session::flash("error","Unauthorized");
            $this->redirect("/home");
        }
            $nom = $_POST['nom'];
            $description = $_POST['description'];
            $cat = new CategorieModel();
            $cat->setNom($nom);
            $cat->setDescription($description);
            if ($this->categorieRepositorie->create($cat)) {
                $this->redirect("/listcat");
            }
            $this->redirect("/formcat");
        
    }


    public function findAllCat(): void
    {
        $cat = $this->categorieRepositorie->findAll();
        Session::setCategories("categories", $cat);
        require_once __DIR__ . "/../../Views/Category/listcat.php";
    }
    public function delete(): void
    {
        if ($_POST['id']) {
            $id = $_POST['id'];
            $this->categorieRepositorie->delete($id);
            $this->redirect("/");
        }
    }
    public function showCategorieform(): void
    {
        require_once __DIR__ . "/../../Views/Category/formcat.php";
    }
    public function editCategorieform(): void
    {
        require_once __DIR__ . "/../../Views/Category/editcat.php";
    }
    public function ListCategorieform(): void
    {
        require_once __DIR__ . "/../../Views/Category/listcat.php";
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            $cat = new CategorieModel();
            $cat->setId($_POST['id']);
            $cat->setNom($_POST['nom']);
            $cat->setDescription($_POST['description']);
            if ($this->categorieRepositorie->update($cat, $_POST['id'])) {
                $this->redirect("/listcat");
            } else {
                $this->redirect("/edit");
            }
        }
    }
    private function redirect(string $path): void
    {
        header("Location: " . $path);
        exit();
    }
}
