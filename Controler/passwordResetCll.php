<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../config/conexion.php');
require_once('../Model/recetearContrasenna.php');

try
{
    header('Content-Type: application/json; charset=utf-8');
    $jsonData = file_get_contents('php://input'); //Recibir el json en el cuerpo de la solicitud 
    $data = json_decode($jsonData, true); //true devuelve un array asociativo

    if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            if(!empty($data['user']))
                {
                    $rContraseña = new recetearContrasenna($conn);
                    $result = $rContraseña->passwordReset();
                    
                    if($result === false)
                        {
                            echo json_encode([
                                'status' => 'errInsert',
                                'message' => 'Hubo un error en el envío'
                            ]);
                        } else 
                        {
                            echo json_encode([
                                'status' => 'success',
                                'message' => 'Envío con éxito'
                            ]);
                        }
                }
        } else 
        {
            echo json_encode([
                'status' => 'err',
                'message' => 'Campo inválido'
            ]);
        }

} catch(PDOException $pe)
{
    echo json_encode([
        'status' => 'errTry',
        'message' => 'Error ' . $pe->getMessage()
    ]);
}