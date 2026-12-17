<?php

namespace App\Controllers;

use App\Repositries\ProduitRepositorie;
use App\Models\ProduitModel;
use App\Utils\Session;

class ProduitController
{
    private ProduitRepositorie $produitRepositorie;
    public function __construct()
    {
        $this->produitRepositorie = new ProduitRepositorie();
    }
    public function create(): void
    {

        $nom = $_POST['nom'];
        $prix = $_POST['prix'];
        $description = $_POST['descript'];
        $quantite = $_POST['quantite'];
        $idcat = $_POST['idcat'];
        $prod = new ProduitModel();
        $prod->setNom($nom);
        $prod->setPrix($prix);
        $prod->setDescript($description);
        $prod->setQuantite($quantite);
        $prod->setIdcat($idcat);
        if ($this->produitRepositorie->create($prod)) {
            $this->redirect("/home");
            Session::flash("succes", "produit ajoute avec succes");
        }
        $this->redirect("/formprod");
    }
    public function delete(): void
    {
        if ($_POST['id']) {
            $id = $_POST['id'];
            $this->produitRepositorie->delete($id);
            $this->redirect("/");
        }
    }
    public function Update(): void
    {
        $prod = new ProduitModel();
        $prod->setId($_POST['id']);
        $prod->setNom($_POST['nom']);
        $prod->setDescript($_POST['descript']);
        $prod->setIdcat($_POST['idcat']);
        $prod->setPrix($_POST['prix']);
        $prod->setQuantite($_POST['quantite']);
        if ($this->produitRepositorie->update($prod, $_POST['id'])) {
            $this->redirect("/");
        }
        $this->redirect("/editprod");
    }
    public function findAll(): void
    {
        $prod = $this->produitRepositorie->findAll();
        Session::setProduits("produits", $prod);
        require_once __DIR__ . "/../../Views/Products/listprod.php";
    }
    public function redirect(string $path): void
    {
        header("Location: " . $path);
        exit();
    }
    public function showRegisterform(): void
    {
        require_once __DIR__ . "/../../Views/Products/formproduct.php";
    }
    public function showEditform(): void
    {
        require_once __DIR__ . "/../../Views/Products/editproduit.php";
    }
}
