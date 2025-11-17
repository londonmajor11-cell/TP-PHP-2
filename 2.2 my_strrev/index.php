<?php

/**
 * Inverse les caractères d'une chaîne (reproduction de strrev).
 * * @param string $chaine La chaîne à inverser.
 * @return string La chaîne inversée.
 */
function inverserChaine(string $chaine): string
{
    $longueur = strlen($chaine);
    $chaineInversee = '';

    // Parcourt la chaîne à l'envers, du dernier caractère au premier.
    for ($index = $longueur - 1; $index >= 0; $index--) {
        $chaineInversee .= $chaine[$index];
    }

    return $chaineInversee;
}

// --- Utilisation ---
$motOriginal = "Bonjour";
$motInverse = inverserChaine($motOriginal);

echo "Original : " . $motOriginal . "\n";
echo "Inversé : " . $motInverse;