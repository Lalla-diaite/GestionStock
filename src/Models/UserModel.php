<?php

namespace App\Models;

use DateTime;

class UserModel
{
    private int $id;
    private string $nom;
    private string $prenom;

    private string $password;
    private string $mail;
    private string $role;

    private DateTime $CreatedAt;
    private ?DateTime $UpdatedAt;
    
    public function getNom(): string
    {
        return $this->nom;
    }
    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
    public function getPrenom(): string
    {
        return $this->prenom;
    }
    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }
    public function getMail(): string
    {
        return $this->mail;
    }
    public function setMail(string $mail): void
    {
        $this->mail = $mail;
    }
    public function getpassword(): string
    {
        return $this->password;
    }
    public function setpassword(string $password): void
    {
        $this->password = $password;
    }public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function getId(): int
    {
        return $this->id;
    }
    public function setDatecre(DateTime $datecre): void
    {
        $this->CreatedAt = $datecre;
    }
    public function getDatecre(): DateTime
    {
        return $this->CreatedAt;
    }
    public function setDatemodif(?DateTime $datemodif): void 
    {
        $this->UpdatedAt = $datemodif;
    }
    public function getDatemodf(): DateTime
    {
        return $this->UpdatedAt;
    }

    /**
     * Get the value of role
     */ 
    public function getRole()
    {
        return $this->role;
    }

    /**
     * Set the value of role
     *
     * @return  self
     */ 
    public function setRole($role)
    {
        $this->role = $role;

        return $this;
    }
}
