<?php

function placesRestantes(int $capacite, int $inscrits): int
{
    return max(0, $capacite - $inscrits);
}

function statutAtelier(int $places): string
{
    if ($places === 0) {
        return 'Complet';
    } elseif ($places <= 2) {
        return 'Dernières places';
    } else {
        return 'Disponible';
    }
}

function trouverAtelier(array $ateliers, string $identifiant): ?array
{
    foreach ($ateliers as $atelier) {
        if ($atelier['id'] === $identifiant) {
            return $atelier;
        }
    }

    return null;
}
