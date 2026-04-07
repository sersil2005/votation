<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once('../config/conexion.php');
require_once('../Model/PanelAdministrativo.php');


try
{
    header('Content-Type: application/json; charset=utf-8');
    $jsonData = file_get_contents('php://input'); //Recibir el json en el cuerpo de la solicitud 
    $data = json_decode($jsonData, true); //true devuelve un array asociativo

	if($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
        if (!empty($data['name']) && 
            !empty($data['lastName']) &&
            !empty($data['user'])) 
        {
            $name = $data['name'];
            $lastName = $data['lastName'];
            $user = $data['user'];  

            $panelAdmin = new PanelAdministrativo($conn);
            $result = $panelAdmin->addStudent($name, $lastName, $user);

            if($result === true)
            {
                echo json_encode([
                    'status' => 'success',
                    'message' => "Datos Agregado a la db. $name, $lastName, $user"
                ]);
            } else if($result === false)
            {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error al incluir los datos'
                ]);
            }
        } else 
        {
         echo json_encode([
            'status' => 'errorEmpty',
            'message' => 'Datos incompletos. condicional del empty'
         ]);
        }
    }else
    {
        echo json_encode([
            'status' => 'errorMethod',
            'message' => 'Método no permitido.'
        ]);
    }
} catch (PDOException $pe) 
{
    echo json_encode([
        'status' => 'errorCatch',
        'message' => 'Error ' . $pe->getMessage()
    ]);
}

