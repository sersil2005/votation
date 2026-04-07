<?php
session_start();

header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require_once('../config/conexion.php');
require_once('../Model/PanelAdministrativo.php');

$PanelAdministrativo = new PanelAdministrativo($conn);

$studentId = $_POST['idEstudiante'];
$idPoliticalParty = $_POST['partidoPolitico'];

$result = $PanelAdministrativo->vote($studentId, $idPoliticalParty);

if($result === true) {
    echo json_encode([
        'status' => 'success', 
        'message' => 'Voto registrado correctamente'
    ]);
} else if($result === false){
    echo json_encode([
        'status' => 'already voted', 
        'message' => 'Ya votaste'
    ]);
} else {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Error en el servidor'
    ]);
}