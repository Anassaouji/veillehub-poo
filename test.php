<?php

declare(strict_types=1);

require_once 'src/Entity/Apprenant.php';
require_once 'src/Entity/Formateur.php';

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