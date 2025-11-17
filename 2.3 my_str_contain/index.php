<?php
/**
 * Vérifie si une chaîne contient une autre chaîne SANS utiliser strpos.
 *
 * @param string $chainePrincipale La chaîne mère.
 * @param string $sousChaine La sous-chaîne à trouver.
 * @return bool Vrai si trouvée.
 */
function contientSousChaineManuelle(string $chainePrincipale, string $sousChaine): bool
{
    $longueurPrincipale = strlen($chainePrincipale);
    $longueurSousChaine = strlen($sousChaine);

    // Retourne true si la sous-chaîne est vide.
    if ($longueurSousChaine === 0) {
        return true;
    }
    // Retourne false si la sous-chaîne est plus longue que la principale.
    if ($longueurSousChaine > $longueurPrincipale) {
        return false;
    }

    // Boucle pour vérifier chaque point de départ possible dans la chaîne principale.
    for ($i = 0; $i <= $longueurPrincipale - $longueurSousChaine; $i++) {
        // Extrait le segment de la longueur de la sous-chaîne à partir de l'index i
        $segment = substr($chainePrincipale, $i, $longueurSousChaine);

        // Compare le segment avec la sous-chaîne
        if ($segment === $sousChaine) {
            return true;
        }
    }

    return false;
}
// ... (Exemples d'utilisation similaires)
?>