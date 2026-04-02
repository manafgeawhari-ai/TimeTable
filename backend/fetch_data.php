<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // allow React on another port
require 'db.php';

// Autoriser l'origine de votre application React
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Si c'est une requête OPTIONS (pré-vérification du navigateur), on s'arrête là
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

// ... la suite de votre code (connexion PDO, etc.)


$select_formateurs = $data_b->prepare("SELECT * FROM formateurs");
$select_formateurs->execute();
$row_formateurs = $select_formateurs->fetchAll(PDO::FETCH_ASSOC);

$select_modules = $data_b->prepare("SELECT * FROM modules");
$select_modules->execute();
$row_modules = $select_modules->fetchAll(PDO::FETCH_ASSOC);

$select_groupes = $data_b->prepare("SELECT * FROM groupes");
$select_groupes->execute();
$row_groupes = $select_groupes->fetchAll(PDO::FETCH_ASSOC);

$select_salle = $data_b->prepare("SELECT * FROM salle");
$select_salle->execute();
$row_salle = $select_salle->fetchAll(PDO::FETCH_ASSOC);

// combine all data
$all_information = [
    "formateurs" => $row_formateurs,
    "modules" => $row_modules,
    "groupes" => $row_groupes,
    "salles" => $row_salle
];

// send JSON to React
echo json_encode($all_information);


