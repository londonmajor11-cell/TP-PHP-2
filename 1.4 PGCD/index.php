<?php

/**
 * Calcule le PGCD de deux entiers avec l’algorithme d’Euclide.
 */
function calculerPGCD(int $a, int $b): int
{
    $a = abs($a);
    $b = abs($b);

    while ($b !== 0) {
        $temp = $a % $b;
        $a = $b;
        $b = $temp;
    }

    return $a;
}

// Quelques tests
echo "PGCD de 54 et 24 : " . calculerPGCD(54, 24) . "\n";
echo "PGCD de 48 et 18 : " . calculerPGCD(48, 18) . "\n";
echo "PGCD de 7 et 5 : " . calculerPGCD(7, 5) . "\n";

?>
