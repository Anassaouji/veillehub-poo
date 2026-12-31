<?php
declare(strict_types=1);
require_once 'User.php';
class Apprenant extends User{
    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email,
        private string $classe
    ){
        parent::__construct($id,$nom,$prenom,$email);
    }
    public function role():string{ return "apprenant";}
    public function getClasse():string{ return $this->classe;}
} 
