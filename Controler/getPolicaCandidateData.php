<?php

header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../config/conexion.php');
require_once('../Model/PanelAdministrativo.php');

try {
    $panel = new PanelAdministrativo($conn);
    $result = $panel->getPoliticaCandidateData();

    if(!empty($result))
    {
        echo json_encode([
            'status' => 'success',
            'data' => $result
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'No se pudo traer los datos'
        ]);
    }

} catch (PDOException $pe) {
    echo json_encode([
        'status' => 'Error en el servidor' . $pe->getMessage()
    ]);
}