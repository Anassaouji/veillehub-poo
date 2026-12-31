<?php
declare(strict_types=1);
class User {
    public function __construct(
        protected readonly int $id ,
        protected string $nom,
        protected string $prenom,
        protected string $email
    ){}
    public function getId():int { return $this->id;}
    public function getNom():string { return $this->nom;}
    public function getPrenom():string { return $this->prenom;}
    public function getEmail():string{ return $this->email;}
    public function nomComplet():string{ return $this->nom . ' ' . $this->prenom;}
    public function role():string{ return "user";}

}
