<?php

/**
 * Affiche une pyramide numérique en fonction de la hauteur donnée.
 */
function afficherPyramide(int $taille): void
{
    for ($ligne = 1; $ligne <= $taille; $ligne++) {
        $texte = str_repeat((string) $ligne, $ligne);
        echo $texte . "\n";
    }
}

// Exemple : pyramide de taille 5
afficherPyramide(5);

?>
