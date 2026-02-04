<?php 
require_once 'includes/functions.php';
$taches = lireTaches();
$search = $_GET['search'] ?? '';
$f_statut = $_GET['statut'] ?? '';
$f_prio = $_GET['priorite'] ?? '';

$taches = array_filter($taches, function($t) use ($search, $f_statut, $f_prio) {
    $match = true;
    if ($search && stripos($t['titre'], $search) === false && stripos($t['description'], $search) === false) $match = false;
    if ($f_statut && $t['statut'] !== $f_statut) $match = false;
    if ($f_prio && $t['priorite'] !== $f_prio) $match = false;
    return $match;
});
?>
  
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-secondary"><i class="bi bi-list-task"></i> Liste des Tâches</h2>
        <a href="index.php?page=ajout_tache" class="btn btn-primary">
             <i class="bi bi-plus-circle"></i> Nouvelle Tâche
        </a>
    </div>

    <div class="table-responsive shadow-sm">
        <table class="table table-hover align-middle bg-white">
            <thead class="table-dark">
                <tr>
                    <th>Tâche</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Échéance</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
            
                <?php foreach($taches as $t): 
                    $isOverdue = ($t['statut'] !== 'terminée' && $t['date_limite'] < date('Y-m-d'));
                    
                    // Couleur du badge statut
                    $statusBadge = ($t['statut'] == 'à faire') ? 'bg-warning text-dark' : 
                                  (($t['statut'] == 'en cours') ? 'bg-info text-white' : 'bg-success');
                    
                    // Couleur texte priorité
                    $prioColor = ($t['priorite'] == 'haute') ? 'text-danger fw-bold' : 
                                (($t['priorite'] == 'moyenne') ? 'text-primary' : 'text-success');
                ?>
                <tr class="<?= $isOverdue ? 'table-danger' : '' ?>">
                    <td>
                        <div class="fw-bold"><?= htmlspecialchars($t['titre']) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($t['responsable']) ?></small>
                        <?php if($isOverdue): ?>
                            <div class="badge bg-danger ms-2"><i class="bi bi-exclamation-triangle"></i> RETARD</div>
                        <?php endif; ?>
                    </td>
                    <td class="<?= $prioColor ?>"><?= ucfirst($t['priorite']) ?></td>
                    <td><span class="badge rounded-pill <?= $statusBadge ?>"><?= ucfirst($t['statut']) ?></span></td>
                    <td><i class="bi bi-calendar-event"></i> <?= $t['date_limite'] ?></td>
                    <td class="text-center">
                        <div class="btn-group">
                            <a href="traitements/action.php?id=<?= $t['id'] ?>&action=next" class="btn btn-sm btn-outline-primary" title="Changer statut">
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>
                            <?php if($t['statut'] !== 'terminée'): ?>
                                <a href="index.php?page=modifier&id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            <?php endif; ?>
                            <a href="traitements/action.php?id=<?= $t['id'] ?>&action=delete" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>