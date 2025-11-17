<?php

/**
 * Calcule la moyenne arithmétique des valeurs numériques d'un tableau.
 * @param array<int|float> $nombres Le tableau de nombres.
 * @return float La moyenne calculée. Retourne 0.0 si le tableau est vide.
 */
function calculerMoyenne(array $nombres): float
{
    // Étape 1 : Obtenir le nombre d'éléments pour la division et la vérification.
    $nombreElements = count($nombres);
    
    // Vérification de la vacuité du tableau. Si vide, retourne 0 pour éviter une division par zéro.
    if ($nombreElements === 0) {
        return 0.0;
    }

    // Étape 2 : Calculer la somme totale des éléments du tableau.
    // array_sum() est préféré à une boucle foreach pour cette opération.
    $sommeTotale = array_sum($nombres);

    // Étape 3 : Calculer la moyenne (Somme Totale / Nombre d'Éléments).
    $moyenneCalculee = $sommeTotale / $nombreElements;

    return $moyenneCalculee;
}

// ----------------------------------------------------------------------
// --- Exemple d'Utilisation ---
// ----------------------------------------------------------------------

// Définition d'un tableau de notes.
$listeDeNotes = [10, 15, 12.5, 8, 14.5];

// Appel de la fonction pour obtenir le résultat.
$resultatMoyen = calculerMoyenne($listeDeNotes);

// Affichage du résultat.
echo "La moyenne calculée pour cette série de notes est : " . $resultatMoyen;

// Résultat attendu : 12
?>