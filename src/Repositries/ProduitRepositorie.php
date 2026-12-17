<?php

namespace App\Repositries;

use App\Database\Database;
use App\Models\ProduitModel;
use PDO;

class ProduitRepositorie
{
    private $tablename = "produit";
    private $tablecat = "categorie";


    private ProduitModel $produitModel;
    private PDO $pdo;

    public function __construct()
    {
        $this->produitModel = new ProduitModel();
        $db = Database::getInstance();
        $this->pdo = $db->getConnexion();
    }
    public function hydrater(array $data): ProduitModel
    {
        $produit = new ProduitModel;
        $produit->setId($data['id']);
        $produit->setNom($data['nom']);
        $produit->setDescript($data['descript']);
        $produit->setPrix($data['prix']);
        $produit->setQuantite($data['quantite']);
        $produit->setIdcat($data['idcat']);

        return $produit;
    }

    public function create(ProduitModel $produit): void
    {
        $sql = "insert into {$this->tablename} (nom,descript,prix,quantite,idcat)values(:nom,:descript,:prix,:quantite,:idcat)";
        $params = [
            ':nom' => $produit->getNom(),
            ':descript' => $produit->getDescript(),
            ':prix' => $produit->getPrix(),
            ':quantite' => $produit->getQuantite(),
            ':idcat' => $produit->getIdcat()
        ];
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
    }
    public function update(ProduitModel $produit, int $id): void
    {
        $sql = "update {$this->tablename} set nom=:nom,descript=:descript,prix=:prix,quantite=:quantite,idcat=:idcat where id=:id";
        $params = [
            ':id' => $id,
            ':nom' => $produit->getNom(),
            ':descript' => $produit->getDescript(),
            ':prix' => $produit->getPrix(),
            ':quantite' => $produit->getQuantite(),
            ':idcat' => $produit->getIdcat(),

        ];
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
    }
    public function findAll(): ?array
    {
        $sql = "select * from {$this->tablename}";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll();
        return $result;
    }
    public function findById(int $id): bool | array
    {
        $sql = "select * from {$this->tablename} where id=:id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result;
    }
    public function findByCat(string $categorie): bool | array
    {
        $sql = "select idcat,nom from {$this->tablename} inner join {$this->tablecat} on idcat=:id";
        $stmt = $this->pdo->prepare($sql);
        $params = ['idcat' => $categorie];
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result;
    }
    public function delete(int $id): void
    {
        $sql = "delete from {$this->tablename} where id=:id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
}
