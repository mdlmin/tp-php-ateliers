<?php

require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$estSoumission = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($estSoumission) {
    $identifiant = isset($_POST['id']) && is_string($_POST['id']) ? $_POST['id'] : '';
} else {
    $identifiant = isset($_GET['id']) && is_string($_GET['id']) ? $_GET['id'] : '';
}

$atelier = trouverAtelier($ateliers, $identifiant);
$erreurs = [];
$prenomSaisi = '';
$nombreSaisi = '';
$nombrePlaces = false;
$demandeValidee = false;

if ($estSoumission) {
    $prenomSaisi = isset($_POST['prenom']) && is_string($_POST['prenom']) ? trim($_POST['prenom']) : '';
    $nombreSaisi = isset($_POST['nombre_places']) && is_string($_POST['nombre_places']) ? $_POST['nombre_places'] : '';
    $nombrePlaces = filter_var($nombreSaisi, FILTER_VALIDATE_INT);

    if ($atelier === null) {
        http_response_code(404);
        $erreurs[] = 'Cet atelier n’existe pas. Retournez au programme et choisissez un atelier valide.';
    } elseif (placesRestantes($atelier['capacite'], $atelier['inscrits']) === 0) {
        $erreurs[] = 'Cet atelier est complet, aucune place ne peut être demandée.';
    }

    if ($prenomSaisi === '') {
        $erreurs[] = 'Le prénom est obligatoire et ne peut pas contenir seulement des espaces.';
    }

    if ($nombrePlaces === false || $nombrePlaces < 1 || $nombrePlaces > 3) {
        $erreurs[] = 'Le nombre de places doit être un entier compris entre 1 et 3.';
    } elseif ($atelier !== null && $nombrePlaces > placesRestantes($atelier['capacite'], $atelier['inscrits'])) {
        $erreurs[] = 'Il reste seulement ' . placesRestantes($atelier['capacite'], $atelier['inscrits']) . ' places pour cet atelier.';
    }

    if ($atelier !== null && placesRestantes($atelier['capacite'], $atelier['inscrits']) > 0 && $prenomSaisi !== '' && $nombrePlaces !== false && $nombrePlaces >= 1 && $nombrePlaces <= 3 && $nombrePlaces <= placesRestantes($atelier['capacite'], $atelier['inscrits'])) {
        $demandeValidee = true;
    }
} elseif ($atelier === null) {
    http_response_code(404);
}

$titrePage = 'Demande de participation';
require PROJECT_ROOT . '/fragments/header.php';
?>

<section class="content-card">
    <?php if ($atelier === null): ?>
        <p class="eyebrow">Erreur 404</p>
        <h1>Atelier introuvable</h1>
        <p>L’identifiant demandé ne correspond à aucun atelier du programme.</p>
        <a class="button" href="<?= BASE_URL ?>/index.php">Retour au programme</a>
    <?php else: ?>
        <p class="eyebrow">Jour <?= htmlspecialchars($atelier['jour'], ENT_QUOTES, 'UTF-8') ?></p>
        <h1>Demander à participer</h1>
        <p>Atelier : <strong><?= htmlspecialchars($atelier['titre'], ENT_QUOTES, 'UTF-8') ?></strong></p>
        <p>Places restantes : <?= placesRestantes($atelier['capacite'], $atelier['inscrits']) ?></p>

        <?php if ($demandeValidee): ?>
            <div class="message success">
                <h2>Votre demande est prête</h2>
                <p>Prénom : <?= htmlspecialchars($prenomSaisi, ENT_QUOTES, 'UTF-8') ?></p>
                <p>Atelier : <?= htmlspecialchars($atelier['titre'], ENT_QUOTES, 'UTF-8') ?></p>
                <p>Nombre de places demandées : <?= htmlspecialchars((string) $nombrePlaces, ENT_QUOTES, 'UTF-8') ?></p>
                <p>Cette demande ne réserve pas de place dans le programme.</p>
            </div>
        <?php else: ?>
            <?php foreach ($erreurs as $erreur): ?>
                <p class="message error"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endforeach; ?>

            <?php if (placesRestantes($atelier['capacite'], $atelier['inscrits']) > 0): ?>
                <form method="post" action="<?= BASE_URL ?>/ateliers/participation.php">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($atelier['id'], ENT_QUOTES, 'UTF-8') ?>">

                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenomSaisi, ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="nombre_places">Nombre de places (1 à 3)</label>
                    <input type="number" id="nombre_places" name="nombre_places" min="1" max="3" step="1" value="<?= htmlspecialchars($nombreSaisi, ENT_QUOTES, 'UTF-8') ?>" required>

                    <button class="button" type="submit">Envoyer la demande</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>

    <p><a href="<?= BASE_URL ?>/index.php">Retour au programme</a></p>
</section>

<?php include PROJECT_ROOT . '/fragments/footer.php'; ?>
