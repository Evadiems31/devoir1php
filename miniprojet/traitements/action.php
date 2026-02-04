<?php
require_once 'includes/functions.php';
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? null;
$taches = lireTaches();

if ($action === 'delete') {
    $taches = array_filter($taches, fn($t) => $t['id'] != $id);
} elseif ($action === 'status') {
    foreach ($taches as &$t) {
        if ($t['id'] == $id) {
            if ($t['statut'] === 'à faire') $t['statut'] = 'en cours';
            elseif ($t['statut'] === 'en cours') $t['statut'] = 'terminée';
        }
    }
}
sauvegarderTaches($taches);
header('Location: indexTache.php');