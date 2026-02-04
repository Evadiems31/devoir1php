<?php
require_once 'includes/functions.php';
$id = $_GET['id'] ?? null;
$taches = lireTaches();

// Trouver la tâche correspondante
$tache_a_modifier = null;
foreach ($taches as $t) {
    if ($t['id'] == $id) {
        [span_1](start_span)// Restriction : Seules les tâches "à faire" ou "en cours" sont modifiables[span_1](end_span)
        if ($t['statut'] === 'terminée') {
            header('Location: index.php?error=not_editable');
            exit();
        }
        $tache_a_modifier = $t;
        break;
    }
}

if (!$tache_a_modifier) {
    header('Location: indexTache.php');
    exit();
}
?>

<div class="container mt-5">
    <h2>Modifier la tâche</h2>
    <form action="traitement_edit.php" method="POST" class="shadow p-4 rounded bg-light">
        <input type="hidden" name="id" value="<?= $tache_a_modifier['id'] ?>">
        
        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($tache_a_modifier['titre']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?= htmlspecialchars($tache_a_modifier['description']) ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Priorité</label>
                <select name="priorite" class="form-select">
                    <option value="basse" <?= $tache_a_modifier['priorite'] == 'basse' ? 'selected' : '' ?>>Basse</option>
                    <option value="moyenne" <?= $tache_a_modifier['priorite'] == 'moyenne' ? 'selected' : '' ?>>Moyenne</option>
                    <option value="haute" <?= $tache_a_modifier['priorite'] == 'haute' ? 'selected' : '' ?>>Haute</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Date limite</label>
                <input type="date" name="date_limite" class="form-control" value="<?= $tache_a_modifier['date_limite'] ?>" required>
            </div>
        </div>

        <button type="submit" class="btn btn-warning">Mettre à jour</button>
        <a href="index.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>