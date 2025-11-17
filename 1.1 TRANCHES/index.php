<?php

/**
 * Renvoie la catégorie scolaire correspondant à un âge donné.
 *
 * @param int $age Âge de l'enfant.
 * @return string Nom de la catégorie.
 */
function determinerCategorieAge(int $age): string
{
    if ($age < 3) {
        return "crèche";
    } elseif ($age < 6) {
        return "maternelle";
    } elseif ($age < 11) {
        return "primaire";
    } elseif ($age < 16) {
        return "collège";
    } elseif ($age < 18) {
        return "lycée";
    }

    return "adulte ou études supérieures";
}

// Quelques tests rapides
echo "2 ans : " . determinerCategorieAge(2) . "\n";
echo "5 ans : " . determinerCategorieAge(5) . "\n";
echo "10 ans : " . determinerCategorieAge(10) . "\n";
echo "15 ans : " . determinerCategorieAge(15) . "\n";
echo "17 ans : " . determinerCategorieAge(17) . "\n";
echo "20 ans : " . determinerCategorieAge(20) . "\n";

?>
