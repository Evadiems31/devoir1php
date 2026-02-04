<?php
require_once 'includes/functions.php';

$tasks = lireTaches();
$total = count($tasks);
$done = count(array_filter($tasks, fn($t) => $t['statut'] === 'terminée'));
$overdue = count(array_filter($tasks, fn($t) => $t['statut'] !== 'terminée' && $t['date_limite'] < date('Y-m-d')));
$percent = ($total > 0) ? round(($done / $total) * 100) : 0;
?>
<div class="container mt-4">
    <h2 class="mb-4 text-primary fw-bold">Statistiques Générales</h2>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 border-start border-primary border-5 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Tâches</div>
                    <div class="h3 mb-0 fw-bold text-gray-800"><?= $total ?></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 border-start border-success border-5 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Terminées (<?= $percent ?>%)</div>
                    <div class="h3 mb-0 fw-bold text-gray-800"><?= $done ?></div>
                    <div class="progress mt-2" style="height: 8px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= $percent ?>%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 border-start border-danger border-5 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">En Retard</div>
                    <div class="h3 mb-0 fw-bold text-gray-800"><?= $overdue ?></div>
                </div>
            </div>
        </div>
    </div>

    <?php if($overdue > 0): ?>
    <div class="alert alert-warning mt-5 d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2 fs-4"></i>
        <div>
            Attention ! Vous avez <strong><?= $overdue ?> tâche(s)</strong> dont la date limite est dépassée.
        </div>
    </div>
    <?php endif; ?>
</div><