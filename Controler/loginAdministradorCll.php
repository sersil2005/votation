<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

require_once('../config/conexion.php');
require_once('../Model/LoginAdministrador.php');

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usuario']) && isset($_POST['clave'])) {
        $nombre = $_POST['usuario'];
        $documento = $_POST['clave'];

        $logAdmin = new LoginAdministrador($conn);
        $result = $logAdmin->logInAdmin($nombre, $documento);

        if ($result && is_array($result)) {
            $_SESSION['nombreAdmin'] = $result['nombres'];
            $_SESSION['lastNAdmin'] = $result['documento'];
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Credenciales incorrectas']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Datos no válidos']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

