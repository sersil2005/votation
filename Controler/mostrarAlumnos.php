<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../config/conexion.php');
require_once('../Model/PanelAdministrativo.php');

header('Content-Type: application/json');

try
{
    $panel = new PanelAdministrativo($conn);
    $result = $panel->getStudentsData();
    
    echo json_encode([
        'success' => true,
        'data' => $result
    ]);
}catch(PDOException $pe)
{
    echo json_encode([
        'success' => false,
        'message' => $pe->getMessage()
    ]);
}