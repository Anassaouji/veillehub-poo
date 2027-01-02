<?php

declare(strict_types=1);

require_once 'src/Entity/Apprenant.php';
require_once 'src/Entity/Formateur.php';
require_once 'src/Entity/Sujet.php';
require_once 'src/Entity/Presentation.php';

$apprenant = new Apprenant(
    1,
    "Aouji",
    "Anass",
    "anass@example.com",
    "CONDANOVA"
);
$formateur = new Formateur(
    2,
    "Alami",
    "Ahmed",
    "ahmed@example.com"
);

echo $apprenant->nomComplet() . PHP_EOL;
echo $apprenant->getClasse() . PHP_EOL;
echo $apprenant->role() . PHP_EOL;

echo $formateur->nomComplet() . PHP_EOL;
echo $formateur->role() . PHP_EOL;


$sujet = new Sujet(
    1,
    "Introduction à PHP",
    "back",
    2,
    "Les bases de PHP",
    $formateur
);

// PHP_EOL : constant predifinit fi php li kat dir retour a la ligne selon le system exploitation
echo $sujet->getTitre() . PHP_EOL;
echo $sujet->getCategorie() . PHP_EOL;
echo $sujet->libelleCategorie() . PHP_EOL;
echo $sujet->getDifficulte() . PHP_EOL;
echo $sujet->libelleDifficulte() . PHP_EOL;
echo $sujet->getFormateur()->getEmail() . PHP_EOL;


$presentation = new Presentation(
    1,
    $apprenant,
    $sujet,
    "2026-05-01",
    14,
    "Bravo"
);

echo $presentation->getId() . PHP_EOL;
echo $presentation->getApprenant()->nomComplet() . PHP_EOL;
echo $presentation->getSujet()->getTitre() . PHP_EOL;
echo $presentation->getSujet()->libelleCategorie() . PHP_EOL;
echo $presentation->getDatePresentation() . PHP_EOL;
echo $presentation->estNotee() . PHP_EOL;
echo $presentation->getFeedback() . PHP_EOL;