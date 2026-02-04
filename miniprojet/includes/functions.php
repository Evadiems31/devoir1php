<?php
$file_path = __DIR__ . '/../data/taches.json';

function lireTaches() {
    global $file_path;
    if (!file_exists($file_path)) return [];
    return json_decode(file_get_contents($file_path), true) ?? [];
}

function sauvegarderTaches($taches) {
    global $file_path;
    file_put_contents($file_path, json_encode(array_values($taches), JSON_PRETTY_PRINT));
}
?>