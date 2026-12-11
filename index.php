<?php

require_once __DIR__ . '/config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$jourSelectionne = null;
$filtreInvalide = false;

if (isset($_GET['jour'])) {
    if (is_string($_GET['jour']) && ($_GET['jour'] === '1' || $_GET['jour'] === '2')) {
        $jourSelectionne = $_GET['jour'];
    } else {
        $filtreInvalide = true;
    }
}

$ateliersAffiches = [];

foreach ($ateliers as $atelier) {
    if ($jourSelectionne === null || $atelier['jour'] === $jourSelectionne) {
        $ateliersAffiches[] = $atelier;
    }
}

$totalPlaces = 0;
foreach ($ateliersAffiches as $atelier) {
    $totalPlaces += placesRestantes($atelier['capacite'], $atelier['inscrits']);
}

$nombreAteliers = count($ateliersAffiches);
$libelleAteliers = $nombreAteliers . ($nombreAteliers > 1 ? ' ateliers affichés' : ' atelier affiché');
$libellePlaces = $totalPlaces . ($totalPlaces > 1 ? ' places restantes au total' : ' place restante au total');

$indexAtelier = 0;
$atelierADecouvrir = null;
while ($indexAtelier < count($ateliersAffiches) && $atelierADecouvrir === null) {
    $atelierCourant = $ateliersAffiches[$indexAtelier];

    if (placesRestantes($atelierCourant['capacite'], $atelierCourant['inscrits']) > 0) {
        $atelierADecouvrir = $atelierCourant;
    }

    $indexAtelier++;
}

$titrePage = 'Programme des ateliers';
require PROJECT_ROOT . '/fragments/header.php';
?>

<section class="intro">
    <p class="eyebrow">IPSSI · Deux journées d’initiation</p>
    <h1>Le programme des ateliers</h1>
    <p>Choisissez un atelier pour découvrir son programme et vérifier les places disponibles.</p>
</section>

<section class="content-card">
    <h2>Choisir une journée</h2>
    <nav class="filters" aria-label="Filtrer par journée">
        <a href="<?= BASE_URL ?>/index.php">Tous les jours</a>
        <?php for ($jour = 1; $jour <= 2; $jour++): ?>
            <a href="<?= BASE_URL ?>/index.php?jour=<?= $jour ?>">Jour <?= $jour ?></a>
        <?php endfor; ?>
    </nav>

    <?php if ($filtreInvalide): ?>
        <p class="message error">Le jour demandé n’est pas valide. Choisissez le jour 1 ou le jour 2.</p>
    <?php else: ?>
        <p class="summary"><?= htmlspecialchars($libelleAteliers, ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($libellePlaces, ENT_QUOTES, 'UTF-8') ?></p>

        <?php if ($atelierADecouvrir !== null): ?>
            <aside class="discovery">
                <strong>Atelier à découvrir</strong>
                <span><?= htmlspecialchars($atelierADecouvrir['titre'], ENT_QUOTES, 'UTF-8') ?></span>
            </aside>
        <?php else: ?>
            <aside class="discovery">
                <strong>Atelier à découvrir</strong>
                <span>Aucun atelier disponible dans cette sélection.</span>
            </aside>
        <?php endif; ?>

        <?php if ($ateliersAffiches): ?>
            <ul class="workshop-list">
                <?php foreach ($ateliersAffiches as $atelier): ?>
                    <?php $places = placesRestantes($atelier['capacite'], $atelier['inscrits']); ?>
                    <li class="workshop">
                        <div>
                            <span class="day-label">Jour <?= htmlspecialchars($atelier['jour'], ENT_QUOTES, 'UTF-8') ?></span>
                            <h3><?= htmlspecialchars($atelier['titre'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= $places ?> <?= $places > 1 ? 'places restantes' : 'place restante' ?> · <?= htmlspecialchars(statutAtelier($places), ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <a class="button" href="<?= BASE_URL ?>/ateliers/detail.php?id=<?= rawurlencode($atelier['id']) ?>">Voir la fiche</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Aucun atelier à afficher.</p>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php include PROJECT_ROOT . '/fragments/footer.php'; ?>
