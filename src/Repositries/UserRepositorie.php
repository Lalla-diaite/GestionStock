<?php

namespace App\Repositries;

use App\Database\Database;
use App\Models\UserModel;
use App\Utils\Session;
use DateTime;
use PDO;

class UserRepositorie
{

    private PDO $pdo;
    public function __construct()
    {
        $db = Database::getInstance();
        $this->pdo = $db->getConnexion();
    }
    public function hydrater(array $data): UserModel
    {
        $user = new UserModel;
        $user->setId($data['id']);
        $user->setNom($data['nom']);
        $user->setPrenom($data['prenom']);
        $user->setpassword($data['password']);
        $user->setMail($data['email']);
        $user->setRole($data['role']);
        $user->setDatecre(new \DateTime($data['CreatedAt']));
        $user->setDatemodif($data['UpdatedAt'] ? new \DateTime($data['UpdatedAt']) : null);
        return $user;
    }
    protected string $nomtable = 'users';

    public function create(UserModel $user): void
    {
        $sql = "insert into {$this->nomtable} (nom,prenom,email,password,role,CreatedAt,UpdatedAt)values(:nom,:prenom,:email,:password,:role,:CreatedAt,:UpdatedAt)";
        $now = new DateTime();
        $params = [
            ':nom' => $user->getNom(),
            ':prenom' => $user->getPrenom(),
            ':email' => $user->getMail(),
            ':password' => $user->getpassword(),
            ':role'=>$user->getRole(),
            ':CreatedAt' => $now->format('Y-m-d H:i:s'),
            ':UpdatedAt' => null
        ];

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
    }
    public function update(UserModel $user): void
    {
        $sql = "update {$this->nomtable} set nom=:nom,mdp=:mdp,mail=:mail,datecre=:datecre,datemodif=:datemodif,role=:role where id=:id";
        $params = [

            ':nom' => $user->getNom(),
            ':mdp' => $user->getpassword(),
            ':mail' => $user->getMail(),
            ':role'=>$user->getRole(),
            ':datecre' => $user->getDatecre(),
            ':datemodif' => $user->getDatemodf(),
        ];
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
    }
    public function findAll(): ?array
    {
        $sql = "select * from {$this->nomtable}";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();

    }
    public function findById(int $id): bool | array
    {
        $sql = "select * from {$this->nomtable} where id=:id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result;
    }
    public function findByEmail(string $mail): bool | array
    {
        $sql = "select * from {$this->nomtable} where email=:email";
        $stmt = $this->pdo->prepare($sql);
        $params = ['email' => $mail];
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result;
    }
    public function delete(int $id): void
    {
        $sql = "delete from {$this->nomtable} where id=:id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id'=>$id]);
    }
}
