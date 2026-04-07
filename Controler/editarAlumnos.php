<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('../config/conexion.php');
require_once('../Model/PanelAdministrativo.php');

try {
    $pAdministrativo = new PanelAdministrativo($conn);

    header('Content-Type: application/json; charset=utf-8');
    $jsonData = file_get_contents('php://input'); //Recibir el json en el cuerpo de la solicitud 
    $data = json_decode($jsonData, true); //true devuelve un array asociativo

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (
            !empty($data['id']) &&
            !empty($data['name']) &&
            !empty($data['lastName']) &&
            !empty($data['user'])
        ) {
            $id = $data['id'];
            $name = $data['name'];
            $lastName = $data['lastName'];
            $user = $data['user'];

            $result = $pAdministrativo->editStudents($id, $name, $lastName, $user);

            if ($result !== false) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Cambio realizado exitosamente, recarga la página para volver al panel administrativo'
                ]);
                return;
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Hubo un error en la editación del registro'
                ]);
                return;
            }
        } else {
            echo json_encode([
                'status' => 'errorData',
                'message' => 'Error en el data de editación'
            ]);
            return;
        }
    }
} catch (PDOException $pe) {
    echo json_encode([
        'status' => 'error',
        'message' => $pe->getMessage()
    ]);
}
