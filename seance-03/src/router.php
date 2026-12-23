<?php
function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        // $trouve[0] est le chemin entier, on ne garde que les parties capturées
        array_shift($trouve);
        $action(...array_map('intval', $trouve));
        return;
    }

    // le chemin existe mais pas avec cette méthode
    if ($chemin_connu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}
