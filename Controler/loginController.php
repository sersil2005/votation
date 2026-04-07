<?php
session_start();
header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require "../config/conexion.php";
require "../Model/Login.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        !empty($_POST['user']) &&
        !empty($_POST['pass'])
    ) {
        $user = $_POST['user'];
        $pass = $_POST['pass'];
        $_SESSION['id'] = null;
        $_SESSION['usuario'] = null;

        $login = new Login($conn);

        $result = $login->validarUsuario($user, $pass);

        if ($result !== false) {
            $_SESSION['usuario'] = $result['usuario'];
            $_SESSION['id'] = $result['id'];
            header("location: ../View/Bienvenido.php");
            exit();
        } else {
            //header("location: ../View/crearUsuario.html");
            echo "Usuario o contraseña erroneos";
            exit();
        }
    } else {
        echo "No hay variables";
    }
} else {
    echo "valor nulo";
}
