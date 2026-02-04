<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'includes/functions.php';

[span_2](start_span)// Logique de traitement à la soumission[span_2](end_span)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taches = lireTaches();

    [span_3](start_span)// Préparation de la nouvelle tâche selon la structure demandée[span_3](end_span)
    $nouvelleTache = [
        "id" => time(), // Génération d'un ID unique
        "titre" => htmlspecialchars($_POST['titre']),
        "description" => htmlspecialchars($_POST['description']),
        [span_4](start_span)"priorite" => $_POST['priorite'], // (basse, moyenne, haute)[span_4](end_span)
        [span_5](start_span)"statut" => "à faire", // Statut initial imposé[span_5](end_span)
        [span_6](start_span)"date_creation" => date('Y-m-d'), // Date de création automatique[span_6](end_span)
        "date_limite" => $_POST['date_limite'],
        [span_7](start_span)"responsable" => htmlspecialchars($_POST['responsable']) // Nom et prénom[span_7](end_span)
    ];

    $taches[] = $nouvelleTache;
    sauvegarderTaches($taches);

    // Redirection vers la page principale après l'ajout
    header('Location: indexTache.php?success=1');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une tâche - L2 GL 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Nouvelle Tâche</h3>
        </div>
        <div class="card-body">
            <form action="traitements/add.php" method="POST">
                
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" name="titre" class="form-control" required placeholder="Entrez le titre de la tâche">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" required placeholder="Description détaillée..."></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Priorité</label>
                        <select name="priorite" class="form-select" required>
                            <option value="basse">Basse</option>
                            <option value="moyenne" selected>Moyenne</option>
                            <option value="haute">Haute</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date Limite</label>
                        <input type="date" name="date_limite" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Responsable (Nom et Prénom)</label>
                    <input type="text" name="responsable" class="form-control" required placeholder="Ex: Aicha Diagne">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Retour à la liste</a>
                    <button type="submit" class="btn btn-success">Enregistrer la tâche</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>