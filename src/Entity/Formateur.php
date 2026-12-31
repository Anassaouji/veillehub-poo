<?php
declare(strict_types=1);
require_once 'User.php';
class Formateur extends User{
    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email
    ){
        parent::__construct($id, $nom, $prenom, $email);
    }
    public function role():string{ return "formateur";}
} 
