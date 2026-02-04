<?php
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $taches = lireTaches();

    foreach ($taches as &$t) {
        if ($t['id'] == $id) {
            // Mise à jour des champs autorisés
            $t['titre'] = htmlspecialchars($_POST['titre']);
            $t['description'] = htmlspecialchars($_POST['description']);
            $t['priorite'] = $_POST['priorite'];
            $t['date_limite'] = $_POST['date_limite'];
            break;
        }
    }

    sauvegarderTaches($taches);
}

header('Location: indexTache.php');
exit();