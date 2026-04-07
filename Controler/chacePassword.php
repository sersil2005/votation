<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

require_once('../config/conexion.php');
require_once('../Model/Login.php');

try
{
    header('Content-Type: application/json; charset=utf-8');
    $jsonData = file_get_contents('php://input'); //Recibir el json en el cuerpo de la solicitud 
    $data = json_decode($jsonData, true); //true devuelve un array asociativo

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!empty($data['user']) && 
            !empty($data['pass'])) 
        {
            $user = $data['user'];
            $pass = $data['pass'];

            $login = new Login($conn);
            $checking = $login->checkEmail($user);

            if($checking === false) 
            {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'El usuario no se encuentra registrado'
                ]);
            } else {
                $update = $login->chancePass($user, $pass);

                if ($update) {
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Se realizó la actualización de contraseña!!!'
                    ]);
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'No se realizó la actualización de contraseña!!!'
                    ]);
                }
            }
        } else {
            echo json_encode([
                'status' => 'Error',
                'message' => 'Datos incompletos'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'Error',
            'message' => 'Método no permitido'
        ]);
    }
}catch(PDOException $pe)
{
    echo json_encode([
        'status' => 'false',
        'message' => 'Error en el servidor' . $pe->getMessage()
    ]);
}