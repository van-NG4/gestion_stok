<?php
include 'rapportsFunctions.php';

header('Content-Type: application/json');

$date_debut = $_POST['date_debut'] ?? null;
$date_fin = $_POST['date_fin'] ?? null;

$response = [
    'statistiques' => getStatistiquesGenerales($date_debut, $date_fin),
    'ventes' => getRapportVentes($date_debut, $date_fin),
    'articles' => getRapportArticles($date_debut, $date_fin),
    'clients' => getRapportClients($date_debut, $date_fin)
];

echo json_encode($response);
?>
