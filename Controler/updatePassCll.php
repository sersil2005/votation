<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once('../config/conexion.php');
require_once('../Model/recetearContrasenna.php');
require_once('../Model/Login.php');

try {
    header('Content-Type: application/json; charset=utf-8');
    $jsonData = file_get_contents('php://input'); //Recibir el json en el cuerpo de la solicitud 
    $data = json_decode($jsonData, true); //true devuelve un array asociativo
    $idEstudiante = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (
            !empty($data['password']) && 
            !empty($data['token'])) {

            //$user = $data['user'];
            $pass = $data['password'];
            $token = $data['token'];
            $passHash = password_hash($pass, PASSWORD_DEFAULT);

            $rContrasenna = new recetearContrasenna($conn);
            $login = new Login($conn);
            $checkin = $rContrasenna->validateToken($token);
            $idEstudiante = $_SESSION['fkEstudianteV'] ?? null;

            if ($checkin === true) {
                $result = $login->chancePass($idEstudiante, $passHash);

                if ($result === true) {
                    $rContrasenna->desToken();

                    echo json_encode([
                        'status' => 'chaceSuccess',
                        'message' => 'Cambio generado satisfactoriamente, puede cerrar la pestaña e iniciar sesión nuevamente. Gracias'
                    ]);
                } else {
                    echo json_encode([
                        'status' => 'chanceError',
                        'message' => 'Hubo un error en la ejecución de la consulta'
                    ]);
                }
            } else {
                echo json_encode([
                    'status' => 'validateError',
                    'message' => 'Hubo un error en la ejecución de la consulta, probablemente a que el token venció!!!'
                ]);
            }
        }
    }
} catch (PDOException $pe) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error en el servidor' . ' ' . $pe->getMessage() . ' Debido a que: ' . $idEstudiante
    ]);
}
