<?php
declare(strict_types=1);
require_once __DIR__ . '/Formateur.php';
class Sujet {
    public function __construct(
        private readonly int $id,
        private string $titre,
        private string $categorie,
        private int $difficulte,
        private ?string $description,
        private Formateur $formateur,
        private ?string $dateCreation = null

    ){}
    public function getId() : int { return $this->id; }
    public function getTitre() : string { return $this->titre; }
    public function getCategorie() : string { return $this->categorie; }
    public function getDifficulte() : int { return $this->difficulte; }
    public function getDescription() : ?string { return $this->description; }
    public function getFormateur() : Formateur { return $this->formateur; }
    public function getDateCreation() : ?string { return $this->dateCreation; }
    public function libelleCategorie () : string {
        return match ($this->categorie) {
            'front' => 'Front-end',
            'back' => 'Back-end',
            'bdd' => 'Base de données',
            'outils' => 'Outils',
            'soft_skills' => 'Soft skills',
            default => 'Catégorie inconnue'
        };
    }
    public function libelleDifficulte() : string {
        return match($this->difficulte){
            1 => 'Facile',
            2 => 'Moyen',
            3 => 'Difficile',
            default => 'Difficulté inconnue'
        };
    }
}