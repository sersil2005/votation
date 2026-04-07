<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require_once('../config/conexion.php');
require_once('../Model/PanelAdministrativo.php');

$panel = new PanelAdministrativo($conn);
    
    try
    {
        if (isset($_GET['idPartido'])) {
            //Obtener el candidato del partido
            $idPartido = $_GET['idPartido'];
            $candidate = $panel->getPoliticaCandidate($idPartido);

            echo json_encode([
                'success' => true,
                'data' => $candidate
            ]);
        } else {
            $party = $panel->getPoliticaLParty();

            echo json_encode([
                'success' => true,
                'data' => $party
            ]);
        }
    }catch (PDOException $pe)
    {
        echo json_encode([
            'success' => false,
            'messag' => $pe->getMessage()
        ]);
        exit;
    }