<?php

require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$identifiant = isset($_GET['id']) && is_string($_GET['id']) ? $_GET['id'] : '';
$atelier = trouverAtelier($ateliers, $identifiant);

if ($atelier === null) {
    http_response_code(404);
}

$titrePage = $atelier === null ? 'Atelier introuvable' : $atelier['titre'];
require PROJECT_ROOT . '/fragments/header.php';
?>

<section class="content-card">
    <?php if ($atelier === null): ?>
        <p class="eyebrow">Erreur 404</p>
        <h1>Atelier introuvable</h1>
        <p>L’identifiant demandé ne correspond à aucun atelier du programme.</p>
        <a class="button" href="<?= BASE_URL ?>/index.php">Retour au programme</a>
    <?php else: ?>
        <?php $places = placesRestantes($atelier['capacite'], $atelier['inscrits']); ?>
        <p class="eyebrow">Jour <?= htmlspecialchars($atelier['jour'], ENT_QUOTES, 'UTF-8') ?></p>
        <h1><?= htmlspecialchars($atelier['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Places restantes : <strong><?= $places ?></strong></p>
        <p>Statut : <strong><?= htmlspecialchars(statutAtelier($places), ENT_QUOTES, 'UTF-8') ?></strong></p>

        <?php if ($places > 0): ?>
            <a class="button" href="<?= BASE_URL ?>/ateliers/participation.php?id=<?= rawurlencode($atelier['id']) ?>">Demander à participer</a>
        <?php else: ?>
            <p class="message">Cet atelier est complet, il n’est plus possible de demander une place.</p>
        <?php endif; ?>
    <?php endif; ?>

    <p><a href="<?= BASE_URL ?>/index.php">Retour au programme</a></p>
</section>

<?php include PROJECT_ROOT . '/fragments/footer.php'; ?>
