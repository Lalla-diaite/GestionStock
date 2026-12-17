<?php

namespace App\Repositries;

use App\Models\CategorieModel;
use App\Database\Database;
use PDO;

class CategorieRepositorie
{
    private $tablename = "categorie";
    private CategorieModel $categorieModel;
    private PDO $pdo;

    public function __construct()
    {
        $this->categorieModel = new CategorieModel();
        $db = Database::getInstance();
        $this->pdo = $db->getConnexion();
    }
    public function hydrater(array $data): CategorieModel
    {
        $category = new CategorieModel;
        $category->setId($data['id']);
        $category->setNom($data['nom']);
        $category->setDescription($data['description']);
        return $category;
    }

    public function create(CategorieModel $categorie): void
    {
        $sql = "insert into {$this->tablename} (nom,description)values(:nom,:description)";
        $params = [
            ':nom' => $categorie->getNom(),
            ':description' => $categorie->getDescription()
        ];
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
    }
    public function update(CategorieModel $categorie, int $id): void
    {
        $sql = "update {$this->tablename} set nom=:nom,description=:description where id=:id";
        $params = [
            ':id' => $id,
            ':nom' => $categorie->getNom(),
            ':description' => $categorie->getDescription(),
        ];
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
    }
    public function findAll(): ?array
    {
        $sql = "select * from {$this->tablename}";
        $stmt = $this->pdo->query($sql);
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

    public function delete(int $id): void
    {
        $sql = "delete from {$this->tablename} where id=:id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
}
