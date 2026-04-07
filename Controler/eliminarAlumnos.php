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
    header('Content-Type: application/json; charset=utf-8');
    $jsonData = file_get_contents('php://input'); //Recibir el json en el cuerpo de la solicitud 
    $data = json_decode($jsonData, true); //true devuelve un array asociativo

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $pAdministrativo = new PanelAdministrativo($conn);

        if (!empty($data['btnDelete']) ||
            !empty($data['btnEdit'])) {

            $btnDelete = $data['btnDelete'];
            $btnEdit = $data['btnEdit'];

            if ($btnDelete) {

                $result = $pAdministrativo->deleteStudents($btnDelete);

                if ($result) {
                    echo json_encode([
                        'status' => 'deleteSuccess',
                        'message' => 'Registro eliminado con éxito:'
                    ]);
                    return;
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Hubo un error en la eliminación del registro'
                    ]);
                    return;
                }
            }

            if ($btnEdit) {
                $result = $pAdministrativo->getStudentsDataParameter($btnEdit);

                if ($result) {
                    echo json_encode([
                        'status' => 'success',
                        'data' => $result
                    ]);
                    return;
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Error en traer los datos'
                    ]);
                    return;
                }
            }
        } else {
            echo json_encode([
                'status' => 'errorData',
                'message' => 'Error en el data'
            ]);
            return;
        }
    }
} catch (PDOException $pe) {

    echo json_encode([
        'status' => 'erroCatch',
        'message' => 'Error en el servidor' . $pe->getMessage()
    ]);
    return;
}
