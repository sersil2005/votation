<?php
require_once('../config/conexion.php');
require_once('../Model/PanelAdministrativo.php');

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $pAdmin = new PanelAdministrativo($conn);
    $pAdmin->destroySesion();

    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pAdmin = new PanelAdministrativo($conn);
    $pAdmin->destroySesion();

    http_response_code(200);
    exit();
}