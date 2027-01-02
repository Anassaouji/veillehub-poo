<?php
declare(strict_types=1);
require_once __DIR__ . '/Apprenant.php';
require_once __DIR__ . '/Sujet.php';
class Presentation
{
    public function __construct(
        private readonly int $id,
        private Apprenant $apprenant,
        private Sujet $sujet,
        private string $datePresentation,
        private ?float $note = null,
        private ?string $feedback = null
    ) {}
    public function getId() : int {return $this->id;}
    public function getApprenant() : Apprenant {return $this->apprenant;}
    public function getSujet() : Sujet {return $this->sujet;}
    public function getDatePresentation() : string {return $this->datePresentation;}
    public function getNote() : ?float {return $this->note;}
    public function getFeedback() : ?string {return $this->feedback;}
    public function estNotee() : bool { return $this->note !== null; }
}
