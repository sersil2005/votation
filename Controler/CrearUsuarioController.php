<?php

require_once "../config/conexion.php";
require_once "../Model/Login.php";

header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try
{
    header('Content-Type: application/json; charset=utf-8');

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
    }

    if(!$data){
        echo json_encode([
            'status' => 'error',
            'message' => 'JSON inválido'
        ]);
        exit;
    }

        $name = $data['name'] ?? '';
        $lastName = $data['lastName'] ?? '';
        $user = $data['user'] ?? '';
        $pass = $data['pass'] ?? '';
        $passVerified = $data['passVerified'] ?? '';
    
        if (
            empty($name) ||
            empty($lastName) ||
            empty($user) ||
            empty($pass) ||
            empty($passVerified)
        ) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Datos incompletos'
            ]);
            exit;
        }


        
        $Login = new Login($conn);
        
        //Ya está en el html. No es necesario
        //$Login->validatePass($contraseña,$verificarContraseña);

        $passH = password_hash($pass, PASSWORD_DEFAULT);
        
        $result = $Login->addUser($name, $lastName, $user, $passH);

        if ($result){
            echo json_encode([
                'status' => 'success',
                'message' => 'Registro agregado satisfactoriamente'
            ]);

        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'No se agregó el registro'
            ]);
        }

} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Error en el servidor: '.$e->getMessage()
    ]);
}

